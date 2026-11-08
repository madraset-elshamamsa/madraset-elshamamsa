"""Build the Coptic lesson search index from cached lesson HTML."""

import argparse
import json
from html.parser import HTMLParser
from pathlib import Path


VOID_TAGS = frozenset("area base br col embed hr img input link meta param source track wbr".split())


class CopticPassages(HTMLParser):
    def __init__(self):
        super().__init__()
        self.tags = []
        self.parts = None
        self.passages = []

    def handle_starttag(self, tag, attributes):
        if tag in VOID_TAGS:
            if tag == "br" and self.parts is not None:
                self.parts.append(" ")
            return
        starts_passage = self.parts is None and any(
            name == "class" and "coptic-text" in (value or "").split()
            for name, value in attributes
        )
        if starts_passage:
            self.parts = []
        self.tags.append((tag, starts_passage))

    def handle_endtag(self, tag):
        for index in range(len(self.tags) - 1, -1, -1):
            if self.tags[index][0] == tag:
                if any(starts_passage for _, starts_passage in self.tags[index:]):
                    passage = " ".join("".join(self.parts).split())
                    if passage:
                        self.passages.append(passage)
                    self.parts = None
                del self.tags[index:]
                return

    def handle_data(self, data):
        if self.parts is not None:
            self.parts.append(data)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("source", type=Path, help="Directory containing the cached lesson HTML")
    parser.add_argument("output", type=Path, help="Destination JSON file")
    args = parser.parse_args()
    sources = sorted(args.source.glob("*.html"))
    if not sources:
        parser.error(f"No lesson HTML files found in {args.source}")

    index = {}
    for source in sources:
        document = CopticPassages()
        document.feed(source.read_text(encoding="utf-8-sig"))
        document.close()
        if document.parts is not None:
            parser.error(f"Unclosed Coptic passage in {source}")
        index[source.name] = list(dict.fromkeys(document.passages))
    args.output.write_text(json.dumps(index, ensure_ascii=False, indent=2) + "\n", encoding="utf-8", newline="\n")


if __name__ == "__main__":
    main()
