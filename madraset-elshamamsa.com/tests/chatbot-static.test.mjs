import assert from "node:assert/strict";
import { existsSync, readFileSync } from "node:fs";
import test from "node:test";

const chatbotJs = readFileSync(new URL("../chatbot/chatbot.js", import.meta.url), "utf8");
const chatbotCss = readFileSync(new URL("../chatbot/chatbot.css", import.meta.url), "utf8");
const chatbotIntroUrl = new URL("../../cdn/content/chatbot/0.html", import.meta.url);
const chatbotIntro = existsSync(chatbotIntroUrl) ? readFileSync(chatbotIntroUrl, "utf8") : "";
const announcementPhp = readFileSync(new URL("../common/announcement.php", import.meta.url), "utf8");
const appCss = readFileSync(new URL("../frontend/styles/app.css", import.meta.url), "utf8");
const appJs = readFileSync(new URL("../frontend/app.js", import.meta.url), "utf8");
const postcssConfig = readFileSync(new URL("../postcss.config.js", import.meta.url), "utf8");

test("legacy chatbot offers Ask Zico without replacing the site guide", { skip: !chatbotIntro }, () => {
  const askZicoIndex = chatbotIntro.indexOf("ask-zico.php");
  const siteGuideIndex = chatbotIntro.indexOf('handleUserChoice(1');

  assert.ok(askZicoIndex >= 0, "expected Ask Zico action");
  assert.ok(siteGuideIndex >= 0, "expected existing site-guide option");
  assert.match(chatbotIntro, /href="https:\/\/madraset-elshamamsa\.com\/ask-zico\.php"/);
  assert.match(chatbotIntro, /class="chatbot-sparkle"/);
  assert.match(chatbotIntro, /class="chatbot-sparkle" aria-hidden="true">✨<\/span>/);
  assert.match(chatbotIntro, /aria-label="اسأل ذيكو، مساعد بالذكاء الاصطناعي"/);
  assert.doesNotMatch(chatbotIntro, />AI<\/span>/);
  assert.match(chatbotCss, /\.chatbox \.chatbot-sparkle/);
  assert.match(chatbotCss, /\.chatbox \.chatbot-ask-zico:hover \.chatbot-sparkle/);
  assert.match(chatbotCss, /@media \(prefers-reduced-motion: reduce\)/);
});

test("legacy chatbot uses the CDN Zico avatar for incoming messages", () => {
  assert.match(chatbotJs, /ZicoAvatarSmall\.png/);
  assert.match(chatbotJs, /class="chatbot-zico-avatar"/);
  assert.match(chatbotCss, /\.chatbox \.incoming \.chatbot-zico-avatar/);
  assert.match(chatbotCss, /width:\s*36px/);
  assert.match(chatbotCss, /height:\s*36px/);
});

test("legacy chatbot launcher uses Zico's avatar and keeps an accessible label", () => {
  assert.match(announcementPhp, /class="chatbot-toggler-avatar"/);
  assert.match(announcementPhp, /ZicoAvatarSmall\.png/);
  assert.match(announcementPhp, /aria-label="[^"]+"/);
  assert.match(chatbotCss, /\.chatbot-toggler-avatar/);
});

test("legacy chatbot CSS is present in the initial app bundle", () => {
  assert.match(appCss, /@import "\.\.\/\.\.\/chatbot\/chatbot\.css"/);
  assert.doesNotMatch(appCss, /chatbot\.css\?v=/);
  assert.doesNotMatch(chatbotJs, /import\s+["']\.\/chatbot\.css["']/);
  assert.match(appJs, /void import\('\.\.\/js\/onesignal\.js'\)/);
});

test("legacy chatbot toggle exposes its state and stays within the viewport", () => {
  assert.match(announcementPhp, /aria-expanded="false"/);
  assert.match(chatbotJs, /setAttribute\("aria-expanded"/);
  assert.match(chatbotCss, /width:\s*min\(420px, calc\(100vw - 40px\)\)/);
  assert.match(chatbotCss, /\.chatbot,\s*\.chatbot \*/);
});


test("legacy chatbot promotes its fixed UI outside page content", () => {
  assert.match(chatbotJs, /const chatbot = document\.querySelector\("\.chatbot"\)/);
  assert.match(chatbotJs, /document\.body\.append\(chatbotToggler, chatbot\)/);
});


test("production CSS preserves runtime chatbot and DataTables selectors", () => {
  assert.match(postcssConfig, /\.\/chatbot\/\*\*\/\*\.js/);
  assert.match(postcssConfig, /\.\.\/cdn\/content\/chatbot\/\*\*\/\*\.html/);
  assert.match(postcssConfig, /\/\^dataTable/);
  assert.match(postcssConfig, /'odd'/);
  assert.match(postcssConfig, /'even'/);
  assert.match(postcssConfig, /'sorting_1'/);
});
