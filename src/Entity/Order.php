<?php
/** Order entity: an order sent by a customer to one restaurant. */
class Order
{
    public const AWAITING_PAYMENT = 'Awaiting Payment';
    public const PENDING = 'Pending';
    public const PREPARING = 'Preparing';
    public const ON_THE_WAY = 'On the Way';
    public const DELIVERED = 'Delivered';
    public const REJECTED = 'Rejected';

    public const CASH = 'Cash';
    public const CARD = 'Card';

    /** The allowed next statuses for every status. */
    private const NEXT_STATUSES = [
        self::AWAITING_PAYMENT => [self::PENDING],
        self::PENDING => [self::PREPARING, self::REJECTED],
        self::PREPARING => [self::ON_THE_WAY],
        self::ON_THE_WAY => [self::DELIVERED],
        self::DELIVERED => [],
        self::REJECTED => [],
    ];

    public ?int $id = null;
    public int $customerId;
    public int $restaurantId;
    public string $address = '';
    public string $paymentMethod = self::CASH;
    public string $status = self::PENDING;
    public float $total = 0;
    public string $createdAt = '';
    public array $items = [];   // OrderItem objects

    /** Saves the order and its items in one transaction. */
    public function save(): void
    {
        $this->createdAt = date('Y-m-d H:i');
        $database = Database::getInstance();
        $database->transaction(function () use ($database) {
            $this->id = $database->execute(
                'INSERT INTO orders (customer_id, restaurant_id, address, payment_method, status, total, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$this->customerId, $this->restaurantId, $this->address, $this->paymentMethod,
                 $this->status, $this->total, $this->createdAt]
            );
            foreach ($this->items as $item) {
                $item->save($this->id);
            }
        });
    }

    public static function findById(int $id): ?Order
    {
        $row = Database::getInstance()->selectOne('SELECT * FROM orders WHERE id = ?', [$id]);
        return $row ? self::fromRow($row) : null;
    }

    /** Returns the orders of a customer, newest first. */
    public static function findByCustomer(int $customerId): array
    {
        $rows = Database::getInstance()->select('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC', [$customerId]);
        return array_map([self::class, 'fromRow'], $rows);
    }

    /** Returns the orders of a restaurant, oldest first. Unpaid card orders are hidden. */
    public static function findByRestaurant(int $restaurantId): array
    {
        $rows = Database::getInstance()->select(
            'SELECT * FROM orders WHERE restaurant_id = ? AND status <> ? ORDER BY id',
            [$restaurantId, self::AWAITING_PAYMENT]
        );
        return array_map([self::class, 'fromRow'], $rows);
    }

    public function getNextStatuses(): array
    {
        return self::NEXT_STATUSES[$this->status];
    }

    /** Changes the status if the change is allowed. */
    public function changeStatus(string $newStatus): bool
    {
        if (!in_array($newStatus, $this->getNextStatuses(), true)) {
            return false;
        }
        $this->status = $newStatus;
        Database::getInstance()->execute('UPDATE orders SET status = ? WHERE id = ?', [$newStatus, $this->id]);
        return true;
    }

    private static function fromRow(array $row): Order
    {
        $order = new Order();
        $order->id = $row['id'];
        $order->customerId = $row['customer_id'];
        $order->restaurantId = $row['restaurant_id'];
        $order->address = $row['address'];
        $order->paymentMethod = $row['payment_method'];
        $order->status = $row['status'];
        $order->total = (float) $row['total'];
        $order->createdAt = $row['created_at'];
        $order->items = OrderItem::findByOrder($order->id);
        return $order;
    }
}
