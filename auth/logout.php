<?php
// Destroy session
session_start();
session_unset();
session_destroy();
require "../config/config.php";
// Redirect home
header("location: ".APPURL."");

?>