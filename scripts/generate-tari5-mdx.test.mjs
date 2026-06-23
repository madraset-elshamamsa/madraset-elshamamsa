#!/usr/bin/env node

import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, "..");
const generatorPath = path.join(repoRoot, "scripts", "generate-tari5-mdx.mjs");

function sqlText(value) {
  if (value === null) return "NULL";
  return `'${String(value).replace(/\\/g, "\\\\").replace(/'/g, "\\'")}'`;
}

function mojibake(value) {
  return Buffer.from(value, "utf8").toString("latin1");
}

function tari5Insert(rows) {
  const columns = [
    "ID",
    "ArticleID",
    "Title",
    "Category",
    "categoryOrder",
    "URL",
    "ImageURL",
    "Tags",
    "Summary",
    "magma3Card",
    "ArticleOutline",
    "ArticleBody",
    "ArticleReferences",
    "TextPage",
    "Social",
    "Counters",
    "PublishDate",
    "PdfPath",
    "isRecommended",
    "ToPublish",
  ];
  const values = rows
    .map((row) => `(${columns.map((column) => row[column]).join(", ")})`)
    .join(",\n");
  return [
    "INSERT INTO `Tari5Kenisa` (`" + columns.join("`, `") + "`) VALUES",
    values + ";",
  ].join("\n");
}

test("generates durable Tari5 MDX with history and saints domains", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "tari5-mdx-"));
  const metadataPath = path.join(fixtureRoot, "tari5_records.json");
  const sqlPath = path.join(fixtureRoot, "dump.sql");
  const contentDir = path.join(fixtureRoot, "content", "Tari5Kenisa");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(path.join(contentDir, "Magma3Niqia"), { recursive: true });
  fs.mkdirSync(path.join(contentDir, "SaintJoseph"), { recursive: true });

  fs.writeFileSync(
    path.join(contentDir, "Magma3Niqia", "All.txt"),
    "<p>نص تاريخي عن مجمع نيقية وقانون الإيمان.</p>",
    "utf8",
  );
  fs.writeFileSync(
    path.join(contentDir, "SaintJoseph", "All.html"),
    "<h3>خدمة صامتة</h3><ul><li>رعى العذراء والطفل يسوع</li></ul>",
    "utf8",
  );

  const metadata = [
    {
      URL: "https://madraset-elshamamsa.com/articles/Tari5Kenisa/Magma3Niqia.php",
      Title: "مجمع نيقية",
      Library: "تاريخ كنيسة",
      Category: ["المجامع"],
      ImageURL: "https://example.com/niqia.jpg",
      Summary: "ملخص عن المجمع",
      Keywords: ["مجمع نيقية، قانون الإيمان"],
      Authors: [],
      Details: [],
    },
    {
      URL: "https://madraset-elshamamsa.com/articles/Tari5Kenisa/SaintJoseph.php",
      Title: "القديس يوسف النجار",
      Library: "تاريخ كنيسة",
      Category: ["قديسين"],
      ImageURL: "https://example.com/joseph.jpg",
      Summary: "قديس عظيم في الخفاء",
      Keywords: ["يوسف النجار"],
      Authors: [],
      Details: [],
    },
  ];
  fs.writeFileSync(metadataPath, JSON.stringify(metadata, null, 2), "utf8");

  fs.writeFileSync(
    sqlPath,
    tari5Insert([
      {
        ID: "1",
        ArticleID: "10",
        Title: sqlText(mojibake("مجمع نيقية")),
        Category: sqlText(mojibake("المجامع")),
        categoryOrder: "20",
        URL: sqlText("https://madraset-elshamamsa.com/articles/Tari5Kenisa/Magma3Niqia.php"),
        ImageURL: sqlText("https://example.com/niqia.jpg"),
        Tags: sqlText(mojibake("مجمع نيقية، قانون الإيمان")),
        Summary: sqlText(mojibake("ملخص عن المجمع")),
        magma3Card: sqlText(JSON.stringify({ Time: mojibake("325م"), Place: mojibake("نيقية") })),
        ArticleOutline: sqlText(
          JSON.stringify({
            Intro: mojibake("<p>مقدمة عن الهرطقة الأريوسية</p>"),
            Outline: [{ Title: mojibake("المجمع"), Description: mojibake("دفاع عن الإيمان") }],
          }),
        ),
        ArticleBody: sqlText(
          JSON.stringify({ PicturesData: [{ Picture: "", Description: "Magma3Niqia/All.txt" }] }),
        ),
        ArticleReferences: sqlText(
          JSON.stringify({ References: [{ URL: "https://example.com/ref", Title: mojibake("مرجع المجمع") }] }),
        ),
        TextPage: sqlText(""),
        Social: sqlText("{}"),
        Counters: sqlText("{}"),
        PublishDate: sqlText("2024-01-01"),
        PdfPath: sqlText("https://example.com/niqia.pdf"),
        isRecommended: "1",
        ToPublish: "1",
      },
      {
        ID: "2",
        ArticleID: "11",
        Title: sqlText(mojibake("القديس يوسف النجار")),
        Category: sqlText(mojibake("قديسين")),
        categoryOrder: "1",
        URL: sqlText("https://madraset-elshamamsa.com/articles/Tari5Kenisa/SaintJoseph.php"),
        ImageURL: sqlText("https://example.com/joseph.jpg"),
        Tags: sqlText(mojibake("يوسف النجار")),
        Summary: sqlText(mojibake("قديس عظيم في الخفاء")),
        magma3Card: sqlText(
          JSON.stringify({
            Time: mojibake("القرن الأول"),
            Tags: mojibake("المعترف، مصباح الأرثوذكسية، حامي الإيمان"),
            A3iad: [mojibake("<a href='https://example.com/seneksar'>26 أبيب</a>")],
            Achievements: [mojibake("خدمة سر التجسد")],
          }),
        ),
        ArticleOutline: sqlText(
          JSON.stringify({ Outline: [{ Title: mojibake("عن القديس"), Description: "" }] }),
        ),
        ArticleBody: sqlText(
          JSON.stringify({ PicturesData: [{ Picture: "", Description: "SaintJoseph/All.html" }] }),
        ),
        ArticleReferences: "NULL",
        TextPage: sqlText(""),
        Social: sqlText("{}"),
        Counters: sqlText("{}"),
        PublishDate: sqlText("2024-02-01"),
        PdfPath: sqlText(""),
        isRecommended: "0",
        ToPublish: "1",
      },
    ]),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [
      generatorPath,
      "--metadata",
      metadataPath,
      "--sql",
      sqlPath,
      "--contentDir",
      contentDir,
      "--outDir",
      outDir,
    ],
    { cwd: repoRoot, stdio: "pipe" },
  );

  const historyMdx = fs.readFileSync(path.join(outDir, "Magma3Niqia.mdx"), "utf8");
  const saintMdx = fs.readFileSync(path.join(outDir, "SaintJoseph.mdx"), "utf8");

  assert.match(historyMdx, /semanticDomain: "tari5"/);
  assert.match(historyMdx, /facets:\n  - "history"/);
  assert.match(historyMdx, /categoryOrder: 20/);
  assert.match(historyMdx, /isRecommended: true/);
  assert.match(historyMdx, /pdfPath: "https:\/\/example\.com\/niqia\.pdf"/);
  assert.match(historyMdx, /## المجمع/);
  assert.match(historyMdx, /نص تاريخي عن مجمع نيقية/);
  assert.match(historyMdx, /## مراجع/);
  assert.doesNotMatch(historyMdx, /[\xC3\xC2\xD8\xD9]/u);

  assert.match(saintMdx, /semanticDomain: "saints"/);
  assert.match(saintMdx, /facets:\n  - "saints"\n  - "history"/);
  assert.match(saintMdx, /## بيانات تاريخية/);
  assert.match(saintMdx, /القرن الأول/);
  assert.match(saintMdx, /- رعى العذراء والطفل يسوع/);
  assert.match(saintMdx, /- "مصباح الأرثوذكسية"/);
});


test("renders legacy Mola5asElMagame3 summary PHP from magma3Card characters", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "tari5-mdx-mola5as-"));
  const metadataPath = path.join(fixtureRoot, "tari5_records.json");
  const sqlPath = path.join(fixtureRoot, "dump.sql");
  const contentDir = path.join(fixtureRoot, "content", "Tari5Kenisa");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(contentDir, { recursive: true });
  fs.writeFileSync(
    metadataPath,
    JSON.stringify([
      {
        URL: "https://madraset-elshamamsa.com/articles/Tari5Kenisa/Mola5asElMagame3.php",
        Title: "ملخص المجامع و أبطال الإيمان",
        Library: "تاريخ كنيسة",
        Category: ["المجامع"],
        Summary: "شخصيات ارتبطت بالمجامع",
        Keywords: ["أبطال الإيمان"],
      },
    ]),
    "utf8",
  );

  fs.writeFileSync(
    sqlPath,
    tari5Insert([
      {
        ID: "3",
        ArticleID: "12",
        Title: sqlText(mojibake("ملخص المجامع و أبطال الإيمان")),
        Category: sqlText(mojibake("المجامع")),
        categoryOrder: "2",
        URL: sqlText("https://madraset-elshamamsa.com/articles/Tari5Kenisa/Mola5asElMagame3.php"),
        ImageURL: sqlText(""),
        Tags: sqlText(mojibake("أبطال الإيمان")),
        Summary: sqlText(mojibake("شخصيات ارتبطت بالمجامع")),
        magma3Card: sqlText(
          JSON.stringify({
            Characters: [
              {
                Category: "Good",
                Name: mojibake("القديس أثناسيوس"),
                Time: mojibake("القرن الرابع"),
                Place: mojibake("الإسكندرية"),
                Title: mojibake("بطل الإيمان"),
                Description: [mojibake("دافع عن الإيمان ضد الأريوسية")],
                Details: [{ Link: "https://example.com/athanasius", Text: mojibake("تفاصيل أثناسيوس") }],
              },
            ],
          }),
        ),
        ArticleOutline: sqlText(JSON.stringify({ Outline: [{ Title: mojibake("أبطال الإيمان"), Description: "" }] })),
        ArticleBody: sqlText(JSON.stringify({ PicturesData: [{ Picture: "", Description: "articles/Mola5asElMagame3/ملخص.php" }] })),
        ArticleReferences: "NULL",
        TextPage: sqlText(""),
        Social: sqlText("{}"),
        Counters: sqlText("{}"),
        PublishDate: sqlText("2024-03-01"),
        PdfPath: sqlText(""),
        isRecommended: "0",
        ToPublish: "1",
      },
    ]),
    "utf8",
  );

  execFileSync(
    process.execPath,
    [generatorPath, "--metadata", metadataPath, "--sql", sqlPath, "--contentDir", contentDir, "--outDir", outDir],
    { cwd: repoRoot, stdio: "pipe" },
  );

  const mdx = fs.readFileSync(path.join(outDir, "Mola5asElMagame3.mdx"), "utf8");
  assert.ok(mdx.includes("articles/Mola5asElMagame3/ملخص.php"));
  assert.ok(mdx.includes("## ملخص الشخصيات"));
  assert.ok(mdx.includes("### القديس أثناسيوس"));
  assert.ok(mdx.includes("- التصنيف: Good"));
  assert.ok(mdx.includes("- الزمن: القرن الرابع"));
  assert.ok(mdx.includes("- المكان: الإسكندرية"));
  assert.ok(mdx.includes("- اللقب: بطل الإيمان"));
  assert.ok(mdx.includes("- دافع عن الإيمان ضد الأريوسية"));
  assert.ok(mdx.includes("- [تفاصيل أثناسيوس](https://example.com/athanasius)"));
});
