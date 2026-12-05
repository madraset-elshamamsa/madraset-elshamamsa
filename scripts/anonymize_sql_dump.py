"""Create a content-only MySQL dump by omitting user-related table data."""

from __future__ import annotations

import argparse
import re
from dataclasses import dataclass, field
from pathlib import Path
from typing import Iterator, TextIO


SENSITIVE_TABLES = {
    "BasicInfo",
    "Applications",
    "Applications_2019",
    "Applications_2020",
    "Grades",
    "LearntAl7an",
    "LearntCopticLessons",
    "LikedAl7an",
    "LikedArticles",
    "LikedCartoon",
    "LikedQuotes",
    "LikedSeneksar",
    "LikedVerses",
    "LikedWa3zat",
    "eLearning_Liked_Taqs_Lessons",
    "QuestionsAnswers",
    "QuestionsAnswersFeb20192",
    "ZayElKetab",
    # Login sessions (tokens, IP addresses, user agents).
    "sessions",
    # eLearning learner, teacher and staff records.
    "el_class_admission_state",
    "el_class_roster",
    "el_course_enrollments",
    "el_gamification_preferences",
    "el_journey_preferences",
    "el_learner_profiles",
    "el_learning_days",
    "el_lesson_likes",
    "el_lesson_shares",
    "el_quiz_answers",
    "el_quiz_attempts",
    "el_staff_accounts",
    "el_staff_audit",
    "el_stage_achievements",
    "el_teacher_class_access",
    "el_teacher_course_access",
    "el_user_badges",
    "el_user_progress",
    "el_weekly_progress",
    # CMS editor accounts and their audit trail.
    "cm_audit",
    "cm_editorial_accounts",
}

INSERT_TABLE_PATTERN = re.compile(
    r"(?is)^\s*(?:(?:--[^\n]*\n|\#[^\n]*\n|/\*.*?\*/)\s*)*(?:INSERT|REPLACE)\s+(?:(?:LOW_PRIORITY|DELAYED|HIGH_PRIORITY)\s+)*(?:IGNORE\s+)?INTO\s+(?:`([^`]+)`|([A-Za-z0-9_]+))"
)


@dataclass
class SanitizationStats:
    skipped_statements: int = 0
    skipped_tables: set[str] = field(default_factory=set)


def iter_sql_statements(stream: TextIO) -> Iterator[str]:
    """Yield semicolon-terminated SQL statements without splitting quoted values."""
    buffer: list[str] = []
    quote: str | None = None
    line_comment = False
    block_comment = False
    pending: str | None = None

    while True:
        character = pending if pending is not None else stream.read(1)
        pending = None
        if not character:
            break
        buffer.append(character)

        if line_comment:
            if character in "\r\n":
                line_comment = False
            continue

        if block_comment:
            if character == "*":
                following = stream.read(1)
                if following:
                    if following == "/":
                        buffer.append(following)
                        block_comment = False
                    else:
                        pending = following
            continue

        if quote is not None:
            if character == "\\":
                escaped = stream.read(1)
                if escaped:
                    buffer.append(escaped)
                continue
            if character == quote:
                following = stream.read(1)
                if following == quote:
                    buffer.append(following)
                else:
                    quote = None
                    pending = following
            continue

        if character in "'\"`":
            quote = character
            continue
        if character == "#":
            line_comment = True
            continue
        if character == "-":
            following = stream.read(1)
            if following:
                if following == "-":
                    buffer.append(following)
                    line_comment = True
                else:
                    pending = following
            continue
        if character == "/":
            following = stream.read(1)
            if following:
                if following == "*":
                    buffer.append(following)
                    block_comment = True
                else:
                    pending = following
            continue
        if character == ";":
            yield "".join(buffer)
            buffer = []

    if buffer:
        yield "".join(buffer)


def sensitive_insert_table(statement: str) -> str | None:
    match = INSERT_TABLE_PATTERN.match(statement)
    if match is None:
        return None
    table_name = match.group(1) or match.group(2)
    return table_name if table_name in SENSITIVE_TABLES else None


def sanitize_dump(input_path: Path, output_path: Path, dry_run: bool = False) -> SanitizationStats:
    """Write a derived dump without account or user-activity data statements."""
    input_path = input_path.resolve()
    output_path = output_path.resolve()
    if input_path == output_path:
        raise ValueError("Output path must be different from the input dump.")
    if not input_path.is_file():
        raise FileNotFoundError(f"Input dump does not exist: {input_path}")
    if output_path.exists() and not dry_run:
        raise FileExistsError(f"Output path already exists: {output_path}")

    statistics = SanitizationStats()
    destination: TextIO | None = None
    try:
        if not dry_run:
            output_path.parent.mkdir(parents=True, exist_ok=True)
            destination = output_path.open("x", encoding="utf-8", newline="")

        with input_path.open("r", encoding="utf-8", newline="") as source:
            for statement in iter_sql_statements(source):
                table_name = sensitive_insert_table(statement)
                if table_name is not None:
                    statistics.skipped_statements += 1
                    statistics.skipped_tables.add(table_name)
                    continue
                if destination is not None:
                    destination.write(statement)
    finally:
        if destination is not None:
            destination.close()

    return statistics


def build_parser() -> argparse.ArgumentParser:
    parser = argparse.ArgumentParser(
        description="Create a content-only MySQL dump by removing account and user-activity data."
    )
    parser.add_argument("--input", type=Path, required=True, help="Original MySQL dump (never modified).")
    parser.add_argument("--output", type=Path, required=True, help="New sanitized dump path.")
    parser.add_argument("--dry-run", action="store_true", help="Report removals without writing a dump.")
    return parser


def main() -> int:
    arguments = build_parser().parse_args()
    statistics = sanitize_dump(arguments.input, arguments.output, arguments.dry_run)
    action = "Would remove" if arguments.dry_run else "Removed"
    tables = ", ".join(sorted(statistics.skipped_tables)) or "none"
    print(f"{action} {statistics.skipped_statements} data statements from {len(statistics.skipped_tables)} tables.")
    print(f"Affected tables: {tables}")
    if arguments.dry_run:
        print("No output file was created.")
    else:
        print(f"Sanitized dump: {arguments.output}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
