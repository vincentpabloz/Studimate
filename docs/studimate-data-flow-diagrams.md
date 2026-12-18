# Updated Studimate Data Flow Diagrams

These diagrams describe the current Studimate system, including account management, lesson and document processing, AI reuse and fresh generation, learning progress, reports, reminders, and administrator monitoring.

## Manuscript copy/paste DFD prompt

Create a professional Data Flow Diagram set for an academic manuscript about Studimate, a PHP/MySQL web-based study platform. Use standard DFD notation: rounded rectangles or circles for processes, rectangles for external entities, and open-ended rectangles or parallel lines for data stores. Label every flow; do not use UML use-case or database-entity symbols in the DFD.

Create three diagrams:
1. Level 0/Context DFD: Studimate is one process/system. External entities are Student, Administrator, AI Providers (Gemini, OpenAI-compatible, and Hugging Face), and SMTP Email Service. Show account/profile, subject/lesson/document, generation, learning, report, prompt, study-material, reminder, and delivery-status flows.
2. Level 1 DFD: show processes 1 to 8 - Manage Accounts; Manage Subjects and Lessons; Extract Document Content; Generate or Reuse Study Materials; Study and Track Progress; Schedule and Remind Reviews; Submit Feedback and Reports; Monitor and Administer. Suggested stores are Users; Subjects; Lessons and Documents; Study Tools and Microlearning; Reuse and Topic Data; Quiz and Learning Progress; Review Schedule; and Feedback and Reports.
3. Level 2 DFD for AI Generation and Reuse: accept lesson/output-type/count, check saved/cached output and exact or similar lesson content, reuse valid material, call AI only when reusable material is unavailable or Fresh Generate is requested, validate fresh output, save it, provide output to the Student, and log reused/generated analytics.

Before AI generation, show saved/cached and exact/similar-content checks. The system must prefer valid reusable material unless Fresh Generate is requested. Use consistent process numbers, sufficient whitespace, clear left-to-right or top-to-bottom layout, and a legend.

## Level 0 - Context Data Flow Diagram

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph People["People"]
        Student["Student"]
        Admin["Administrator"]
    end

    subgraph Studimate["Studimate System"]
        System["Studimate Study Platform"]
    end

    subgraph External["External Systems"]
        AI["AI Providers"]
        Email["SMTP Email Service"]
    end

    Student -->|"account, lesson and study requests"| System
    System -->|"study outputs and progress"| Student
    Admin -->|"administration and report requests"| System
    System -->|"usage and learning reports"| Admin
    System -->|"lesson content and prompts"| AI
    AI -->|"generated study materials"| System
    System -->|"review reminder request"| Email
    Email -->|"delivery status"| System
```

## Level 1 - Major System Processes

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph People["People"]
        Student1["Student"]
        Admin1["Administrator"]
    end

    subgraph Processes["Main Processes"]
        Accounts["1. Manage Accounts"]
        Lessons["2. Manage Subjects and Lessons"]
        Documents["3. Extract Document Content"]
        Materials["4. Generate or Reuse Materials"]
        Learning["5. Study and Track Progress"]
        Reviews["6. Schedule and Remind Reviews"]
        Reports["7. Submit Feedback and Reports"]
        AdminReports["8. Monitor and Administer"]
    end

    subgraph External["External Systems"]
        AI1["AI Providers"]
        Email1["SMTP Email Service"]
    end

    subgraph Storage["Data Stores"]
        Users[("Users")]
        Subjects[("Subjects")]
        LessonData[("Lessons and Documents")]
        ReuseData[("Reuse and Topic Data")]
        StudyData[("Study Tools and Microlearning")]
        ProgressData[("Quiz and Learning Progress")]
        ReviewData[("Review Schedule")]
        FeedbackData[("Feedback and Reports")]
    end

    Student1 -->|"registration, login and profile"| Accounts
    Accounts -->|"account result"| Student1
    Accounts -->|"read and update"| Users

    Student1 -->|"subjects and lesson data"| Lessons
    Lessons -->|"saved lesson"| Student1
    Lessons -->|"read and write"| Subjects
    Lessons -->|"read and write"| LessonData

    Lessons -->|"uploaded file"| Documents
    Documents -->|"extracted lesson text"| LessonData
    LessonData -->|"lesson text"| Materials

    Student1 -->|"selected type and generate request"| Materials
    Materials -->|"reuse lookup"| ReuseData
    ReuseData -->|"matching saved material"| Materials
    Materials -->|"prompt if no reusable output"| AI1
    AI1 -->|"fresh study material"| Materials
    Materials -->|"save or reuse event"| StudyData
    Materials -->|"reuse analytics"| ReuseData
    Materials -->|"generated output"| Student1

    Student1 -->|"quiz answers and study activity"| Learning
    Learning -->|"scores and recommendations"| Student1
    Learning -->|"read and write"| StudyData
    Learning -->|"save progress"| ProgressData

    ProgressData -->|"due review data"| Reviews
    Reviews -->|"review schedule"| ReviewData
    Reviews -->|"reminder request"| Email1
    Email1 -->|"delivery status"| Reviews
    Reviews -->|"review date"| Student1

    Student1 -->|"feedback and wrong-item reports"| Reports
    Reports -->|"save reports"| FeedbackData
    Reports -->|"study item report"| StudyData

    Admin1 -->|"admin request"| AdminReports
    AdminReports -->|"read"| Users
    AdminReports -->|"read"| ProgressData
    AdminReports -->|"read"| ReuseData
    AdminReports -->|"read"| FeedbackData
    AdminReports -->|"usage and learning report"| Admin1
```

## Level 2 - AI Generation and Reuse

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph Actor["Actor"]
        Student2["Student"]
    end

    subgraph Process["Generation and Reuse Process"]
        Select["Select Lesson and Output"]
        CheckSaved["Check Saved or Cached Output"]
        CheckSimilar["Check Similar Lesson Content"]
        Reuse["Reuse Valid Material"]
        Fresh["Fresh Generate"]
        Validate["Validate Generated Output"]
        Save["Save Output"]
        Log["Record Generated or Reused Event"]
    end

    subgraph External["External System"]
        AI2["AI Providers"]
    end

    subgraph Storage["Data Stores"]
        LessonStore[("Lessons and Embeddings")]
        MaterialStore[("Study Tools and Microlearning")]
        ReuseStore[("Reuse Log and Sources")]
    end

    Student2 -->|"lesson, output type and count"| Select
    Select -->|"lesson identity"| CheckSaved
    CheckSaved -->|"saved lookup"| MaterialStore
    MaterialStore -->|"cached or saved output"| CheckSaved
    CheckSaved -->|"valid output"| Reuse
    CheckSaved -->|"no valid output"| CheckSimilar
    CheckSimilar -->|"similarity lookup"| LessonStore
    LessonStore -->|"match result"| CheckSimilar
    CheckSimilar -->|"matching reusable output"| Reuse
    CheckSimilar -->|"no reusable output or fresh requested"| Fresh
    Fresh -->|"generation prompt"| AI2
    AI2 -->|"generated output"| Validate
    Validate -->|"valid output"| Save
    Save -->|"store output"| MaterialStore
    Reuse -->|"reuse output"| Student2
    Save -->|"generated output"| Student2
    Reuse -->|"reuse event"| Log
    Save -->|"generated event"| Log
    Log -->|"analytics record"| ReuseStore
```

## Level 2 - Learning and Reports

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph People["People"]
        Student3["Student"]
        Admin3["Administrator"]
    end

    subgraph Processes["Study and Report Processes"]
        Study["Open Study Materials"]
        Quiz["Take Quiz"]
        Micro["Check Microlearning"]
        ReportWrong["Report Wrong Item"]
        Feedback["Submit Feedback"]
        Progress["Update Progress"]
        Dashboard["Prepare Admin Dashboard"]
    end

    subgraph Storage["Data Stores"]
        StudyStore[("Study Tools")]
        QuizStore[("Quiz Results")]
        MicroStore[("Microlearning Progress")]
        FeedbackStore[("Feedback and Item Reports")]
        ActivityStore[("Activity and Analytics")]
    end

    Student3 -->|"open request"| Study
    Study -->|"read output"| StudyStore
    Study -->|"study material"| Student3
    Student3 -->|"quiz answers"| Quiz
    Quiz -->|"save score"| QuizStore
    Quiz -->|"update activity"| ActivityStore
    Student3 -->|"unit answers"| Micro
    Micro -->|"save progress"| MicroStore
    Student3 -->|"wrong item details"| ReportWrong
    ReportWrong -->|"save report"| FeedbackStore
    Student3 -->|"feedback"| Feedback
    Feedback -->|"save feedback"| FeedbackStore
    Quiz -->|"completed lesson"| Progress
    Micro -->|"completed units"| Progress
    Progress -->|"save progress"| ActivityStore
    Admin3 -->|"dashboard request"| Dashboard
    Dashboard -->|"read"| QuizStore
    Dashboard -->|"read"| MicroStore
    Dashboard -->|"read"| FeedbackStore
    Dashboard -->|"read"| ActivityStore
    Dashboard -->|"usage and learning report"| Admin3
```
