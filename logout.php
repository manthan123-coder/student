<?php
require "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	http_response_code(405);
	header("Allow: POST");
	exit("Method Not Allowed");
}

clear_student_jwt_cookie();
header("Location: login.html?logged_out=1");
exit;
?>
