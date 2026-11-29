<?php
session_start();require_once __DIR__.'/../config/autoload.php';
(new DataGejalaUI(new GejalaController(Database::getKoneksi())))->aksesFormGejala();
