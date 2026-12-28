
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $surname = $_POST['surname'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $passwordHash = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
    $gender = $_POST['gender'] ?? '';
    $course = $_POST['course'] ?? '';
    $city = $_POST['city'] ?? '';

    if ($email === '') {
        http_response_code(400);
        exit("Email is required.");
    }

    $sql = "INSERT INTO student
    (name, surname, email, password, gender, course, city)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql);

    if (!$stmt) {
        exit("Prepare Error: " . $con->error);
    }

    $stmt->bind_param(
        "sssssss",
        $name,
        $surname,
        $email,
        $passwordHash,
        $gender,
        $course,
        $city
    );

    try {
        $inserted = $stmt->execute();
    } catch (mysqli_sql_exception $exception) {
        if ((int) $exception->getCode() === 1062) {
            $stmt->close();
            $con->close();
            header("Location: login.html?exists=1");
            exit;
        }

        error_log("Student registration database error: " . $exception->getMessage());
        http_response_code(500);
        exit("Registration failed. Please try again.");
    }

    if ($inserted) {
        $stmt->close();
        $con->close();
        header("Location: login.html?registered=1");
        exit;
    }

    if ($stmt->errno === 1062) {
        $stmt->close();
        $con->close();
        header("Location: login.html?exists=1");
        exit;
    } else {
        error_log("Student registration database error: " . $stmt->error);
        http_response_code(500);
        echo "Registration failed. Please try again.";
    }
    $stmt->close();
    $con->close();

} else {
    echo "Invalid Request";
}

?>
