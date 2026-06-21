<?php
$configs = [
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => ''],
    ['host' => 'localhost', 'user' => 'root', 'pass' => ''],
];

foreach ($configs as $c) {
    echo "Testing connection to {$c['host']}...\n";
    try {
        $pdo = new PDO("mysql:host={$c['host']}", $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        echo "Success as {$c['user']}@{$c['host']}!\n";
        $stmt = $pdo->query("SELECT VERSION()");
        echo "Version: " . $stmt->fetchColumn() . "\n";
    } catch (PDOException $e) {
        echo "Failed: " . $e->getMessage() . "\n";
    }
    echo "-------------------\n";
}
