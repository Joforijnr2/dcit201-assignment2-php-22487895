<?php
declare(strict_types=1);

// Ofori John Mensah, 22487895 - Question 2

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }

        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must use the Y-m-d format.');
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $today);
        if ($date === false || $date->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException('Today must use the Y-m-d format.');
        }

        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Warranty: ' . $this->warrantyMonths . ' months';
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Storage: ' . $this->storageGb . ' GB';
    }
}

$today = '2026-12-28';
$expiredFood = new FoodItem('Golden Yams', 55.00, 'FD-014', '2025-09-01');
$freshFood = new FoodItem('Ruby Cocoa Biscuits', 18.50, 'FD-027', '2027-06-30');
$headphones = new ElectronicItem('Studio Headphones', 599.99, 'EL-027', 24);
$phone = new SmartPhone('Orion X5', 2199.00, 'EL-044', 24, 256);

echo $expiredFood->getSummary() . PHP_EOL;
echo $freshFood->getSummary() . PHP_EOL;
echo $headphones->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;
echo 'Golden Yams expired: ' . ($expiredFood->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo 'Ruby Cocoa Biscuits expired: ' . ($freshFood->isExpired($today) ? 'yes' : 'no') . PHP_EOL;

$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'Phone SKU via accessor: ' . $phone->getSku() . PHP_EOL;
echo 'Phone price via accessor: GHS ' . number_format($phone->getPrice(), 2) . PHP_EOL;
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'SmartPhone parent class: ' . get_parent_class($phone) . PHP_EOL;
