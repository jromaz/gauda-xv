<?php
// rsvp_handler.php (stub temporal de prueba)
header('Content-Type: text/plain; charset=utf-8');

$name    = isset($_POST['name']) ? trim($_POST['name']) : '';
$guests  = isset($_POST['guests']) ? (int)$_POST['guests'] : 0;
$details = isset($_POST['details']) ? trim($_POST['details']) : '';

if ($name === '' || $guests < 1) {
  http_response_code(400);
  echo "error";
  exit;
}

// Aquí iría tu inserción real en BD con PDO (tabla 'confirmations').
// Si todo va bien:
echo "ok";
