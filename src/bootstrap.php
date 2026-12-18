<?php $configFile = dirname(__DIR__) . '/config/config.local.php'; if (!file_exists($configFile)) {
    die('Chưa tìm thấy file cấu hình database.');
}
$config = require $configFile; $host = $config['host']; $dbname = $config['dbname']; $username = 
$config['username']; $password = $config['password']; $charset = $config['charset']; $dsn = 
"mysql:host=$host;dbname=$dbname;charset=$charset"; try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    die('Lỗi kết nối database: ' . $e->getMessage());
}
