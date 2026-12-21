import { createReadStream } from "node:fs";
import { createGunzip } from "node:zlib";
import { Readable } from "node:stream";

async function readSqlDump(path: string): Promise<string> {
  if (path.endsWith(".gz")) {
    const chunks: Buffer[] = [];
    await new Promise<void>((resolve, reject) => {
      createReadStream(path)
        .pipe(createGunzip())
        .on("data", (c) => chunks.push(c as Buffer))
        .on("end", () => resolve())
        .on("error", reject);
    });
    return Buffer.concat(chunks).toString("utf8");
  }
  const { readFile } = await import("node:fs/promises");
  return readFile(path, "utf8");
}

function extractInsertBlock(sql: string, table: string): string | null {
  const marker = `INSERT INTO \`${table}\``;
  const idx = sql.indexOf(marker);
  if (idx < 0) return null;
  const valuesIdx = sql.indexOf("VALUES", idx);
  if (valuesIdx < 0) return null;

  let i = valuesIdx + "VALUES".length;
  while (i < sql.length && /\s/.test(sql[i])) i++;
  const start = i;

  let inStr = false;
  let esc = false;
  let depth = 0;
  let started = false;

  for (; i < sql.length; i++) {
    const ch = sql[i];
    if (inStr) {
      if (esc) esc = false;
      else if (ch === "\\") esc = true;
      else if (ch === "'") inStr = false;
      continue;
    }
    if (ch === "'") {
      inStr = true;
      continue;
    }
    if (ch === "(") {
      depth++;
      started = true;
    } else if (ch === ")") {
      depth--;
    } else if (ch === ";" && started && depth === 0) {
      return sql.slice(start, i).trim();
    }
  }
  return null;
}

/** Split top-level SQL VALUE tuples: (..),(..) respecting quoted strings. */
export function splitTuples(valuesBlob: string): string[] {
  const rows: string[] = [];
  let depth = 0;
  let start = 0;
  let inStr = false;
  let esc = false;

  for (let i = 0; i < valuesBlob.length; i++) {
    const ch = valuesBlob[i];
    if (inStr) {
      if (esc) esc = false;
      else if (ch === "\\") esc = true;
      else if (ch === "'") inStr = false;
      continue;
    }
    if (ch === "'") {
      inStr = true;
      continue;
    }
    if (ch === "(") {
      if (depth === 0) start = i;
      depth++;
    } else if (ch === ")") {
      depth--;
      if (depth === 0) rows.push(valuesBlob.slice(start, i + 1));
    }
  }
  return rows;
}

/** Parse one SQL tuple inner values into strings (NULL unquoted). */
export function parseTuple(row: string): string[] {
  const inner = row.slice(1, -1);
  const parts: string[] = [];
  let cur = "";
  let inStr = false;
  let esc = false;

  for (let i = 0; i < inner.length; i++) {
    const ch = inner[i];
    if (inStr) {
      if (esc) {
        cur += ch;
        esc = false;
      } else if (ch === "\\") esc = true;
      else if (ch === "'") inStr = false;
      else cur += ch;
    } else if (ch === "'") inStr = true;
    else if (ch === ",") {
      parts.push(cur.trim());
      cur = "";
    } else cur += ch;
  }
  parts.push(cur.trim());
  return parts.map((p) => (p === "NULL" ? "" : p));
}

export async function loadDumpTables(
  dumpPath: string,
  tables: string[],
): Promise<Record<string, string[][]>> {
  const sql = await readSqlDump(dumpPath);
  const out: Record<string, string[][]> = {};
  for (const table of tables) {
    const block = extractInsertBlock(sql, table);
    if (!block) {
      out[table] = [];
      continue;
    }
    out[table] = splitTuples(block).map(parseTuple);
  }
  return out;
}

export function stripHtml(html: string): string {
  return html
    .replace(/<[^>]+>/g, " ")
    .replace(/&nbsp;/g, " ")
    .replace(/&amp;/g, "&")
    .replace(/\s+/g, " ")
    .trim();
}

export function slugify(text: string): string {
  const base = stripHtml(text)
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .toLowerCase();
  const slug = base
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-+|-+$/g, "");
  return slug || "item";
}