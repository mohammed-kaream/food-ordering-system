<?php
/** Interface between our system and the external payment company. */
interface PaymentGateway
{
    /** Charges the card. Returns the payment reference, or null if declined. */
    public function charge(string $cardNumber, float $amount): ?string;
}
