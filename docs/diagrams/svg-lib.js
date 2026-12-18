// Simple helper library for clean, A4-portrait system diagrams.
// Page: 210 x 297 mm. Diagram frame: 158 x 223 mm (= 3/4 of A4),
// placed at x=26, y=37 -> margins: 26 mm left/right, 37 mm top/bottom (all > 1 inch).

const W = 210;
const H = 297;
const PAGE = { x: 26, y: 37, w: 158, h: 223 };

const C = {
  ink: '#1f2937',
  muted: '#64748b',
  line: '#475569',
  soft: '#f1f5f9',
  border: '#94a3b8',
};

function esc(s) {
  return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function txt(x, y, s, o = {}) {
  const size = o.size || 2.6;
  const anchor = o.anchor || 'middle';
  const weight = o.weight || 'normal';
  return String(s)
    .split('\n')
    .map(
      (line, i) =>
        `<text x="${x}" y="${y + i * (o.lh || size * 1.35)}" text-anchor="${anchor}" font-family="Arial, Helvetica, sans-serif" font-size="${size}" font-weight="${weight}" fill="${o.fill || C.ink}">${esc(line)}</text>`
    )
    .join('');
}

function wrap(s, maxWidthMm, size) {
  const words = String(s).split(/\s+/);
  const maxChars = Math.max(6, Math.floor(maxWidthMm / (size * 0.52)));
  const lines = [];
  let line = '';
  for (const w of words) {
    const test = line ? line + ' ' + w : w;
    if (test.length > maxChars && line) {
      lines.push(line);
      line = w;
    } else {
      line = test;
    }
  }
  if (line) lines.push(line);
  return lines.join('\n');
}

function box(x, y, w, h, label, o = {}) {
  const size = o.size || 2.5;
  return (
    `<rect x="${x}" y="${y}" width="${w}" height="${h}" rx="${o.radius === undefined ? 1 : o.radius}" ry="${o.radius === undefined ? 1 : o.radius}" fill="${o.fill || '#ffffff'}" stroke="${o.stroke || C.line}" stroke-width="${o.sw || 0.35}"/>` +
    txt(x + w / 2, y + h / 2 + size * 0.35, wrap(label, w - 3, size), {
      size,
      weight: o.weight || 'normal',
      fill: o.text || C.ink,
    })
  );
}

function ellipse(x, y, rx, ry, label, o = {}) {
  const size = o.size || 2.4;
  return (
    `<ellipse cx="${x}" cy="${y}" rx="${rx}" ry="${ry}" fill="#ffffff" stroke="${o.stroke || C.line}" stroke-width="0.35"/>` +
    txt(x, y + size * 0.35, label, { size, fill: o.fill || C.ink })
  );
}

function actor(x, y, label, o = {}) {
  const s = o.scale || 1;
  const head = `<circle cx="${x}" cy="${y - 6 * s}" r="${1.5 * s}" fill="none" stroke="${C.line}" stroke-width="0.35"/>`;
  const body = `<line x1="${x}" y1="${y - 4.5 * s}" x2="${x}" y2="${y + 1 * s}" stroke="${C.line}" stroke-width="0.35"/>`;
  const arms = `<line x1="${x - 2.8 * s}" y1="${y - 2.5 * s}" x2="${x + 2.8 * s}" y2="${y - 2.5 * s}" stroke="${C.line}" stroke-width="0.35"/>`;
  const legs = `<line x1="${x}" y1="${y + 1 * s}" x2="${x - 2.3 * s}" y2="${y + 5 * s}" stroke="${C.line}" stroke-width="0.35"/><line x1="${x}" y1="${y + 1 * s}" x2="${x + 2.3 * s}" y2="${y + 5 * s}" stroke="${C.line}" stroke-width="0.35"/>`;
  return head + body + arms + legs + txt(x, y + 8.5 * s, label, { size: 2.6, weight: 'bold' });
}

function line(x1, y1, x2, y2, o = {}) {
  return `<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="${o.color || C.line}" stroke-width="${o.sw || 0.35}"${o.dash ? ` stroke-dasharray="${o.dash}"` : ''}${o.arrow ? ' marker-end="url(#ar)"' : ''}/>`;
}

function path(d, o = {}) {
  return `<path d="${d}" fill="none" stroke="${o.color || C.line}" stroke-width="${o.sw || 0.35}"${o.dash ? ` stroke-dasharray="${o.dash}"` : ''}${o.arrow ? ' marker-end="url(#ar)"' : ''}/>`;
}

function defs() {
  return `<defs><marker id="ar" markerWidth="7" markerHeight="7" refX="6" refY="3" orient="auto" markerUnits="strokeWidth"><path d="M0,0 L6,3 L0,6 z" fill="${C.line}"/></marker></defs>`;
}

function frame(title, subtitle, pageNo) {
  const { x, y, w, h } = PAGE;
  return (
    `<rect width="${W}" height="${H}" fill="#ffffff"/>` +
    defs() +
    `<rect x="${x}" y="${y}" width="${w}" height="${h}" fill="none" stroke="${C.border}" stroke-width="0.3"/>` +
    txt(x + 4, y + 9, title, { size: 3.4, anchor: 'start', weight: 'bold' }) +
    txt(x + 4, y + 14.5, subtitle, { size: 2.35, anchor: 'start', fill: C.muted }) +
    line(x + 4, y + 17, x + w - 4, y + 17, { color: '#cbd5e1', sw: 0.25 }) +
    txt(x + 4, y + h - 5, 'Studimate - System Diagrams', { size: 2.2, anchor: 'start', fill: C.muted }) +
    txt(x + w - 4, y + h - 5, `${pageNo} / 4`, { size: 2.2, anchor: 'end', fill: C.muted })
  );
}

function svg(body) {
  return `<?xml version="1.0" encoding="UTF-8"?>\n<svg xmlns="http://www.w3.org/2000/svg" width="210mm" height="297mm" viewBox="0 0 210 297">\n${body}\n</svg>\n`;
}

module.exports = { W, H, PAGE, C, esc, txt, wrap, box, ellipse, actor, line, path, defs, frame, svg };
