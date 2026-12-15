<?php
session_start();
session_unset();
session_destroy();
require "../../config/config.php";
header("location: ".ADMINURL."/admins/login-admins.php");

?>