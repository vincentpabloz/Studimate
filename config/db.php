<?php
date_default_timezone_set('Asia/Manila');
$host = getenv('DB_HOST') ?: "localhost";
$dbname = getenv('DB_NAME') ?: "studimate_db";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') ?: "";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec("SET time_zone = '+08:00'");
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Runs on every web request for a signed-in user:
//  1. a deactivated account is signed out on its next request;
//  2. the role is re-read from the database, so promoting or demoting someone takes effect without a new login;
//  3. new students are directed to the dashboard profile prompt until setup is complete;
//  4. administrators only get the admin pages and are sent there if they open a student page.
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['user_id'])) {
    try {
        $activeCheck = $pdo->prepare('SELECT is_active, role, must_change_password, profile_completed FROM users WHERE id = ?');
        $activeCheck->execute([(int)$_SESSION['user_id']]);
        $activeRow = $activeCheck->fetch();
        $docRoot = rtrim(str_replace('\\', '/', (string)($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
        $appRoot = str_replace('\\', '/', dirname(__DIR__));
        $webRoot = ($docRoot !== '' && strpos($appRoot, $docRoot) === 0) ? substr($appRoot, strlen($docRoot)) : '';
        if ($activeRow !== false && !(int)$activeRow['is_active']) {
            $_SESSION = [];
            session_destroy();
            header('Location: ' . $webRoot . '/index.php?deactivated=1');
            exit;
        }
        if ($activeRow !== false) {
            try {
                $activity = $pdo->prepare('
                    INSERT INTO user_activity_days (user_id, activity_date)
                    VALUES (?, CURDATE())
                    ON DUPLICATE KEY UPDATE activity_date = CURDATE()
                ');
                $activity->execute([(int)$_SESSION['user_id']]);
            } catch (PDOException $activityError) {
                error_log('Daily account activity recording failed: ' . $activityError->getMessage());
            }
            $_SESSION['user_role'] = $activeRow['role'];
            $_SESSION['password_change_required'] = (int)$activeRow['must_change_password'] === 1;
            $adminOnlyPages = ['admin.php', 'admin_health.php', 'admin_users.php', 'admin_profile.php', 'admin_activity.php', 'admin_trends.php', 'admin_feedback.php', 'admin_content_reuse.php', 'admin_course_progress.php', 'admin_attempt_progress.php', 'admin_lessons.php', 'feedback_api.php'];
            $publicPages = ['logout.php', 'index.php', 'register.php', 'forgot_password.php', 'reset_password.php', 'unsubscribe.php'];
            $studentPages = ['dashboard.php', 'subjects.php', 'lessons.php', 'study.php', 'ai_tools.php', 'micro.php', 'schedule.php', 'progress.php', 'recommendations.php', 'profile.php', 'settings.php', 'history.php', 'evaluate.php', 'upload_document.php', 'download_document.php', 'save_quiz.php', 'save_micro.php', 'quiz_status.php', 'report_study_item.php'];
            $thisPage = basename((string)($_SERVER['PHP_SELF'] ?? ''));
            $scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
            $inAdminArea = strpos($scriptName, '/admin/') !== false;
            $inStudentArea = strpos($scriptName, '/student/') !== false;
            if ($_SESSION['password_change_required'] && !in_array($thisPage, ['change_temporary_password.php', 'logout.php'], true)) {
                header('Location: ' . $webRoot . '/auth/change_temporary_password.php');
                exit;
            }
            if ($activeRow['role'] === 'student' && !(int)$activeRow['profile_completed'] && !in_array($thisPage, ['dashboard.php', 'logout.php'], true)) {
                header('Location: ' . $webRoot . '/student/dashboard.php');
                exit;
            }
            if ($activeRow['role'] === 'admin' && !in_array($thisPage, $publicPages, true) && $thisPage !== 'feedback_api.php' && ($inStudentArea || (!$inAdminArea && in_array($thisPage, $studentPages, true)))) {
                header('Location: ' . $webRoot . '/admin/admin.php');
                exit;
            }
        }
    } catch (PDOException $e) {
        // is_active column not created yet
    }
}
