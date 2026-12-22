<?php
/**
 * A simulated gateway for the course project. No real money is moved.
 * It accepts one test card only. A real gateway can replace this class later
 * without changing PaymentControl, because both implement PaymentGateway.
 */
class TestPaymentGateway implements PaymentGateway
{
    public const TEST_CARD = '4242424242424242';

    public function charge(string $cardNumber, float $amount): ?string
    {
        return $cardNumber === self::TEST_CARD && $amount > 0
            ? 'TEST-' . strtoupper(bin2hex(random_bytes(4)))
            : null;
    }
}
