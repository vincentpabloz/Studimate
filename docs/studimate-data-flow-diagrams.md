# Studimate Data Flow Diagrams

These diagrams show how information moves through the Studimate study system.
They use simple words so each process and storage area is easy to understand.

## Level 0 - The Whole System

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph People["People"]
        Student["Student"]
        Admin["Administrator"]
    end

    subgraph Studimate["Studimate Study System"]
        System["Studimate System"]
    end

    subgraph Services["Outside Services"]
        AI["AI Study Service"]
        Email["Email Service"]
    end

    Student -->|"login and profile details"| System
    Student -->|"subjects, lesson files and answers"| System
    Student -->|"feedback"| System
    System -->|"study materials and results"| Student
    System -->|"reminders and recommendations"| Student

    Admin -->|"account and content actions"| System
    System -->|"usage and learning reports"| Admin

    System -->|"lesson content for study materials"| AI
    AI -->|"summaries, quizzes and learning units"| System

    System -->|"review reminder request"| Email
    Email -->|"sent reminder status"| System
```

**Main information flow:**

1. Students send their account details, subjects, lesson files, quiz answers and feedback.
2. The system prepares lessons, study tools and progress reports for students.
3. Administrators manage users and view system reports.
4. The AI Study Service helps create summaries, quizzes and small learning sections.
5. The Email Service sends study reminders.

## Level 1 - Main Activities

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph People["People"]
        Student1["Student"]
        Admin1["Administrator"]
    end

    subgraph Processes["Main Activities"]
        Accounts["1. Manage Accounts"]
        Lessons["2. Manage Subjects and Lessons"]
        Tools["3. Create Study Materials"]
        Progress["4. Track Learning Progress"]
        Reviews["5. Schedule Reviews"]
        Reports["6. Manage Feedback and Reports"]
    end

    subgraph Outside["Outside Services"]
        AI1["AI Study Service"]
        Email1["Email Service"]
    end

    subgraph Storage["Saved Information"]
        Users[("User Accounts")]
        Subjects[("Subjects")]
        LessonData[("Lessons and Documents")]
        Materials[("Study Materials")]
        QuizData[("Quiz Results")]
        ProgressData[("Learning Progress")]
        ReviewData[("Review Schedule")]
        FeedbackData[("Feedback")]
        ActivityData[("System Activity")]
    end

    Student1 -->|"login and profile information"| Accounts
    Accounts -->|"account result"| Student1
    Accounts -->|"save and read accounts"| Users

    Student1 -->|"subject and document details"| Lessons
    Lessons -->|"saved lessons"| Student1
    Lessons -->|"save and read subjects"| Subjects
    Lessons -->|"save and read lesson content"| LessonData

    Lessons -->|"lesson text"| Tools
    Tools -->|"save study materials"| Materials
    Tools -->|"lesson text request"| AI1
    AI1 -->|"generated study materials"| Tools

    Student1 -->|"quiz answers"| Progress
    Progress -->|"scores and recommendations"| Student1
    Progress -->|"save quiz results"| QuizData
    Progress -->|"save learning activity"| ProgressData
    Progress -->|"save recommendations"| LessonData

    Progress -->|"lesson completed"| Reviews
    Reviews -->|"review dates"| Student1
    Reviews -->|"save review schedule"| ReviewData
    Reviews -->|"reminder request"| Email1
    Email1 -->|"sent reminder status"| Reviews

    Student1 -->|"feedback"| Reports
    Reports -->|"save feedback"| FeedbackData
    Reports -->|"save and read activity"| ActivityData
    Admin1 -->|"report request"| Reports
    Reports -->|"learning and usage reports"| Admin1
```

## Level 2 - Account and Lesson Activities

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph People["People"]
        Student2["Student"]
    end

    subgraph AccountTasks["Account Activities"]
        Register["Check Registration Details"]
        Login["Verify Login"]
        Profile["Save Profile"]
        Reset["Prepare Password Reset"]
        Change["Change Password"]
    end

    subgraph LessonTasks["Subject and Lesson Activities"]
        AddSubject["Add Subject"]
        Upload["Upload Document"]
        ReadText["Read Document Text"]
        SaveLesson["Save Lesson"]
        Organize["Organize Lesson Sections"]
    end

    subgraph AccountStorage["Account Storage"]
        UserAccounts[("User Accounts")]
        PasswordReset[("Password Reset Records")]
    end

    subgraph LessonStorage["Lesson Storage"]
        SubjectData[("Subjects")]
        DocumentData[("Uploaded Documents")]
        LessonData2[("Lesson Text")]
    end

    Student2 -->|"name, email and password"| Register
    Register -->|"new account details"| UserAccounts
    UserAccounts -->|"account information"| Login
    Student2 -->|"email and password"| Login
    Login -->|"login result"| Student2

    Student2 -->|"profile details"| Profile
    Profile -->|"save profile"| UserAccounts

    Student2 -->|"forgot password request"| Reset
    Reset -->|"reset request"| PasswordReset
    Student2 -->|"new password"| Change
    Change -->|"updated password"| UserAccounts

    Student2 -->|"subject name"| AddSubject
    AddSubject -->|"subject details"| SubjectData

    Student2 -->|"lesson document"| Upload
    Upload -->|"document information"| DocumentData
    DocumentData -->|"document text"| ReadText
    ReadText -->|"lesson text"| SaveLesson
    SaveLesson -->|"saved lesson"| LessonData2
    LessonData2 -->|"lesson text"| Organize
    Organize -->|"organized sections"| Student2
```

## Level 2 - Study and Progress Activities

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph StudyPeople["People and Services"]
        Student3["Student"]
        AI2["AI Study Service"]
    end

    subgraph StudyTasks["Study Material Activities"]
        ChooseLesson["Choose Lesson"]
        RequestTools["Request Study Materials"]
        MakeTools["Prepare Generated Materials"]
        SaveTools["Save Study Materials"]
    end

    subgraph ProgressTasks["Progress Activities"]
        AnswerQuiz["Submit Quiz Answers"]
        CheckAnswers["Check Answers"]
        Calculate["Calculate Score"]
        SaveResult["Save Quiz Result"]
        UpdateProgress["Update Daily Progress"]
        Recommend["Suggest Next Lesson"]
    end

    subgraph StudyStorage["Saved Information"]
        LessonData3[("Lesson Text")]
        ToolData[("Summaries, Quizzes and Flashcards")]
        QuizResult[("Quiz Results")]
        DailyProgress[("Learning Progress")]
        Suggestions[("Recommendations")]
    end

    Student3 -->|"selected lesson"| ChooseLesson
    ChooseLesson -->|"lesson text"| RequestTools
    RequestTools -->|"lesson content"| AI2
    AI2 -->|"generated materials"| MakeTools
    MakeTools -->|"study materials"| SaveTools
    SaveTools -->|"saved materials"| ToolData
    ToolData -->|"study materials"| Student3
    LessonData3 -->|"lesson content"| RequestTools

    Student3 -->|"quiz answers"| AnswerQuiz
    AnswerQuiz -->|"answers"| CheckAnswers
    CheckAnswers -->|"correct and incorrect answers"| Calculate
    Calculate -->|"quiz score"| SaveResult
    SaveResult -->|"quiz record"| QuizResult
    Calculate -->|"completed activity"| UpdateProgress
    UpdateProgress -->|"daily progress"| DailyProgress
    UpdateProgress -->|"progress details"| Recommend
    Recommend -->|"next lesson"| Suggestions
    Suggestions -->|"lesson recommendation"| Student3
```

## Level 2 - Reminder and Report Activities

<!-- mermaid-checked: no \n, no em-dash/en-dash, no {} in labels, subgraphs are id["label"], arrows are -->|"label"|, all subgraphs closed by end, ids unique -->
```mermaid
flowchart TD
    subgraph ReminderPeople["People and Services"]
        Student4["Student"]
        Admin2["Administrator"]
        Email2["Email Service"]
    end

    subgraph ReminderTasks["Reminder Activities"]
        CheckReview["Check Due Reviews"]
        SetDate["Set Next Review Date"]
        SaveReview["Save Review Schedule"]
        SendReminder["Send Reminder Request"]
        RecordSent["Record Sent Reminder"]
    end

    subgraph ReportTasks["Feedback and Report Activities"]
        SubmitFeedback["Submit Feedback"]
        SaveFeedback["Save Feedback"]
        CollectData["Collect Activity Data"]
        PrepareReport["Prepare Reports"]
        ShowReport["Show Report"]
    end

    subgraph ReminderStorage["Reminder Storage"]
        Schedule[("Review Schedule")]
        Results[("Quiz Results")]
    end

    subgraph ReportStorage["Report Storage"]
        Feedback[("Feedback")]
        Activity[("System Activity")]
        UsersData[("User Accounts")]
    end

    Results -->|"past quiz scores"| CheckReview
    CheckReview -->|"lesson due for review"| SetDate
    SetDate -->|"next review date"| SaveReview
    SaveReview -->|"saved schedule"| Schedule
    Schedule -->|"due students"| SendReminder
    SendReminder -->|"reminder details"| Email2
    Email2 -->|"sent status"| RecordSent
    RecordSent -->|"reminder record"| Schedule
    Schedule -->|"review date"| Student4

    Student4 -->|"feedback or complaint"| SubmitFeedback
    SubmitFeedback -->|"feedback details"| SaveFeedback
    SaveFeedback -->|"saved feedback"| Feedback

    Activity -->|"usage information"| CollectData
    Results -->|"quiz information"| CollectData
    UsersData -->|"account information"| CollectData
    CollectData -->|"report information"| PrepareReport
    PrepareReport -->|"learning and usage report"| ShowReport
    Admin2 -->|"report request"| ShowReport
    ShowReport -->|"report"| Admin2
```
