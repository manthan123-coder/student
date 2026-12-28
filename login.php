<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

$email = trim($_POST["email"] ?? "");
$submittedPassword = $_POST["password"] ?? "";

if ($email === "" || $submittedPassword === "") {
    header("Location: login.html?error=1");
    exit;
}

require "db.php";
require "auth.php";

$stmt = $con->prepare(
    "SELECT ID, email, name, password FROM student
    WHERE email = ? OR email = LEFT(?, 10)"
);
if (!$stmt) {
    http_response_code(500);
    exit("Unable to process login right now.");
}

// LEFT() also matches old records whose email was truncated by the former short column.
$stmt->bind_param("ss", $email, $email);
$stmt->execute();
$result = $stmt->get_result();
$authenticatedStudent = null;

while ($student = $result->fetch_assoc()) {
    if (password_verify($submittedPassword, $student["password"])) {
        $authenticatedStudent = $student;
        break;
    }
}

if ($authenticatedStudent) {
    $token = create_student_jwt($authenticatedStudent["ID"], $authenticatedStudent["email"]);
    set_student_jwt_cookie($token);
    $stmt->close();
    $con->close();
    header("Location: deshboard.php");
    exit;
}

$stmt->close();
$con->close();
header("Location: login.html?error=1");
exit;
?>
