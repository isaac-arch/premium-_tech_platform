<?php
$conn = new mysqli("localhost","root","","isaacarch");
$name=$_POST['name'];
$email=$_POST['email'];
$conn->query("INSERT INTO students(name,email) VALUES('$name','$email')");
echo "Enrollment Successful";
?>