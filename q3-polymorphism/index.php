<?php
declare(strict_types=1);

// Ofori John Mensah, 22487895 - Question 3

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (preg_match('/^0\d{9}$/', $phone) !== 1) {
            throw new InvalidArgumentException('Phone number must be 10 digits and start with 0.');
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money';
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return 'Bank transfer (' . $this->bankName . ')';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, '0246751938'),
    new CardPayment('5412349876546842'),
    new CashPayment(),
    new BankTransfer('Northstar Bank'),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.00) . PHP_EOL;
    $totalFees += $method->getFee(200.00);
}
echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $error) {
    echo 'Invalid mobile money number rejected: ' . $error->getMessage() . PHP_EOL;
}
