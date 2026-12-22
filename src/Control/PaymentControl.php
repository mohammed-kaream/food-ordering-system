<?php
/** Controls the "Pay Online" use case. */
class PaymentControl
{
    public function __construct(private PaymentGateway $gateway)
    {
    }

    /** Pays for the order. Returns an error message, or null on success. */
    public function pay(Order $order, string $cardNumber): ?string
    {
        if ($order->status !== Order::AWAITING_PAYMENT) {
            return 'This order does not need a payment.';
        }
        $cardNumber = str_replace(' ', '', $cardNumber);
        if (!preg_match('/^[0-9]{16}$/', $cardNumber)) {
            return 'Card number must be 16 digits.';
        }

        $reference = $this->gateway->charge($cardNumber, $order->total);
        if ($reference === null) {
            return 'The payment was declined. Try another card.';
        }

        // The payment and the new status are saved together
        Database::getInstance()->transaction(function () use ($order, $reference) {
            (new Payment($order->id, $order->total, $reference))->save();
            $order->changeStatus(Order::PENDING);
        });
        return null;
    }
}
