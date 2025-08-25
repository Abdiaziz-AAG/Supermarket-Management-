<?php
// seed_admin.php — samee/reeb admin: admin / admin123 (password_hash)
// Ku rid root: /Nasiye_POS_Bootstrap_PHP/seed_admin.php
error_reporting(E_ALL); ini_set('display_errors', 1);

// === DB credentials (haddii aad hore ugu leedahay config.php, waan isticmaali doonnaa) ===
$DB_HOST = 'localhost';
$DB_NAME = 'nasiye_pos';
$DB_USER = 'root';
$DB_PASS = '';

// isku day in aan ka akhrino config.php haddii uu jiro
$pdo = null;
$configFile = __DIR__ . '/config.php';
if (file_exists($configFile)) {
    // Haddii config.php uu hore u sameeyo $pdo ama DB vars, waan isticmaaleynaa
    require_once $configFile;
    if (!isset($pdo)) {
        try {
            $dsn = "mysql:host=" . ($DB_HOST ?? 'localhost') . ";dbname=" . ($DB_NAME ?? 'nasiye_pos') . ";charset=utf8mb4";
            $pdo = new PDO($dsn, ($DB_USER ?? 'root'), ($DB_PASS ?? ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        } catch (Exception $e) {
            die("DB connect (from config.php) failed: " . $e->getMessage());
        }
    }
} else {
    // Haddii uusan jirin config.php, si toos ah u xiro DB-ga
    try {
        $dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";
        $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    } catch (Exception $e) {
        die("DB connect failed: " . $e->getMessage());
    }
}

// Hubi in table 'users' jiro
try {
    $pdo->query("SELECT 1 FROM users LIMIT 1");
} catch (Exception $e) {
    die("⚠️ Table 'users' lama helin. Fadlan import garee db.sql kadib soo noqo.<br>Error: " . $e->getMessage());
}

// Samee/reeb admin
try {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    // haddii username uu horay u jiro — cusbooneysii password + role
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password, role, name)
        VALUES ('admin', :pw, 'admin', 'Administrator')
        ON DUPLICATE KEY UPDATE password = VALUES(password), role = 'admin', name = 'Administrator'
    ");
    $stmt->execute([':pw' => $hash]);
    echo "✅ Admin account waa la sameeyay/cusbooneysiiyay.<br><br>";
    echo "Login: <b>admin</b><br>Password: <b>admin123</b><br><br>";
    echo "➡️ Marka aad gasho, <b>tirtir</b> faylkan (seed_admin.php) sababo amni.";
} catch (Exception $e) {
    die("Error seeding admin: " . $e->getMessage());
}
