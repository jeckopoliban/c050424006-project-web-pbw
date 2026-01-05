<?php
// Simple MySQL dump importer that understands DELIMITER blocks.
// Uses DB settings from .env in project root.

function parseEnv(string $path): array {
    $vars = [];
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        $eq = strpos($line, '=');
        if ($eq === false) continue;
        $key = trim(substr($line, 0, $eq));
        $val = trim(substr($line, $eq + 1));
        // Strip optional quotes
        if ((str_starts_with($val, '"') && str_ends_with($val, '"')) || (str_starts_with($val, '"') && str_ends_with($val, '"'))) {
            $val = substr($val, 1, -1);
        }
        $vars[$key] = $val;
    }
    return $vars;
}

$root = __DIR__ . DIRECTORY_SEPARATOR . '..';
$envPath = realpath($root . DIRECTORY_SEPARATOR . '.env');
if (!$envPath || !file_exists($envPath)) {
    fwrite(STDERR, ".env not found\n");
    exit(1);
}

$env = parseEnv($envPath);
$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = (int)($env['DB_PORT'] ?? 3306);
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';
$db   = $env['DB_DATABASE'] ?? '';

$dumpPath = realpath($root . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'dump' . DIRECTORY_SEPARATOR . 'db-sinida.sql');
if (!$dumpPath || !is_file($dumpPath)) {
    fwrite(STDERR, "Dump file not found\n");
    exit(1);
}

$mysqli = @new mysqli($host, $user, $pass, null, $port);
if ($mysqli->connect_errno) {
    fwrite(STDERR, "CONNECT_ERROR: {$mysqli->connect_error}\n");
    exit(1);
}
$mysqli->set_charset('utf8mb4');

$fh = fopen($dumpPath, 'r');
if (!$fh) {
    fwrite(STDERR, "Unable to open dump file\n");
    exit(1);
}

$delimiter = ';';
$statement = '';
$lineNo = 0;

// Ensure we are not stopped by foreign key checks during recreate
$mysqli->query('SET FOREIGN_KEY_CHECKS=0');

while (($line = fgets($fh)) !== false) {
    $lineNo++;
    // Normalize line endings
    $trim = rtrim($line, "\r\n");

    // Skip comments: lines starting with '--' or '/*' (but keep MySQL versioned comments '/*!')
    if ($trim === '' || str_starts_with($trim, '--') || (str_starts_with($trim, '/*') && !str_starts_with($trim, '/*!'))) {
        continue;
    }

    // Handle DELIMITER change
    if (preg_match('/^DELIMITER\s+(.+)$/i', $trim, $m)) {
        $delimiter = $m[1];
        continue;
    }

    $statement .= $line;

    // If line ends with current delimiter, execute accumulated statement
    $rtrimmed = rtrim($statement);
    if (str_ends_with($rtrimmed, $delimiter)) {
        $sql = rtrim(substr($rtrimmed, 0, -strlen($delimiter)));
        if ($sql !== '') {
            if (!$mysqli->query($sql)) {
                fwrite(STDERR, "SQL_ERROR at line $lineNo: {$mysqli->error}\n");
                fwrite(STDERR, "Failed SQL snippet:\n" . substr($sql, 0, 3000) . (strlen($sql) > 3000 ? "...\n" : "\n"));
                fclose($fh);
                exit(1);
            }
        }
        $statement = '';
    }
}

fclose($fh);
$mysqli->query('SET FOREIGN_KEY_CHECKS=1');

// Switch to target DB if created in dump
if ($db) {
    $mysqli->select_db($db);
}

echo "OK\n";
