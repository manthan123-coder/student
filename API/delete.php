<?php
 require_once"../db.php";
 header("Content-Type: application/json");

 if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
    http_response_code(405);

    echo json_encode([
        "message" => "Method not allowed"
    ]);

    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$sql="DELETE FROM student WHERE ID =?";
$id = $data["id"] ?? 0;
$stmt=mysqli_prepare($con,$sql);
mysqli_stmt_bind_param($stmt, "i", $id);
try {
    if (mysqli_stmt_execute($stmt)) {
        http_response_code(200);

        echo json_encode([
            "success" => true,
            "message" => "Student deleted successfully"
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Student not found"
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