<?php
$conn = mysqli_connect("localhost", "root", "", "gizmo_db");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}