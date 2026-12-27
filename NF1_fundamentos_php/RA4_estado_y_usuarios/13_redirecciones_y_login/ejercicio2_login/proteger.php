<?php
session_start();

// Si no existe
if (!isset($_SESSION["usuario"])) {
  header("Location: login.php");
  exit;
}
