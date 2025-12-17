<?php
$con = mysqli_connect('localhost', 'root', '', 'dashoprd_eng');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>