<?php
// rsvp.php — API de confirmaciones (individual/grupo)
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once __DIR__ . '/db.php';

function out(int $code, array $payload){ http_response_code($code); echo json_encode($payload, JSON_UNESCAPED_UNICODE); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(405, ['ok'=>false, 'error'=>'Método no permitido']);

// Honeypot anti-bot
if (!empty($_POST['hpt'] ?? '')) out(400, ['ok'=>false, 'error'=>'Solicitud inválida']);

$mode = ($_POST['mode'] ?? 'single') === 'family' ? 'family' : 'single';
$name = trim((string)($_POST['name'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$details = trim((string)($_POST['details'] ?? ''));

if ($name === '' || mb_strlen($name) < 2) out(422, ['ok'=>false, 'error'=>'Ingresá tu nombre completo.']);

$family = null;
$guests = (int)($_POST['guests'] ?? 0);

if ($mode === 'family') {
  // Espera members[] con nombres (sin el titular)
  $members = $_POST['members'] ?? [];
  if (!is_array($members)) $members = [];
  // Sanitizar
  $clean = [];
  foreach ($members as $m) {
    $mm = trim((string)$m);
    if ($mm !== '') $clean[] = $mm;
  }
  $family = ['members' => $clean];
  $guests = max(0, count($clean)); // +1 se cuenta con el titular
} else {
  // Individual: guests puede venir de un select (+0..+4, por ej.)
  $guests = max(0, min(20, (int)$guests));
}

// Insert
try {
  // Si tu columna JSON es real, pasamos string JSON; si es TEXT es igual (string JSON).
  $familyJson = $family ? json_encode($family, JSON_UNESCAPED_UNICODE) : null;
  $id = insert_confirmation($name, $message === '' ? null : $message, $guests, $details === ''?null:$details, $familyJson);
  out(200, [
    'ok'=>true,
    'id'=>$id,
    'name'=>$name,
    'message'=>$message ?: null,
    'total_people'=>1+$guests,
    'message'=>'¡Confirmación recibida! 🎉'
  ]);
} catch (Throwable $e) {
  // error_log($e->getMessage());
  out(500, ['ok'=>false, 'error'=>'No pudimos guardar tu confirmación. Intentá otra vez.']);
}
