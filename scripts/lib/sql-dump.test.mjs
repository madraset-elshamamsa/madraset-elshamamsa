import assert from "node:assert/strict";
import test from "node:test";
import { parseInsertStatements } from "./sql-dump.mjs";

test("parses multiple SQL INSERT tuples without executing the dump", () => {
  const sql = "INSERT INTO `Items` (`ID`, `Title`, `Data`) VALUES (1, 'Alpha', NULL),(2, 'It\\'s beta', '{\"ok\":true}');";
  assert.deepEqual(parseInsertStatements(sql, "Items"), [
    { ID: 1, Title: "Alpha", Data: null },
    { ID: 2, Title: "It's beta", Data: '{"ok":true}' },
  ]);
});