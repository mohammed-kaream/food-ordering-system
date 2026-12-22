<?php
/** Controls the "Browse Menu" use case. */
class MenuControl
{
    public function getRestaurants(): array
    {
        return Restaurant::findAll();
    }

    public function getRestaurant(int $id): ?Restaurant
    {
        return Restaurant::findById($id);
    }

    /** Returns the available menu items that match the search word. */
    public function getMenu(int $restaurantId, string $word = ''): array
    {
        return MenuItem::search($restaurantId, trim($word));
    }
}
