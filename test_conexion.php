<?php
/**
 * Script de prueba de conexión a MySQL/MariaDB  
 * Ejecuta este archivo desde el navegador para verificar que la conexión funcione correctamente
 */

header('Content-Type: text/html; charset=utf-8');

echo "<!DOCTYPE html>";
echo "<html lang='es'><head><meta charset='utf-8'><title>Test de Conexión MySQL</title>";
echo "<style>body{font-family:sans-serif;max-width:800px;margin:40px auto;padding:20px;}";
echo ".ok{color:green;font-weight:bold;}.error{color:red;font-weight:bold;}";
echo "pre{background:#f5f5f5;padding:10px;border-radius:5px;overflow-x:auto;}</style></head><body>";
echo "<h1>🔍 Test de Conexión MySQL/MariaDB</h1>";

// Configuración
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'guada');
define('DB_USER', 'root');
define('DB_PASS', '');

echo "<h2>⚙️ Configuración</h2>";
echo "<pre>";
echo "Host: " . DB_HOST . "\n";
echo "Database: " . DB_NAME . "\n";
echo "User: " . DB_USER . "\n";
echo "Password: " . (DB_PASS === '' ? '(vacío)' : '***') . "\n";
echo "</pre>";

// Test 1: Extensión mysqli
echo "<h2>1️⃣ Verificar extensión mysqli</h2>";
if (extension_loaded('mysqli')) {
    echo "<p class='ok'>✅ La extensión mysqli está cargada</p>";
} else {
    echo "<p class='error'>❌ La extensión mysqli NO está cargada</p>";
    echo "<p>Por favor, habilita mysqli en php.ini</p>";
}

// Test 2: Extensión PDO
echo "<h2>2️⃣ Verificar extensión PDO</h2>";
if (extension_loaded('pdo') && extension_loaded('pdo_mysql')) {
    echo "<p class='ok'>✅ PDO y PDO_MySQL están cargados</p>";
} else {
    echo "<p class='error'>❌ PDO o PDO_MySQL NO están cargados</p>";
}

// Test 3: Conexión con mysqli
echo "<h2>3️⃣ Test de conexión con mysqli</h2>";
$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    echo "<p class='error'>❌ Error de conexión mysqli:</p>";
    echo "<pre>" . htmlspecialchars($mysqli->connect_error) . "</pre>";
} else {
    echo "<p class='ok'>✅ Conexión mysqli exitosa</p>";
    echo "<p>Versión del servidor: " . $mysqli->server_info . "</p>";
    $mysqli->close();
}

// Test 4: Conexión con PDO
echo "<h2>4️⃣ Test de conexión con PDO</h2>";
try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    echo "<p class='ok'>✅ Conexión PDO exitosa</p>";
    
    // Test 5: Verificar que la base de datos existe
    echo "<h2>5️⃣ Verificar base de datos 'guada'</h2>";
    $result = $pdo->query("SELECT DATABASE() as db");
    $row = $result->fetch();
    echo "<p class='ok'>✅ Base de datos actual: " . htmlspecialchars($row['db']) . "</p>";
    
    // Test 6: Verificar tabla confirmations
    echo "<h2>6️⃣ Verificar tabla 'confirmations'</h2>";
    $tables = $pdo->query("SHOW TABLES LIKE 'confirmations'")->fetchAll();
    if (count($tables) > 0) {
        echo "<p class='ok'>✅ La tabla 'confirmations' existe</p>";
        
        // Mostrar estructura de la tabla
        echo "<h3>Estructura de la tabla</h3>";
        echo "<pre>";
        $columns = $pdo->query("DESCRIBE confirmations")->fetchAll();
        echo sprintf("%-20s %-20s %s\n", "Campo", "Tipo", "Permite NULL");
        echo str_repeat("-", 60) . "\n";
        foreach ($columns as $col) {
            echo sprintf("%-20s %-20s %s\n", 
                $col['Field'], 
                $col['Type'], 
                $col['Null'] === 'YES' ? 'SÍ' : 'NO'
            );
        }
        echo "</pre>";
        
        // Verificar que tenga la columna message
        $hasMessage = false;
        foreach ($columns as $col) {
            if ($col['Field'] === 'message') {
                $hasMessage = true;
                break;
            }
        }
        if ($hasMessage) {
            echo "<p class='ok'>✅ La columna 'message' existe correctamente</p>";
        } else {
            echo "<p class='error'>❌ Falta la columna 'message'. Ejecuta migrate_email_to_message.sql</p>";
        }
        
        // Contar registros
        $count = $pdo->query("SELECT COUNT(*) as total FROM confirmations")->fetch();
        echo "<p>Total de registros: " . $count['total'] . "</p>";
        
    } else {
        echo "<p class='error'>❌ La tabla 'confirmations' NO existe</p>";
        echo "<p>Por favor, ejecuta el archivo setup_database.sql</p>";
    }
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Error de conexión PDO:</p>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}

// Test 7: Verificar permisos
echo "<h2>7️⃣ Verificar permisos del usuario</h2>";
try {
    if (isset($pdo)) {
        $grants = $pdo->query("SHOW GRANTS FOR CURRENT_USER")->fetchAll();
        echo "<pre>";
        foreach ($grants as $grant) {
            echo htmlspecialchars($grant[0]) . "\n";
        }
        echo "</pre>";
    }
} catch (PDOException $e) {
    echo "<p class='error'>No se pudieron verificar los permisos</p>";
}

echo "<hr>";
echo "<h2>📝 Resumen</h2>";
echo "<p>Si todos los tests anteriores muestran ✅, tu configuración está correcta y el formulario debería funcionar.</p>";
echo "<p>Si algún test muestra ❌, revisa la <a href='../../../.gemini/antigravity/brain/03b51f7b-b0ae-4516-b4c3-6964b616416a/solucion_mysql.md'>guía de solución</a>.</p>";

echo "</body></html>";
