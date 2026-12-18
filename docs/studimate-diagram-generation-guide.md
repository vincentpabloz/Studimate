# Studimate Diagram Generation Guide

Use this file to generate diagrams for the manuscript. The copy/paste prompts are intended for draw.io or an AI diagram generator. The Mermaid diagrams are editable/reference views. The DFD prompt and updated DFD set are also maintained in `studimate-data-flow-diagrams.md`.

## Draw.io files

- [Context, Use Case, and ERD Draw.io diagram](/C:/xampp/htdocs/studimate-main/docs/studimate-context-use-case-erd.drawio) - editable .drawio file containing three pages: Context Diagram, Use Case Diagram, and ERD.
- [Data Flow Draw.io diagrams](/C:/xampp/htdocs/studimate-main/docs/studimate-data-flow-diagrams.drawio) - existing DFD Draw.io pages.

## Copy-paste Prompt: Updated Data Flow Diagram

Create a professional Data Flow Diagram for an academic manuscript based on the following system.

Studimate is a PHP/MySQL web-based study platform. External entities are Student, Administrator, AI Providers, and SMTP Email Service. The system manages accounts and profiles; subjects and lessons; uploaded documents and extracted text; summaries, quizzes, flashcards, and microlearning; saved and cached study materials; exact or similar-content reuse; fresh AI generation; quiz attempts and microlearning progress; recommendations and review schedules; feedback and wrong-item reports; reminders; and administrator usage and learning reports.

Before an AI call, show that the system checks saved/cached study materials and exact or similar lesson content. If reusable material is valid and the user did not request Fresh Generate, use that material. Otherwise call AI providers, validate the output, save it, and record a generated or reused event.

Create:

1. Level 0/Context DFD showing Studimate as one process, external entities, and major data flows.
2. Level 1 DFD showing processes 1 to 8: Manage Accounts; Manage Subjects and Lessons; Extract Document Content; Generate or Reuse Study Materials; Study and Track Progress; Schedule and Remind Reviews; Submit Feedback and Reports; Monitor and Administer.
3. Level 2 DFD for AI Generation and Reuse, with saved/cached lookup, similarity lookup, reuse, fresh generation, validation, save, and analytics logging.

Use standard DFD symbols: rounded rectangles or circles for processes, rectangles for external entities, open-ended rectangles or parallel lines for data stores. Label every arrow. Do not mix UML use-case symbols or database schema symbols into the DFD. Use a clean left-to-right or top-to-bottom layout, sufficient whitespace, consistent numbering, and a legend. Suggested data stores are Users; Subjects; Lessons and Documents; Study Tools and Microlearning; Reuse and Topic Data; Quiz and Learning Progress; Review Schedule; Feedback and Reports.

## Updated DFD Reference

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph Entities["External Entities"]
        Student["Student"]
        Admin["Administrator"]
        AI["AI Providers"]
        Email["SMTP Email Service"]
    end

    subgraph System["Studimate"]
        P1["1. Manage Accounts"]
        P2["2. Manage Lessons"]
        P3["3. Generate or Reuse Materials"]
        P4["4. Track Learning"]
        P5["5. Manage Reviews"]
        P6["6. Manage Reports"]
    end

    subgraph Stores["Data Stores"]
        Users[("Users")]
        Lessons[("Lessons and Documents")]
        Materials[("Study Materials")]
        Reuse[("Reuse and Topic Data")]
        Progress[("Quiz and Progress")]
        Reports[("Feedback and Reports")]
    end

    Student -->|"account and lesson requests"| P1
    P1 -->|"account result"| Student
    P1 -->|"read and write"| Users
    Student -->|"subject and lesson data"| P2
    P2 -->|"lesson and document data"| Lessons
    Lessons -->|"lesson text"| P3
    P3 -->|"saved lookup and reuse"| Reuse
    P3 -->|"prompt if no reusable output"| AI
    AI -->|"fresh output"| P3
    P3 -->|"save material"| Materials
    P3 -->|"reuse analytics"| Reuse
    P3 -->|"study output"| Student
    Student -->|"answers and activity"| P4
    P4 -->|"save progress"| Progress
    P4 -->|"next lesson and review"| P5
    P5 -->|"reminder request"| Email
    Email -->|"delivery status"| P5
    Student -->|"feedback and wrong-item report"| P6
    P6 -->|"save report"| Reports
    Admin -->|"admin request"| P6
    P6 -->|"usage and learning report"| Admin
```

## Copy-paste Prompt: Context Diagram

Create a Level 0 Context Diagram for the Studimate manuscript. Put "Studimate" as one central process/system. Connect four external entities: Student, Administrator, AI Providers, and SMTP Email Service. Show major bidirectional flows: Student to Studimate (account/profile, subjects/lessons/documents, generate requests, quiz answers, microlearning activity, feedback, wrong-item reports); Studimate to Student (study materials, progress, recommendations, review schedules, reminder notices); Administrator to Studimate (administration/report requests); Studimate to Administrator (usage, learning, feedback, and reuse reports); Studimate to AI Providers (lesson content and prompts); AI Providers to Studimate (summaries, quizzes, flashcards, microlearning units); Studimate to SMTP (reminder requests); SMTP to Studimate (delivery status). Use standard Context Diagram symbols and label all flows.

## Context Diagram Reference

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart LR
    Student["Student"]
    Admin["Administrator"]
    Studimate["Studimate"]
    AI["AI Providers"]
    Email["SMTP Email Service"]

    Student -->|"account and lesson data"| Studimate
    Studimate -->|"study outputs and progress"| Student
    Admin -->|"administration requests"| Studimate
    Studimate -->|"usage and learning reports"| Admin
    Studimate -->|"prompts and lesson content"| AI
    AI -->|"generated study materials"| Studimate
    Studimate -->|"reminder request"| Email
    Email -->|"delivery status"| Studimate
```

## Copy-paste Prompt: Use Case Diagram

Create a UML Use Case Diagram for Studimate. Actors: Student and Administrator. The Student use cases are Register; Login and Logout; Manage Profile; Manage Subjects; Manage Lessons; Upload Document and Extract Text; Generate or Reuse Summary, Quiz, Flashcards or Microlearning; Fresh Generate; Save Study Materials; Take Quiz; Complete Microlearning; View Progress and Recommendations; Schedule Reviews; Submit Feedback; Report Wrong Quiz or Flashcard Item. The Administrator use cases are Login; Manage Student Accounts; View Learning Progress; View Usage and AI Trends; View Content Reuse Reports; Review Feedback and Wrong-Item Reports; View System Health and Activity.

Show include relationships: Generate Study Materials includes Check Saved and Cached Output and includes Validate Output; Fresh Generate extends Generate Study Materials; Take Quiz includes Save Quiz Result; Submit Wrong-Item Report includes Identify Study Item. Show Student and Administrator sharing authentication. Keep the diagram readable and group use cases by Account, Learning Content, Progress, and Administration.

## Use Case Diagram Reference

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    Student(("Student"))
    Admin(("Administrator"))

    subgraph Account["Account Use Cases"]
        U1["Register"]
        U2["Login and Logout"]
        U3["Manage Profile"]
        U4["Manage Subjects and Lessons"]
    end

    subgraph Learning["Learning Use Cases"]
        U5["Upload Document"]
        U6["Generate or Reuse Materials"]
        U7["Fresh Generate"]
        U8["Save Study Materials"]
        U9["Take Quiz"]
        U10["Complete Microlearning"]
        U11["View Progress and Recommendations"]
        U12["Report Wrong Item"]
        U13["Submit Feedback"]
    end

    subgraph AdminUse["Administration Use Cases"]
        U14["Manage Student Accounts"]
        U15["View Learning Progress"]
        U16["View Usage and Reuse Reports"]
        U17["Review Feedback and Reports"]
        U18["View System Health"]
    end

    Student --> U1
    Student --> U2
    Student --> U3
    Student --> U4
    Student --> U5
    Student --> U6
    U7 -.->|"extends"| U6
    Student --> U8
    Student --> U9
    Student --> U10
    Student --> U11
    Student --> U12
    Student --> U13

    Admin --> U2
    Admin --> U14
    Admin --> U15
    Admin --> U16
    Admin --> U17
    Admin --> U18
```

## Copy-paste Prompt: ERD

Create a professional Entity Relationship Diagram for the Studimate MySQL database. Include core entities and relationships. Users create Subjects; Subjects contain Lessons; Lessons contain Documents and Uploaded Text processing data; Lessons have Study Tools, Micro Units, Quiz Results, Recommendations, Review Schedules, and Lesson Embeddings. Users take Quiz Results, complete Micro Progress, receive Recommendations, submit Feedback and Wrong-Item Reports, and have Evaluations. Evaluations have Evaluation Scores. Content Topic Groups relate Lessons for reuse matching. Content Reuse Log records generated and reused events and has Content Reuse Sources. Course and material indexes/caches connect subjects, lessons, and generated materials. Show primary keys, foreign keys, cardinalities, and important attributes.

Use standard crow-foot notation. Keep the diagram readable in A4/letter landscape. Omit implementation-only cache/file-system fields if they would make the schema overly crowded, but include Course Material Index and Course Material Cache if space permits.

## ERD Reference

```mermaid
erDiagram
    USERS ||--o{ SUBJECTS : creates
    SUBJECTS ||--o{ LESSONS : contains
    LESSONS ||--o{ DOCUMENTS : has
    USERS ||--o{ DOCUMENTS : uploads
    LESSONS ||--o{ STUDY_TOOLS : has
    LESSONS ||--o{ MICRO_UNITS : has
    USERS ||--o{ MICRO_PROGRESS : records
    LESSONS ||--o{ MICRO_PROGRESS : tracks
    USERS ||--o{ QUIZ_RESULTS : takes
    LESSONS ||--o{ QUIZ_RESULTS : assessed_by
    USERS ||--o{ REVIEW_SCHEDULES : owns
    LESSONS ||--o{ REVIEW_SCHEDULES : scheduled_for
    USERS ||--o{ RECOMMENDATIONS : receives
    LESSONS ||--o{ RECOMMENDATIONS : recommends
    USERS ||--o{ FEEDBACK : submits
    USERS ||--o{ STUDY_TOOL_REPORTS : submits
    LESSONS ||--o{ STUDY_TOOL_REPORTS : reported_in
    USERS ||--o{ EVALUATIONS : submits
    EVALUATIONS ||--o{ EVALUATION_SCORES : contains
    CONTENT_TOPIC_GROUPS ||--o{ LESSONS : groups
    LESSONS ||--o{ LESSON_EMBEDDINGS : has
    CONTENT_REUSE_LOG ||--o{ CONTENT_REUSE_SOURCES : has
    COURSE_MATERIAL_INDEX }o--|| SUBJECTS : indexes
    COURSE_MATERIAL_INDEX }o--|| LESSONS : indexes

    USERS {
        int id PK
        string name
        string email
        string role
        string major
    }
    SUBJECTS {
        int id PK
        int user_id FK
        string subject_name
    }
    LESSONS {
        int id PK
        int subject_id FK
        int topic_group_id FK
        string title
        string content_hash
        int version
    }
    DOCUMENTS {
        int id PK
        int user_id FK
        int subject_id FK
        int lesson_id FK
        string original_filename
    }
    STUDY_TOOLS {
        int id PK
        int lesson_id FK
        string type
        string generation_key
    }
    MICRO_UNITS {
        int id PK
        int lesson_id FK
        int source_version
        string units
    }
    MICRO_PROGRESS {
        int id PK
        int user_id FK
        int lesson_id FK
        int unit_index
    }
    QUIZ_RESULTS {
        int id PK
        int user_id FK
        int lesson_id FK
        int score
        int total
        float percentage
    }
    REVIEW_SCHEDULES {
        int id PK
        int user_id FK
        int lesson_id FK
        date next_review_date
    }
    RECOMMENDATIONS {
        int id PK
        int user_id FK
        int lesson_id FK
        int priority
    }
    FEEDBACK {
        int id PK
        int user_id FK
        string category
        string status
    }
    STUDY_TOOL_REPORTS {
        int id PK
        int user_id FK
        int lesson_id FK
        string tool_type
        int item_index
    }
    EVALUATIONS {
        int id PK
        int user_id FK
        string respondent_type
    }
    EVALUATION_SCORES {
        int evaluation_id PK_FK
        string item_key PK
        int score
    }
    CONTENT_TOPIC_GROUPS {
        int id PK
        int original_lesson_id
        int original_user_id
        string title
    }
    LESSON_EMBEDDINGS {
        int id PK
        int lesson_id FK
        string source_hash
        string embedding_json
    }
    CONTENT_REUSE_LOG {
        int id PK
        int topic_group_id FK
        string tool_type
        string event
        string match_type
    }
    CONTENT_REUSE_SOURCES {
        int id PK
        int reuse_log_id FK
        int topic_group_id FK
        string source_status
    }
    COURSE_MATERIAL_INDEX {
        int id PK
        int course_id FK
        int topic_id FK
        string material_type
    }
```

## Schema-Aligned Core ERD Reference

This view covers the main entities in `database/schema.sql` and `studimate_schema_admin_only.sql`. Optional document chunking and implementation/cache tables can be omitted from a simplified manuscript ERD.

```mermaid
erDiagram
    USERS ||--o{ SUBJECTS : owns
    SUBJECTS ||--o{ LESSONS : contains
    LESSONS ||--o{ DOCUMENTS : "source of"
    USERS ||--o{ DOCUMENTS : uploads
    LESSONS ||--o{ LESSON_EMBEDDINGS : has
    LESSONS ||--o{ STUDY_TOOLS : generates
    LESSONS ||--o{ MICRO_UNITS : generates
    USERS ||--o{ MICRO_PROGRESS : completes
    LESSONS ||--o{ MICRO_PROGRESS : tracks
    USERS ||--o{ QUIZ_RESULTS : takes
    LESSONS ||--o{ QUIZ_RESULTS : assesses
    USERS ||--o{ REVIEW_SCHEDULE : owns
    LESSONS ||--o{ REVIEW_SCHEDULE : schedules
    USERS ||--o{ RECOMMENDATIONS : receives
    LESSONS ||--o{ RECOMMENDATIONS : recommends
    USERS ||--o{ FEEDBACK : submits
    USERS ||--o{ STUDY_TOOL_REPORTS : submits
    LESSONS ||--o{ STUDY_TOOL_REPORTS : reports
    USERS ||--o{ EVALUATIONS : submits
    EVALUATIONS ||--o{ EVALUATION_SCORES : contains
    USERS ||--o{ CONTENT_REUSE_LOG : reuses
    CONTENT_TOPIC_GROUPS ||--o{ LESSONS : groups
    CONTENT_TOPIC_GROUPS ||--o{ CONTENT_REUSE_LOG : contextualizes
    CONTENT_REUSE_LOG ||--o{ CONTENT_REUSE_SOURCES : cites
    SUBJECTS ||--o{ COURSE_MATERIAL_INDEX : indexes
    LESSONS ||--o{ COURSE_MATERIAL_INDEX : indexes
    SUBJECTS ||--o{ COURSE_MATERIAL_CACHE : caches
    LESSONS ||--o{ COURSE_MATERIAL_CACHE : caches

    USERS {
        int id PK
        string name
        string email
        string role
        string major
    }
    SUBJECTS {
        int id PK
        int user_id FK
        string subject_name
        string subject_code
    }
    LESSONS {
        int id PK
        int subject_id FK
        int topic_group_id FK
        string title
        string raw_text
        string content_hash
        int version
    }
    DOCUMENTS {
        int id PK
        int user_id FK
        int subject_id FK
        int lesson_id FK
        string original_filename
        string storage_path
    }
    STUDY_TOOLS {
        int id PK
        int lesson_id FK
        string type
        string content
        string generation_key
    }
    MICRO_UNITS {
        int id PK
        int lesson_id FK
        int source_version
        int unit_count
        string units
    }
    MICRO_PROGRESS {
        int id PK
        int user_id FK
        int lesson_id FK
        int unit_index
        boolean is_correct
    }
    QUIZ_RESULTS {
        int id PK
        int user_id FK
        int lesson_id FK
        int score
        int total
        decimal percentage
    }
    REVIEW_SCHEDULE {
        int id PK
        int user_id FK
        int lesson_id FK
        date next_review_date
        int interval_days
    }
    RECOMMENDATIONS {
        int id PK
        int user_id FK
        int lesson_id FK
        string reason
        int priority
    }
    FEEDBACK {
        int id PK
        int user_id FK
        string subject
        string category
        string status
    }
    STUDY_TOOL_REPORTS {
        int id PK
        int user_id FK
        int lesson_id FK
        string tool_type
        int item_index
    }
    LESSON_EMBEDDINGS {
        int id PK
        int lesson_id FK
        string source_hash
        string model
    }
    CONTENT_TOPIC_GROUPS {
        int id PK
        int original_lesson_id
        int original_user_id
        string title
    }
    CONTENT_REUSE_LOG {
        int id PK
        int topic_group_id FK
        int reusing_user_id FK
        string tool_type
        string match_type
        string event
    }
    CONTENT_REUSE_SOURCES {
        int id PK
        int reuse_log_id FK
        int source_lesson_id FK
        string source_status
    }
    EVALUATIONS {
        int id PK
        int user_id FK
        string respondent_type
        string comments
    }
    EVALUATION_SCORES {
        int evaluation_id PK_FK
        string item_key PK
        string characteristic
        int score
    }
    COURSE_MATERIAL_INDEX {
        int id PK
        int course_id FK
        int topic_id FK
        string storage_table
        int material_id
    }
    COURSE_MATERIAL_CACHE {
        int id PK
        int course_id FK
        int topic_id FK
        string content_key
        string storage_table
    }
```
