<?php
session_start();
require 'db_conn.php';

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id=$id";

mysqli_query($conn,$sql);

header("Location: admin_student_list.php");
?>