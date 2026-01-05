<?php
$host = '127.0.0.1';
$port = 3306;
$user = 'root';
$pass = '';
$db = 'mysql';
$newUser = 'importer';
$newHost = '127.0.0.1';
$newPass = 'sinida123!';

$mysqli = new mysqli($host, $user, $pass, $db, $port);
if ($mysqli->connect_errno) {
    fwrite(STDERR, "CONNECT_ERROR: {$mysqli->connect_error}\n");
    exit(1);
}

$mysqli->set_charset('utf8mb4');

$queries = [
    "CREATE USER IF NOT EXISTS '$newUser'@'$newHost' IDENTIFIED BY '$newPass'",
    "GRANT ALL PRIVILEGES ON `db-sinida`.* TO '$newUser'@'$newHost'",
    "FLUSH PRIVILEGES"
];

foreach ($queries as $sql) {
    if (!$mysqli->query($sql)) {
        fwrite(STDERR, "ERROR: {$mysqli->error} while executing: $sql\n");
        exit(1);
    }
}

echo "OK\n";
