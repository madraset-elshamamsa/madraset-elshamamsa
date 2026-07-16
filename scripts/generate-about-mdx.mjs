#!/usr/bin/env node

import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
const DEFAULT_PAGES = [
  { slug: "index", title: "مدرسة الشمامسة", source: path.join(repoRoot, "madraset-elshamamsa.com", "index.php"), sourceUrl: "https://madraset-elshamamsa.com/index.php" },
  { slug: "Aboutus", title: "عن المدرسة", source: path.join(repoRoot, "madraset-elshamamsa.com", "Aboutus.php"), sourceUrl: "https://madraset-elshamamsa.com/Aboutus.php" },
  { slug: "my-notifications", title: "الإشعارات واختصار الموقع", source: path.join(repoRoot, "madraset-elshamamsa.com", "my-notifications.php"), sourceUrl: "https://madraset-elshamamsa.com/my-notifications.php" },
  { slug: "contactus", title: "كلمنا", source: path.join(repoRoot, "madraset-elshamamsa.com", "contactus.php"), sourceUrl: "https://madraset-elshamamsa.com/contactus.php" },
  { slug: "books", title: "الكتب والمناهج", source: path.join(repoRoot, "madraset-elshamamsa.com", "manhag", "Books.php"), sourceUrl: "https://madraset-elshamamsa.com/manhag/Books.php" },
];
const DEFAULTS = {
  outDir: "C:/Users/Yoga/OneDrive/Desktop/madraset-elshamamsa-content/content/blog/about",
  metadataOut: path.join(repoRoot, "scripts", "rag", "about-records.json"),
};

function parseArgs(argv) {
  const args = { ...DEFAULTS };
  for (let index = 0; index < argv.length; index += 1) {
    const key = argv[index].replace(/^--/, "");
    const value = argv[index + 1];
    if (!(key in args) || !value) throw new Error(`Invalid option: ${argv[index]}`);
    args[key] = value;
    index += 1;
  }
  return args;
}

function phpVariable(source, name) {
  const expression = new RegExp(`\\$${name}\\s*=\\s*(["'])([\\s\\S]*?)\\1\\s*;`, "i");
  return source.match(expression)?.[2]?.replace(/<br\s*\/?>/gi, " ").trim() ?? "";
}

function decodeEntities(value) {
  const named = { amp: "&", apos: "'", gt: ">", lt: "<", nbsp: " ", quot: '"' };
  return value.replace(/&([A-Za-z]+|#[0-9]+|#x[0-9A-Fa-f]+);/g, (_, entity) => {
    if (entity.startsWith("#x")) return String.fromCodePoint(Number.parseInt(entity.slice(2), 16));
    if (entity.startsWith("#")) return String.fromCodePoint(Number.parseInt(entity.slice(1), 10));
    return named[entity] ?? `&${entity};`;
  });
}

function pageMarkdown(source) {
  const descriptions = ["pageDescription", "stringForContactUs"]
    .map((name) => phpVariable(source, name))
    .filter(Boolean);
  let value = source
    .replace(/<!--([\s\S]*?)-->/g, " ")
    .replace(/<style[\s\S]*?<\/style>/gi, " ")
    .replace(/<script[\s\S]*?<\/script>/gi, " ")
    .replace(/<\?php[\s\S]*?\?>/g, " ");
  value = value.replace(/<a\s+[^>]*href=["']([^"']+)["'][^>]*>([\s\S]*?)<\/a>/gi, (_, href, label) =>
    `[${label.replace(/<[^>]+>/g, " ").replace(/\s+/g, " ").trim()}](${href})`);
  for (let level = 6; level >= 1; level -= 1) {
    value = value.replace(new RegExp(`<h${level}[^>]*>([\\s\\S]*?)<\\/h${level}>`, "gi"), (_, text) =>
      `\n${"#".repeat(Math.min(level + 1, 6))} ${text.replace(/<[^>]+>/g, " ")}\n`);
  }
  value = value
    .replace(/<li[^>]*>/gi, "\n- ")
    .replace(/<br\s*\/?>/gi, "\n")
    .replace(/<\/(p|div|li|ul|ol|section|article|nav)>/gi, "\n")
    .replace(/<[^>]+>/g, " ");
  const body = decodeEntities(value)
    .split(/\r?\n/)
    .map((line) => line.replace(/[ \t]+/g, " ").trim())
    .filter((line) => line && !/^Loading\.\.\.$/i.test(line))
    .join("\n\n");
  return [...descriptions, body].filter(Boolean).join("\n\n");
}

export function generateAboutMdx(options = {}) {
  const args = { ...DEFAULTS, pages: DEFAULT_PAGES, ...options };
  fs.mkdirSync(args.outDir, { recursive: true });
  fs.mkdirSync(path.dirname(args.metadataOut), { recursive: true });
  const records = [];

  for (const page of args.pages) {
    const source = fs.readFileSync(page.source, "utf8");
    const markdown = pageMarkdown(source);
    if (!markdown) throw new Error(`About page ${page.slug} produced an empty document`);
    const summary = markdown.replace(/[#*\[\]()]/g, " ").replace(/\s+/g, " ").slice(0, 300).trim();
    const lines = [
      "---",
      `title: ${JSON.stringify(page.title)}`,
      `slug: ${JSON.stringify(page.slug)}`,
      `library: ${JSON.stringify("عن المدرسة")}`,
      "source_library: about",
      "semanticDomain: school",
      "contentType: page",
      `sourceUrl: ${JSON.stringify(page.sourceUrl)}`,
      `summary: ${JSON.stringify(summary)}`,
      `keywords: ${JSON.stringify([page.title, "مدرسة الشمامسة"])}`,
      "facets: [school]",
      "---",
      "",
      `# ${page.title}`,
      "",
      markdown,
      "",
    ];
    fs.writeFileSync(path.join(args.outDir, `${page.slug}.mdx`), lines.join("\n"), "utf8");
    records.push({
      objectID: page.sourceUrl,
      Library: "عن المدرسة",
      Title: page.title,
      Category: ["مدرسة الشمامسة"],
      URL: page.sourceUrl,
      ImageURL: "",
      Summary: summary,
      Keywords: [page.title, "مدرسة الشمامسة"],
      Authors: [],
      Details: [],
    });
  }
  fs.writeFileSync(args.metadataOut, JSON.stringify(records, null, 2) + "\n", "utf8");
  return { count: records.length, outDir: args.outDir, metadataOut: args.metadataOut };
}

function main() {
  const result = generateAboutMdx(parseArgs(process.argv.slice(2)));
  console.log(`Generated ${result.count} About MDX files in ${result.outDir}`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  try {
    main();
  } catch (error) {
    console.error(error instanceof Error ? error.message : String(error));
    process.exitCode = 1;
  }
}