import { copyFile, mkdir } from 'node:fs/promises';

await mkdir('assets/fonts', { recursive: true });
for (const [font, packageName, variant] of [
  ['marcellus', '@fontsource/marcellus', '400'],
  ['jost', '@fontsource-variable/jost', 'wght'],
]) {
  const directory = `node_modules/${packageName}`;
  await copyFile(`${directory}/files/${font}-latin-${variant}-normal.woff2`, `assets/fonts/${font}.woff2`);
  await copyFile(`${directory}/LICENSE`, `assets/fonts/${font}.LICENSE`);
}
