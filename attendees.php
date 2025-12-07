<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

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
<title>Asistentes · Tarjeta de Guada</title>
<link rel="stylesheet" href="styles.css">
<style>
.list{list-style:none;padding:0;margin:0;display:grid;gap:.6rem}
.item{display:flex;gap:.8rem;justify-content:space-between;align-items:center;padding:.75rem 1rem;border:1px solid #f1e7ee;background:#fff;border-radius:14px;box-shadow:0 8px 18px rgba(0,0,0,.06)}
.name{font-weight:700;color:#334155}
.sub{font-size:.85rem;color:#64748b}
.badge{display:inline-block;padding:.25rem .6rem;border-radius:999px;background:#ffe1ea;color:#c21f5a;font-weight:700;font-size:.85rem}
.pagination{display:flex;gap:.4rem;justify-content:center;margin:12px 0}
.pagination a{padding:.4rem .7rem;border:1px solid #eee;border-radius:10px;background:#fff;color:#555;text-decoration:none}
.pagination a.active{background:#ff6b8f;color:#fff;border-color:#ff6b8f}
.searchbar{display:grid;grid-template-columns:1fr auto auto;gap:.5rem;align-items:center}
@media (max-width:640px){.searchbar{grid-template-columns:1fr}}
.details{color:#6b7280;margin-top:.25rem}
</style>
</head>
<body>
  <div class="page">
    <div class="site-hero">
      <h1 class="brand-title">Asistentes</h1>
      <p class="brand-sub">Familias: <strong><?= $tot['familias'] ?></strong> · Personas: <strong><?= $tot['personas'] ?></strong></p>
    </div>

    <div class="card">
      <div class="card-head"><h2 class="card-title">Buscar</h2></div>
      <form class="searchbar" method="get">
        <input class="form-input" type="text" name="q" placeholder="Nombre, email o detalle…" value="<?= htmlspecialchars($q) ?>">
        <button class="btn" type="submit">🔎 Buscar</button>
        <a class="btn-ghost" href="attendees.php">Limpiar</a>
      </form>
    </div>

    <div class="card">
      <div class="card-head"><h2 class="card-title">Confirmaciones</h2></div>
      <ul class="list">
        <?php if (!$rows): ?>
          <li class="item" style="justify-content:center;color:#6b7280">Aún no hay confirmaciones.</li>
        <?php else:
          foreach ($rows as $r):
            $total = 1 + (int)$r['guests'];
            $fam = [];
            if (!empty($r['family_json'])) {
              $decoded = json_decode($r['family_json'], true);
              if (!empty($decoded['members']) && is_array($decoded['members'])) $fam = $decoded['members'];
            }
        ?>
        <li class="item">
          <div>
            <div class="name"><?= htmlspecialchars($r['name']) ?></div>
            <div class="sub"><?= htmlspecialchars((string)$r['email']) ?></div>
            <?php if (!empty($r['details'])): ?>
              <div class="details"><?= nl2br(htmlspecialchars($r['details'])) ?></div>
            <?php endif; ?>
            <?php if ($fam): ?>
              <div class="details">Grupo: <?= htmlspecialchars(implode(', ', $fam)) ?></div>
            <?php endif; ?>
          </div>
          <div><span class="badge"><?= $total ?> persona<?= $total===1?'':'s' ?></span></div>
        </li>
        <?php endforeach; endif; ?>
      </ul>

      <?php if ($pages>1): ?>
      <div class="pagination">
        <?php for($i=1;$i<=$pages;$i++):
          $u='attendees.php?page='.$i.($q?('&q='.urlencode($q)):''); ?>
          <a class="<?= $i===$page?'active':'' ?>" href="<?= htmlspecialchars($u) ?>"><?= $i ?></a>
        <?php endfor; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="site-footer"><p>Tarjeta de Guada</p></div>
  </div>
</body>
</html>
