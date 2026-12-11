<?php
session_start();
require_once __DIR__ . '/../config/Auth.php';
Auth::logout();
header('Location: login.php');
exit;
