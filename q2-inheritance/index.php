<?php
// Name: BONSRA VANESSA OHENEWAA   STUDENT ID: 22464441
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary(), PHP_EOL;
}

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo $food->getSku(), ' expired: ', $food->isExpired($today) ? 'yes' : 'no', PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% off: ', $phone->getSummary(), PHP_EOL;
echo 'New price: ', number_format($phone->getPrice(), 2), PHP_EOL;

echo 'SmartPhone instanceof Product: ', $phone instanceof Product ? 'yes' : 'no', PHP_EOL;
$parent = get_parent_class($phone);
echo "Chain: SmartPhone -> $parent -> ", get_parent_class($parent), PHP_EOL;

echo PHP_EOL, 'Cases that should fail:', PHP_EOL;
$failures = [
    'Discount of 150%' => fn() => $phone->applyDiscount(150),
    'Negative discount' => fn() => $phone->applyDiscount(-5),
    'Bad expiry date' => fn() => new FoodItem('Bread', 10.00, 'FD-003', '2026-02-30'),
    'Bad today date' => fn() => $rice->isExpired('29/12/2026'),
    'Reading private sku' => fn() => (new Product('Pen', 2.00, 'ST-001'))->sku,
];
foreach ($failures as $label => $attempt) {
    try {
        $attempt();
        echo "$label: NOT rejected", PHP_EOL;
    } catch (Throwable $e) {
        echo "$label: ", $e->getMessage(), PHP_EOL;
    }
}
