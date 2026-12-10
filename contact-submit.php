<?php
require_once __DIR__ . '/reports/includes/config.php';

$isAjax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)
);

function respond(bool $ok, string $message, bool $isAjax, int $statusCode = 200): void
{
    if ($isAjax) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status' => $ok ? 'success' : 'error',
            'message' => $message,
        ]);
        exit;
    }

    $flag = $ok ? 'success' : 'error';
    header('Location: index.php?contact=' . $flag . '#contact');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', $isAjax, 405);
}

$fullName = trim($_POST['full_name'] ?? $_POST['Full_Name'] ?? '');
$email    = trim($_POST['email'] ?? $_POST['Email_Address'] ?? '');
$subject  = trim($_POST['subject'] ?? $_POST['Subject'] ?? '');
$message  = trim($_POST['message'] ?? $_POST['Your_Message'] ?? '');

if ($fullName === '' || $email === '' || $subject === '' || $message === '') {
    respond(false, 'Please fill in all required fields.', $isAjax, 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please enter a valid email address.', $isAjax, 422);
}

mysqli_set_charset($con, 'utf8mb4');

$createSql = "CREATE TABLE IF NOT EXISTS `tbl_contact` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `FullName` varchar(200) NOT NULL,
    `Email` varchar(200) NOT NULL,
    `Subject` varchar(300) NOT NULL,
    `Message` text NOT NULL,
    `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (!mysqli_query($con, $createSql)) {
    respond(false, 'Could not initialize contact storage.', $isAjax, 500);
}

$stmt = mysqli_prepare($con, 'INSERT INTO `tbl_contact` (`FullName`, `Email`, `Subject`, `Message`) VALUES (?, ?, ?, ?)');
if (!$stmt) {
    respond(false, 'Database error while preparing statement.', $isAjax, 500);
}

mysqli_stmt_bind_param($stmt, 'ssss', $fullName, $email, $subject, $message);
$executed = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if (!$executed) {
    respond(false, 'Failed to save your message. Please try again.', $isAjax, 500);
}

respond(true, 'Message sent and saved to database successfully!', $isAjax, 200);
