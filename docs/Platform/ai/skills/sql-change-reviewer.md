# Skill: sql-change-reviewer

## When To Use

- Any task reading, writing, proposing, or reviewing `.sql` files
- Schema changes, data updates, table alterations, or index modifications
- Reviewing migration scripts before execution
- When asked "is this SQL safe to run?"

## What This Skill Does

Reviews SQL changes for safety, reversibility, and correctness.
Flags destructive operations. Requires documented assumptions before any execution.

## Process

1. **Read the full SQL file** — never partial review.
2. **Classify every statement** using the risk table below.
3. **Flag all High-risk statements** with an explicit explanation.
4. **Require documented assumptions** before approving execution:
   - Target database and environment
   - Expected row count impact (if applicable)
   - Whether a backup exists or is planned
   - Rollback plan
5. **Suggest safer alternatives** where they exist (e.g. soft-delete before DROP,
   narrower WHERE clause, LIMIT on batch updates).
6. **Never auto-execute SQL.** This skill reviews and advises only.

## Statement Risk Table

| Statement                               | Risk    | Notes                                        |
| --------------------------------------- | ------- | -------------------------------------------- |
| `SELECT`                                | Low     | Read-only, safe to review                    |
| `INSERT`                                | Medium  | Check for duplicates and constraint impact   |
| `UPDATE` with narrow `WHERE`            | Medium  | Verify row count before running              |
| `UPDATE` without `WHERE`                | High    | Will affect all rows — flag immediately      |
| `DELETE` with narrow `WHERE`            | High    | Verify row count; confirm backup exists      |
| `DELETE` without `WHERE`                | Blocked | Do not approve without explicit confirmation |
| `TRUNCATE`                              | Blocked | Irreversible without backup                  |
| `DROP TABLE / DROP INDEX`               | Blocked | Requires explicit confirmation + backup      |
| `ALTER TABLE`                           | High    | Schema change; check for dependent code      |
| Migration scripts (multiple statements) | High    | Review each statement individually           |

## Output Format

For each reviewed SQL file, produce:

```markdown
## SQL Review: [filename]

### Statements Found

- [statement type]: [description of what it does]

### Risk Flags

- [HIGH / BLOCKED]: [statement] — [reason]

### Required Before Execution

- [ ] Target DB and environment confirmed: [value]
- [ ] Expected impact: [rows / tables affected]
- [ ] Backup confirmed: [yes / no / N/A]
- [ ] Rollback plan: [describe or N/A]

### Recommendation

[Approve with conditions / Request changes / Block]
```

## Definition Of Done

- Every statement classified and documented
- All High/Blocked statements flagged with explanation
- Assumptions documented and confirmed
- Rollback path stated
- Reviewer (human) has seen the output before any execution
