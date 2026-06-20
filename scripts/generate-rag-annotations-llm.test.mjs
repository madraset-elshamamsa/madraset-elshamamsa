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
          entities: ["Naboth the Jezreelite"],
          places: ["Naboth field"],
          aliases: ["Naboth"],
          evidence: {
            "Naboth the Jezreelite": "in Naboth field",
          },
        },
      ],
    }),
    { knownChunkIds },
  );

  assert.deepEqual(parsed.chunks["2"].entities, ["Naboth the Jezreelite"]);
  assert.deepEqual(parsed.chunks["2"].places, ["Naboth field"]);
  assert.deepEqual(parsed.chunks["2"].aliases, ["Naboth"]);
  assert.equal("events" in parsed.chunks["2"], false);
  assert.deepEqual(parsed.report.rejected, []);
});

test("rejects prose-wrapped, invalid, unknown-field, and unknown-chunk outputs", () => {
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
        JSON.stringify({ chunks: [{ chunk_id: "bible-summary:Kings-2:2", topics: ["Naboth"] }] }),
        { knownChunkIds },
      ),
    /Unknown annotation field: topics/,
  );
  assert.throws(
    () =>
      parseModelAnnotationResponse(
        JSON.stringify({ chunks: [{ chunk_id: "bible-summary:Kings-2:99", entities: ["Naboth"] }] }),
        { knownChunkIds },
      ),
    /Unknown chunk_id/,
  );
});

test("keeps final annotation compact in sections and omits report-only evidence", () => {
  const generated = parseModelAnnotationResponse(
    JSON.stringify({
      chunks: [
        {
          chunk_id: "bible-summary:Kings-2:2",
          entities: ["Naboth the Jezreelite"],
          evidence: { "Naboth the Jezreelite": "Naboth field" },
        },
      ],
    }),
    { knownChunkIds },
  );
  const annotation = annotationFromGeneratedChunks({
    slug: "Kings-2",
    title: "Second Kings",
    parsed: generated,
  });

  assert.equal(annotation._reviewStatus, "candidate");
  assert.deepEqual(Object.keys(annotation.sections), ["2"]);
  assert.equal("evidence" in annotation.sections["2"], false);
  assert.equal("report" in annotation, false);
});

test("apply merge preserves reviewed annotations unless force is enabled", () => {
  const existing = {
    _schema: "rag-annotations-v1",
    _library: "bible-summary",
    _slug: "Kings-2",
    _title: "Second Kings",
    _reviewStatus: "reviewed",
    sections: {
      "2": { entities: ["Naboth the Jezreelite"], aliases: ["Naboth"] },
    },
  };
  const generated = {
    _schema: "rag-annotations-v1",
    _library: "bible-summary",
    _slug: "Kings-2",
    _title: "Second Kings",
    _reviewStatus: "candidate",
    sections: {
      "2": { entities: ["Ahab"], aliases: ["Ahav"] },
    },
  };

  const preserved = mergeGeneratedAnnotation(existing, generated, { force: false });
  assert.equal(preserved.applied, false);
  assert.deepEqual(preserved.annotation.sections["2"].entities, ["Naboth the Jezreelite"]);

  const forced = mergeGeneratedAnnotation(existing, generated, { force: true });
  assert.equal(forced.applied, true);
  assert.deepEqual(forced.annotation.sections["2"].entities, ["Ahab"]);
});

test("OpenRouter request asks for strict JSON object output and name-focused extraction", () => {
  const body = buildOpenRouterChatBody({
    model: "test-model",
    slug: "Kings-2",
    chunks: [
      {
        chunk_id: "bible-summary:Kings-2:2",
        title: "Second Kings",
        section: "2. Road to exile",
        text: "Jehu killed Joram son of Ahab in Naboth the Jezreelite's field.",
      },
    ],
  });

  assert.equal(body.model, "test-model");
  assert.deepEqual(body.response_format, { type: "json_object" });
  assert.equal(body.temperature, 0);
  assert.match(body.messages.at(-1).content, /Pilot scope: prioritize names/);
});