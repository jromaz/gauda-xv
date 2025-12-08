<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Conexión - Gauda XV</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #ffd8e5 0%, #e38cab 100%);
            min-height: 100vh;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        h1 {
            color: #e38cab;
            margin-top: 0;
        }
        .test-item {
            background: #f9f9f9;
            border-left: 4px solid #ddd;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .test-item.success {
            border-left-color: #22c55e;
            background: #f0fdf4;
        }
        .test-item.error {
            border-left-color: #ef4444;
            background: #fef2f2;
        }
        .test-item h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .test-item p {
            margin: 5px 0;
            font-size: 14px;
        }
        .icon {
            font-size: 24px;
            margin-right: 10px;
        }
        code {
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #e38cab;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Test de Conexión - Gauda XV</h1>
        
        <?php
        $tests = [];
        
        // Test 1: Verificar archivos
        $tests[] = [
            'name' => 'Archivos del proyecto',
            'check' => file_exists(__DIR__ . '/db.php') && file_exists(__DIR__ . '/rsvp.php'),
            'success' => 'Todos los archivos necesarios están presentes',
            'error' => 'Faltan archivos del proyecto (db.php o rsvp.php)'
        ];
        
        // Test 2: Cargar archivo de conexión
        try {
            require_once __DIR__ . '/db.php';
            $tests[] = [
                'name' => 'Archivo de conexión',
                'check' => true,
                'success' => 'db.php cargado correctamente',
                'error' => ''
            ];
        } catch (Exception $e) {
            $tests[] = [
                'name' => 'Archivo de conexión',
                'check' => false,
                'success' => '',
                'error' => 'Error al cargar db.php: ' . $e->getMessage()
            ];
        }
        
        // Test 3: Conectar a MySQL
        try {
            $pdo = db();
            $tests[] = [
                'name' => 'Conexión MySQL',
                'check' => true,
                'success' => 'Conectado exitosamente a MySQL en 127.0.0.1',
                'error' => ''
            ];
        } catch (Exception $e) {
            $tests[] = [
                'name' => 'Conexión MySQL',
                'check' => false,
                'success' => '',
                'error' => 'No se pudo conectar a MySQL: ' . $e->getMessage()
            ];
            echo '<div class="test-item error">';
            echo '<h3><span class="icon">❌</span>PROBLEMA DETECTADO</h3>';
            echo '<p><strong>MySQL no está corriendo o hay un problema de permisos.</strong></p>';
            echo '<p><strong>Solución:</strong></p>';
            echo '<ol>';
            echo '<li>Abrí el Panel de Control de XAMPP</li>';
            echo '<li>Asegurate que <strong>MySQL</strong> esté en verde (corriendo)</li>';
            echo '<li>Si no está, hacé clic en <strong>Start</strong></li>';
            echo '<li>Recargá esta página</li>';
            echo '</ol>';
            echo '</div>';
        }
        
        // Test 4: Verificar base de datos
        if (isset($pdo)) {
            try {
                $stmt = $pdo->query("SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = 'guada'");
                $exists = $stmt->fetch();
                
                if ($exists) {
                    $tests[] = [
                        'name' => 'Base de datos "guada"',
                        'check' => true,
                        'success' => 'La base de datos "guada" existe',
                        'error' => ''
                    ];
                } else {
                    $tests[] = [
                        'name' => 'Base de datos "guada"',
                        'check' => false,
                        'success' => '',
                        'error' => 'La base de datos "guada" NO existe'
                    ];
                    echo '<div class="test-item error">';
                    echo '<h3><span class="icon">⚠️</span>FALTA CREAR LA BASE DE DATOS</h3>';
                    echo '<p><strong>Solución:</strong></p>';
                    echo '<ol>';
                    echo '<li>Abrí <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a></li>';
                    echo '<li>Hacé clic en la pestaña <strong>SQL</strong></li>';
                    echo '<li>Abrí el archivo <code>INSTALAR_BASE_DE_DATOS.sql</code></li>';
                    echo '<li>Copiá y pegá TODO el contenido</li>';
                    echo '<li>Hacé clic en <strong>Continuar</strong></li>';
                    echo '</ol>';
                    echo '</div>';
                }
            } catch (Exception $e) {
                $tests[] = [
                    'name' => 'Base de datos "guada"',
                    'check' => false,
                    'success' => '',
                    'error' => 'Error al verificar base de datos: ' . $e->getMessage()
                ];
            }
        }
        
        // Test 5: Verificar tabla confirmations
        if (isset($pdo) && isset($exists) && $exists) {
            try {
                $stmt = $pdo->query("DESCRIBE confirmations");
                $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                $requiredColumns = ['id', 'name', 'message', 'guests', 'details', 'table_number', 'family_json', 'created_at'];
                $missingColumns = array_diff($requiredColumns, $columns);
                
                if (empty($missingColumns)) {
                    $tests[] = [
                        'name' => 'Tabla "confirmations"',
                        'check' => true,
                        'success' => 'La tabla tiene todas las columnas necesarias (' . implode(', ', $columns) . ')',
                        'error' => ''
                    ];
                } else {
                    $tests[] = [
                        'name' => 'Tabla "confirmations"',
                        'check' => false,
                        'success' => '',
                        'error' => 'Faltan columnas: ' . implode(', ', $missingColumns)
                    ];
                    echo '<div class="test-item error">';
                    echo '<h3><span class="icon">⚠️</span>TABLA INCOMPLETA</h3>';
                    echo '<p>La tabla existe pero le faltan columnas importantes.</p>';
                    echo '<p><strong>Solución:</strong> Ejecutá el archivo <code>INSTALAR_BASE_DE_DATOS.sql</code> en phpMyAdmin para recrear la tabla completa.</p>';
                    echo '</div>';
                }
            } catch (Exception $e) {
                $tests[] = [
                    'name' => 'Tabla "confirmations"',
                    'check' => false,
                    'success' => '',
                    'error' => 'La tabla "confirmations" NO existe'
                ];
                echo '<div class="test-item error">';
                echo '<h3><span class="icon">⚠️</span>FALTA LA TABLA</h3>';
                echo '<p><strong>Solución:</strong> Ejecutá el archivo <code>INSTALAR_BASE_DE_DATOS.sql</code> en phpMyAdmin.</p>';
                echo '</div>';
            }
        }
        
        // Mostrar todos los tests
        foreach ($tests as $test) {
            $class = $test['check'] ? 'success' : 'error';
            $icon = $test['check'] ? '✅' : '❌';
            $message = $test['check'] ? $test['success'] : $test['error'];
            
            echo '<div class="test-item ' . $class . '">';
            echo '<h3><span class="icon">' . $icon . '</span>' . htmlspecialchars($test['name']) . '</h3>';
            echo '<p>' . htmlspecialchars($message) . '</p>';
            echo '</div>';
        }
        
        // Resumen final
        $allPassed = array_reduce($tests, function($carry, $test) {
            return $carry && $test['check'];
        }, true);
        
        if ($allPassed) {
            echo '<div class="test-item success">';
            echo '<h3><span class="icon">🎉</span>¡TODO FUNCIONANDO!</h3>';
            echo '<p>Tu proyecto está listo para usar. Podés probar el formulario ahora.</p>';
            echo '<p><a class="back-link" href="index.php">← Ir a la página principal</a></p>';
            echo '</div>';
        } else {
            echo '<div class="test-item error">';
            echo '<h3><span class="icon">🔧</span>ACCIÓN REQUERIDA</h3>';
            echo '<p>Seguí las instrucciones de arriba para solucionar los problemas.</p>';
            echo '<p>Después de hacer los cambios, <strong>recargá esta página</strong> para verificar.</p>';
            echo '</div>';
        }
        ?>
        
        <hr style="margin: 30px 0; border: none; border-top: 1px solid #e5e7eb;">
        
        <p style="margin: 0; color: #6b7280; font-size: 14px;">
            📄 <a href="GUIA_INSTALACION.md" target="_blank">Ver guía completa de instalación</a>
        </p>
    </div>
</body>
</html>
