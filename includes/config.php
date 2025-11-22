<?php
session_start();
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'restaurante_db';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) { die("Error de conexión: " . $mysqli->connect_error); }

function e($s){ return htmlspecialchars($s, ENT_QUOTES,'UTF-8'); }
function is_logged_in(){ return isset($_SESSION['user_id']); }
function require_login(){ if(!is_logged_in()){ header('Location: index.php'); exit; } }
?>