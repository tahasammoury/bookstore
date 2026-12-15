<?php
//host
$host = "localhost";
//dbname
$dbname = "bookstore";
//username
$user = "root";
//password
$pass= "" ;
//create object
$conn =new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$secret_key = getenv('STRIPE_SECRET_KEY') ?: 'YOUR_STRIPE_SECRET_KEY';

if(!defined('APPURL')) define('APPURL','http://localhost/bookstore');
if(!defined('ADMINURL')) define('ADMINURL', 'http://localhost/bookstore/admin-panel');
if(!defined('IMGURL')) define('IMGURL', APPURL . "/images");
?>