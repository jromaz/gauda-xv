<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/db.php';

// 🔒 Contraseña de administración
const ADMIN_PASS = 'guada2025';

// Login simple
if (isset($_POST['do_login'])) {
  $ok = hash_equals(ADMIN_PASS, $_POST['password'] ?? '');
  if ($ok) { $_SESSION['gest_ok'] = true; header('Location: gestion_invitados.php'); exit; }
  $login_error = 'Contraseña incorrecta';
}
if (isset($_GET['logout'])) { session_destroy(); header('Location: gestion_invitados.php'); exit; }

if (empty($_SESSION['gest_ok'])): ?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Acceso · Gestión de Invitados</title>
<link rel="stylesheet" href="styles.css">
<style>.login-card{max-width:420px;margin:12vh auto;padding:28px}</style>
</head>
<body>
<div class="page">
  <div class="card login-card">
    <div class="card-head"><h2 class="card-title">Gestión de Invitados</h2></div>
    <?php if(!empty($login_error)):?>
      <div style="background:#ffe1ea;color:#c21f5a;padding:.5rem;border-radius:8px;margin-bottom:1rem;font-weight:700">
        <?= htmlspecialchars($login_error) ?>
      </div>
    <?php endif;?>
    <form method="post" class="form-row">
      <label class="form-label" for="password">Contraseña</label>
      <input class="form-input" id="password" name="password" type="password" required autofocus>
      <button class="btn" type="submit" name="do_login" value="1">Entrar</button>
    </form>
    <div style="text-align:center;margin-top:1.5rem">
        <a href="index.php" class="btn-ghost" style="font-size:0.9rem">← Volver al inicio</a>
    </div>
  </div>
</div>
</body>
</html>
<?php exit; endif;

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
  header('Location: gestion_invitados.php'); exit;
}
if ($action==='delete' && $_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $id=(int)($_POST['id']??0);
  delete_confirmation($id);
  header('Location: gestion_invitados.php'); exit;
}
if ($action==='export') {
  $q = $_GET['q'] ?? null;
  // Reutilizamos la función de db.php
  stream_csv($q);
}

// Listado y Paginación
$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per  = 20;

$totalRows = count_confirmations($q);
$pages = max(1, (int)ceil($totalRows/$per));
$offset = ($page-1)*$per;

$rows = get_confirmations($q,$per,$offset);
$tot = get_totals($q);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Gestión de Invitados · Tarjeta de Guada</title>
<link rel="stylesheet" href="styles.css">
<style>
/* Estilos específicos para esta vista de gestión (Modo Sistema) */
body {
  background-color: #f1f5f9; /* Slate 100 */
  color: #334155;
}
/* Ocultar fondos festivos */
.page-bg, .video-overlay { display: none !important; }

.page {
  max-width: 1200px !important; /* Wider dashboard view */
  padding: 2rem 1rem;
}

/* System Header */
.site-hero {
  text-align: left;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #e2e8f0;
}
.brand-title {
  font-family: 'DM Sans', system-ui, sans-serif !important;
  font-size: 2rem !important;
  background: none !important;
  -webkit-text-fill-color: initial !important;
  color: #1e293b !important;
  text-shadow: none !important;
  margin: 0;
}
.brand-sub {
  font-family: 'DM Sans', system-ui, sans-serif !important;
  font-size: 1rem;
  color: #64748b;
  margin: 0;
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* Stats Dashboard */
.stats-bar {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}
.stat-box {
  background: #fff;
  padding: 1.5rem;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  text-align: left;
  display: flex;
  flex-direction: column-reverse;
}
.stat-num {
  font-family: 'DM Sans', system-ui, sans-serif !important; /* No script */
  font-size: 2.5rem;
  font-weight: 700;
  color: #334155;
  line-height: 1;
}
.stat-lbl {
  font-size: 0.85rem;
  font-weight: 600;
  color: #94a3b8;
  text-transform: uppercase;
  margin-bottom: 0.5rem;
}

/* Search & filter bar */
.searchbar {
  background: #fff;
  padding: 1rem;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 2px rgba(0,0,0,0.05);
  display: grid;
  grid-template-columns: 1fr auto auto;
  gap: 1rem;
  margin-bottom: 2rem;
}
.searchbar .form-input {
  background: #f8fafc;
  border-color: #e2e8f0;
}

/* Grid de Tarjetas */
.card-head { display: none; } /* Hide generic card headers in this view */

.list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
  gap: 1.5rem;
}

.guest-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 0; /* padding handled inside sections */
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  transition: transform .2s, box-shadow .2s;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}
.guest-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
  border-color: #cbd5e1;
}

.gc-header {
  background: #f8fafc;
  padding: 1rem;
  border-bottom: 1px solid #f1f5f9;
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}
.gc-name {
  font-size: 1.1rem;
  font-weight: 600;
  color: #0f172a;
}
.gc-meta {
  font-size: 0.85rem;
  color: #64748b;
  margin-top: 2px;
}
.gc-badge {
  background: #fff0f5; /* pink-50 */
  color: #be185d;     /* pink-700 */
  padding: 2px 8px;
  border-radius: 6px;
  font-size: 0.75rem;
  font-weight: 600;
  border: 1px solid #fce7f3;
}

.gc-details {
  padding: 1rem;
  font-size: 0.9rem;
  color: #475569;
  border: 0; /* Remove old border */
  background: #fff;
  flex-grow: 1;
}

.gc-details p { margin-bottom: 0.5rem; }
.gc-group {
  margin-top: 0.8rem;
  padding-top: 0.8rem;
  border-top: 1px solid #f1f5f9;
}
.kbd-name {
  background: #f1f5f9;
  color: #334155;
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 0.85rem;
}

.gc-actions {
  padding: 0.75rem 1rem;
  background: #fff;
  border-top: 1px solid #f1f5f9;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 0.5rem;
}

.table-form {
  display: flex;
  align-items: center;
  gap: 6px;
}
.table-input {
  width: 60px;
  padding: 4px 8px;
  font-size: 0.9rem;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
  text-align: center;
}

/* Pagination */
.pagination { margin-top: 2rem; }

/* Keep Button Styles from styles.css (Pearly) but ensure they fit size-wise */
.btn, .btn-ghost {
  font-size: 0.9rem;
  padding: 0.5rem 1rem;
}

@media (max-width: 640px) {
  .searchbar { grid-template-columns: 1fr; }
  .list { grid-template-columns: 1fr; }
}
</style>
</head>
<body>
  
<!-- Background effects from main site -->
<div class="page-bg"></div>
<div class="video-overlay"></div>

<div class="page">
    <div class="site-hero">
      <h1 class="brand-title">Gestión de Invitados</h1>
      <p class="brand-sub">Panel de Control</p>
    </div>

    <div class="stats-bar">
      <div class="stat-box">
        <div class="stat-num"><?= $tot['familias'] ?></div>
        <div class="stat-lbl">Familias</div>
      </div>
      <div class="stat-box">
        <div class="stat-num"><?= $tot['personas'] ?></div>
        <div class="stat-lbl">Personas</div>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><h2 class="card-title">Buscar</h2></div>
      <form class="searchbar" method="get">
        <input class="form-input" type="text" name="q" placeholder="Nombre, email, mensaje o detalles…" value="<?= htmlspecialchars($q) ?>">
        <button class="btn" type="submit">🔎 Buscar</button>
        <?php if($q): ?>
            <a class="btn-ghost" href="gestion_invitados.php">Limpiar</a>
        <?php endif; ?>
      </form>
      
      <div class="actions-center" style="margin-top: 1rem; border-top: 1px solid #eee; padding-top: 1rem;">
         <a href="gestion_invitados.php?action=export<?= $q ? '&q='.urlencode($q) : '' ?>" class="btn-ghost" style="font-size: 0.9rem;">
           ⬇ Descargar CSV
         </a>

      </div>
    </div>

    <!-- Resultados -->
    <?php if (!$rows): ?>
        <div class="card" style="text-align:center;color:#6b7280;padding:3rem;">
           <p>No se encontraron invitados.</p>
        </div>
    <?php else: ?>
        <ul class="list">
          <?php foreach ($rows as $r):
            $total = 1 + (int)$r['guests'];
            $fam = [];
            if (!empty($r['family_json'])) {
              $decoded = json_decode($r['family_json'], true);
              if (!empty($decoded['members']) && is_array($decoded['members'])) $fam = $decoded['members'];
            }
          ?>
          <li class="guest-card">
              <!-- Encabezado Tarjeta -->
              <div class="gc-header">
                  <div>
                      <div class="gc-name"><?= htmlspecialchars($r['name']) ?></div>
                      <div class="gc-meta">
                        Registrado: <?= date('d/m/Y H:i', strtotime($r['created_at'])) ?>
                        <?php if($r['table_number']): ?>
                           · <strong>Mesa <?= (int)$r['table_number'] ?></strong>
                        <?php endif; ?>
                      </div>
                  </div>
                  <div class="gc-badge">
                      <?= $total ?> persona<?= $total===1?'':'s' ?> total
                  </div>
              </div>

              <!-- Detalles / Mensaje -->
              <?php if (!empty($r['message']) || !empty($r['details']) || !empty($fam)): ?>
              <div class="gc-details">
                  <?php if(!empty($r['message'])): ?>
                    <p><strong>Mensaje:</strong> <em>"<?= htmlspecialchars($r['message']) ?>"</em></p>
                  <?php endif; ?>
                  
                  <?php if(!empty($r['details'])): ?>
                    <p><strong>Observaciones:</strong> <?= nl2br(htmlspecialchars($r['details'])) ?></p>
                  <?php endif; ?>

                  <?php if($fam): ?>
                    <div class="gc-group">
                        <strong>Grupo:</strong> 
                        <?= implode(', ', array_map(function($m){ return '<span class="kbd-name">'.htmlspecialchars($m).'</span>'; }, $fam)) ?>
                    </div>
                  <?php endif; ?>
              </div>
              <?php endif; ?>

              <!-- Acciones -->
              <div class="gc-actions">
                  <!-- Asignar Mesa -->
                  <form method="post" class="table-form">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($CSRF) ?>">
                    <input type="hidden" name="action" value="assign_table">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    
                    <label for="mesa-<?= $r['id'] ?>" style="font-size:0.9rem;color:#555">Mesa:</label>
                    <input id="mesa-<?= $r['id'] ?>" class="table-input" type="number" name="table_number" min="0" step="1" 
                           placeholder="-" value="<?= htmlspecialchars((string)$r['table_number']) ?>">
                    <button class="btn-ghost" type="submit" style="padding:.3rem .6rem;font-size:0.8rem">Guardar</button>
                  </form>

                  <!-- Eliminar -->
                  <form method="post" onsubmit="return confirm('¿Estás seguro de ELIMINAR a <?= htmlspecialchars($r['name']) ?>? Esta acción no se puede deshacer.');">
                      <input type="hidden" name="csrf" value="<?= htmlspecialchars($CSRF) ?>">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                      <button type="submit" style="background:none;border:none;color:#ef4444;cursor:pointer;font-weight:600;font-size:0.9rem;display:flex;align-items:center;gap:4px;">
                        🗑 Eliminar
                      </button>
                  </form>
              </div>
          </li>
          <?php endforeach; ?>
        </ul>

        <?php if ($pages>1): ?>
          <div class="pagination">
            <?php for($i=1;$i<=$pages;$i++):
              $u='gestion_invitados.php?page='.$i.($q?('&q='.urlencode($q)):''); ?>
              <a class="<?= $i===$page?'active':'' ?>" href="<?= htmlspecialchars($u) ?>"><?= $i ?></a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>

    <?php endif; ?>

    <div class="site-footer"><p>powered by BandS· Tarjeta de Guada</p></div>
</div>

</body>
</html>
