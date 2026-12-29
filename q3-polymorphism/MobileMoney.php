<?php
// Name: Bonsra Vanessa Ohenewaa | Student ID: 22464441 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        // 10 digits in total, starting with 0
        if (!preg_match('/^0[0-9]{9}\z/', $phone)) {
            throw new InvalidArgumentException("Invalid phone number: $phone");
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
