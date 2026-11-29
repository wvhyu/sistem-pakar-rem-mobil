<?php
session_start();require_once __DIR__.'/../config/autoload.php';
(new BasisAturanUI(new AturanController(new Aturan(Database::getKoneksi()))))->tampil();
