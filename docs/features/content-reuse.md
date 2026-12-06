# Content Reuse Setup

Apply the additive schema changes from the project root:

```powershell
php database/migrations/migrate_content_reuse.php
php database/migrations/migrate_user_courses.php
php database/migrations/migrate_admin_analytics.php
```

Install parser dependencies with Composer after enabling PHP ZIP:

```powershell
composer install
```

The project locks `smalot/pdfparser` for PDF text extraction. DOCX and PPTX text is read from bounded OOXML parts using PHP ZIP and XML support. Legacy `.ppt` requires LibreOffice; set `STUDIMATE_LIBREOFFICE` to its executable path. Original files are stored in the protected `uploads/` directory by default. To use another private writable directory, set `STUDIMATE_PRIVATE_STORAGE` in the PHP process environment.

AI generation happens only after an explicit output request. Set `GEMINI_API_KEY` in the server environment to enable it. Uploading or saving a lesson does not generate study tools.

Semantic reuse first checks normalized content hashes, then compares existing embeddings. Set `STUDIMATE_EMBEDDING_URL` to a loopback Ollama-compatible endpoint (for example `http://127.0.0.1:11434/api/embed`) and optionally set `STUDIMATE_EMBEDDING_MODEL`. Existing embeddings are reused by source hash and model; identical sources do not trigger duplicate embedding requests. `CONTENT_REUSE_SAME_THRESHOLD` and `CONTENT_REUSE_SIMILAR_THRESHOLD` configure the defaults (0.90 and 0.75). Same-level matches reuse saved outputs; similar matches are logged and generation uses novel stored chunks when available.

The admin sidebar includes Content Reuse, Course Progress, and Attempt Progress reports after the migrations run. Reports show aggregate metrics and lesson titles only; student lesson body text is not included.