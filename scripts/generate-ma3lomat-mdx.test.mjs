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
const generatorPath = path.join(repoRoot, "scripts", "generate-ma3lomat-mdx.mjs");

function sqlText(value) {
  if (value === null) return "NULL";
  return `'${String(value).replace(/\\/g, "\\\\").replace(/'/g, "\\'")}'`;
}

function mojibake(value) {
  return Buffer.from(value, "utf8").toString("latin1");
}

function ma3lomatInsert(rows) {
  const columns = [
    "Ma3lomaID",
    "ArticleID",
    "Ma3lomaTitle",
    "Category",
    "Ma3lomaAuthor",
    "URL",
    "Tags",
    "Summary",
    "imageURL",
    "ArticleOutline",
    "ArticleBody",
    "ArticleReferences",
    "text",
    "ma3lomaSocial",
    "ma3lomaCounters",
    "publishDate",
    "pdfPath",
    "isRecommended",
    "toPublish",
    "readingTime",
  ];
  const values = rows
    .map((row) => `(${columns.map((column) => row[column]).join(", ")})`)
    .join(",\n");
  return [
    "INSERT INTO `Ma3lomat3amma` (`" + columns.join("`, `") + "`) VALUES",
    values + ";",
  ].join("\n");
}

test("generates durable Ma3lomat MDX with category-driven domains and facets", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "ma3lomat-mdx-"));
  const metadataPath = path.join(fixtureRoot, "ma3lomat_records.json");
  const sqlPath = path.join(fixtureRoot, "dump.sql");
  const contentDir = path.join(fixtureRoot, "content", "Ma3lomat");
  const outDir = path.join(fixtureRoot, "out");

  fs.mkdirSync(path.join(contentDir, "BibleThing"), { recursive: true });
  fs.mkdirSync(path.join(contentDir, "HistoryThing"), { recursive: true });
  fs.mkdirSync(path.join(contentDir, "ChurchThing"), { recursive: true });

  fs.writeFileSync(
    path.join(contentDir, "BibleThing", "All.txt"),
    "<p>نص كتابي عن الجبال في الكتاب المقدس.</p>",
    "utf8",
  );
  fs.writeFileSync(
    path.join(contentDir, "HistoryThing", "All.txt"),
    "<p>نص تاريخي عن رمز السمكة.</p>",
    "utf8",
  );
  fs.writeFileSync(
    path.join(contentDir, "ChurchThing", "Part.txt"),
    "<ul><li>لقب كنسي مهم</li></ul>",
    "utf8",
  );

  const metadata = [
    {
      URL: "https://madraset-elshamamsa.com/articles/Ma3lomat/BibleThing.php",
      Title: "معلومة كتابية",
      Library: "معلومات عامة",
      Category: ["معلومة كتابية"],
      ImageURL: "https://example.com/bible.jpg",
      Summary: "ملخص كتابي",
      Keywords: ["جبال، كتاب"],
      Authors: [],
    },
    {
      URL: "https://madraset-elshamamsa.com/articles/Ma3lomat/HistoryThing.php",
      Title: "معلومة تاريخية",
      Library: "معلومات عامة",
      Category: ["معلومة تاريخية"],
      ImageURL: "https://example.com/history.jpg",
      Summary: "ملخص تاريخي",
      Keywords: ["تاريخ"],
      Authors: [],
    },
    {
      URL: "https://madraset-elshamamsa.com/articles/Ma3lomat/ChurchThing.php",
      Title: "معلومة كنسية",
      Library: "معلومات عامة",
      Category: ["معلومة كنسية"],
      ImageURL: "https://example.com/church.jpg",
      Summary: "ملخص كنسي",
      Keywords: ["كنيسة"],
      Authors: [],
    },
  ];
  fs.writeFileSync(metadataPath, JSON.stringify(metadata, null, 2), "utf8");

  fs.writeFileSync(
    sqlPath,
    ma3lomatInsert([
      {
        Ma3lomaID: "1",
        ArticleID: "10",
        Ma3lomaTitle: sqlText(mojibake("معلومة كتابية")),
        Category: sqlText(mojibake("معلومة كتابية")),
        Ma3lomaAuthor: sqlText(JSON.stringify({ author: [mojibake("خدام المدرسة")] })),
        URL: sqlText("https://madraset-elshamamsa.com/articles/Ma3lomat/BibleThing.php"),
        Tags: sqlText(mojibake("جبال، كتاب")),
        Summary: sqlText(mojibake("ملخص كتابي")),
        imageURL: sqlText("https://example.com/bible.jpg"),
        ArticleOutline: sqlText(
          JSON.stringify({
            Intro: mojibake("<p>مقدمة كتابية</p>"),
            Outline: [{ Title: mojibake("القسم الأول"), Description: mojibake("وصف") }],
          }),
        ),
        ArticleBody: sqlText(
          JSON.stringify({ PicturesData: [{ Picture: "", Description: "BibleThing/All.txt" }] }),
        ),
        ArticleReferences: sqlText(
          JSON.stringify({ References: [{ URL: "https://example.com/ref", Title: mojibake("مرجع") }] }),
        ),
        text: sqlText("BibleThing.html"),
        ma3lomaSocial: sqlText("{}"),
        ma3lomaCounters: sqlText("{}"),
        publishDate: sqlText("2024-01-01"),
        pdfPath: sqlText("https://example.com/bible.pdf"),
        isRecommended: "1",
        toPublish: "1",
        readingTime: "7",
      },
      {
        Ma3lomaID: "2",
        ArticleID: "11",
        Ma3lomaTitle: sqlText(mojibake("معلومة تاريخية")),
        Category: sqlText(mojibake("معلومة تاريخية")),
        Ma3lomaAuthor: sqlText("{}"),
        URL: sqlText("https://madraset-elshamamsa.com/articles/Ma3lomat/HistoryThing.php"),
        Tags: sqlText(mojibake("تاريخ")),
        Summary: sqlText(mojibake("ملخص تاريخي")),
        imageURL: sqlText("https://example.com/history.jpg"),
        ArticleOutline: "NULL",
        ArticleBody: sqlText(
          JSON.stringify({ PicturesData: [{ Picture: "", Description: "HistoryThing/All.txt" }] }),
        ),
        ArticleReferences: "NULL",
        text: sqlText("HistoryThing.html"),
        ma3lomaSocial: sqlText("{}"),
        ma3lomaCounters: sqlText("{}"),
        publishDate: sqlText("2024-01-02"),
        pdfPath: sqlText(""),
        isRecommended: "0",
        toPublish: "1",
        readingTime: "5",
      },
      {
        Ma3lomaID: "3",
        ArticleID: "12",
        Ma3lomaTitle: sqlText(mojibake("معلومة كنسية")),
        Category: sqlText(mojibake("معلومة كنسية")),
        Ma3lomaAuthor: sqlText("{}"),
        URL: sqlText("https://madraset-elshamamsa.com/articles/Ma3lomat/ChurchThing.php"),
        Tags: sqlText(mojibake("كنيسة")),
        Summary: sqlText(mojibake("ملخص كنسي")),
        imageURL: sqlText("https://example.com/church.jpg"),
        ArticleOutline: sqlText(
          JSON.stringify({
            Outline: [{ Title: mojibake("ألقاب"), Description: mojibake("أسماء") }],
          }),
        ),
        ArticleBody: sqlText(
          JSON.stringify({ PicturesData: [{ Picture: "", Description: "ChurchThing/Part.txt" }] }),
        ),
        ArticleReferences: "NULL",
        text: sqlText("ChurchThing.html"),
        ma3lomaSocial: sqlText("{}"),
        ma3lomaCounters: sqlText("{}"),
        publishDate: sqlText("2024-01-03"),
        pdfPath: sqlText(""),
        isRecommended: "0",
        toPublish: "1",
        readingTime: "5",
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

  const bibleMdx = fs.readFileSync(path.join(outDir, "BibleThing.mdx"), "utf8");
  const historyMdx = fs.readFileSync(path.join(outDir, "HistoryThing.mdx"), "utf8");
  const churchMdx = fs.readFileSync(path.join(outDir, "ChurchThing.mdx"), "utf8");

  assert.match(bibleMdx, /semanticDomain: "bible"/);
  assert.match(bibleMdx, /- "ma3lomat"/);
  assert.match(bibleMdx, /- "bible"/);
  assert.match(bibleMdx, /## القسم الأول/);
  assert.match(bibleMdx, /نص كتابي عن الجبال في الكتاب المقدس/);
  assert.doesNotMatch(bibleMdx, /[ØÙ]/);

  assert.match(historyMdx, /semanticDomain: "tari5"/);
  assert.match(historyMdx, /- "ma3lomat"/);
  assert.match(historyMdx, /- "history"/);
  assert.match(historyMdx, /نص تاريخي عن رمز السمكة/);

  assert.match(churchMdx, /semanticDomain: "ta3lim"/);
  assert.match(churchMdx, /- "ma3lomat"/);
  assert.match(churchMdx, /- "church"/);
  assert.match(churchMdx, /## ألقاب/);
  assert.match(churchMdx, /- لقب كنسي مهم/);
});

test("extracts dynamic Ma3lomat content and preserves table semantics", () => {
  const fixtureRoot = fs.mkdtempSync(path.join(os.tmpdir(), "ma3lomat-mdx-special-"));
  const metadataPath = path.join(fixtureRoot, "ma3lomat_records.json");
  const sqlPath = path.join(fixtureRoot, "dump.sql");
  const contentDir = path.join(fixtureRoot, "content", "Ma3lomat");
  const outDir = path.join(fixtureRoot, "out");

  for (const slug of ["AdraInBible", "ApostlesPreach", "ElSomFelKetab", "BoulesSummary"]) {
    fs.mkdirSync(path.join(contentDir, slug), { recursive: true });
  }

  fs.writeFileSync(
    path.join(contentDir, "AdraInBible", "All.html"),
    `
      <script>
        let categories = ["العهد القديم"];
        let summary = [
          {
            categoryIndex: 0,
            entries: [
              {
                adraTitle: "حواء الجديدة",
                biblePassages: [{ Text: "نسل المرأة يسحق رأس الحية", Shahed: "تكوين 3 : 15" }],
                adraExplanation: ["العدرا هي حواء الجديدة"],
                al7an: [{ title: "ثيؤطوكية الاثنين", url: "" }],
              },
            ],
          },
        ];
      </script>
      <p>بركة شفاعة أمنا العدرا تكون معانا</p>
    `,
    "utf8",
  );

  fs.writeFileSync(
    path.join(contentDir, "ApostlesPreach", "All.html"),
    `
      <p>12 رسول و 70 تلميذ كرزوا بالملكوت.</p>
      <script>
        let keraza = [
          {
            countryName: "فلسطين",
            apostles: [
              {
                name: "القديس يعقوب الكبير",
                reference: "سنكسار 17 برموده",
                link: "https://example.com/james",
                comment: "أول شهيد من الرسل",
              },
            ],
          },
        ];
      </script>
      <table><thead><tr><th>البلد</th><th>الرسل</th></tr></thead><tbody id="tableSummary"></tbody></table>
    `,
    "utf8",
  );

  fs.writeFileSync(
    path.join(contentDir, "ElSomFelKetab", "All.html"),
    `
      <div class="elsm-timeline">
        <div class="elsm-era elsm-era-1">
          <div class="elsm-era-header">1️⃣ الآباء الأوائل</div>
          <div class="elsm-entry type-danger" data-type="danger">
            <div class="elsm-entry-header">
              <span class="elsm-name">آدم</span><span class="elsm-ref">تكوين 2 : 16 و 17</span><i class="elsm-chevron">▾</i>
            </div>
            <div class="elsm-entry-body">
              <div class="elsm-entry-content">وصية الصوم هي أول وصية في الكتاب المقدس</div>
            </div>
          </div>
        </div>
      </div>
      <!-- /.elsm-timeline -->
    `,
    "utf8",
  );

  fs.writeFileSync(
    path.join(contentDir, "BoulesSummary", "All.html"),
    `
      <table>
        <thead><tr><td>المرحلة</td><td>الزمن</td><td>الرسالة</td><td>الموضوع</td></tr></thead>
        <tbody>
          <tr>
            <td rowspan="2"><a href="https://example.com/re7la2">الرحلة التبشيرية التانية</a><br>أعمال الرسل 15 ل 18</td>
            <td rowspan="2">50 ل 53م</td>
            <td><a href="https://example.com/1thess">تسالونيكي الأولى</a></td>
            <td>المجيء الثاني و تحمل الاضطهاد</td>
          </tr>
          <tr>
            <td>تسالونيكي التانية</td>
            <td>المجيء الثاني ليس معناه الكسل في الحياة</td>
          </tr>
        </tbody>
      </table>
    `,
    "utf8",
  );

  const records = ["AdraInBible", "ApostlesPreach", "ElSomFelKetab", "BoulesSummary"].map((slug) => ({
    URL: `https://madraset-elshamamsa.com/articles/Ma3lomat/${slug}.php`,
    Title: slug,
    Library: "معلومات عامة",
    Category: ["معلومة كتابية"],
    ImageURL: "",
    Summary: `ملخص ${slug}`,
    Keywords: [],
    Authors: [],
  }));
  fs.writeFileSync(metadataPath, JSON.stringify(records, null, 2), "utf8");

  const sqlRows = records.map((record, index) => ({
    Ma3lomaID: String(index + 1),
    ArticleID: String(index + 10),
    Ma3lomaTitle: sqlText(mojibake(record.Title)),
    Category: sqlText(mojibake("معلومة كتابية")),
    Ma3lomaAuthor: sqlText("{}"),
    URL: sqlText(record.URL),
    Tags: sqlText(""),
    Summary: sqlText(mojibake(record.Summary)),
    imageURL: sqlText(""),
    ArticleOutline: sqlText(
      JSON.stringify({ Outline: [{ Title: mojibake(record.Title), Description: mojibake(record.Title) }] }),
    ),
    ArticleBody: sqlText(
      JSON.stringify({ PicturesData: [{ Picture: "", Description: `${record.Title}/All.html` }] }),
    ),
    ArticleReferences: "NULL",
    text: sqlText(""),
    ma3lomaSocial: sqlText("{}"),
    ma3lomaCounters: sqlText("{}"),
    publishDate: sqlText("2024-01-01"),
    pdfPath: sqlText(""),
    isRecommended: "0",
    toPublish: "1",
    readingTime: "5",
  }));
  fs.writeFileSync(sqlPath, ma3lomatInsert(sqlRows), "utf8");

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

  const adraMdx = fs.readFileSync(path.join(outDir, "AdraInBible.mdx"), "utf8");
  assert.match(adraMdx, /### العهد القديم/);
  assert.match(adraMdx, /#### حواء الجديدة/);
  assert.match(adraMdx, /نسل المرأة يسحق رأس الحية/);
  assert.match(adraMdx, /ثيؤطوكية الاثنين/);

  const apostlesMdx = fs.readFileSync(path.join(outDir, "ApostlesPreach.mdx"), "utf8");
  assert.match(apostlesMdx, /\| البلد \| الرسل \|/);
  assert.match(apostlesMdx, /\| فلسطين \| \[القديس يعقوب الكبير\]\(https:\/\/example\.com\/james\) \(سنكسار 17 برموده\): أول شهيد من الرسل \|/);

  const somMdx = fs.readFileSync(path.join(outDir, "ElSomFelKetab.mdx"), "utf8");
  assert.match(somMdx, /### 1️⃣ الآباء الأوائل/);
  assert.match(somMdx, /- آدم — تكوين 2 : 16 و 17: وصية الصوم هي أول وصية/);
  assert.doesNotMatch(somMdx, /آدمتكوين/);

  const boulesMdx = fs.readFileSync(path.join(outDir, "BoulesSummary.mdx"), "utf8");
  assert.match(boulesMdx, /\| المرحلة \| الزمن \| الرسالة \| الموضوع \|/);
  assert.match(boulesMdx, /\| --- \| --- \| --- \| --- \|/);
  assert.match(boulesMdx, /\| \[الرحلة التبشيرية التانية\]\(https:\/\/example\.com\/re7la2\)<br>أعمال الرسل 15 ل 18 \| 50 ل 53م \| \[تسالونيكي الأولى\]\(https:\/\/example\.com\/1thess\) \| المجيء الثاني و تحمل الاضطهاد \|/);
  assert.match(boulesMdx, /\| \[الرحلة التبشيرية التانية\]\(https:\/\/example\.com\/re7la2\)<br>أعمال الرسل 15 ل 18 \| 50 ل 53م \| تسالونيكي التانية \| المجيء الثاني ليس معناه الكسل في الحياة \|/);
});
