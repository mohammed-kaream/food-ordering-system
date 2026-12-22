<?php
/**
 * Cart entity: the items the customer selected before placing the order.
 * It is kept in the session, and holds items of one restaurant only.
 */
class Cart
{
    public const MAX_QUANTITY = 20;

    public ?int $restaurantId = null;
    private array $quantities = [];   // menu item id => quantity

    /** Returns the cart of the current session. */
    public static function current(): Cart
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = new Cart();
        }
        return $_SESSION['cart'];
    }

    /** Adds an item. Returns false if the cart has items of another restaurant. */
    public function add(MenuItem $item): bool
    {
        if ($this->getLines() !== [] && $this->restaurantId !== $item->restaurantId) {
            return false;
        }
        if ($this->restaurantId !== $item->restaurantId) {
            $this->clear();   // the old items are not available any more
        }
        $this->restaurantId = $item->restaurantId;
        $this->setQuantity($item->id, ($this->quantities[$item->id] ?? 0) + 1);
        return true;
    }

    /** Changes the quantity of an item. Zero removes the item. */
    public function setQuantity(int $itemId, int $quantity): void
    {
        if ($quantity <= 0) {
            unset($this->quantities[$itemId]);
        } else {
            $this->quantities[$itemId] = min($quantity, self::MAX_QUANTITY);
        }
    }

    /** Builds the order lines using the current prices from the database. */
    public function getLines(): array
    {
        $lines = [];
        foreach ($this->quantities as $itemId => $quantity) {
            $item = MenuItem::findById($itemId);
            if ($item !== null && $item->available) {
                $lines[] = new OrderItem($item->id, $item->name, $item->price, $quantity);
            }
        }
        return $lines;
    }

    public function getTotal(): float
    {
        return round(array_sum(array_map(fn(OrderItem $line) => $line->getSubtotal(), $this->getLines())), 2);
    }

    public function countItems(): int
    {
        return array_sum($this->quantities);
    }

    public function isEmpty(): bool
    {
        return $this->quantities === [];
    }

    public function clear(): void
    {
        $this->quantities = [];
        $this->restaurantId = null;
    }
}
