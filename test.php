<?php
$host     = '13.207.7.237';
$port     = '3306';
$dbname   = 'test-dev_agro';
$username = 'test-dev_agro';
$password = 'cQ)]gLRK46oFb-dq';

try {
    // MariaDB/MySQL Connection Setup
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 5, // 5 seconds timeout
    ]);

    echo "<h3>✅ Success: Remote MariaDB Connection Established!</h3>";

    // Testing a quick query
    $stmt = $pdo->query("SELECT VERSION() as version");
    $row  = $stmt->fetch();
    
    echo "<b>MariaDB Version:</b> " . $row['version'];

} catch (PDOException $e) {
    echo "<h3>❌ Connection Failed!</h3>";
    echo "<b>Error Details:</b> " . $e->getMessage();
}
?>