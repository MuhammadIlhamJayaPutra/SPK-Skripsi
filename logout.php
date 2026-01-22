<?php
require_once('includes/init.php');
session_start();
session_destroy();
header('Location: login.php');
exit();
?>