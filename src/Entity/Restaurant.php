<?php
/** Restaurant entity: a restaurant that sells food through the system. */
class Restaurant
{
    public int $id;
    public string $name;
    public string $description;

    /** Returns all restaurants ordered by name. */
    public static function findAll(): array
    {
        $rows = Database::getInstance()->select('SELECT * FROM restaurants ORDER BY name');
        return array_map([self::class, 'fromRow'], $rows);
    }

    public static function findById(int $id): ?Restaurant
    {
        $row = Database::getInstance()->selectOne('SELECT * FROM restaurants WHERE id = ?', [$id]);
        return $row ? self::fromRow($row) : null;
    }

    private static function fromRow(array $row): Restaurant
    {
        $restaurant = new Restaurant();
        $restaurant->id = $row['id'];
        $restaurant->name = $row['name'];
        $restaurant->description = $row['description'];
        return $restaurant;
    }
}
