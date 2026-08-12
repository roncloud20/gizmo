<?php
ob_start(); // Turns on output buffering
// session_start();
$pagetitle = "Dashboard";
require_once('assets/header.php');
if(!isset($_SESSION['id'])) {
    header('Location: login.php');
}
echo $_SESSION['firstname'];

?>
<h1>Hello world</h1>