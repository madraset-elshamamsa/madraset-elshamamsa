import { describe, expect, test } from "vitest";
import { normalizeArabicForSearch } from "../src/arabic";

describe("normalizeArabicForSearch", () => {
  test("normalizes Arabic query text without touching non-Arabic terms", () => {
    expect(normalizeArabicForSearch("إِزّاي أتعلم عن رؤيا الملاءة وⲠⲓⲛⲟⲩϯ?")).toBe(
      "ازاي اتعلم عن رويا الملاءه وⲠⲓⲛⲟⲩϯ",
    );
  });

  test("collapses whitespace and punctuation into searchable spacing", () => {
    expect(normalizeArabicForSearch("  آباؤنا...  في   السَّماء! ")).toBe(
      "اباونا في السماء",
    );
  });

  test("canonicalizes curated biblical name aliases", () => {
    const canonical = normalizeArabicForSearch("ملكي صادق");

    expect(normalizeArabicForSearch("ملشي صادق")).toBe(canonical);
    expect(normalizeArabicForSearch("ملشيصادق")).toBe(canonical);
    expect(normalizeArabicForSearch("ملكيصادق")).toBe(canonical);
  });

  test("canonicalizes the common shortened Omonogenis spelling", () => {
    expect(normalizeArabicForSearch("أومونوجينس")).toBe(
      normalizeArabicForSearch("أومونوجينيس"),
    );
  });
});
