export function parseInsertStatements(sql, tableName) {
  const rows = [];
  const marker = `INSERT INTO \`${tableName}\``;
  let searchIndex = 0;
  while (true) {
    const start = sql.indexOf(marker, searchIndex);
    if (start === -1) break;
    rows.push(...parseInsertAt(sql, tableName, start));
    searchIndex = start + marker.length;
  }
  if (!rows.length) throw new Error(`Could not find INSERT for ${tableName}`);
  return rows;
}

function parseInsertAt(sql, tableName, start) {
  const marker = `INSERT INTO \`${tableName}\``;
  let index = start + marker.length;
  while (sql[index] && /\s/.test(sql[index])) index += 1;
  if (sql[index] !== "(") throw new Error(`Could not find column list for ${tableName}`);
  const columnsEnd = findMatchingParen(sql, index);
  const columns = sql.slice(index + 1, columnsEnd)
    .split(",")
    .map((column) => column.trim().replace(/^`|`$/g, ""));
  const valuesIndex = sql.indexOf("VALUES", columnsEnd);
  if (valuesIndex === -1) throw new Error(`Could not find VALUES for ${tableName}`);
  const valuesStart = valuesIndex + "VALUES".length;
  const valuesEnd = findStatementEnd(sql, valuesStart);
  return parseSqlTuples(sql.slice(valuesStart, valuesEnd)).map((values) =>
    Object.fromEntries(columns.map((column, valueIndex) => [column, values[valueIndex] ?? null])),
  );
}

function findMatchingParen(input, start) {
  let depth = 0;
  for (let index = start; index < input.length; index += 1) {
    if (input[index] === "(") depth += 1;
    if (input[index] === ")") {
      depth -= 1;
      if (depth === 0) return index;
    }
  }
  throw new Error("Unclosed parenthesis");
}

function findStatementEnd(input, start) {
  let quoted = false;
  for (let index = start; index < input.length; index += 1) {
    const character = input[index];
    if (quoted) {
      if (character === "\\") index += 1;
      else if (character === "'") quoted = false;
      continue;
    }
    if (character === "'") quoted = true;
    else if (character === ";") return index;
  }
  throw new Error("Unterminated SQL statement");
}

function parseSqlTuples(input) {
  const tuples = [];
  let index = 0;
  while (index < input.length) {
    index = skip(input, index, /[\s,]/);
    if (index >= input.length) break;
    if (input[index] !== "(") throw new Error(`Expected tuple at offset ${index}`);
    index += 1;
    const values = [];
    while (index < input.length) {
      index = skip(input, index, /\s/);
      const parsed = input[index] === "'"
        ? parseSqlString(input, index)
        : parseSqlBareValue(input, index);
      values.push(parsed.value);
      index = skip(input, parsed.next, /\s/);
      if (input[index] === ",") {
        index += 1;
        continue;
      }
      if (input[index] === ")") {
        index += 1;
        break;
      }
      throw new Error(`Expected comma or tuple end at offset ${index}`);
    }
    tuples.push(values);
  }
  return tuples;
}

function skip(input, index, pattern) {
  while (index < input.length && pattern.test(input[index])) index += 1;
  return index;
}

function parseSqlString(input, start) {
  let value = "";
  let index = start + 1;
  while (index < input.length) {
    const character = input[index];
    if (character === "\\") {
      const next = input[index + 1];
      const escapes = { "0": "\0", b: "\b", n: "\n", r: "\r", t: "\t", Z: "\u001A" };
      value += escapes[next] ?? next ?? "";
      index += 2;
      continue;
    }
    if (character === "'") {
      if (input[index + 1] === "'") {
        value += "'";
        index += 2;
        continue;
      }
      return { value, next: index + 1 };
    }
    value += character;
    index += 1;
  }
  throw new Error("Unterminated SQL string");
}

function parseSqlBareValue(input, start) {
  let index = start;
  while (index < input.length && input[index] !== "," && input[index] !== ")") index += 1;
  const raw = input.slice(start, index).trim();
  if (/^null$/i.test(raw)) return { value: null, next: index };
  if (/^-?\d+(?:\.\d+)?$/.test(raw)) return { value: Number(raw), next: index };
  return { value: raw, next: index };
}