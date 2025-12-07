<?php
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');

function jexit($code, $arr){
  http_response_code($code);
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}

try {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jexit(405, ['success'=>false, 'message'=>'Método no permitido']);
  }

  $name    = trim($_POST['name'] ?? '');
  $guests  = (int)($_POST['guests'] ?? 0);
  $details = trim($_POST['details'] ?? '');
  $attRaw  = $_POST['attendees'] ?? null;

  if ($name === '' || $guests < 1) {
    jexit(400, ['success'=>false, 'message'=>'Nombre y cantidad de asistentes son obligatorios.']);
  }
  if ($guests > 100) {
    jexit(400, ['success'=>false, 'message'=>'Cantidad de asistentes demasiado alta.']);
  }

  $attendees = [];
  if (!empty($attRaw)) {
    $tmp = json_decode($attRaw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
      error_log("JSON decode error: " . json_last_error_msg());
      jexit(400, ['success'=>false, 'message'=>'Formato de asistentes inválido (JSON).']);
    }
    if (!is_array($tmp)) { $tmp = []; }
    $allowed = ['ninguno','celiaco','diabetico','alergias'];
    foreach ($tmp as $i => $a) {
      $aname = trim($a['name'] ?? '');
      if ($aname === '' || mb_strlen($aname) > 200) {
        jexit(400, ['success'=>false, 'message'=>"Asistente #".($i+1)." con nombre inválido."]);
      }
      $diet = strtolower(trim($a['diet'] ?? 'ninguno'));
      if (!in_array($diet, $allowed, true)) {
        jexit(400, ['success'=>false, 'message'=>"Dieta inválida para asistente #".($i+1)."."]);
      }
      if (!empty($a['intolerance']) && mb_strlen($a['intolerance']) > 255) {
        jexit(400, ['success'=>false, 'message'=>"Intolerancia demasiado larga para asistente #".($i+1)."."]);
      }
      $attendees[] = [
        'name' => $aname,
        'diet' => $diet,
        'intolerance' => trim($a['intolerance'] ?? ''),
        'is_child' => !empty($a['is_child']) ? 1 : 0
      ];
    }
  }

  $storageDir = __DIR__ . '/data';
  if (!is_dir($storageDir)) {
    if (!mkdir($storageDir, 0755, true) && !is_dir($storageDir)) {
      error_log("No se pudo crear directorio de datos: $storageDir");
      jexit(500, ['success'=>false, 'message'=>'Error al guardar RSVP (permisos).']);
    }
  }
  $file = $storageDir . '/rsvps.json';

  // leer existente
  $list = [];
  if (file_exists($file)) {
    $raw = file_get_contents($file);
    $list = json_decode($raw, true);
    if (!is_array($list)) { $list = []; }
  }

  $id = time() . '-' . random_int(1000,9999);
  $entry = [
    'id' => $id,
    'name' => $name,
    'guests' => $guests,
    'details' => $details,
    'attendees' => $attendees,
    'created_at' => date('c')
  ];
  $list[] = $entry;

  $tmpFile = $file . '.tmp';
  if (file_put_contents($tmpFile, json_encode($list, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)) === false) {
    error_log("Error escribiendo archivo temporal $tmpFile");
    jexit(500, ['success'=>false, 'message'=>'Error al guardar RSVP.']);
  }
  if (!rename($tmpFile, $file)) {
    error_log("Error renombrando $tmpFile -> $file");
    jexit(500, ['success'=>false, 'message'=>'Error al guardar RSVP.']);
  }

  jexit(200, ['success'=>true, 'id'=>$id]);

} catch (Throwable $e) {
  error_log("EXCEPTION simple RSVP: " . $e->getMessage());
  jexit(500, ['success'=>false, 'message'=>'Error en el servidor.']);
}