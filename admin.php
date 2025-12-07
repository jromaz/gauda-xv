<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db.php';

// 🔒 Cambiá la contraseña
const ADMIN_PASS = 'guada2025';

// Login básico
if (isset($_POST['do_login'])) {
  $ok = hash_equals(ADMIN_PASS, $_POST['password'] ?? '');
  if ($ok) { $_SESSION['admin_ok'] = true; header('Location: admin.php'); exit; }
  $login_error = 'Contraseña incorrecta';
}
if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }

if (empty($_SESSION['admin_ok'])): ?>
<!doctype html><html lang="es"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin · Tarjeta de Guada</title><link rel="stylesheet" href="styles.css">
<style>.login-card{max-width:420px;margin:12vh auto;padding:28px}</style></head>
<body><div class="page"><div class="card login-card">
  <div class="card-head"><h2 class="card-title">Acceso</h2></div>
  <?php if(!empty($login_error)):?><div class="alert" style="color:#b00020"><?= htmlspecialchars($login_error) ?></div><?php endif;?>
  <form method="post" class="form-row">
    <label class="form-label" for="password">Contraseña</label>
    <input class="form-input" id="password" name="password" type="password" required>
    <button class="btn" type="submit" name="do_login" value="1">Entrar</button>
  </form>
  <p class="note" style="margin-top:10px">Tip: cambiá <strong>ADMIN_PASS</strong> en <code>admin.php</code>.</p>
</div></div></body></html><?php exit; endif;

// CSRF
if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(16));
$CSRF = $_SESSION['csrf'];
function csrf_check() {
  if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) { http_response_code(400); exit('CSRF inválido'); }
}

// Acciones
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action==='assign_table' && $_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $id=(int)($_POST['id']??0);
  $tn=trim($_POST['table_number']??'');
  $table = ($tn===''?null:max(0,(int)$tn));
  update_table_number($id,$table);
  header('Location: admin.php'); exit;
}
if ($action==='delete' && $_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $id=(int)($_POST['id']??0);
  delete_confirmation($id);
  header('Location: admin.php'); exit;
}
if ($action==='export') {
  $q = $_GET['q'] ?? null;
  stream_csv($q);
}

// Listado
$q = isset($_GET['q'])?trim((string)$_GET['q']):'';
$page=max(1,(int)($_GET['page']??1)); $per=12;
$total = count_confirmations($q); $pages=(int)max(1,ceil($total/$per)); $offset=($page-1)*$per;
$rows = get_confirmations($q,$per,$offset); $tot = get_totals($q);
?>
<!doctype html><html lang="es"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin · Tarjeta de Guada</title>
<link rel="stylesheet" href="styles.css">
<style>
.table{width:100%;border-collapse:collapse}
.table th,.table td{padding:10px;border-bottom:1px solid #eee;text-align:left;vertical-align:top}
.badge{display:inline-block;padding:.2rem .5rem;border-radius:999px;background:#ffe1ea;color:#c21f5a;font-weight:700;font-size:.85rem}
.tools{display:flex;gap:.4rem;flex-wrap:wrap;justify-content:center}
.pagination{display:flex;gap:.4rem;justify-content:center;margin:12px 0}
.pagination a{padding:.4rem .7rem;border:1px solid #eee;border-radius:10px;background:#fff;color:#555;text-decoration:none}
.pagination a.active{background:#ff6b8f;color:#fff;border-color:#ff6b8f}
.searchbar{display:grid;grid-template-columns:1fr auto auto;gap:.5rem;align-items:center}
@media (max-width:640px){.searchbar{grid-template-columns:1fr}}
.small{color:#6b7280;font-size:.85rem}
.kbd{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; background:#f3f4f6; padding:.08rem .4rem; border-radius:6px}
</style>
</head>
<body>
  <div class="page">
    <div class="site-hero">
      <h1 class="brand-title">Panel de Confirmaciones</h1>
      <p class="brand-sub">Familias: <strong><?= $tot['familias'] ?></strong> · Personas: <strong><?= $tot['personas'] ?></strong></p>
      <div class="actions-center" style="margin-top:.8rem">
        <a class="btn" href="admin.php?action=export<?= $q ? '&q='.urlencode($q) : '' ?>">⬇ Exportar CSV</a>
        <a class="btn-ghost" href="admin.php?logout=1">Salir</a>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><h2 class="card-title">Buscar</h2></div>
      <form class="searchbar" method="get" action="admin.php">
        <input class="form-input" type="text" name="q" placeholder="Nombre, mensaje o detalle…" value="<?= htmlspecialchars($q) ?>">
        <button class="btn" type="submit">🔎 Buscar</button>
        <a class="btn-ghost" href="admin.php">Limpiar</a>
      </form>
    </div>

    <div class="card" style="overflow:auto">
      <div class="card-head"><h2 class="card-title">Resultados</h2></div>
      <table class="table">
        <thead><tr>
          <th>ID</th><th>Nombre</th><th>Mensaje</th><th>Invitados</th><th>Total</th><th>Detalles / Grupo</th><th>Mesa</th><th>Creado</th><th>Acciones</th>
        </tr></thead>
        <tbody>
        <?php if(!$rows): ?>
          <tr><td colspan="9" style="text-align:center;color:#6b7280">Sin resultados</td></tr>
        <?php else: foreach($rows as $r):
          $total=1+(int)$r['guests'];
          $fam=[];
          if (!empty($r['family_json'])) {
            $decoded=json_decode($r['family_json'], true);
            if (!empty($decoded['members']) && is_array($decoded['members'])) $fam=$decoded['members'];
          }
        ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><strong><?= htmlspecialchars($r['name']) ?></strong></td>
            <td class="small" style="max-width:200px; word-wrap:break-word; font-style:italic;"><?= htmlspecialchars((string)$r['message']) ?></td>
            <td><span class="badge">+<?= (int)$r['guests'] ?></span></td>
            <td><?= $total ?></td>
            <td style="max-width:360px" class="small">
              <?php if(!empty($r['details'])): ?>
                <div><?= nl2br(htmlspecialchars($r['details'])) ?></div>
              <?php endif; ?>
              <?php if($fam): ?>
                <div>Grupo: <span class="kbd"><?= htmlspecialchars(implode('</span>, <span class="kbd">', $fam)) ?></span></div>
              <?php endif; ?>
            </td>
            <td>
              <form method="post" class="tools" action="admin.php">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($CSRF) ?>">
                <input type="hidden" name="action" value="assign_table">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input class="form-input" type="number" name="table_number" min="0" step="1" value="<?= htmlspecialchars((string)$r['table_number']) ?>" style="max-width:90px">
                <button class="btn" type="submit">Asignar</button>
              </form>
            </td>
            <td><small><?= htmlspecialchars($r['created_at']) ?></small></td>
            <td>
              <form method="post" onsubmit="return confirm('¿Eliminar confirmación?')">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($CSRF) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <button class="btn-ghost" type="submit">🗑 Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>

      <?php if($pages>1): ?>
      <div class="pagination">
        <?php for($i=1;$i<=$pages;$i++):
          $u='admin.php?page='.$i.($q?('&q='.urlencode($q)):''); ?>
          <a class="<?= $i===$page?'active':'' ?>" href="<?= htmlspecialchars($u) ?>"><?= $i ?></a>
        <?php endfor; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="site-footer"><p>Panel · Tarjeta de Guada</p></div>
  </div>
</body></html>
