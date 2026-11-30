<?php
// Script to import TotalListings.csv into MySQL database
require_once __DIR__ . '/../../config/database.php';

$csvFile = __DIR__ . '/../../TotalListings.csv';

if (!file_exists($csvFile)) {
    die("CSV file not found in root folder.");
}

if (($handle = fopen($csvFile, "r")) !== FALSE) {
    // Read header row
    $header = fgetcsv($handle, 10000, ",");
    
    // Prepare insert statement
    $stmt = $pdo->prepare("INSERT INTO products (title, description, price, currency, quantity, tags, image1, image2, image3, sku) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $count = 0;
    while (($data = fgetcsv($handle, 10000, ",")) !== FALSE) {
        // Map CSV columns based on header structure
        // TITLE(0), DESCRIPTION(1), PRICE(2), CURRENCY_CODE(3), QUANTITY(4), TAGS(5), IMAGE1(7), IMAGE2(8), IMAGE3(9), SKU(26)
        $title = $data[0] ?? '';
        $description = $data[1] ?? '';
        $price = !empty($data[2]) ? floatval($data[2]) : 0.00;
        $currency = $data[3] ?? 'USD';
        $quantity = !empty($data[4]) ? intval($data[4]) : 1;
        $tags = $data[5] ?? '';
        $image1 = $data[7] ?? '';
        $image2 = $data[8] ?? '';
        $image3 = $data[9] ?? '';
        $sku = $data[26] ?? 'SKU-' . rand(1000, 9999);

        try {
            $stmt->execute([$title, $description, $price, $currency, $quantity, $tags, $image1, $image2, $image3, $sku]);
            $count++;
        } catch (\PDOException $e) {
            // Skip rows with errors
            continue;
        }
    }
    fclose($handle);
    echo "Successfully imported $count products into database!";
}