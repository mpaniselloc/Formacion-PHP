// Junta los README.md de las partes de un NF y genera un PDF con los apuntes.
// Las partes están dentro de carpetas por RA (NF1_fundamentos_php/RA1_.../01_.../README.md).
// Si la carpeta no tiene partes, junta sus archivos .md sueltos (repaso/preguntas).
// Uso (desde la raíz del repo):  node herramientas/generar-pdf.js NF1_fundamentos_php
//                                node herramientas/generar-pdf.js repaso/preguntas
// Necesita Node y Microsoft Edge (o Chrome). No usa librerías externas.

const fs = require("fs");
const path = require("path");
const os = require("os");
const { execFileSync } = require("child_process");

const TITULOS = {
  NF1_fundamentos_php: "NF1 · Fundamentos de PHP",
  NF2_poo_mvc_xml: "NF2 · POO, MVC y XML",
  NF3_bases_de_datos: "NF3 · Bases de datos",
  NF4_servicios_web: "NF4 · Servicios web",
  actividades_propuestas: "Actividades propuestas (UF1–UF4)",
  "repaso/preguntas": "Repaso para el examen · Preguntas por RA",
  "repaso/solucionario": "Repaso para el examen · Solucionario",
};

const raiz = path.resolve(__dirname, "..");
const nf = (process.argv[2] || "").replace(/\\/g, "/").replace(/\/+$/, "");
const nombre = nf.replace(/\//g, "_"); // para los nombres de archivo
if (!nf || !fs.existsSync(path.join(raiz, nf))) {
  console.error("Uso: node herramientas/generar-pdf.js <carpeta NF>");
  process.exit(1);
}

// ---------- Markdown → HTML (solo lo que usan nuestros README) ----------

const esc = (s) => s.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");

function inline(text) {
  const guardados = [];
  const guardar = (html) => `\u0000${guardados.push(html) - 1}\u0000`;
  text = text.replace(/\\\|/g, "|");
  text = text.replace(/(`+)(.+?)\1/g, (_, __, code) => guardar(`<code>${esc(code.trim())}</code>`));
  text = esc(text);
  // En el PDF solo funcionan los enlaces a páginas web; los relativos se quedan en texto
  text = text.replace(/\[([^\]]+)\]\(([^)]+)\)/g, (_, t, url) => (/^https?:/.test(url) ? `<a href="${url}">${t}</a>` : t));
  text = text.replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>");
  text = text.replace(/(^|[^*\w])\*([^*\s](?:[^*]*?[^*\s])?)\*(?!\w)/g, "$1<em>$2</em>");
  // El emoji 📒 no se imprime en el PDF: lo cambiamos por una etiqueta
  text = text.replace(/📒\s*/g, '<span class="apunta">APUNTA</span> ');
  return text.replace(/\u0000(\d+)\u0000/g, (_, n) => guardados[n]);
}

const RE_LISTA = /^(\s*)([-*]|\d+\.)\s+(.*)$/;
const esInicioBloque = (l) =>
  /^#{1,6}\s/.test(l) || /^\s*```/.test(l) || /^>/.test(l) || /^\|/.test(l) || RE_LISTA.test(l) || /^---+\s*$/.test(l);

function celdas(linea) {
  return linea.replace(/\\\|/g, "\u0001").trim().replace(/^\||\|$/g, "").split("|").map((c) => c.replace(/\u0001/g, "\\|").trim());
}

function render(lines) {
  let html = "";
  let i = 0;
  while (i < lines.length) {
    const l = lines[i];
    if (!l.trim()) { i++; continue; }

    // Bloque de código
    const fence = l.match(/^(\s*)```(\w*)/);
    if (fence) {
      const sangria = fence[1].length;
      const codigo = [];
      i++;
      while (i < lines.length && !/^\s*```/.test(lines[i])) codigo.push(lines[i++].slice(sangria));
      i++;
      html += `<pre><code>${esc(codigo.join("\n"))}</code></pre>\n`;
      continue;
    }

    const h = l.match(/^(#{1,6})\s+(.*)$/);
    if (h) {
      const n = h[1].length;
      const clase = n === 1 && /Parte \d+/.test(h[2]) ? ' class="parte"' : "";
      html += `<h${n}${clase}>${inline(h[2])}</h${n}>\n`;
      i++;
      continue;
    }

    if (/^---+\s*$/.test(l)) { html += "<hr>\n"; i++; continue; }

    if (/^>/.test(l)) {
      const dentro = [];
      while (i < lines.length && /^>/.test(lines[i])) dentro.push(lines[i++].replace(/^> ?/, ""));
      html += `<blockquote>${render(dentro)}</blockquote>\n`;
      continue;
    }

    if (/^\|/.test(l) && i + 1 < lines.length && /^\|[\s:|-]+\|?\s*$/.test(lines[i + 1])) {
      const cab = celdas(l);
      i += 2;
      let filas = "";
      while (i < lines.length && /^\|/.test(lines[i])) {
        filas += "<tr>" + celdas(lines[i++]).map((c) => `<td>${inline(c)}</td>`).join("") + "</tr>\n";
      }
      html += `<table><thead><tr>${cab.map((c) => `<th>${inline(c)}</th>`).join("")}</tr></thead><tbody>${filas}</tbody></table>\n`;
      continue;
    }

    const li = l.match(RE_LISTA);
    if (li) {
      const base = li[1].length;
      const ordenada = /\d/.test(li[2]);
      let items = "";
      while (i < lines.length) {
        const m = lines[i].match(RE_LISTA);
        if (!m || m[1].length !== base) break;
        const ancho = m[1].length + m[2].length + 1;
        const contenido = [m[3]];
        i++;
        while (i < lines.length) {
          const sig = lines[i];
          const sangria = sig.match(/^\s*/)[0].length;
          if (sig.trim() && sangria > base) { contenido.push(sig.slice(Math.min(ancho, sangria))); i++; continue; }
          if (!sig.trim() && i + 1 < lines.length && lines[i + 1].trim() && lines[i + 1].match(/^\s*/)[0].length > base) {
            contenido.push(""); i++; continue;
          }
          break;
        }
        let interior = render(contenido);
        const parrafos = interior.match(/<p>/g) || [];
        if (parrafos.length === 1 && interior.startsWith("<p>")) interior = interior.replace(/^<p>|<\/p>\n/g, "");
        items += `<li>${interior}</li>\n`;
      }
      html += ordenada ? `<ol>${items}</ol>\n` : `<ul>${items}</ul>\n`;
      continue;
    }

    const parrafo = [];
    while (i < lines.length && lines[i].trim() && !esInicioBloque(lines[i])) parrafo.push(lines[i++].trim());
    if (!parrafo.length) parrafo.push(lines[i++].trim());
    html += `<p>${inline(parrafo.join(" "))}</p>\n`;
  }
  return html;
}

// ---------- Juntar las partes ----------

// Cada parte: { ruta del .md, carpeta que se enseña en el índice }
function buscarPartes(carpeta) {
  const lista = [];
  for (const d of fs.readdirSync(path.join(raiz, nf, carpeta), { withFileTypes: true })) {
    if (!d.isDirectory()) continue;
    const sub = path.posix.join(carpeta, d.name);
    if (fs.existsSync(path.join(raiz, nf, sub, "README.md"))) lista.push({ md: path.join(raiz, nf, sub, "README.md"), sub });
    else if (/^RA\d/.test(d.name)) lista.push(...buscarPartes(sub));
  }
  return lista;
}

// Se ordenan por el número de la parte (01, 02…), no por el RA
let partes = buscarPartes("").sort((a, b) => path.basename(a.sub).localeCompare(path.basename(b.sub)));
if (!partes.length) {
  partes = fs.readdirSync(path.join(raiz, nf)).filter((f) => f.endsWith(".md")).sort()
    .map((f) => ({ md: path.join(raiz, nf, f), sub: f }));
}

if (!partes.length) {
  console.error("No hay ningún archivo .md en " + nf);
  process.exit(1);
}

const indice = [];
const cuerpo = partes
  .map(({ md: archivo, sub }) => {
    const md = fs.readFileSync(archivo, "utf8").replace(/\r/g, "");
    const titulo = (md.match(/^#\s+(.*)$/m) || [, sub])[1];
    indice.push(`<li>${inline(titulo)} <span class="carpeta">${sub}</span></li>`);
    return `<section>${render(md.split("\n"))}</section>`;
  })
  .join("\n");

const titulo = TITULOS[nf] || nf;
const fecha = new Date().toLocaleDateString("es-ES", { day: "numeric", month: "long", year: "numeric" });

const pagina = `<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><title>${esc(titulo)}</title>
<style>
  @page { size: A4; margin: 18mm 16mm; }
  body { margin: 0; font-family: "Segoe UI", "Segoe UI Emoji", "Segoe UI Symbol", Arial, sans-serif; font-size: 11pt; line-height: 1.5; color: #1f2328; }
  .portada { padding-top: 60mm; }
  .portada h1 { font-size: 30pt; border: none; margin: 0 0 6mm; }
  .portada p { color: #57606a; margin: 1mm 0; }
  .portada ol { margin-top: 12mm; line-height: 1.9; }
  .carpeta { color: #8c959f; font-size: 9pt; font-family: Consolas, monospace; }
  section { break-before: page; }
  h1 { font-size: 20pt; border-bottom: 2px solid #0969da; padding-bottom: 2mm; margin-top: 0; }
  h1:not(.parte) { margin-top: 10mm; }
  h2 { font-size: 15pt; margin-top: 8mm; border-bottom: 1px solid #d0d7de; padding-bottom: 1mm; }
  h3 { font-size: 12.5pt; margin-top: 6mm; }
  h2, h3, h4 { break-after: avoid; }
  p, li { orphans: 3; widows: 3; }
  tr, li { break-inside: avoid; }
  code { font-family: Consolas, "Courier New", monospace; font-size: 9.5pt; background: #eff1f3; padding: 0.5mm 1mm; border-radius: 3px; }
  pre { background: #f6f8fa; border: 1px solid #d0d7de; border-radius: 6px; padding: 3mm; white-space: pre-wrap; word-break: break-word; }
  pre code { background: none; padding: 0; }
  blockquote { margin: 4mm 0; padding: 2mm 4mm; background: #fff8e1; border-left: 4px solid #f0b400; border-radius: 4px; }
  blockquote p { margin: 1.5mm 0; }
  blockquote > p:first-child { break-after: avoid; }
  table { border-collapse: collapse; margin: 3mm 0; width: 100%; }
  th, td { border: 1px solid #d0d7de; padding: 1.5mm 2.5mm; text-align: left; vertical-align: top; }
  th { background: #f0f3f6; }
  hr { border: none; border-top: 1px solid #d0d7de; margin: 6mm 0; }
  a { color: #0969da; }
  .apunta { display: inline-block; background: #f0b400; color: #fff; font-size: 8pt; font-weight: 700; letter-spacing: 0.5px; padding: 0.3mm 2mm; border-radius: 3px; }
</style></head><body>
<div class="portada">
  <h1>${esc(titulo)}</h1>
  <p>Formación PHP · Desarrollo web en entorno servidor</p>
  <p>Apuntes generados el ${fecha}</p>
  <ol>${indice.join("\n")}</ol>
</div>
${cuerpo}
</body></html>`;

// ---------- HTML → PDF con el navegador ----------

const navegadores = [
  "C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe",
  "C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe",
  "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe",
];
const navegador = navegadores.find((n) => fs.existsSync(n));
if (!navegador) {
  console.error("No encuentro Edge ni Chrome.");
  process.exit(1);
}

const htmlTemp = path.join(os.tmpdir(), `${nombre}_apuntes.html`);
fs.writeFileSync(htmlTemp, pagina, "utf8");
const pdf = path.join(raiz, nf, nf.startsWith("repaso/") ? `${nombre}.pdf` : `${nombre}_apuntes.pdf`);
const perfil = fs.mkdtempSync(path.join(os.tmpdir(), "pdf-perfil-"));

execFileSync(navegador, [
  "--headless",
  "--disable-gpu",
  "--no-pdf-header-footer",
  `--user-data-dir=${perfil}`,
  `--print-to-pdf=${pdf}`,
  "file:///" + htmlTemp.replace(/\\/g, "/"),
], { stdio: "ignore" });

console.log("PDF creado: " + path.relative(raiz, pdf));
