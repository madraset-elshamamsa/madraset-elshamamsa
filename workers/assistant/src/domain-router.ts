export type SemanticDomain =
  | "al7an"
  | "taqs"
  | "tari5"
  | "saints"
  | "coptic"
  | "bible"
  | "ta3lim"
  | "school";

export type DomainRoute = {
  domains: SemanticDomain[];
  scores: Record<SemanticDomain, number>;
};

const ALL_DOMAINS: SemanticDomain[] = [
  "al7an",
  "taqs",
  "tari5",
  "saints",
  "coptic",
  "bible",
  "ta3lim",
  "school",
];

const DOMAIN_TERMS: Record<SemanticDomain, string[]> = {
  al7an: ["hymn", "tune", "melody", "لحن", "الحان", "مرد", "ذكصولوجيه", "تسبحه"],
  taqs: ["طقس", "قداس", "افخارستيا", "بخور", "صوم", "عيد", "اعياد", "اسرار", "كنسيات"],
  tari5: ["تاريخ", "عقيده", "افخارستيا", "الافخارستيا", "مجمع", "مجامع", "ايمان", "كنيسه", "لاهوت"],
  saints: ["سنكسار", "قديس", "قديسه", "شهيد", "سيره"],
  coptic: ["coptic", "قبطي", "قواعد", "لغه قبطي", "حروف"],
  bible: [
    "bible",
    "genesis",
    "verse",
    "verses",
    "كتاب",
    "ايه",
    "ايات",
    "سفر",
    "اصحاح",
    "تكوين",
    "خروج",
    "مزمور",
    "انجيل",
    "بولس",
    "رساله",
  ],
  ta3lim: ["وعظه", "تعليم", "تامل", "توبه", "خدمه", "محبه", "فضيله", "اباء"],
  school: ["school", "مدرسه", "مدارس", "منهج", "درس"],
};

const BROAD_FEAST_TERMS = ["عيد", "اعياد", "الميلاد", "الغطاس", "القيامه", "التجسد"];

export function routeRetrievalDomains(query: string): DomainRoute {
  const normalized = normalizeQuery(query);
  const scores = Object.fromEntries(ALL_DOMAINS.map((domain) => [domain, 0])) as Record<
    SemanticDomain,
    number
  >;

  for (const domain of ALL_DOMAINS) {
    for (const term of DOMAIN_TERMS[domain]) {
      if (normalized.includes(normalizeQuery(term))) {
        scores[domain] += term.length > 4 ? 3 : 2;
      }
    }
  }

  const hasBroadFeastTerm = BROAD_FEAST_TERMS.some((term) =>
    normalized.includes(normalizeQuery(term)),
  );
  if (hasBroadFeastTerm) {
    scores.taqs += 3;
    scores.bible += 3;
    scores.ta3lim += 3;
  }

  const maxScore = Math.max(...Object.values(scores));
  if (maxScore <= 0) {
    return { domains: ["ta3lim", "bible", "taqs"], scores };
  }

  const domains = ALL_DOMAINS.filter((domain) =>
    hasBroadFeastTerm
      ? scores[domain] >= 3
      : scores[domain] >= Math.max(2, maxScore - 1),
  );
  return { domains, scores };
}

function normalizeQuery(value: string): string {
  return value
    .normalize("NFKC")
    .replace(/[\u064B-\u065F\u0670\u06D6-\u06ED]/g, "")
    .replace(/[\u0623\u0625\u0622\u0671]/g, "\u0627")
    .replace(/\u0649/g, "\u064a")
    .replace(/\u0624/g, "\u0648")
    .replace(/\u0626/g, "\u064a")
    .replace(/\u0629/g, "\u0647")
    .replace(/\u0640/g, "")
    .replace(/[^\p{L}\p{N}\s]/gu, " ")
    .replace(/\s+/g, " ")
    .trim()
    .toLowerCase();
}
