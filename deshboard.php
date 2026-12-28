<?php
require "auth.php";
require "db.php";
header("Cache-Control: no-store, private");
$claims = require_student_jwt();
$studentId = (int) $claims["sub"];

$currentStudentStmt = $con->prepare("SELECT name, email FROM student WHERE ID = ? LIMIT 1");
$currentStudentStmt->bind_param("i", $studentId);
$currentStudentStmt->execute();
$currentStudent = $currentStudentStmt->get_result()->fetch_assoc();
$currentStudentStmt->close();

if (!$currentStudent) {
    $con->close();
    clear_student_jwt_cookie();
    header("Location: login.html?error=auth");
    exit;
}

$studentsResult = $con->query("SELECT name, surname, course,gender,city FROM student ORDER BY name, surname");
$students = $studentsResult->fetch_all(MYSQLI_ASSOC);
$con->close();

$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
$displayName = $escape($currentStudent["name"]);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body class="dashboard-page">
    <main class="dashboard-card">
        <header class="dashboard-header">
            <div>
                <p class="dashboard-eyebrow">STUDENT PORTAL</p>
                <h1>Welcome, <?php echo $displayName; ?></h1>
                <p class="dashboard-email"><?php echo $escape($currentStudent["email"]); ?></p>
            </div>
            <form action="logout.php" method="post">
                <button class="logout-button" type="submit">Log out</button>
            </form>
        </header>

        <section class="student-list-section" aria-labelledby="studentListTitle">
            <div class="list-heading">
                <div>
                    <h2 id="studentListTitle">Registered students</h2>
                    <p>Student directory</p>
                </div>
                <span class="student-count"><?php echo count($students); ?> total</span>
            </div>

            <?php if ($students): ?>
                <div class="table-scroll">
                    <table class="student-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Name</th>
                                <th scope="col">Surname</th>
                                <th scope="col">Gender</th>
                                <th scope="col">Course</th>
                                <th scope="col">City</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody id="studenttable">
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty-list">No student records found.</p>
               
            <?php endif; ?>
        </section>
    </main>
    <script>
    fetch("api/read.php")
    .then(response => response.json())
    .then(data => {
        console.log(data);
    const table = document.getElementById("studenttable");
console.log(table);
table.innerHTML = "";
data.forEach(student => {
    const row = table.insertRow();

    row.insertCell().textContent = student.ID;
    row.insertCell().textContent = student.NAME;
    row.insertCell().textContent = student.SURNAME;
    row.insertCell().textContent = student.GENDER;
    row.insertCell().textContent = student.COURSE;
    row.insertCell().textContent = student.CITY;

 const action = row.insertCell();

action.innerHTML = `
    <div class="action-buttons">

        <button type="button" class="edit-btn"
            onclick="editStudent(${Number(student.ID)})">
            <i class="fa-solid fa-pen-to-square"></i> Edit
        </button>

        <button type="button" class="delete-btn"
            onclick="deleteStudent(${Number(student.ID)})">
            <i class="fa-solid fa-trash"></i> Delete
        </button>

    </div>
`;
});
})
    .catch(error => {
        console.log(error);
    });
    </script>
</body>
</html>
