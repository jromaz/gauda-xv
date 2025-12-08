<?php
// db.php — Conexión PDO + helpers
declare(strict_types=1);

// Ajustá si hace falta (XAMPP: root / '')
const DB_HOST = '127.0.0.1';
const DB_NAME = 'guada2';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

function db(): PDO {
  static $pdo = null;
  if ($pdo === null) {
    $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET;
    $opts = [
      PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
  }
  return $pdo;
}

/**
 * Inserta una confirmación en la base.
 *
 * @param string      $name       Nombre de quien confirma
 * @param string|null $message    Mensaje opcional
 * @param int         $guests     Invitados extra
 * @param string|null $details    Detalles (alergias, etc.)
 * @param mixed       $familyJson Array/objeto o JSON, según cómo lo uses
 */
function insert_confirmation(string $name, ?string $message, int $guests, ?string $details, $familyJson): int {
  // Si tu MySQL no soporta JSON y usás TEXT, casteá a string con json_encode.
  $sql = "INSERT INTO confirmations (name, message, guests, details, family_json) 
          VALUES (:n, :m, :g, :d, :f)";
  $st = db()->prepare($sql);
  $st->bindValue(':n', $name, PDO::PARAM_STR);
  if ($message === null || $message === '') {
    $st->bindValue(':m', null, PDO::PARAM_NULL);
  } else {
    $st->bindValue(':m', $message, PDO::PARAM_STR);
  }
  $st->bindValue(':g', $guests, PDO::PARAM_INT);

  if ($details === null || $details === '') {
    $st->bindValue(':d', null, PDO::PARAM_NULL);
  } else {
    $st->bindValue(':d', $details, PDO::PARAM_STR);
  }

  if ($familyJson === null || $familyJson === '') {
    $st->bindValue(':f', null, PDO::PARAM_NULL);
  } else {
    // Si viene como array/objeto, lo convertimos a JSON
    if (!is_string($familyJson)) {
      $familyJson = json_encode($familyJson, JSON_UNESCAPED_UNICODE);
    }
    $st->bindValue(':f', $familyJson, PDO::PARAM_STR);
  }

  $st->execute();
  return (int)db()->lastInsertId();
}

/**
 * Obtiene confirmaciones paginadas, con búsqueda opcional.
 */
function get_confirmations(?string $q = null, int $limit = 50, int $offset = 0): array {
  $sql = "SELECT * FROM confirmations";
  $params = [];
  if ($q !== null && $q !== '') {
    $sql .= " WHERE name LIKE :q1 OR message LIKE :q2 OR details LIKE :q3";
    $params[':q1'] = "%$q%";
    $params[':q2'] = "%$q%";
    $params[':q3'] = "%$q%";
  }
  $sql .= " ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset";
  $st = db()->prepare($sql);
  foreach ($params as $k => $v) {
    $st->bindValue($k, $v, PDO::PARAM_STR);
  }
  $st->bindValue(':limit', $limit, PDO::PARAM_INT);
  $st->bindValue(':offset', $offset, PDO::PARAM_INT);
  $st->execute();
  return $st->fetchAll();
}

/**
 * Cuenta cuántas confirmaciones hay (para paginar).
 */
function count_confirmations(?string $q = null): int {
  $sql = "SELECT COUNT(*) AS c FROM confirmations";
  $params = [];
  if ($q !== null && $q !== '') {
    $sql .= " WHERE name LIKE :q1 OR message LIKE :q2 OR details LIKE :q3";
    $params[':q1'] = "%$q%";
    $params[':q2'] = "%$q%";
    $params[':q3'] = "%$q%";
  }
  $st = db()->prepare($sql);
  foreach ($params as $k => $v) {
    $st->bindValue($k, $v, PDO::PARAM_STR);
  }
  $st->execute();
  $row = $st->fetch();
  return (int)($row['c'] ?? 0);
}

/**
 * Devuelve totales de familias y personas (1 + guests).
 */
function get_totals(?string $q = null): array {
  $sql = "SELECT COUNT(*) AS familias, 
                 COALESCE(SUM(1 + guests), 0) AS personas
          FROM confirmations";
  $params = [];
  if ($q !== null && $q !== '') {
    $sql .= " WHERE name LIKE :q1 OR message LIKE :q2 OR details LIKE :q3";
    $params[':q1'] = "%$q%";
    $params[':q2'] = "%$q%";
    $params[':q3'] = "%$q%";
  }
  $st = db()->prepare($sql);
  foreach ($params as $k => $v) {
    $st->bindValue($k, $v, PDO::PARAM_STR);
  }
  $st->execute();
  $r = $st->fetch();
  return [
    'familias' => (int)($r['familias'] ?? 0),
    'personas' => (int)($r['personas'] ?? 0),
  ];
}

/**
 * Actualiza el número de mesa.
 */
function update_table_number(int $id, ?int $tableNumber): bool {
  $st = db()->prepare("UPDATE confirmations SET table_number = :tn WHERE id = :id");
  if ($tableNumber === null) {
    $st->bindValue(':tn', null, PDO::PARAM_NULL);
  } else {
    $st->bindValue(':tn', $tableNumber, PDO::PARAM_INT);
  }
  $st->bindValue(':id', $id, PDO::PARAM_INT);
  return $st->execute();
}

/**
 * Borra una confirmación.
 */
function delete_confirmation(int $id): bool {
  $st = db()->prepare("DELETE FROM confirmations WHERE id = :id");
  $st->bindValue(':id', $id, PDO::PARAM_INT);
  return $st->execute();
}

/**
 * Exporta las confirmaciones a CSV directo al navegador.
 */
function stream_csv(?string $q = null): void {
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="confirmaciones_guada.csv"');

  $out = fopen('php://output', 'w');
  fputcsv($out, [
    'id',
    'name',
    'message',
    'guests',
    'total_people',
    'details',
    'table_number',
    'family_json',
    'created_at',
  ]);

  $page = 0;
  $per  = 500;
  do {
    $rows = get_confirmations($q, $per, $page * $per);
    foreach ($rows as $r) {
      $total = 1 + (int)$r['guests'];
      fputcsv($out, [
        $r['id'],
        $r['name'],
        $r['message'],
        $r['guests'],
        $total,
        $r['details'],
        $r['table_number'],
        $r['family_json'],
        $r['created_at'],
      ]);
    }
    $page++;
  } while (count($rows) === $per);

  fclose($out);
  exit;
}
