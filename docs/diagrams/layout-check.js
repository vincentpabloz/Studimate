// Checks that all text stays inside the 3/4-A4 frame with 1-inch+ page margins.
const fs = require('fs');
const path = require('path');
const dir = __dirname;
const un = (s) => s.replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&quot;/g, '"');
const F = { x: 26, y: 37, r: 184, b: 260 };

for (const n of ['context_diagram_a4', 'use_case_diagram_a4', 'erd_diagram_a4', 'data_flow_diagram_a4']) {
  const svg = fs.readFileSync(path.join(dir, n + '.svg'), 'utf8');
  const re = /<text x="([\d.]+)" y="([\d.]+)" text-anchor="(\w+)" font-family="[^"]+" font-size="([\d.]+)"[^>]*>([^<]*)<\/text>/g;
  const boxes = [];
  let m;
  while ((m = re.exec(svg))) {
    const x = +m[1], y = +m[2], a = m[3], size = +m[4], t = un(m[5]).trim();
    if (!t) continue;
    const w = t.length * size * 0.52;
    const bx = a === 'middle' ? x - w / 2 : a === 'end' ? x - w : x;
    boxes.push({ t, x: bx, y: y - size * 0.8, w, h: size * 1.05 });
  }
  const issues = [];
  for (const b of boxes) {
    if (b.x < F.x || b.y < F.y || b.x + b.w > F.r || b.y + b.h > F.b) {
      issues.push(`OUTSIDE FRAME  ${b.t} @ ${b.x.toFixed(1)},${b.y.toFixed(1)} ${b.w.toFixed(1)}x${b.h.toFixed(1)}`);
    }
  }
  for (let i = 0; i < boxes.length; i++) {
    for (let j = i + 1; j < boxes.length; j++) {
      const a = boxes[i], b = boxes[j];
      const ox = Math.min(a.x + a.w, b.x + b.w) - Math.max(a.x, b.x);
      const oy = Math.min(a.y + a.h, b.y + b.h) - Math.max(a.y, b.y);
      if (ox > 1.0 && oy > 0.8) issues.push(`OVERLAP  ${a.t} || ${b.t} (${ox.toFixed(1)}x${oy.toFixed(1)})`);
    }
  }
  console.log(`===== ${n} : ${boxes.length} text items, ${issues.length} issues =====`);
  console.log(issues.slice(0, 60).join('\n') || 'OK');
}
console.log('Frame 158 x 223 mm at (26,37): 75% of A4; margins 26/26/37/37 mm (> 25.4 mm).');
