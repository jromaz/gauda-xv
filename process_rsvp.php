<?php
header('Content-Type: application/json; charset=utf-8');

/** ===== LOGGING ===== **/
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');
error_log("RSVP HIT " . date('Y-m-d H:i:s'));

/** ===== HELPER: responder JSON y terminar ===== **/
function jexit($code, $arr){
  http_response_code($code);
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}

try {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jexit(405, ['success'=>false, 'message'=>'Método no permitido']);
  }

  // 1) Cargar DB
  $dbPath = __DIR__ . '/db.php';
  if (!file_exists($dbPath)) {
    error_log("FATAL: db.php no encontrado en $dbPath");
    jexit(500, ['success'=>false, 'message'=>'Config DB no encontrada (db.php).']);
  }
  require_once $dbPath;

  if (!isset($pdo) || !($pdo instanceof PDO)) {
    error_log("FATAL: \$pdo no definido o no es PDO");
    jexit(500, ['success'=>false, 'message'=>'Conexión DB inválida.']);
  }

  // 2) Leer POST
  $name    = trim($_POST['name'] ?? '');
  $guests  = (int)($_POST['guests'] ?? 0);
  $details = trim($_POST['details'] ?? '');
  $attRaw  = $_POST['attendees'] ?? null;

  // Log clave-valor llegado
  error_log("POST keys: " . implode(',', array_keys($_POST)));
  error_log("name={$name} guests={$guests} detailsLen=" . strlen($details) . " attendeesLen=" . strlen((string)$attRaw));

  if ($name === '' || $guests < 1) {
    jexit(400, ['success'=>false, 'message'=>'Nombre y cantidad de asistentes son obligatorios.']);
  }

  // 3) Decodificar asistentes
  $attendees = [];
  if (!empty($attRaw)) {
    $tmp = json_decode($attRaw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
      error_log("JSON decode error: " . json_last_error_msg());
      jexit(400, ['success'=>false, 'message'=>'Formato de asistentes inválido (JSON).']);
    }
    if (!is_array($tmp)) { $tmp = []; }
    $attendees = $tmp;
  }

  // 4) Probar existencia de tablas
  try {
    $pdo->query("SELECT 1 FROM confirmations LIMIT 1");
  } catch (Throwable $ex) {
    error_log("Tabla confirmations inexistente: " . $ex->getMessage());
    jexit(500, ['success'=>false, 'message'=>'Tabla confirmations no existe. Ejecutá guada.sql.']);
  }

  // rsvp_attendees es opcional (solo si mandamos asistentes)
  $haveAttendeesTable = false;
  try {
    $pdo->query("SELECT 1 FROM rsvp_attendees LIMIT 1");
    $haveAttendeesTable = true;
  } catch (Throwable $ex) {
    if (!empty($attendees)) {
      error_log("Tabla rsvp_attendees inexistente: " . $ex->getMessage());
      jexit(500, ['success'=>false, 'message'=>'Tabla rsvp_attendees no existe. Ejecutá el ALTER/CREATE sugerido.']);
    }
  }

  // 5) Insert en transacción
  $pdo->beginTransaction();

  $stmt = $pdo->prepare("INSERT INTO confirmations (name, guests, details) VALUES (?,?,?)");
  $stmt->execute([$name, $guests, $details]);
  $confirmation_id = (int)$pdo->lastInsertId();
  error_log("Insert confirmations OK id=$confirmation_id");

  if (!empty($attendees) && $haveAttendeesTable) {
    $stmtA = $pdo->prepare("
      INSERT INTO rsvp_attendees (confirmation_id, name, celiac, diabetic, intolerance, is_child)
      VALUES (?,?,?,?,?,?)
    ");
    foreach ($attendees as $a) {
      $a_name = trim($a['name'] ?? '');
      $diet   = strtolower(trim($a['diet'] ?? 'ninguno'));
      $is_child = !empty($a['is_child']) ? 1 : 0;
      $celiac   = ($diet === 'celiaco')   ? 1 : 0;
      $diabetic = ($diet === 'diabetico') ? 1 : 0;
      $intol    = ($diet === 'alergias')  ? (trim($a['intolerance'] ?? '') ?: null) : null;

      $stmtA->execute([$confirmation_id, $a_name, $celiac, $diabetic, $intol, $is_child]);
    }
    error_log("Insert rsvp_attendees OK count=" . count($attendees));
  }

  $pdo->commit();
  jexit(200, ['success'=>true, 'id'=>$confirmation_id]);

} catch (Throwable $e) {
  if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
  error_log("EXCEPTION: " . $e->getMessage());
  jexit(500, ['success'=>false, 'message'=>'Error en el servidor', 'detail'=>$e->getMessage()]);
}
