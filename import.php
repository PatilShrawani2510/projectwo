<?php
// import.php - TAB SEPARATED CSV (TSV) FOR BEAUTY - 100% CORRECT COLUMNS

ini_set('max_execution_time', 0);
set_time_limit(0);

$host = 'sql303.infinityfree.com';
$user = 'if0_40284476';
$pass = 'EwPEfVl1QNo';
$db = 'if0_40284476_beauty';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$filePath = 'data_raw/openbeautyfacts_export.csv';
if (!file_exists($filePath)) die("File not found!");

$handle = fopen($filePath, 'r');
if (!$handle) die("Cannot open file!");

// Skip header
$header = fgets($handle);

$count = 0;
echo "<pre style='font-family:Consolas;'>IMPORT STARTED...\n";

while (($line = fgets($handle)) !== false) {
    $data = explode("\t", $line);
    $data = array_map('trim', $data);
    
    if (count($data) < 32 || empty($data[0])) continue;

    // === CORRECT COLUMN INDEXES (BASED ON YOUR CSV) ===
    $barcode           = $data[0]  ?? '';  // code
    $product_name      = $data[2]  ?? '';  // product_name_en
    $brand             = $data[11] ?? '';  // brands (column 11)
    $brand_tags        = $data[12] ?? '';  // brands_tags (xx:patanjali)
    $categories        = $data[13] ?? '';  // categories
    $ingredients       = $data[31] ?? '';  // ingredients_text_en
    $quantity          = $data[7]  ?? '';  // quantity
    $packaging         = $data[8]  ?? '';  // packaging

    // === CLEAN BRAND: "xx:patanjali" → "Patanjali" ===
    if (strpos($brand_tags, 'xx:') === 0) {
        $brand = ucfirst(str_replace('xx:', '', $brand_tags));
    }

    // === SKIP JUNK ===
    if (empty($barcode) || empty($product_name) || strpos($barcode, 'http') !== false) {
        continue;
    }

    // === INSERT INTO DB ===
    $sql = "INSERT INTO products 
    (barcode, product_name, brand, categories, ingredients, quantity, packaging)
    VALUES (?, ?, ?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
    product_name=VALUES(product_name), brand=VALUES(brand), categories=VALUES(categories),
    ingredients=VALUES(ingredients), quantity=VALUES(quantity), packaging=VALUES(packaging)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $barcode, $product_name, $brand, $categories, $ingredients, $quantity, $packaging);
    $stmt->execute();
    $count++;

    if ($count % 100 == 0) {
        echo "Imported: $count products...\n";
        flush();
    }
}

fclose($handle);
$conn->close();
echo "\nIMPORT COMPLETE! Total $count products imported.\n</pre>";
?>