# Studimate system diagrams (A4 portrait)

Four simple, easy-to-read diagrams on **A4 portrait (210 x 297 mm)** pages. Each diagram is drawn inside a plain 158 x 223 mm frame (= 3/4 of A4), centred with **26 mm left/right** and **37 mm top/bottom** margins, so every side exceeds 1 inch (25.4 mm).

| # | Diagram | SVG | Editable Mermaid |
|---|---------|-----|------------------|
| 1 | Context diagram (Level 0) | `context_diagram_a4.svg` | `context_diagram_a4.mmd` |
| 2 | Use case diagram | `use_case_diagram_a4.svg` | `use_case_diagram_a4.mmd` |
| 3 | Entity relationship diagram | `erd_diagram_a4.svg` | `erd_diagram_a4.mmd` |
| 4 | Data flow diagram (Level 1) | `data_flow_diagram_a4.svg` | `data_flow_diagram_a4.mmd` |

## Print / use

- **Ready to print:** open `studimate_diagrams_a4_fixed.pdf` (newest; includes the 8 DFD process boxes) and print at 100% (no "fit to page"). It contains 4 A4-portrait pages.
- **If your viewer shows an old/cut version:** close it and open one of the single-page files instead: `page1_context.pdf`, `page2_use_case.pdf`, `page3_erd.pdf`, `page4_data_flow.pdf`. Regenerate them with `python docs/diagrams/split_pdf.py`.
- **Browser version:** open `studimate_diagrams_a4.html` and choose Print / Save as PDF. The `@page` rule is set to A4 portrait.
- **Single diagram:** open any `*_a4.svg` directly in a browser, then print.

## Regenerate / edit

```powershell
node docs/diagrams/generate.js
node docs/diagrams/layout-check.js
```

- `generate.js` builds all four SVGs, the combined HTML, and the Mermaid sources.
- `svg-lib.js` holds the shared drawing helpers and the A4 frame.
- `layout-check.js` checks that no text leaves the frame and that no two labels overlap.
- The older landscape files (`context_diagram.svg`, `context_diagram.html`) and the `.drawio` files in `docs/` were left unchanged.

## What is shown

- **Context:** Studimate centred as one table-style box with `0` in its own cell; four external entities (Student, Administrator, AI Providers, SMTP Email Service) and a labelled flow key.
- **Use case:** only Student and Administrator actors; 17 use cases in four groups; `include` helpers for Check Cache, Validate Output, Save Quiz Result and Identify Study Item; `extend` for Fresh Generate. Guest was removed.
- **ERD:** 20 core tables with PK/FK markers and 1:N arrows, including USERS-to-DOCUMENTS/reuse log, LESSONS-to-quiz/micro-review/recommendation/report links, topic groups, reuse sources and material index/cache.
- **DFD:** eight numbered processes, eight data stores, four external entities/services, corrected labelled flows, and a Level 2 mini-summary of the AI generation/reuse rule.
