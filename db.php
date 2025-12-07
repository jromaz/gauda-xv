<?php
// db.php — Conexión PDO + helpers
declare(strict_types=1);

// Ajustá si hace falta (XAMPP: root / '')
const DB_HOST = '127.0.0.1';
const DB_NAME = 'guada';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

function db(): PDO {
  static $pdo = null;
  if ($pdo === null) {
    $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET;
    $opts = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
    $pdo->query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
  }
  return $pdo;
}

/** Inserta una confirmación */
function insert_confirmation(string $name, ?string $message, int $guests, ?string $details, $familyJson): int {
  // Si tu MySQL no soporta JSON y usás TEXT, casteá a string con json_encode.
  $sql = "INSERT INTO confirmations (name, message, guests, details, family_json) 
          VALUES (:n, :m, :g, :d, :f)";
  $st = db()->prepare($sql);
  $st->bindValue(':n', $name, PDO::PARAM_STR);
  $st->bindValue(':m', $message, $message===null?PDO::PARAM_NULL:PDO::PARAM_STR);
  $st->bindValue(':g', $guests, PDO::PARAM_INT);
  if ($details === null || $details === '') $st->bindValue(':d', null, PDO::PARAM_NULL);
  else $st->bindValue(':d', $details, PDO::PARAM_STR);

  // Si tu columna es JSON real:
  $st->bindValue(':f', $familyJson, $familyJson===null?PDO::PARAM_NULL:PDO::PARAM_STR);
  // Si usás TEXT (descomentar y comentar la línea de arriba):
  // $st->bindValue(':f', $familyJson===null?null:json_encode($familyJson, JSON_UNESCAPED_UNICODE), $familyJson===null?PDO::PARAM_NULL:PdO::PARAM_STR);

  $st->execute();
  return (int)db()->lastInsertId();
}

/** Listado con búsqueda + paginación */
function get_confirmations(?string $q, int $limit, int $offset): array {
  $sql = "SELECT id, name, message, guests, details, table_number, family_json, created_at
          FROM confirmations
          /**where**/
          ORDER BY created_at DESC
          LIMIT :limit OFFSET :offset";
  $params = [];
  if ($q) {
    $sql = str_replace('/**where**/', "WHERE name LIKE :q OR message LIKE :q OR details LIKE :q", $sql);
    $params[':q'] = '%'.$q.'%';
  } else {
    $sql = str_replace('/**where**/', "", $sql);
  }
  $st = db()->prepare($sql);
  foreach ($params as $k=>$v) $st->bindValue($k, $v, PDO::PARAM_STR);
  $st->bindValue(':limit', $limit, PDO::PARAM_INT);
  $st->bindValue(':offset', $offset, PDO::PARAM_INT);
  $st->execute();
  return $st->fetchAll();
}

function count_confirmations(?string $q): int {
  $sql = "SELECT COUNT(*) c FROM confirmations /**where**/";
  $params = [];
  if ($q) {
    $sql = str_replace('/**where**/', "WHERE name LIKE :q OR message LIKE :q OR details LIKE :q", $sql);
    $params[':q'] = '%'.$q.'%';
  } else {
    $sql = str_replace('/**where**/', "", $sql);
  }
  $st = db()->prepare($sql);
  foreach ($params as $k=>$v) $st->bindValue($k, $v, PDO::PARAM_STR);
  $st->execute();
  return (int)$st->fetchColumn();
}

/** Totales (familias = filas; personas = 1 + guests por fila) */
function get_totals(?string $q=null): array {
  $where = ''; $params = [];
  if ($q) { $where = "WHERE name LIKE :q OR message LIKE :q OR details LIKE :q"; $params[':q'] = '%'.$q.'%'; }
  $st = db()->prepare("SELECT COUNT(*) familias, COALESCE(SUM(1+guests),0) personas FROM confirmations $where");
  foreach ($params as $k=>$v) $st->bindValue($k,$v,PDO::PARAM_STR);
  $st->execute();
  $r = $st->fetch();
  return ['familias'=>(int)$r['familias'],'personas'=>(int)$r['personas']];
}

function update_table_number(int $id, ?int $tableNumber): bool {
  $st = db()->prepare("UPDATE confirmations SET table_number = :tn WHERE id = :id");
  if ($tableNumber === null) $st->bindValue(':tn', null, PDO::PARAM_NULL);
  else $st->bindValue(':tn', $tableNumber, PDO::PARAM_INT);
  $st->bindValue(':id', $id, PDO::PARAM_INT);
  return $st->execute();
}

function delete_confirmation(int $id): bool {
  $st = db()->prepare("DELETE FROM confirmations WHERE id = :id");
  $st->bindValue(':id', $id, PDO::PARAM_INT);
  return $st->execute();
}

function stream_csv(?string $q=null): void {
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="confirmations.csv"');
  $out = fopen('php://output','w');
  fputcsv($out, ['id','name','message','guests','total_people','details','table_number','family_json','created_at']);

  $page=0; $per=500;
  do {
    $rows = get_confirmations($q,$per,$page*$per);
    foreach ($rows as $r) {
      $total = 1 + (int)$r['guests'];
      fputcsv($out, [
        $r['id'],$r['name'],$r['message'],$r['guests'],$total,$r['details'],$r['table_number'],$r['family_json'],$r['created_at']
      ]);
    }
    $page++;
  } while (count($rows) === $per);

  fclose($out); exit;
}
