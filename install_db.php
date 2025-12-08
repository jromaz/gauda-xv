<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador de Base de Datos - Gauda XV</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #ffd8e5 0%, #e38cab 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 700px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        h1 {
            color: #e38cab;
            margin-bottom: 10px;
            font-size: 2rem;
        }
        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
            font-size: 1rem;
        }
        .step {
            background: #f9fafb;
            border-left: 4px solid #e38cab;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .step h3 {
            color: #374151;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        .step p {
            color: #6b7280;
            line-height: 1.6;
            margin: 5px 0;
        }
        .success {
            background: #f0fdf4;
            border-left-color: #22c55e;
        }
        .error {
            background: #fef2f2;
            border-left-color: #ef4444;
        }
        .warning {
            background: #fffbeb;
            border-left-color: #f59e0b;
        }
        .btn {
            display: inline-block;
            padding: 14px 28px;
            background: linear-gradient(135deg, #ff89a6, #ff6b8f);
            color: white;
            border: none;
            border-radius: 999px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.2s;
            margin: 10px 10px 10px 0;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: transparent;
            color: #e38cab;
            border: 2px solid #e38cab;
        }
        code {
            background: #f1f5f9;
            padding: 3px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            color: #e38cab;
        }
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #e38cab;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        ul {
            margin: 10px 0 10px 20px;
            color: #6b7280;
        }
        ul li {
            margin: 5px 0;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎀 Instalador de Base de Datos</h1>
        <p class="subtitle">Configuración automática para el sistema de confirmación de asistencia</p>

        <?php
        // Configuración de la base de datos
        define('DB_HOST', '127.0.0.1');
        define('DB_USER', 'root');
        define('DB_PASS', '');
        define('DB_NAME', 'guada');

        $action = $_GET['action'] ?? 'check';
        $installed = false;

        // Función para conectar sin seleccionar DB
        function connectMySQL() {
            try {
                $pdo = new PDO('mysql:host=' . DB_HOST, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                return $pdo;
            } catch (PDOException $e) {
                return null;
            }
        }

        // Función para verificar si la DB existe
        function checkDatabase() {
            $pdo = connectMySQL();
            if (!$pdo) return false;
            
            $stmt = $pdo->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
            return $stmt->rowCount() > 0;
        }

        // Función para verificar si la tabla existe
        function checkTable() {
            try {
                $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $stmt = $pdo->query("SHOW TABLES LIKE 'confirmations'");
                if ($stmt->rowCount() === 0) return false;
                
                // Verificar que tenga todas las columnas
                $stmt = $pdo->query("DESCRIBE confirmations");
                $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                $required = ['id', 'name', 'message', 'guests', 'details', 'table_number', 'family_json', 'created_at'];
                foreach ($required as $col) {
                    if (!in_array($col, $columns)) return false;
                }
                
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        // Acción de instalación
        if ($action === 'install') {
            echo '<div class="step">';
            echo '<h3>⚙️ Instalando base de datos...</h3>';
            
            try {
                $pdo = connectMySQL();
                if (!$pdo) {
                    throw new Exception('No se pudo conectar a MySQL. Asegurate que esté corriendo en XAMPP.');
                }

                // Crear base de datos
                $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                echo '<p>✅ Base de datos <code>' . DB_NAME . '</code> creada exitosamente.</p>';

                // Seleccionar la base de datos
                $pdo->exec("USE " . DB_NAME);

                // Eliminar tabla si existe (para recrearla completa)
                $pdo->exec("DROP TABLE IF EXISTS confirmations");
                echo '<p>✅ Tabla anterior eliminada (si existía).</p>';

                // Crear tabla con todas las columnas
                $sql = "CREATE TABLE confirmations (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(255) NOT NULL COMMENT 'Nombre completo de quien confirma',
                    message TEXT DEFAULT NULL COMMENT 'Saludo o mensaje para Guadalupe',
                    guests INT NOT NULL DEFAULT 0 COMMENT 'Cantidad de acompañantes (sin contar al titular)',
                    details TEXT DEFAULT NULL COMMENT 'Alergias, celíaco, etc.',
                    table_number INT DEFAULT NULL COMMENT 'Número de mesa asignado',
                    family_json JSON DEFAULT NULL COMMENT 'Datos de la familia en formato JSON',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha y hora de confirmación'
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
                
                $pdo->exec($sql);
                echo '<p>✅ Tabla <code>confirmations</code> creada con todas las columnas.</p>';

                // Crear índices
                $pdo->exec("CREATE INDEX idx_name ON confirmations(name)");
                $pdo->exec("CREATE INDEX idx_created_at ON confirmations(created_at)");
                echo '<p>✅ Índices creados para mejor rendimiento.</p>';

                echo '</div>';
                echo '<div class="step success">';
                echo '<h3>🎉 ¡Instalación completada exitosamente!</h3>';
                echo '<p>La base de datos está lista para recibir confirmaciones.</p>';
                echo '<ul>';
                echo '<li>Base de datos: <code>' . DB_NAME . '</code></li>';
                echo '<li>Tabla: <code>confirmations</code></li>';
                echo '<li>Columnas: 8 (id, name, message, guests, details, table_number, family_json, created_at)</li>';
                echo '</ul>';
                echo '</div>';
                
                $installed = true;

            } catch (Exception $e) {
                echo '</div>';
                echo '<div class="step error">';
                echo '<h3>❌ Error durante la instalación</h3>';
                echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<p><strong>Posibles soluciones:</strong></p>';
                echo '<ul>';
                echo '<li>Asegurate que MySQL esté corriendo en el Panel de Control de XAMPP</li>';
                echo '<li>Verificá que el usuario sea <code>root</code> sin contraseña</li>';
                echo '<li>Intentá reiniciar MySQL desde XAMPP</li>';
                echo '</ul>';
                echo '</div>';
            }
        }

        // Verificación del estado actual
        if ($action === 'check' || $installed) {
            echo '<div class="step">';
            echo '<h3>🔍 Estado actual del sistema</h3>';

            // Verificar MySQL
            $mysql_ok = false;
            $pdo = connectMySQL();
            if ($pdo) {
                echo '<p>✅ Conexión a MySQL: <strong style="color: #22c55e;">Exitosa</strong></p>';
                $mysql_ok = true;
            } else {
                echo '<p>❌ Conexión a MySQL: <strong style="color: #ef4444;">Fallida</strong></p>';
                echo '</div>';
                echo '<div class="step error">';
                echo '<h3>⚠️ MySQL no está corriendo</h3>';
                echo '<p><strong>Pasos para solucionar:</strong></p>';
                echo '<ol>';
                echo '<li>Abrí el <strong>Panel de Control de XAMPP</strong></li>';
                echo '<li>Buscá la fila de <strong>MySQL</strong></li>';
                echo '<li>Hacé clic en el botón <strong>Start</strong></li>';
                echo '<li>Esperá a que el indicador se ponga verde</li>';
                echo '<li>Recargá esta página</li>';
                echo '</ol>';
                echo '</div>';
            }

            // Verificar base de datos
            if ($mysql_ok) {
                $db_exists = checkDatabase();
                if ($db_exists) {
                    echo '<p>✅ Base de datos <code>' . DB_NAME . '</code>: <strong style="color: #22c55e;">Existe</strong></p>';
                } else {
                    echo '<p>❌ Base de datos <code>' . DB_NAME . '</code>: <strong style="color: #ef4444;">No existe</strong></p>';
                }

                // Verificar tabla
                if ($db_exists) {
                    $table_ok = checkTable();
                    if ($table_ok) {
                        echo '<p>✅ Tabla <code>confirmations</code>: <strong style="color: #22c55e;">Completa</strong></p>';
                    } else {
                        echo '<p>❌ Tabla <code>confirmations</code>: <strong style="color: #ef4444;">Incompleta o no existe</strong></p>';
                    }
                }
                
                echo '</div>';

                // Mostrar acciones necesarias
                if (!$db_exists || !$table_ok) {
                    echo '<div class="step warning">';
                    echo '<h3>🔧 Acción requerida</h3>';
                    echo '<p>La base de datos necesita ser instalada o reparada.</p>';
                    echo '<p><strong>Hacé clic en el botón de abajo para instalar automáticamente:</strong></p>';
                    echo '<a href="?action=install" class="btn">🚀 Instalar Base de Datos</a>';
                    echo '</div>';
                } else {
                    echo '<div class="step success">';
                    echo '<h3>✅ Sistema listo</h3>';
                    echo '<p>La base de datos está correctamente configurada y lista para usar.</p>';
                    echo '<a href="index.php#rsvp-card" class="btn">Ir al formulario</a>';
                    echo '<a href="admin.php" class="btn btn-secondary">Ver panel admin</a>';
                    echo '<a href="http://localhost/phpmyadmin" target="_blank" class="btn btn-secondary">Abrir phpMyAdmin</a>';
                    echo '</div>';
                }
            }
        }
        ?>

        <div class="step" style="background: #f9fafb; border-left: none; margin-top: 30px;">
            <p style="font-size: 0.9rem; color: #9ca3af;">
                💡 <strong>Tip:</strong> Una vez instalada la base de datos, podés probar el formulario en la página principal
                y ver las confirmaciones en <code>admin.php</code> o en phpMyAdmin.
            </p>
        </div>
    </div>
</body>
</html>
