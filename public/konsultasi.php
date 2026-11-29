<?php
session_start();require_once __DIR__.'/../config/autoload.php';
(new KonsultasiUI(new KonsultasiController(Database::getKoneksi())))->aksesFormKonsultasi();
