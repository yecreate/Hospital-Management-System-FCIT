<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

// Professional Database Export Script
try {
    $tables = [];
    $result = $pdo->query("SHOW TABLES");
    while ($row = $result->fetch(PDO::FETCH_NUM)) {
        $tables[] = $row[0];
    }

    $sqlScript = "-- HMS Professional Database Backup\n";
    $sqlScript .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
    $sqlScript .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

    foreach ($tables as $table) {
        // Prepare Table Structure
        $stmt = $pdo->query("SHOW CREATE TABLE $table");
        $row = $stmt->fetch(PDO::FETCH_NUM);
        $sqlScript .= "\n\n" . $row[1] . ";\n\n";

        // Prepare Table Data
        $stmt = $pdo->query("SELECT * FROM $table");
        $columnCount = $stmt->columnCount();

        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $sqlScript .= "INSERT INTO $table VALUES(";
            for ($j = 0; $j < $columnCount; $j++) {
                if (isset($row[$j])) {
                    $sqlScript .= $pdo->quote($row[$j]);
                } else {
                    $sqlScript .= "NULL";
                }
                if ($j < ($columnCount - 1)) {
                    $sqlScript .= ",";
                }
            }
            $sqlScript .= ");\n";
        }
        $sqlScript .= "\n";
    }

    $sqlScript .= "\nSET FOREIGN_KEY_CHECKS = 1;";

    // Force Download of the .sql file
    $fileName = 'hms_backup_' . date('Y-m-d') . '.sql';
    header('Content-Type: application/octet-stream');
    header("Content-Transfer-Encoding: Binary");
    header("Content-disposition: attachment; filename=\"" . $fileName . "\"");
    echo $sqlScript;
    exit;

} catch (Exception $e) {
    echo "Backup failed: " . $e->getMessage();
}