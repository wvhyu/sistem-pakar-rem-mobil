<?php
session_start();
require_once __DIR__ . '/../config/autoload.php';
require_once __DIR__ . '/../config/Auth.php';
Auth::requireRole(['pakar', 'administrator']);
(new DataGejalaUI(new GejalaController(Database::getKoneksi())))->aksesFormGejala();
