#!/usr/bin/env node

import assert from "node:assert/strict";
import test from "node:test";

import {
  annotationFromGeneratedChunks,
  buildOpenRouterChatBody,
  mergeGeneratedAnnotation,
  parseModelAnnotationResponse,
} from "./generate-rag-annotations-llm.mjs";

const knownChunkIds = ["bible-summary:Kings-2:0", "bible-summary:Kings-2:2"];

test("parses strict typed name-focused annotation JSON from an LLM response", () => {
  const parsed = parseModelAnnotationResponse(
    JSON.stringify({
      chunks: [
        {
          chunk_id: "bible-summary:Kings-2:2",
          entities: ["نابوت اليزرعيلي"],
          places: ["حقل نابوت اليزرعيلي"],
          aliases: ["نابوت"],
          evidence: {
            "نابوت اليزرعيلي": "في حقل نابوت اليزرعيلي",
          },
        },
      ],
    }),
    { knownChunkIds },
  );

  assert.deepEqual(parsed.chunks["2"].entities, ["نابوت اليزرعيلي"]);
  assert.deepEqual(parsed.chunks["2"].places, ["حقل نابوت اليزرعيلي"]);
  assert.deepEqual(parsed.chunks["2"].aliases, ["نابوت"]);
  assert.equal("events" in parsed.chunks["2"], false);
  assert.deepEqual(parsed.report.rejected, []);
});

test("rejects prose-wrapped, invalid, unknown-field, oversized, and unknown-chunk outputs", () => {
  assert.throws(
    () => parseModelAnnotationResponse("Here is JSON: {\"chunks\":[]}", { knownChunkIds }),
    /strict JSON object/,
  );
  assert.throws(
    () => parseModelAnnotationResponse("{bad json}", { knownChunkIds }),
    /Invalid JSON/,
  );
  assert.throws(
    () =>
      parseModelAnnotationResponse(
        JSON.stringify({ chunks: [{ chunk_id: "bible-summary:Kings-2:2", topics: ["نابوت"] }] }),
        { knownChunkIds },
      ),
    /Unknown annotation field: topics/,
  );
  assert.throws(
    () =>
      parseModelAnnotationResponse(
        JSON.stringify({
          chunks: [
            {
              chunk_id: "bible-summary:Kings-2:2",
              entities: Array.from({ length: 25 }, (_, index) => `اسم ${index}`),
            },
          ],
        }),
        { knownChunkIds },
      ),
    /too many values/,
  );
  assert.throws(
    () =>
      parseModelAnnotationResponse(
        JSON.stringify({ chunks: [{ chunk_id: "bible-summary:Kings-2:99", entities: ["نابوت"] }] }),
        { knownChunkIds },
      ),
    /Unknown chunk_id/,
  );
});

test("keeps final annotation compact and omits report-only evidence", () => {
  const generated = parseModelAnnotationResponse(
    JSON.stringify({
      chunks: [
        {
          chunk_id: "bible-summary:Kings-2:2",
          entities: ["نابوت اليزرعيلي"],
          evidence: { "نابوت اليزرعيلي": "حقل نابوت اليزرعيلي" },
        },
      ],
    }),
    { knownChunkIds },
  );
  const annotation = annotationFromGeneratedChunks({
    slug: "Kings-2",
    title: "ملوك الثاني",
    parsed: generated,
  });

  assert.equal(annotation._reviewStatus, "candidate");
  assert.deepEqual(Object.keys(annotation.chunks), ["2"]);
  assert.equal("evidence" in annotation.chunks["2"], false);
  assert.equal("report" in annotation, false);
});

test("apply merge preserves reviewed annotations unless force is enabled", () => {
  const existing = {
    _schema: "rag-annotations-v1",
    _library: "bible-summary",
    _slug: "Kings-2",
    _title: "ملوك الثاني",
    _reviewStatus: "reviewed",
    sections: {},
    chunks: {
      "2": { entities: ["نابوت اليزرعيلي"], aliases: ["نابوت"] },
    },
  };
  const generated = {
    _schema: "rag-annotations-v1",
    _library: "bible-summary",
    _slug: "Kings-2",
    _title: "ملوك الثاني",
    _reviewStatus: "candidate",
    sections: {},
    chunks: {
      "2": { entities: ["آخاب"], aliases: ["اخاب"] },
    },
  };

  const preserved = mergeGeneratedAnnotation(existing, generated, { force: false });
  assert.equal(preserved.applied, false);
  assert.deepEqual(preserved.annotation.chunks["2"].entities, ["نابوت اليزرعيلي"]);

  const forced = mergeGeneratedAnnotation(existing, generated, { force: true });
  assert.equal(forced.applied, true);
  assert.deepEqual(forced.annotation.chunks["2"].entities, ["آخاب"]);
});

test("OpenRouter request asks for strict JSON object output and name-focused extraction", () => {
  const body = buildOpenRouterChatBody({
    model: "test-model",
    slug: "Kings-2",
    chunks: [
      {
        chunk_id: "bible-summary:Kings-2:2",
        title: "ملوك الثاني",
        section: "2. الطريق إلى سبي إسرائيل",
        text: "و عمل ياهو كده: قتل يهورام بن آخاب الملك في حقل نابوت اليزرعيلي.",
      },
    ],
  });

  assert.equal(body.model, "test-model");
  assert.deepEqual(body.response_format, { type: "json_object" });
  assert.equal(body.temperature, 0);
  assert.match(body.messages.at(-1).content, /Pilot scope: prioritize names/);
});

