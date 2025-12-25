<?php
// Quick script to check gaji table records

$db = new PDO('sqlite:../data/informasi.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== Checking gaji table for user U692cffae7f394 period 2025-07-06 to 2025-07-12 ===\n\n";

$stmt = $db->prepare("SELECT * FROM gaji WHERE user_id = ? AND tanggal_mulai = ? AND tanggal_selesai = ?");
$stmt->execute(['U692cffae7f394', '2025-07-06', '2025-07-12']);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($rows) == 0) {
    echo "No records found.\n";
} else {
    echo "Found " . count($rows) . " record(s):\n\n";
    foreach ($rows as $row) {
        echo "ID: " . $row['id'] . "\n";
        echo "User ID: " . $row['user_id'] . "\n";
        echo "Tanggal Mulai: " . $row['tanggal_mulai'] . "\n";
        echo "Tanggal Selesai: " . $row['tanggal_selesai'] . "\n";
        echo "Sudah Dibayar: " . $row['sudah_dibayar'] . "\n";
        echo "Created At: " . $row['created_at'] . "\n";
        echo "Updated At: " . $row['updated_at'] . "\n";
        echo "---\n";
    }
}

echo "\n=== Checking ALL gaji records for user U692cffae7f394 ===\n\n";
$stmt = $db->prepare("SELECT id, tanggal_mulai, tanggal_selesai, sudah_dibayar FROM gaji WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute(['U692cffae7f394']);
$allRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($allRows) == 0) {
    echo "No records found for this user.\n";
} else {
    echo "Found " . count($allRows) . " record(s):\n\n";
    foreach ($allRows as $row) {
        echo "ID: {$row['id']} | Period: {$row['tanggal_mulai']} to {$row['tanggal_selesai']} | Paid: {$row['sudah_dibayar']}\n";
    }
}
