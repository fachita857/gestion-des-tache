<?php
session_start();

$_SESSION = [];

session_destroy();

header("Location: pageconec.php");
exit;
?>
