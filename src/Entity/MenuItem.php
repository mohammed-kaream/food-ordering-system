<?php
/** MenuItem entity: one meal or drink in the menu of a restaurant. */
class MenuItem
{
    public ?int $id = null;
    public int $restaurantId;
    public string $name = '';
    public string $description = '';
    public float $price = 0;
    public bool $available = true;

    public static function findById(int $id): ?MenuItem
    {
        $row = Database::getInstance()->selectOne('SELECT * FROM menu_items WHERE id = ?', [$id]);
        return $row ? self::fromRow($row) : null;
    }

    /** Returns all items of a restaurant (used by the staff). */
    public static function findByRestaurant(int $restaurantId): array
    {
        $rows = Database::getInstance()->select(
            'SELECT * FROM menu_items WHERE restaurant_id = ? ORDER BY name', [$restaurantId]
        );
        return array_map([self::class, 'fromRow'], $rows);
    }

    /** Returns the available items that match the search word (used by the customer). */
    public static function search(int $restaurantId, string $word): array
    {
        $rows = Database::getInstance()->select(
            'SELECT * FROM menu_items WHERE restaurant_id = ? AND available = 1 AND name LIKE ? ORDER BY name',
            [$restaurantId, "%$word%"]
        );
        return array_map([self::class, 'fromRow'], $rows);
    }

    /** Inserts a new item, or updates it if it already has an id. */
    public function save(): void
    {
        $values = [$this->restaurantId, $this->name, $this->description, $this->price, (int) $this->available];
        if ($this->id === null) {
            $this->id = Database::getInstance()->execute(
                'INSERT INTO menu_items (restaurant_id, name, description, price, available) VALUES (?, ?, ?, ?, ?)', $values
            );
        } else {
            $values[] = $this->id;
            Database::getInstance()->execute(
                'UPDATE menu_items SET restaurant_id = ?, name = ?, description = ?, price = ?, available = ? WHERE id = ?', $values
            );
        }
    }

    private static function fromRow(array $row): MenuItem
    {
        $item = new MenuItem();
        $item->id = $row['id'];
        $item->restaurantId = $row['restaurant_id'];
        $item->name = $row['name'];
        $item->description = $row['description'];
        $item->price = (float) $row['price'];
        $item->available = (bool) $row['available'];
        return $item;
    }
}
