<?php
require __DIR__ . '/../db.php';

$path = __DIR__ . '/../database/migrations/create_students.sql';
if (!file_exists($path)) {
    echo "Migration file not found: $path\n";
    exit(1);
}

$sql = file_get_contents($path);
if ($conn->multi_query($sql)) {
    // flush multi_query
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());

    echo "Migration applied: students table created or already exists\n";
} else {
    echo "Migration failed: " . $conn->error . "\n";
    exit(1);
}
