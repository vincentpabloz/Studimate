// Generates four complete diagrams inside a 3/4-A4 frame (158 x 223 mm at 26,37).
// Aligned with docs/studimate-diagram-generation-guide.md.
// Run: node docs/diagrams/generate.js
const fs = require('fs');
const path = require('path');
const L = require('./svg-lib.js');
const { C, txt, box, ellipse, actor, line, path: dpath, frame, svg } = L;

const OUT = __dirname;
const write = (name, content) => fs.writeFileSync(path.join(OUT, name), content, 'utf8');

/* --------------------------------- 1. CONTEXT --------------------------------- */
function contextDiagram() {
  let s = frame('CONTEXT DIAGRAM (LEVEL 0)', 'Studimate as one centred process, external entities, and data flows', 1);

  // Centred system box, drawn like a table: "0" in its own cell.
  s += `<rect x="73" y="104" width="64" height="62" fill="none" stroke="${C.line}" stroke-width="0.4" stroke-dasharray="2 1.5"/>`;
  s += `<rect x="77" y="109" width="12" height="12" fill="none" stroke="${C.line}" stroke-width="0.35"/>`;
  s += `<rect x="89" y="109" width="44" height="12" fill="none" stroke="${C.line}" stroke-width="0.35"/>`;
  s += txt(83, 117, '0', { size: 3.2, weight: 'bold' });
  s += txt(111, 117, 'STUDIMATE', { size: 2.7, weight: 'bold' });
  s += txt(105, 132, 'Study support system', { size: 2.2, fill: C.muted });
  s += txt(105, 138, '(PHP + MySQL)', { size: 2.1, fill: C.muted });

  // external entities (four, as specified in the guide)
  s += box(80, 60, 50, 13, 'ADMINISTRATOR', { size: 2.4, weight: 'bold' });
  s += box(30, 112, 28, 26, 'STUDENT', { size: 2.4, weight: 'bold' });
  s += box(150, 94, 30, 20, 'AI PROVIDERS\n(Gemini)', { size: 2.05, weight: 'bold' });
  s += box(150, 144, 30, 20, 'SMTP EMAIL\nService', { size: 2.05, weight: 'bold' });

  // flows
  s += line(58, 120, 73, 120, { arrow: true });
  s += txt(65, 116, 'requests', { size: 1.9 });
  s += line(73, 133, 58, 133, { arrow: true });
  s += txt(65, 141, 'materials', { size: 1.9 });

  s += line(96, 73, 96, 104, { arrow: true });
  s += txt(92, 89, 'requests', { size: 1.9, anchor: 'end' });
  s += line(114, 104, 114, 73, { arrow: true });
  s += txt(118, 89, 'reports', { size: 1.9, anchor: 'start' });

  s += line(137, 108, 150, 104, { arrow: true });
  s += txt(144, 101, 'prompts', { size: 1.9 });
  s += line(150, 109, 137, 120, { arrow: true });
  s += txt(144, 125, 'results', { size: 1.9 });

  s += line(137, 150, 150, 153, { arrow: true });
  s += txt(144, 147, 'reminders', { size: 1.85 });
  s += line(150, 159, 137, 156, { arrow: true });
  s += txt(144, 165, 'status', { size: 1.9 });

  // flow key
  s += box(30, 181, 150, 65, '', { fill: C.soft, stroke: '#cbd5e1' });
  s += txt(34, 188, 'DATA FLOW KEY', { size: 2.4, anchor: 'start', weight: 'bold' });
  const rows = [
    ['Student -> Studimate', 'account, profile, subjects, lessons, documents, answers, activity, feedback'],
    ['Studimate -> Student', 'study materials, progress, recommendations, review schedules, reminders'],
    ['Administrator <-> Studimate', 'administration requests in; usage, learning, feedback and reuse reports out'],
    ['Studimate <-> AI Providers', 'lesson content and prompts out; summaries, quizzes, flashcards, micro units back'],
    ['Studimate <-> SMTP Email', 'reminder requests out; delivery status back'],
  ];
  rows.forEach((r, i) => {
    const y = 195 + i * 9.2;
    s += txt(34, y, r[0], { size: 2.0, anchor: 'start', weight: 'bold' });
    s += txt(34, y + 3.7, r[1], { size: 1.9, anchor: 'start', fill: C.muted });
  });
  s += txt(105, 251, 'Inside the dashed box = Studimate. Outside boxes = external entities.', { size: 2.1, fill: C.muted });
  return svg(s);
}

/* --------------------------------- 2. USE CASE -------------------------------- */
function useCaseDiagram() {
  let s = frame('USE CASE DIAGRAM', 'Actors, system boundary, use cases, and UML relationships', 2);

  s += actor(60, 60, 'Student', { scale: 0.85 });
  s += actor(150, 60, 'Administrator', { scale: 0.85 });
  s += dpath('M 60 67 L 60 78', { sw: 0.3 });
  s += dpath('M 150 67 L 150 78', { sw: 0.3 });

  s += `<rect x="34" y="78" width="142" height="170" fill="none" stroke="${C.line}" stroke-width="0.35" stroke-dasharray="2 1.5"/>`;
  s += txt(40, 85, 'STUDIMATE SYSTEM BOUNDARY', { size: 2.5, anchor: 'start', weight: 'bold' });

  s += line(42, 82, 42, 205, { sw: 0.3 });
  s += line(168, 82, 168, 243, { sw: 0.3 });

  const band = (y, label) => { s += txt(40, y, label, { size: 2.35, anchor: 'start', weight: 'bold' }); };
  const uc = (y, label, side) => {
    s += ellipse(105, y, 38, 2.9, label, { size: label.length > 34 ? 2.0 : 2.15 });
    if (side === 'student') s += line(42, y, 67, y, { sw: 0.28 });
    if (side === 'admin') s += line(168, y, 143, y, { sw: 0.28 });
  };

  band(92, 'A. ACCOUNT AND PROFILE');
  uc(98, 'Register / Login', 'student');
  uc(105, 'Manage Profile', 'student');
  uc(112, 'Settings & Password', 'student');
  uc(119, 'Manage Subjects & Lessons', 'student');

  band(127, 'B. LEARNING CONTENT');
  uc(133, 'Upload Document / Extract Text', 'student');
  uc(140, 'Generate / Reuse Study Materials', 'student');
  uc(147, 'Fresh Generate (extend)', 'student');
  uc(154, 'Save Study Materials', 'student');
  uc(161, 'Take Quiz', 'student');
  uc(168, 'Complete Microlearning', 'student');

  band(177, 'C. PROGRESS AND FEEDBACK');
  uc(183, 'View Progress & Recommendations', 'student');
  uc(190, 'Schedule Reviews', 'student');
  uc(197, 'Submit Feedback / Report Wrong Item', 'student');

  band(204, 'D. ADMINISTRATION');
  uc(213, 'Manage Student Accounts', 'admin');
  uc(220, 'View Learning Progress', 'admin');
  uc(227, 'View Usage & Reuse Reports', 'admin');
  uc(234, 'Review Feedback & System Health', 'admin');

  const helper = (y, label) => { s += ellipse(159, y, 12, 3, label, { size: 1.65 }); };
  helper(140, 'Check cache');
  helper(147, 'Validate');
  helper(161, 'Save Quiz Result');
  helper(197, 'Identify item');
  s += dpath('M 147 140 L 143 140', { sw: 0.28, dash: '1 0.8', arrow: true });
  s += dpath('M 147 147 L 143 147', { sw: 0.28, dash: '1 0.8', arrow: true });
  s += dpath('M 147 161 L 143 161', { sw: 0.28, dash: '1 0.8', arrow: true });
  s += dpath('M 147 197 L 143 197', { sw: 0.28, dash: '1 0.8', arrow: true });
  s += dpath('M 143 147 L 143 143', { sw: 0.28, dash: '1 0.8', arrow: true });
  s += txt(150, 136, 'include', { size: 1.7 });
  s += txt(150, 157, 'include', { size: 1.7 });
  s += txt(150, 193, 'include', { size: 1.7 });
  s += txt(139, 145, 'extend', { size: 1.7, anchor: 'end' });

  s += txt(105, 252, 'Dashed arrows: include and extend. Login is shared by both actors.', { size: 2.1, fill: C.muted });
  return svg(s);
}

/* ------------------------------------- 3. ERD --------------------------------- */
function erd() {
  let s = frame('ENTITY RELATIONSHIP DIAGRAM', 'Core tables, keys, cardinalities, and their relationships', 3);

  function entity(x, y, title, a, b) {
    const h = 14.5;
    let o = `<rect x="${x}" y="${y}" width="42" height="${h}" fill="#ffffff" stroke="${C.line}" stroke-width="0.35"/>`;
    o += `<line x1="${x}" y1="${y + 4.5}" x2="${x + 42}" y2="${y + 4.5}" stroke="${C.line}" stroke-width="0.35"/>`;
    o += txt(x + 21, y + 3.3, title, { size: 1.95, weight: 'bold' });
    o += txt(x + 2, y + 8.2, a, { size: 1.75, anchor: 'start' });
    o += txt(x + 2, y + 12.3, b, { size: 1.75, anchor: 'start', fill: C.muted });
    return o;
  }
  const E = (x, y, title, a, b) => { s += entity(x, y, title, a, b); };
  const rel = (...pts) => { s += dpath('M ' + pts.map((p) => p[0] + ' ' + p[1]).join(' L '), { sw: 0.25, color: '#94a3b8', arrow: true }); };
  const tag = (x, y, t) => { s += txt(x, y, t, { size: 1.65, fill: C.muted }); };

  // 3 columns x 8 rows
  E(84, 62, 'USERS', 'PK id', 'email, role, course');
  E(84, 79, 'SUBJECTS', 'PK id  FK user_id', 'subject_name, code');
  E(30, 96, 'TOPIC GROUPS', 'PK id', 'title, original_lesson_id');
  E(84, 96, 'LESSONS', 'PK id  FK subject_id', 'title, content_hash');
  E(138, 96, 'EMBEDDINGS', 'PK id  FK lesson_id', 'source_hash, model');
  E(30, 113, 'DOCUMENTS', 'PK id  FK lesson_id', 'user_id, filename');
  E(84, 113, 'STUDY TOOLS', 'PK id  FK lesson_id', 'type, generation_key');
  E(138, 113, 'MICRO UNITS', 'PK id  FK lesson_id', 'unit_count, units');
  E(30, 130, 'QUIZ RESULTS', 'PK id  FK user_id', 'lesson_id, percentage');
  E(84, 130, 'REVIEW SCHEDULE', 'PK id  FK user_id', 'lesson_id, next_date');
  E(138, 130, 'RECOMMENDATIONS', 'PK id  FK user_id', 'lesson_id, priority');
  E(30, 147, 'MICRO PROGRESS', 'PK id  FK user_id', 'lesson_id, is_correct');
  E(84, 147, 'FEEDBACK', 'PK id  FK user_id', 'category, status');
  E(138, 147, 'TOOL REPORTS', 'PK id  FK user_id', 'lesson_id, item_index');
  E(30, 164, 'REUSE LOG', 'PK id  FK topic_group_id', 'tool_type, event');
  E(84, 164, 'EVALUATIONS', 'PK id  FK user_id', 'respondent, comments');
  E(138, 164, 'EVAL SCORES', 'PK eval_id, item_key', 'characteristic, score');
  E(30, 181, 'REUSE SOURCES', 'PK id  FK reuse_log_id', 'source_lesson_id, status');
  E(84, 181, 'MATERIAL INDEX', 'PK id  FK subject_id', 'topic_id, material_id');
  E(138, 181, 'MATERIAL CACHE', 'PK id  FK course_id', 'topic_id, content_key');

  // main spine
  rel([105, 76.5], [105, 79]); tag(110, 79, '1:N');
  rel([105, 93.5], [105, 96]); tag(110, 96, '1:N');
  rel([72, 103], [84, 103]); tag(76, 100, '1:N');
  rel([126, 103], [138, 103]); tag(130, 100, '1:N');
  // lesson satellites
  rel([84, 107], [77, 107], [77, 120], [72, 120]);
  rel([105, 110.5], [105, 113]);
  rel([126, 107], [132, 107], [132, 120], [138, 120]);
  // user-owned records (three light buses)
  rel([105, 77], [27, 77], [27, 137], [30, 137]);
  rel([105, 77], [78, 77], [78, 137], [84, 137]);
  rel([105, 77], [132, 77], [132, 137], [138, 137]);
  rel([27, 150], [30, 150]);
  rel([78, 154], [84, 154]);
  rel([132, 154], [138, 154]);
  rel([78, 171], [84, 171]);
  rel([126, 171], [138, 171]); tag(130, 168, '1:N');
  // extra user ownership and lesson-side links from the guide
  rel([84, 70], [28, 70], [28, 120], [30, 120]);   // user -> documents
  rel([84, 70], [29, 70], [29, 171], [30, 171]);   // user -> reuse log
  rel([105, 110.5], [80, 110.5], [80, 154], [72, 154]); // lesson -> micro progress
  rel([84, 103], [82, 103], [82, 137], [72, 137]); // lesson -> quiz results
  rel([126, 103], [136, 103], [136, 137], [126, 137]); // lesson -> review schedule
  rel([126, 103], [137, 103], [137, 137], [138, 137]); // lesson -> recommendations
  rel([126, 103], [135, 103], [135, 154], [138, 154]); // lesson -> tool reports
  // reuse, topic and material links
  rel([72, 110], [27, 110], [27, 171], [30, 171]);
  rel([51, 178.5], [51, 181]);
  rel([105, 93.5], [80, 93.5], [80, 188], [84, 188]);  // subject -> material index
  rel([84, 107], [82, 107], [82, 188], [84, 188]);     // lesson -> material index
  rel([126, 85], [136, 85], [136, 188], [138, 188]);   // subject -> material cache
  rel([126, 107], [134, 107], [134, 188], [138, 188]); // lesson -> material cache

  s += box(30, 201, 150, 49, '', { fill: C.soft, stroke: '#cbd5e1' });
  s += txt(34, 208, 'PK = primary key   FK = foreign key   arrows = 1:N (one-to-many)', { size: 2.2, anchor: 'start', weight: 'bold' });
  s += txt(34, 214, 'One USER owns many subjects, quiz results, review rows, recommendations, progress, feedback, reports, evaluations.', { size: 1.95, anchor: 'start' });
  s += txt(34, 220, 'One LESSON has many documents, study tools, micro units, embeddings, quiz rows, review rows and cached materials.', { size: 1.95, anchor: 'start' });
  s += txt(34, 226, 'One TOPIC GROUP groups many lessons and reuse logs; one REUSE LOG cites many REUSE SOURCES.', { size: 1.95, anchor: 'start' });
  s += txt(34, 232, 'One EVALUATION has many scores. MATERIAL INDEX/CACHE link subjects, lessons and generated materials.', { size: 1.95, anchor: 'start' });
  s += txt(34, 239, 'Other schema tables: activity days, chunks, combined tools, embedding cache, activity log.', { size: 1.9, anchor: 'start', fill: C.muted });
  s += txt(34, 245, 'PK/FK names and full columns are documented in database/schema.sql.', { size: 1.9, anchor: 'start', fill: C.muted });
  return svg(s);
}

/* ------------------------------- 4. DFD (LEVEL 1) ----------------------------- */
function dfd() {
  let s = frame('DATA FLOW DIAGRAM (LEVEL 1)', 'Eight processes, eight data stores, external entities and labelled flows', 4);

  // external entities
  s += box(30, 58, 38, 12, 'STUDENT', { size: 2.3, weight: 'bold' });
  s += box(146, 58, 38, 12, 'ADMIN', { size: 2.3, weight: 'bold' });

  // 8 processes, 2 columns x 4 rows
  const proc = (x, y, n, label) => { s += box(x, y, 54, 12, `${n}. ${label}`, { size: 2.05, weight: 'bold', radius: 5 }); };
  proc(30, 76, 1, 'Manage Accounts');
  proc(126, 76, 8, 'Monitor & Administer');
  proc(30, 94, 2, 'Manage Subjects & Lessons');
  proc(126, 94, 3, 'Extract Document Content');
  proc(126, 112, 4, 'Generate / Reuse Materials');
  proc(30, 112, 5, 'Study & Track Progress');
  proc(30, 130, 6, 'Schedule & Remind Reviews');
  proc(126, 130, 7, 'Submit Feedback & Reports');

  // external services
  s += box(126, 150, 54, 12, 'AI PROVIDERS', { size: 2.2, weight: 'bold' });
  s += box(30, 150, 54, 12, 'SMTP EMAIL SERVICE', { size: 2.0, weight: 'bold' });

  // 8 data stores, 4 columns x 2 rows (open-ended = extra top line)
  const stores = [
    [30, 170, 'D1 USERS'], [69, 170, 'D2 SUBJECTS'], [108, 170, 'D3 LESSONS &\nDOCS'], [147, 170, 'D4 STUDY TOOLS &\nMICRO'],
    [30, 190, 'D5 REUSE &\nTOPIC DATA'], [69, 190, 'D6 QUIZ &\nPROGRESS'], [108, 190, 'D7 REVIEW\nSCHEDULE'], [147, 190, 'D8 FEEDBACK &\nREPORTS'],
  ];
  stores.forEach(([x, y, label]) => {
    s += `<rect x="${x}" y="${y}" width="33" height="14" fill="#ffffff" stroke="${C.line}" stroke-width="0.35"/>`;
    s += line(x, y + 2, x + 33, y + 2, { sw: 0.25 });
    s += txt(x + 16.5, y + 10.5, label, { size: 1.7, weight: 'bold' });
  });

  // external flows
  s += line(42, 70, 42, 76, { arrow: true }); s += txt(46, 74, 'account', { size: 1.75, anchor: 'start' });
  s += line(56, 76, 56, 70, { arrow: true }); s += txt(60, 74, 'result', { size: 1.75, anchor: 'start' });
  s += line(158, 70, 158, 76, { arrow: true }); s += txt(154, 74, 'request', { size: 1.75, anchor: 'end' });
  s += line(176, 76, 176, 70, { arrow: true }); s += txt(180, 74, 'reports', { size: 1.75, anchor: 'end' });

  // process flows
  s += dpath('M 68 64 L 88 64 L 88 100 L 84 100', { sw: 0.28, arrow: true });
  s += txt(90, 94, 'subjects / lessons', { size: 1.7, anchor: 'start' });
  s += line(42, 88, 42, 94, { arrow: true }); s += txt(46, 92, 'profile ready', { size: 1.75, anchor: 'start' });
  s += line(84, 100, 126, 100, { arrow: true }); s += txt(105, 97, 'upload', { size: 1.8 });
  s += line(153, 106, 153, 112, { arrow: true }); s += txt(157, 110, 'lesson text', { size: 1.75, anchor: 'start' });
  s += line(126, 118, 84, 118, { arrow: true }); s += txt(105, 115, 'study output', { size: 1.75 });
  s += line(42, 124, 42, 130, { arrow: true }); s += txt(46, 128, 'next lesson', { size: 1.75, anchor: 'start' });
  s += dpath('M 90 70 L 90 114 L 84 114', { sw: 0.28, arrow: true });
  s += txt(92, 110, 'answers', { size: 1.75, anchor: 'start' });
  s += dpath('M 94 70 L 94 136 L 126 136', { sw: 0.28, arrow: true });
  s += txt(96, 132, 'feedback', { size: 1.75, anchor: 'start' });

  // AI generation and reuse
  s += line(153, 124, 153, 150, { arrow: true }); s += txt(157, 140, 'prompt', { size: 1.7, anchor: 'start' });
  s += line(167, 150, 167, 124, { arrow: true }); s += txt(171, 140, 'output', { size: 1.7, anchor: 'start' });

  // reminders
  s += line(42, 142, 42, 150, { arrow: true }); s += txt(30, 146, 'reminder request', { size: 1.7, anchor: 'start' });
  s += line(56, 150, 56, 142, { arrow: true }); s += txt(60, 146, 'delivery status', { size: 1.7, anchor: 'start' });

  // process -> store links
  const link = (x1, y1, x2, y2) => s += line(x1, y1, x2, y2, { sw: 0.28, arrow: true });
  link(42, 88, 42, 170);                         // P1 -> D1
  link(96, 106, 96, 170);                        // P2 -> D2
  link(153, 106, 124, 170);                      // P3 -> D3
  link(153, 124, 163, 170);                      // P4 -> D4
  s += dpath('M 160 124 L 160 166 L 46 166 L 46 190', { sw: 0.28, arrow: true }); // P4 -> D5
  s += dpath('M 50 124 L 50 166 L 85 166 L 85 190', { sw: 0.28, arrow: true });   // P5 -> D6
  s += dpath('M 66 130 L 66 186 L 124 186 L 124 190', { sw: 0.28, arrow: true }); // P6 -> D7
  link(163, 142, 163, 190);                      // P7 -> D8
  s += dpath('M 180 88 L 183 88 L 183 197 L 180 197', { sw: 0.25, dash: '1.5 1', arrow: true });

  s += box(30, 210, 150, 40, '', { fill: C.soft, stroke: '#cbd5e1' });
  s += txt(34, 216, 'PROCESSES  1 Accounts  2 Subjects & Lessons  3 Extract Document  4 Generate/Reuse  5 Study & Track  6 Reviews  7 Feedback & Reports  8 Monitor', { size: 1.85, anchor: 'start' });
  s += txt(34, 222, 'STORES  D1 Users  D2 Subjects  D3 Lessons & Documents  D4 Study Tools & Microlearning  D5 Reuse & Topic Data', { size: 1.85, anchor: 'start' });
  s += txt(34, 228, 'D6 Quiz & Progress  D7 Review Schedule  D8 Feedback & Reports   |   External: Student, Admin, AI Provider, SMTP', { size: 1.85, anchor: 'start' });
  s += txt(34, 234, 'LEVEL 2 (inside 4): saved lookup -> similarity check -> reuse if valid -> fresh generate -> validate -> save -> log.', { size: 1.85, anchor: 'start' });
  s += txt(34, 240, 'Reuse occurs before any AI call unless the student chooses Fresh Generate.', { size: 1.85, anchor: 'start', fill: C.muted });
  s += txt(34, 246, 'Standard symbols: circle/rounded box = process, rectangle = entity, open box = data store.', { size: 1.8, anchor: 'start', fill: C.muted });
  return svg(s);
}

/* ---------------------------------- OUTPUT ----------------------------------- */
const diagrams = [
  ['context_diagram_a4.svg', contextDiagram(), 'Context Diagram'],
  ['use_case_diagram_a4.svg', useCaseDiagram(), 'Use Case Diagram'],
  ['erd_diagram_a4.svg', erd(), 'ERD'],
  ['data_flow_diagram_a4.svg', dfd(), 'Data Flow Diagram'],
];
diagrams.forEach(([name, content]) => write(name, content));

const htmlBody = diagrams
  .map(([, content, title]) => `<section class="page" aria-label="${title}">${content}</section>`)
  .join('\n');
write(
  'studimate_diagrams_a4.html',
  `<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Studimate - System Diagrams (A4 Portrait)</title>
<style>
  @page { size: A4 portrait; margin: 0; }
  * { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; background: #e2e8f0; }
  .page { width: 210mm; height: 297mm; margin: 8mm auto; background: #fff;
          box-shadow: 0 1px 8px rgba(15,23,42,.15); overflow: hidden;
          page-break-after: always; break-after: page; }
  .page:last-child { margin-bottom: 8mm; page-break-after: auto; break-after: auto; }
  svg { display: block; width: 210mm !important; height: 297mm !important; }
  @media print { html, body { background: #fff; } .page { margin: 0; box-shadow: none; } }
</style>
</head>
<body>
${htmlBody}
</body>
</html>
`
);

const mermaid = {
  'context_diagram_a4.mmd': `flowchart TB
    Student["Student"]
    Admin["Administrator"]
    System(["0. Studimate"])
    AI["AI Providers (Gemini)"]
    SMTP["SMTP Email Service"]
    Student -->|"account, profile, subjects, lessons, documents, answers, activity, feedback"| System
    System -->|"study materials, progress, recommendations, review schedules, reminders"| Student
    Admin -->|"administration requests"| System
    System -->|"usage, learning, feedback and reuse reports"| Admin
    System -->|"lesson content and prompts"| AI
    AI -->|"summaries, quizzes, flashcards, microlearning"| System
    System -->|"reminder requests"| SMTP
    SMTP -->|"delivery status"| System
`,
  'use_case_diagram_a4.mmd': `flowchart LR
    Student(("Student"))
    Admin(("Administrator"))
    subgraph S["Studimate system boundary"]
      U1["Register / Login"]
      U2["Manage Profile"]
      U3["Settings & Password"]
      U4["Manage Subjects & Lessons"]
      U5["Upload Document / Extract Text"]
      U6["Generate / Reuse Study Materials"]
      U7["Fresh Generate"]
      U8["Save Study Materials"]
      U9["Take Quiz"]
      U10["Complete Microlearning"]
      U11["View Progress & Recommendations"]
      U12["Schedule Reviews"]
      U13["Submit Feedback / Report Wrong Item"]
      U14["Manage Student Accounts"]
      U15["View Learning Progress"]
      U16["View Usage & Reuse Reports"]
      U17["Review Feedback & System Health"]
      H1["Check cache"]
      H2["Validate"]
      H3["Save Quiz Result"]
      H4["Identify item"]
    end
    Student --- U1 & U2 & U3 & U4 & U5 & U6 & U7 & U8 & U9 & U10 & U11 & U12 & U13
    Admin --- U1 & U14 & U15 & U16 & U17
    H1 -.->|"include"| U6
    H2 -.->|"include"| U6
    H3 -.->|"include"| U9
    H4 -.->|"include"| U13
    U7 -.->|"extend"| U6
`,
  'erd_diagram_a4.mmd': `erDiagram
    USERS ||--o{ SUBJECTS : owns
    SUBJECTS ||--o{ LESSONS : contains
    CONTENT_TOPIC_GROUPS ||--o{ LESSONS : groups
    LESSONS ||--o{ DOCUMENTS : has
    LESSONS ||--o{ STUDY_TOOLS : has
    LESSONS ||--o{ MICRO_UNITS : has
    LESSONS ||--o{ LESSON_EMBEDDINGS : has
    USERS ||--o{ DOCUMENTS : uploads
    USERS ||--o{ QUIZ_RESULTS : takes
    LESSONS ||--o{ QUIZ_RESULTS : assesses
    USERS ||--o{ REVIEW_SCHEDULE : owns
    LESSONS ||--o{ REVIEW_SCHEDULE : schedules
    USERS ||--o{ RECOMMENDATIONS : receives
    LESSONS ||--o{ RECOMMENDATIONS : recommends
    USERS ||--o{ MICRO_PROGRESS : records
    LESSONS ||--o{ MICRO_PROGRESS : tracks
    USERS ||--o{ FEEDBACK : submits
    USERS ||--o{ STUDY_TOOL_REPORTS : submits
    LESSONS ||--o{ STUDY_TOOL_REPORTS : reports
    USERS ||--o{ EVALUATIONS : submits
    EVALUATIONS ||--o{ EVALUATION_SCORES : contains
    USERS ||--o{ CONTENT_REUSE_LOG : reuses
    CONTENT_TOPIC_GROUPS ||--o{ CONTENT_REUSE_LOG : contextualizes
    CONTENT_REUSE_LOG ||--o{ CONTENT_REUSE_SOURCES : cites
    SUBJECTS ||--o{ COURSE_MATERIAL_INDEX : indexes
    LESSONS ||--o{ COURSE_MATERIAL_INDEX : indexes
    SUBJECTS ||--o{ COURSE_MATERIAL_CACHE : caches
    LESSONS ||--o{ COURSE_MATERIAL_CACHE : caches
`,
  'data_flow_diagram_a4.mmd': `flowchart TB
    Student["Student"]
    Admin["Administrator"]
    AI["AI Providers"]
    SMTP["SMTP Email Service"]
    P1["1. Manage Accounts"]
    P2["2. Manage Subjects & Lessons"]
    P3["3. Extract Document Content"]
    P4["4. Generate / Reuse Materials"]
    P5["5. Study & Track Progress"]
    P6["6. Schedule & Remind Reviews"]
    P7["7. Submit Feedback & Reports"]
    P8["8. Monitor & Administer"]
    D1[("D1 Users")]
    D2[("D2 Subjects")]
    D3[("D3 Lessons & Documents")]
    D4[("D4 Study Tools & Microlearning")]
    D5[("D5 Reuse & Topic Data")]
    D6[("D6 Quiz & Progress")]
    D7[("D7 Review Schedule")]
    D8[("D8 Feedback & Reports")]
    Student -->|"account"| P1
    P1 -->|"result"| Student
    Student -->|"subjects / lessons"| P2
    P2 -->|"upload"| P3
    P3 -->|"lesson text"| P4
    P4 -->|"prompt"| AI
    AI -->|"output"| P4
    P4 -->|"study output"| P5
    P5 -->|"answers"| P6
    P6 -->|"reminder request"| SMTP
    SMTP -->|"delivery status"| P6
    P1 <-->|"read / write"| D1
    P2 <-->|"read / write"| D2
    P3 <-->|"read / write"| D3
    P4 <-->|"read / write"| D4
    P4 <-->|"saved lookup and reuse"| D5
    P5 <-->|"read / write"| D6
    P6 <-->|"read / write"| D7
    P7 -->|"save report"| D8
    Admin -->|"request"| P8
    P8 -->|"reports"| Admin
`,
};
Object.entries(mermaid).forEach(([name, content]) => write(name, content));

console.log('Generated 4 diagrams: centred table-style context, no Guest, 20 ERD links, 8-process DFD.');
