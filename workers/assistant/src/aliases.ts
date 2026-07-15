type SearchAlias = {
  canonical: string;
  variants: string[];
};

const SEARCH_ALIASES: SearchAlias[] = [
  {
    canonical: "ملكي صادق",
    variants: ["ملشي صادق", "ملشيصادق", "ملكيصادق"],
  },
  {
    canonical: "اومونوجينيس",
    variants: ["اومونوجينس"],
  },
];

export function applySearchAliases(input: string): string {
  let value = input;

  for (const alias of SEARCH_ALIASES) {
    for (const variant of alias.variants) {
      value = replaceWholeSearchPhrase(value, variant, alias.canonical);
    }
  }

  return value;
}

function replaceWholeSearchPhrase(input: string, phrase: string, replacement: string): string {
  const escaped = phrase
    .trim()
    .split(/\s+/)
    .map(escapeRegExp)
    .join("\\s+");
  return input.replace(new RegExp(`(^|\\s)${escaped}(?=\\s|$)`, "gu"), `$1${replacement}`);
}

function escapeRegExp(value: string): string {
  return value.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
}
