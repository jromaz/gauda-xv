<?php
// test_mysql_connection.php - Diagnóstico detallado de MySQL

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico MySQL - Gauda XV</title>
    <style>
        body {
            font-family: monospace;
            background: #1a1a1a;
            color: #00ff00;
            padding: 20px;
            line-height: 1.6;
        }
        .success { color: #00ff00; }
        .error { color: #ff4444; }
        .warning { color: #ffcc00; }
        .info { color: #4da6ff; }
        h1 { color: #ff6b8f; border-bottom: 2px solid #ff6b8f; padding-bottom: 10px; }
        h2 { color: #e38cab; margin-top: 30px; }
        pre { background: #2a2a2a; padding: 15px; border-radius: 5px; overflow-x: auto; }
        code { background: #2a2a2a; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🔍 Diagnóstico Completo de MySQL</h1>
    
    <?php
    echo "<h2>1. Información del Sistema</h2>";
    echo "<pre>";
    echo "PHP Version: " . PHP_VERSION . "\n";
    echo "Sistema Operativo: " . PHP_OS . "\n";
   echo "Extensiones PDO: " . (extension_loaded('pdo') ? '<span class="success">✓ Instalada</span>' : '<span class="error">✗ NO instalada</span>') . "\n";
    echo "PDO MySQL Driver: " . (extension_loaded('pdo_mysql') ? '<span class="success">✓ Instalado</span>' : '<span class="error">✗ NO instalado</span>') . "\n";
    echo "MySQLi Extension: " . (extension_loaded('mysqli') ? '<span class="success">✓ Instalada</span>' : '<span class="error">✗ NO instalada</span>') . "\n";
    echo "</pre>";
    
    echo "<h2>2. Drivers PDO Disponibles</h2>";
    echo "<pre>";
    $drivers = PDO::getAvailableDrivers();
    if (in_array('mysql', $drivers)) {
        echo '<span class="success">✓ MySQL driver disponible</span>' . "\n";
    } else {
        echo '<span class="error">✗ MySQL driver NO disponible</span>' . "\n";
    }
    echo "Todos los drivers: " . implode(', ', $drivers) . "\n";
    echo "</pre>";
    
    echo "<h2>3. Pruebas de Conexión</h2>";
    
    $configs = [
        ['host' => 'localhost', 'name' => 'localhost (default)'],
        ['host' => '127.0.0.1', 'name' => '127.0.0.1 (IP)'],
        ['host' => 'localhost:3306', 'name' => 'localhost con puerto explícito'],
        ['host' => '127.0.0.1:3306', 'name' => '127.0.0.1 con puerto explícito'],
    ];
    
    foreach ($configs as $config) {
        echo "<h3>Intentando: {$config['name']}</h3>";
        echo "<pre>";
        
        try {
            $dsn = "mysql:host={$config['host']};charset=utf8mb4";
            echo "DSN: <code>{$dsn}</code>\n";
            echo "Usuario: <code>root</code>\n";
            echo "Contraseña: <code>(vacía)</code>\n\n";
            
            $pdo = new PDO($dsn, 'root', '');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            echo '<span class="success">✓ CONEXIÓN EXITOSA!</span>' . "\n\n";
            
            // Obtener versión de MySQL
            $stmt = $pdo->query('SELECT VERSION()');
            $version = $stmt->fetchColumn();
            echo "Versión de MySQL/MariaDB: <span class='info'>{$version}</span>\n";
            
            // Listar bases de datos
            $stmt = $pdo->query('SHOW DATABASES');
            $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo "\nBases de datos disponibles:\n";
            foreach ($databases as $db) {
                if ($db === 'guada') {
                    echo "  - <span class='success'>{$db} ← ¡Esta es la nuestra!</span>\n";
                } else {
                    echo "  - {$db}\n";
                }
            }
            
            // Verificar base guada
            if (in_array('guada', $databases)) {
                $pdo->exec('USE guada');
                $stmt = $pdo->query('SHOW TABLES');
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                echo "\nTablas en 'guada':\n";
                if (empty($tables)) {
                    echo "  <span class='warning'>⚠ No hay tablas creadas</span>\n";
                } else {
                    foreach ($tables as $table) {
                        echo "  - {$table}";
                        if ($table === 'confirmations') {
                            // Verificar estructura
                            $stmt = $pdo->query("DESCRIBE confirmations");
                            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
                            $required = ['id', 'name', 'message', 'guests', 'details', 'table_number', 'family_json', 'created_at'];
                            $missing = array_diff($required, $columns);
                            
                            if (empty($missing)) {
                                echo " <span class='success'>✓ Completa</span>";
                            } else {
                                echo " <span class='warning'>⚠ Faltan columnas: " . implode(', ', $missing) . "</span>";
                            }
                        }
                        echo "\n";
                    }
                }
            } else {
                echo "\n<span class='warning'>⚠ La base de datos 'guada' NO existe</span>\n";
            }
            
            echo "\n<span class='success'>════════════════════════════════</span>\n";
            echo "<span class='success'>   USAR ESTA CONFIGURACIÓN ↑</span>\n";
            echo "<span class='success'>════════════════════════════════</span>\n";
            
            break; // Si una conexión funciona, salir del loop
            
        } catch (PDOException $e) {
            echo '<span class="error">✗ FALLÓ</span>' . "\n";
            echo "Error: " . $e->getMessage() . "\n";
            echo "Código: " . $e->getCode() . "\n";
        }
        
        echo "</pre>";
    }
    
    echo "<h2>4. Configuración actual en db.php</h2>";
    echo "<pre>";
    $dbFile = __DIR__ . '/db.php';
    if (file_exists($dbFile)) {
        $content = file_get_contents($dbFile);
        preg_match("/DB_HOST\s*=\s*'([^']+)'/", $content, $hostMatch);
        preg_match("/DB_NAME\s*=\s*'([^']+)'/", $content, $nameMatch);
        preg_match("/DB_USER\s*=\s*'([^']+)'/", $content, $userMatch);
        
        echo "Archivo: <code>{$dbFile}</code>\n\n";
        echo "DB_HOST = '" . ($hostMatch[1] ?? 'NO ENCONTRADO') . "'\n";
        echo "DB_NAME = '" . ($nameMatch[1] ?? 'NO ENCONTRADO') . "'\n";
        echo "DB_USER = '" . ($userMatch[1] ?? 'NO ENCONTRADO') . "'\n";
    } else {
        echo '<span class="error">✗ Archivo db.php NO encontrado</span>';
    }
    echo "</pre>";
    
    echo "<h2>5. Acción Recomendada</h2>";
    echo "<pre>";
    echo "<span class='info'>➜ Si alguna conexión de arriba funcionó:</span>\n";
    echo "  1. Anotá qué configuración funcionó (localhost o 127.0.0.1)\n";
    echo "  2. Andá a: <a href='install_db.php' style='color:#ff6b8f'>install_db.php</a>\n";
    echo "  3. Hacé clic en 'Instalar Base de Datos'\n";
    echo "\n";
    echo "<span class='info'>➜ Si NINGUNA conexión funcionó:</span>\n";
    echo "  1. Abrí el Panel de Control de XAMPP\n";
    echo "  2. Verificá que MySQL esté en VERDE (running)\n";
    echo "  3. Si no está, hacé clic en 'Start'\n";
    echo "  4. Recargá esta página\n";
    echo "</pre>";
    
    ?>
    
    <p style="margin-top: 40px; color: #666; font-size: 0.9em;">
        💡 Este diagnóstico te ayuda a entender qué está pasando con MySQL.
    </p>
</body>
</html>
