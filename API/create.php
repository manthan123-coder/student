<?php
 require_once"../db.php";
 header("Content-Type: application/json");

 if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "message" => "Method not allowed"
    ]);

    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$name = $data["name"] ?? "";
$surname = $data["surname"] ?? "";
$email = $data["email"] ?? "";
$gender = $data["gender"] ?? "";
$course = $data["course"] ?? "";
$city = $data["city"] ?? "";
$password = $data["password"] ?? "";

if (empty($name) || empty($surname) ||
    empty($email) || empty($password)) {

    http_response_code(405);

    echo json_encode([
        "message" => "Required fields are missing"
    ]);

    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);

    echo json_encode([
        "message" => "Invalid email city"
    ]);

    exit;
}
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql="INSERT INTO student(name,surname,email,gender,course,city,password) values(?,?,?,?,?,?,?)";

$stmt=mysqli_prepare($con,$sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssssss",
    $name,
    $surname,
    $email,
    $gender,
    $course,
    $city,
    $hashedPassword
);
try {
    if (mysqli_stmt_execute($stmt)) {
        http_response_code(201);

        echo json_encode([
            "success" => true,
            "message" => "Student created successfully"
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Student creation failed"
        ]);
    }
} catch (mysqli_sql_exception $e) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
}
mysqli_stmt_close($stmt);
mysqli_close($con);


?>