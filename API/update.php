 
 <?php
 require_once"../db.php";
 header("Content-Type: application/json");

 if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
    http_response_code(405);

    echo json_encode([
        "message" => "Method not allowed"
    ]);

    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id"] ?? 0;
$name = $data["name"] ?? "";
$surname = $data["surname"] ?? "";
$email = $data["email"] ?? "";
$gender = $data["gender"] ?? "";
$course = $data["course"] ?? "";
$city = $data["city"] ?? "";
$password = $data["password"] ?? "";

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "id is required"]);
    exit;
}

$sql ="UPDATE student SET
name=?,
surname=?,
email=?,
gender=?,
course=?,
city=? WHERE ID=?";


$stmt=mysqli_prepare($con,$sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",
    $name,
    $surname,
    $email,
    $gender,
    $course,
    $city,
    $id
);

try {
    if (mysqli_stmt_execute($stmt)) {
        http_response_code(200);

        echo json_encode([
            "success" => true,
            "message" => "Student updated successfully"
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Student update failed"
        ]);
    }
} catch (mysqli_sql_exception $e) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
}
?>
