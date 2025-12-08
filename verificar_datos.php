<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar Datos - Gauda XV</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #ffd8e5 0%, #e38cab 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        h1 {
            color: #e38cab;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background: #e38cab;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #f1e7ee;
        }
        tr:hover {
            background: #fef7f0;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .badge-success {
            background: #dcfce7;
            color: #16a34a;
        }
        .badge-info {
            background: #dbeafe;
            color: #2563eb;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
           margin: 20px 0;
        }
        .alert-success {
            background: #f0fdf4;
            border-left: 4px solid #22c55e;
            color: #16a34a;
        }
        .alert-warning {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            color: #d97706;
        }
        .alert-error {
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #dc2626;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #ff89a6, #ff6b8f);
            color: white;
            border: none;
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none;
            margin: 5px;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        code {
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
            color: #e38cab;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Verificación de Datos Guardados</h1>
        
        <?php
        // Incluir la conexión
        require_once __DIR__ . '/db.php';
        
        try {
            $pdo = db();
            
            // Contar total de confirmaciones
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM confirmations");
            $total = $stmt->fetch()['total'];
            
            echo "<div class='alert alert-success'>";
            echo "<strong>🎉 Conexión exitosa!</strong><br>";
            echo "Total de confirmaciones recibidas: <strong>{$total}</strong>";
            echo "</div>";
            
            // Obtener últimas confirmaciones
            $stmt = $pdo->query("
                SELECT id, name, message, guests, details, created_at 
                FROM confirmations 
                ORDER BY created_at DESC 
                LIMIT 10
            ");
            $confirmations = $stmt->fetchAll();
            
            if (empty($confirmations)) {
                echo "<div class='alert alert-warning'>";
                echo "⚠️ No hay confirmaciones guardadas todavía.";
                echo "</div>";
            } else {
                echo "<h2>📋 Últimas confirmaciones</h2>";
                echo "<table>";
                echo "<thead>";
                echo "<tr>";
                echo "<th>ID</th>";
                echo "<th>Nombre</th>";
                echo "<th>Mensaje</th>";
                echo "<th>Acompañantes</th>";
                echo "<th>Total Personas</th>";
                echo "<th>Fecha</th>";
                echo "</tr>";
                echo "</thead>";
                echo "<tbody>";
                
                foreach ($confirmations as $conf) {
                    $totalPersonas = 1 + (int)$conf['guests'];
                    $fecha = date('d/m/Y H:i', strtotime($conf['created_at']));
                    
                    echo "<tr>";
                    echo "<td><span class='badge badge-info'>#{$conf['id']}</span></td>";
                    echo "<td><strong>" . htmlspecialchars($conf['name']) . "</strong></td>";
                    echo "<td>" . ($conf['message'] ? htmlspecialchars($conf['message']) : '<em style="color:#999">Sin mensaje</em>') . "</td>";
                    echo "<td>{$conf['guests']}</td>";
                    echo "<td><span class='badge badge-success'>{$totalPersonas} personas</span></td>";
                    echo "<td>{$fecha}</td>";
                    echo "</tr>";
                    
                    if ($conf['details']) {
                        echo "<tr style='background:#fef7f0'>";
                        echo "<td></td>";
                        echo "<td colspan='5'>";
                        echo "<small><strong>Detalles:</strong> " . htmlspecialchars($conf['details']) . "</small>";
                        echo "</td>";
                        echo "</tr>";
                    }
                }
                
                echo "</tbody>";
                echo "</table>";
            }
            
            // Estadísticas
            $stmt = $pdo->query("SUM(1 + guests) as total_personas FROM confirmations");
            $stats = $stmt->fetch();
            
            echo "<h2>📊 Estadísticas</h2>";
            echo "<div style='display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin:20px 0'>";
            
            echo "<div style='background:#f0fdf4;padding:20px;border-radius:10px;text-align:center'>";
            echo "<div style='font-size:2rem;font-weight:700;color:#16a34a'>{$total}</div>";
            echo "<div style='color:#6b7280'>Confirmaciones</div>";
            echo "</div>";
            
            echo "<div style='background:#dbeafe;padding:20px;border-radius:10px;text-align:center'>";
            echo "<div style='font-size:2rem;font-weight:700;color:#2563eb'>" . ($stats['total_personas'] ?? 0) . "</div>";
            echo "<div style='color:#6b7280'>Total Personas</div>";
            echo "</div>";
            
            echo "</div>";
            
        } catch (Exception $e) {
            echo "<div class='alert alert-error'>";
            echo "<strong>❌ Error de conexión:</strong><br>";
            echo htmlspecialchars($e->getMessage());
            echo "<br><br>";
            echo "<strong>Solución:</strong> Asegurate que MySQL esté corriendo y que";
            echo " hayas ejecutado el instalador.";
            echo "</div>";
        }
        ?>
        
        <div style="margin-top:30px;padding-top:20px;border-top:2px solid #f1e7ee">
            <a href="index.php" class="btn">← Volver al sitio</a>
            <a href="admin.php" class="btn">Ver panel completo</a>
            <a href="install_db.php" class="btn" style="background:transparent;color:#e38cab;border:2px solid #e38cab">Reinstalar BD</a>
        </div>
        
        <div style="margin-top:20px;padding:15px;background:#f9fafb;border-radius:10px">
            <p style="margin:0;color:#6b7280;font-size:0.9rem">
                💡 <strong>Tip:</strong> Si querés acceder a phpMyAdmin, necesitás configurar 
                <code>C:\xampp\phpMyAdmin\config.inc.php</code> para usar <code>127.0.0.1</code> 
                en lugar de <code>localhost</code>, y reiniciar Apache desde XAMPP.
            </p>
        </div>
    </div>
</body>
</html>
