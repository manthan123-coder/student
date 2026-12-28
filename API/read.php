<?php

// $host ="localhost";
// $dbuser="dbusername";
// $dbpassweord="";
// $database="student";

// $con = new mysqli($host,$dbuser,$dbpassweord,$database);

// if($con->connect_error){
//     die("database connection failed:".$con->connect_error);
// }
 require_once"../db.php";


 header("Content-Type: application/json");

 $sql= "SELECT ID,NAME,SURNAME,EMAIL,GENDER,COURSE,CITY FROM STUDENT ORDER BY ID ASC";
  $result =mysqli_query($con,$sql);

  $student=[];
  while ($row = mysqli_fetch_assoc($result)) {
    $students[] = $row;
}
echo json_encode($students);
mysqli_close($con);
?>