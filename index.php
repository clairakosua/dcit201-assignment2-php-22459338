<?php
// Name: Clair Akosua Denkyira Oduro
// Student ID: 22459338
// Question: 2

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18.50, "FD-002", "2026-12-01");
$kettle = new ElectronicItem("Electric Kettle", 150, "EL-001", 12);
$phone = new SmartPhone("Tecno Spark", 1800, "PH-001", 12, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = "2026-12-28";
echo "\nChecked on $today\n";
foreach ([$rice, $milk] as $food) {
    if ($food->isExpired($today)) {
        echo $food->getSku() . ": expired\n";
    } else {
        echo $food->getSku() . ": not expired\n";
    }
}

$phone->applyDiscount(10);
echo "\nAfter 10% discount:\n" . $phone->getSummary() . "\n";
echo "New price: " . number_format($phone->getPrice(), 2) . "\n\n";

echo "Phone is a Product: ";
var_dump($phone instanceof Product);
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(get_parent_class($phone)) . "\n";
