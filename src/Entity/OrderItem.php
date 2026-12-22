<?php
/** OrderItem entity: one line of an order. It keeps the price at the time of ordering. */
class OrderItem
{
    public function __construct(
        public int $menuItemId,
        public string $itemName,
        public float $unitPrice,
        public int $quantity
    ) {
    }

    public function getSubtotal(): float
    {
        return round($this->unitPrice * $this->quantity, 2);
    }

    /** Saves the line under the given order. */
    public function save(int $orderId): void
    {
        Database::getInstance()->execute(
            'INSERT INTO order_items (order_id, menu_item_id, item_name, unit_price, quantity) VALUES (?, ?, ?, ?, ?)',
            [$orderId, $this->menuItemId, $this->itemName, $this->unitPrice, $this->quantity]
        );
    }

    /** Returns the lines of an order. */
    public static function findByOrder(int $orderId): array
    {
        $rows = Database::getInstance()->select('SELECT * FROM order_items WHERE order_id = ?', [$orderId]);
        return array_map(
            fn(array $row) => new OrderItem($row['menu_item_id'], $row['item_name'], (float) $row['unit_price'], $row['quantity']),
            $rows
        );
    }
}
