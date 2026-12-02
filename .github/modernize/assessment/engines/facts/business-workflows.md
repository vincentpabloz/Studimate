# Core Business Workflows

StudiMate helps students organize course materials, turn lessons into study aids, and improve retention through quizzes, microlearning, progress tracking, and scheduled review.

## Domain Entities

| Entity | Service / Bounded Context | Description | Key Relationships |
|---|---|---|---|
| User | Identity and Access | Student or administrator account and preferences | Owns subjects, activity, review schedules, and results |
| Subject | Learning Organization | A student's course or study area | Groups lessons and uploaded documents |
| Lesson | Learning Content | A normalized, versioned unit of study | Belongs to a subject; is the source for study tools and progress |
| Document | Learning Content | Original uploaded learning material and storage metadata | Belongs to a user and subject; may be linked to a lesson |
| Knowledge Chunk | Learning Content | Reusable extracted text segment | Linked to documents and lesson versions |
| Study Tool | Study Assistance | Generated summary, quiz, or flashcards for a lesson | Derived from a lesson content hash and version |
| Quiz Result | Assessment | A student's scored quiz attempt | Connects a user to a lesson and informs review timing |
| Review Schedule | Retention | The next planned review date and interval | Connects a user to a lesson |
| Recommendation | Learning Guidance | A prioritized prompt to revisit a lesson | Connects a user to a lesson |
| Micro Unit / Progress | Microlearning | Short lesson unit and a student's answer history | Units derive from lessons; progress connects user, lesson, and unit |
| Activity Log | Operations and Audit | Records generated-tool, admin, and reminder activity | Optionally associated with a user |
| Evaluation / Score | Product Feedback | Student or expert evaluation and item scores | Evaluation belongs to a user and contains scores |

## Service-to-Domain Mapping

| Service | Domain Context | Owned Entities | External Dependencies |
|---|---|---|---|
| PHP web application (`modules/`, `includes/`) | Identity, learning content, study assistance, assessment, retention, administration | All application records; modules are PHP pages/handlers rather than independently deployed services | MariaDB through PDO; Gemini for generated study outputs and microlearning; PHPMailer/SMTP for email |
| Scheduled reminder command (`cron/send_reminders.php`) | Retention and Notifications | Reads user preferences and review schedules; updates reminder markers and activity | Shared MariaDB and SMTP |

The application is a PHP monolith backed by one MariaDB database, not a set of independently communicating services. The SQL schema stores relationship IDs but does not declare foreign-key constraints; relationships in this document are inferred from the application queries and ID columns.

## Primary Workflows

### Workflow 1: Learning Material to Study and Review

1. A student signs in and selects a subject they own.
2. The student uploads a PDF, DOCX, PPT, or PPTX. The upload handler checks the session/CSRF token, subject ownership, file size (up to 20 MB), extension, MIME type, and file signature before saving the file in private storage. Office archive expansion is capped at 40 MB and extracted text at 2 MB.
3. StudiMate extracts and normalizes readable text, splits it into chunks, and checks for existing lesson/content hashes. It creates a lesson or links the document to matching lesson content, then records document and chunk metadata in MariaDB.
4. The student requests an explanation, quiz, or flashcards. StudiMate reuses a current version/hash-matched result when available; otherwise it asks Gemini to generate the selected output. Generated output is staged for the session and saved to the lesson only after the student chooses to save it.
5. The student opens the saved quiz. StudiMate verifies lesson ownership and retake eligibility, grades submitted answers on the server, and stores the result.
6. The result determines the next review interval: below 50% is 1 day, 50% through 79% is 3 days, and 80% or higher is 7 days. StudiMate upserts the review schedule and creates or updates a recommendation when the score is below 60%; otherwise, it removes the recommendation for that lesson.
7. The student reviews the lesson from the study page or schedule. Progress and due items appear in the dashboard and progress views.

### Workflow 2: Due Review Reminder

The command-line reminder job selects due reviews for users who have review notifications enabled and have not already been reminded for the current due date. It groups lessons into emails, creates an unsubscribe token when needed, sends the email, marks successful reminders, and logs success or failure. A dry-run mode reports recipients without sending mail.

### Workflow 3: Account and Administration

Students can register, sign in, reset passwords, and manage account settings. When a signed-in user chooses to log out, the application asks for confirmation before ending the session. On mobile layouts, students and administrators can open their navigation menus using the menu button. The application refreshes a signed-in user's active status and role from the database on requests; deactivated users are signed out, and administrators are routed to administrator pages. Administrator actions include user and role management, activity review, and usage trends.

## Cross-Service Data Flows

There are no inter-service calls inside StudiMate. PHP modules read and write a shared MariaDB database using PDO. Uploaded binaries are stored in a private filesystem directory; database records keep the storage path and document metadata. Extracted content is normalized and represented by content hashes and reusable chunks. Study-output generation calls Gemini only when a suitable cached result is not available. The reminder command reads the same review/user records as the web application and sends mail through SMTP.

## Business Workflow Sequence

<!-- mermaid-checked: every participant uses `participant Id as "Label"`, no \n in aliases/messages/notes, every alt/opt/loop closed by end, no `:` inside any alias -->
```mermaid
sequenceDiagram
    participant Student as "Student"
    participant App as "StudiMate PHP App"
    participant Files as "Private File Storage"
    participant DB as "MariaDB"
    participant AI as "Gemini AI"

    Student->>App: Sign in
    App->>DB: Check account credentials and status
    DB-->>App: Return account and role
    App-->>Student: Show student dashboard
    Student->>App: Upload material for an owned subject
    App->>DB: Verify subject ownership
    DB-->>App: Confirm ownership
    App->>App: Validate file and extract normalized text
    alt File invalid or text unreadable
        App-->>Student: Show upload error
    else Material is readable
        App->>Files: Store original file privately
        Files-->>App: Return stored file path
        App->>DB: Check lesson and chunk hashes
        alt Matching lesson exists
            DB-->>App: Return matching lesson
            App->>DB: Link document and chunks to existing content
        else New lesson content
            DB-->>App: No matching lesson
            App->>DB: Save lesson, document, and reusable chunks
        end
        DB-->>App: Confirm saved content
        App-->>Student: Show lesson in the subject
        Student->>App: Request a summary, quiz, or flashcards
        App->>DB: Look up output for current lesson version
        alt Current output is cached
            DB-->>App: Return saved output
            App-->>Student: Show existing saved output
        else Output needs generation
            App->>AI: Generate study output from lesson text
            alt Generation succeeds
                AI-->>App: Return generated output
                App->>App: Stage output for explicit student save
                App-->>Student: Show preview and save option
                Student->>App: Save generated output
                App->>DB: Save output for lesson version
                DB-->>App: Confirm saved output
            else AI is unavailable or generation fails
                AI-->>App: Return generation error
                App-->>Student: Show generation error
            end
        end
        Student->>App: Start a saved quiz
        App->>DB: Check quiz and latest retake time
        DB-->>App: Return quiz and eligibility
        alt Retake is not yet eligible
            App-->>Student: Show next eligible retake time
        else Retake is eligible
            Student->>App: Submit quiz answers
            App->>App: Grade answers and calculate review interval
            App->>DB: Save result and upsert review schedule
            alt Score is below 60 percent
                App->>DB: Upsert lesson recommendation
            else Score meets or exceeds 60 percent
                App->>DB: Remove lesson recommendation
            end
            DB-->>App: Confirm result and review updates
            App-->>Student: Show score and next review date
        end
    end
```

## Business Rules & Decision Logic

- **Account access:** Registration requires a valid email and a password of at least 8 characters; duplicate email addresses are rejected. Student-owned subjects and lessons are checked before their content is accessed or changed.
- **Document intake:** Only supported PDF, DOCX, PPT, and PPTX files are accepted. Uploads are limited to 20 MB, Office archive expansion to 40 MB, and extracted text to 2 MB. Office archives are checked, unreadable content is rejected, and the uploaded binary is stored privately.
- **Content reuse and freshness:** Content hashes deduplicate matching material and reusable chunks. Study outputs are tied to the source lesson hash/version; stale outputs are not treated as current.
- **Generated output persistence:** New AI output is staged temporarily and requires an explicit save. Current outputs may be reused from the database rather than regenerated.
- **Quiz integrity and lifecycle:** The server grades answers against the saved quiz. Retakes are blocked until the saved next-retake time. Score bands of under 50%, 50-79%, and 80% or more set intervals of 1, 3, and 7 days respectively.
- **Recommendation decision:** Scores below 60% create or update a recommendation; scores at or above 60% remove the recommendation for that user and lesson.
- **Microlearning:** Unit content is associated with a lesson source version. Answers are checked on the server; progress preserves a previously correct result and increments attempt counts.
- **Reminder eligibility:** Only enabled review reminders due on or before today are selected. A lesson is not emailed again for the same due date after successful delivery. Users can unsubscribe.
- **Operational controls:** State-changing forms and JSON actions use session/CSRF checks. Database transactions are used for document ingestion, saving generated outputs, and recording quiz outcomes.

> Note: The primary student workflow is traced through the PHP handlers and schema. The schema contains no declared foreign keys; referential behavior is implemented through application queries and writes.
