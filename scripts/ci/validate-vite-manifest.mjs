// Ensure that the Vite manifest exists and references files present in the build folder.
import { existsSync, readFileSync } from "node:fs";
import { resolve } from "node:path";

const buildDir = resolve(process.argv[2] ?? "madraset-elshamamsa.com/build");
const manifestPath = resolve(buildDir, "manifest.json");
const manifest = JSON.parse(readFileSync(manifestPath, "utf8"));
const files = Object.values(manifest)
  .flatMap((entry) => [entry.file, ...(entry.css ?? []), ...(entry.assets ?? [])])
  .filter(Boolean);

if (!files.length || files.some((file) => !existsSync(resolve(buildDir, file)))) {
  throw new Error("Manifest is empty or references a missing build file.");
}

console.log(`Validated ${files.length} manifest reference(s).`);
