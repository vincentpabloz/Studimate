# StudiMate Functional Decomposition Diagram

This functional decomposition diagram (FDD) breaks StudiMate into its major user-facing and supporting capabilities. It reflects the PHP pages/handlers and the database tables in [`database/12-01-26 schema.sql`](../database/12-01-26%20schema.sql); it is a functional hierarchy, not a deployment or data-flow architecture diagram.

Editable diagrams.net file: [system-functional-decomposition.drawio](system-functional-decomposition.drawio).
The companion [system architecture and requirements analysis diagrams](studimate-system-diagrams.drawio) are also available as editable Draw.io pages.

```mermaid
flowchart TD
    System["StudiMate System"]

    System --> Identity["1. Identity and Access"]
    Identity --> Register["Register and authenticate"]
    Identity --> Recovery["Reset or change password"]
    Identity --> Roles["Enforce student and administrator access"]
    Identity --> Profile["Manage profile and notification preferences"]

    System --> Content["2. Learning Content Management"]
    Content --> Subjects["Create, update, list, and delete subjects"]
    Content --> Upload["Upload and validate learning material"]
    Content --> Extract["Extract, normalize, hash, and chunk content"]
    Content --> Organize["Create or reuse lessons and link source documents"]
    Content --> Download["Download authorized original documents"]

    System --> Study["3. Study Assistance"]
    Study --> Generate["Generate summaries, quizzes, and flashcards"]
    Study --> Reuse["Reuse outputs by content hash and lesson version"]
    Study --> Save["Preview and explicitly save generated outputs"]
    Study --> Practice["Read summaries, take quizzes, and use flashcards"]
    Study --> Micro["Generate short microlearning units"]
    Study --> MicroProgress["Check answers and persist unit progress"]

    System --> Assess["4. Assessment and Retention"]
    Assess --> Grade["Validate and grade quiz answers on the server"]
    Assess --> Result["Record quiz score and attempt history"]
    Assess --> Review["Calculate next review interval and schedule"]
    Assess --> Recommend["Create or clear low-score recommendations"]
    Assess --> Progress["View study progress, trends, and due items"]

    System --> Notify["5. Notifications"]
    Notify --> Due["Find due reviews and apply user preferences"]
    Notify --> Email["Send grouped review reminder emails"]
    Notify --> Unsubscribe["Manage review-email opt-out"]

    System --> Admin["6. Administration and Feedback"]
    Admin --> Users["Manage users, roles, and account status"]
    Admin --> AdminReports["Review activity, health, and usage trends"]
    Admin --> Evaluation["Collect evaluation responses and scores"]

    System --> Platform["7. Shared Platform Capabilities"]
    Platform --> Persistence["Persist application records in MariaDB"]
    Platform --> FileStorage["Store original documents privately"]
    Platform --> AIProvider["Call Gemini for generated learning content"]
    Platform --> MailProvider["Send email through SMTP"]
    Platform --> Audit["Record selected AI, admin, and reminder activity"]
```

## Functional Areas and Source Mapping

| FDD area | Main implementation locations | Principal schema records |
|---|---|---|
| Identity and access | `index.php`, `register.php`, `forgot_password.php`, `reset_password.php`, `change_temporary_password.php`, `config/db.php` | `users`, `password_resets` |
| Learning content management | `modules/subjects.php`, `modules/lessons.php`, `modules/upload_document.php`, `modules/download_document.php`, `includes/document_extractor.php` | `subjects`, `lessons`, `documents`, `document_chunks`, `knowledge_chunks`, `lesson_chunks` |
| Study assistance | `modules/ai_tools.php`, `modules/study.php`, `modules/micro.php`, `modules/save_quiz.php`, `modules/save_micro.php`, `includes/study_helpers.php`, `includes/micro_helpers.php`, `includes/embedding_helpers.php` | `study_tools`, `combined_study_tools`, `lesson_embeddings`, `micro_units`, `micro_progress`, `quiz_results` |
| Assessment and retention | `modules/save_quiz.php`, `modules/schedule.php`, `modules/progress.php`, `modules/recommendations.php`, `includes/quiz_retake.php` | `quiz_results`, `review_schedule`, `recommendations` |
| Notifications | `cron/send_reminders.php`, `unsubscribe.php`, `includes/mail_helpers.php` | `users`, `review_schedule`, `activity_log` |
| Administration and feedback | `modules/admin*.php`, `modules/admin_*`, `modules/evaluate.php` | `users`, `activity_log`, `evaluations`, `evaluation_scores` |
| Shared platform capabilities | `config/db.php`, `config/env.php`, `includes/admin_helpers.php` | Shared MariaDB schema; private filesystem and external Gemini/SMTP integrations |

The schema represents relationships through IDs but does not declare foreign-key constraints. The PHP application verifies ownership and coordinates related writes. See [Core Business Workflows](../.github/modernize/assessment/engines/facts/business-workflows.md) for the end-to-end student workflow.
