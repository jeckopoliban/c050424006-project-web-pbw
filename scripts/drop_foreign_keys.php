<?php
$host = '127.0.0.1';
$port = 3306;
$user = 'importer';
$pass = 'sinida123!';
$db = 'information_schema';
$targetDb = 'db-sinida';

$mysqli = new mysqli($host, $user, $pass, $db, $port);
if ($mysqli->connect_errno) {
    fwrite(STDERR, "CONNECT_ERROR: {$mysqli->connect_error}\n");
    exit(1);
}
$mysqli->set_charset('utf8mb4');

$sql = "SELECT TABLE_NAME, CONSTRAINT_NAME FROM TABLE_CONSTRAINTS WHERE CONSTRAINT_TYPE='FOREIGN KEY' AND TABLE_SCHEMA=?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('s', $targetDb);
$stmt->execute();
$result = $stmt->get_result();

$mysqli2 = new mysqli($host, $user, $pass, $targetDb, $port);
if ($mysqli2->connect_errno) {
    fwrite(STDERR, "CONNECT_ERROR_DB: {$mysqli2->connect_error}\n");
    exit(1);
}
$mysqli2->set_charset('utf8mb4');

while ($row = $result->fetch_assoc()) {
    $table = $row['TABLE_NAME'];
    $constraint = $row['CONSTRAINT_NAME'];
    $alter = "ALTER TABLE `{$table}` DROP FOREIGN KEY `{$constraint}`";
    if (!$mysqli2->query($alter)) {
        fwrite(STDERR, "ERROR dropping FK {$constraint} on {$table}: {$mysqli2->error}\n");
    } else {
        echo "Dropped FK {$constraint} on {$table}\n";
    }
}

echo "Done\n";
