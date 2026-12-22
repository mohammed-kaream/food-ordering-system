<?php
/** Payment entity: an accepted online payment of an order. Card data is never saved. */
class Payment
{
    public ?int $id = null;

    public function __construct(
        public int $orderId,
        public float $amount,
        public string $reference
    ) {
    }

    public function save(): void
    {
        $this->id = Database::getInstance()->execute(
            'INSERT INTO payments (order_id, amount, reference, paid_at) VALUES (?, ?, ?, ?)',
            [$this->orderId, $this->amount, $this->reference, date('Y-m-d H:i')]
        );
    }

    /** Returns the payment of an order, or null if it is not paid online. */
    public static function findByOrder(int $orderId): ?Payment
    {
        $row = Database::getInstance()->selectOne('SELECT * FROM payments WHERE order_id = ?', [$orderId]);
        if ($row === null) {
            return null;
        }
        $payment = new Payment($row['order_id'], (float) $row['amount'], $row['reference']);
        $payment->id = $row['id'];
        return $payment;
    }
}
