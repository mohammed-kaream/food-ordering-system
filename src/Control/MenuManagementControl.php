<?php
/** Controls the "Manage Menu" use case. */
class MenuManagementControl
{
    public function getItems(User $staff): array
    {
        return MenuItem::findByRestaurant($staff->restaurantId);
    }

    /** Returns the item only if it belongs to the restaurant of the staff member. */
    public function getItem(User $staff, int $itemId): ?MenuItem
    {
        $item = MenuItem::findById($itemId);
        return $item !== null && $item->restaurantId === $staff->restaurantId ? $item : null;
    }

    /** Adds a new item (id = 0) or updates an old one. Returns the list of errors. */
    public function saveItem(User $staff, int $itemId, string $name, string $description, string $price, bool $available): array
    {
        $errors = [];
        if (mb_strlen(trim($name)) < 2) {
            $errors[] = 'Item name must have at least 2 letters.';
        }
        if (!is_numeric($price) || (float) $price <= 0 || (float) $price > 1000) {
            $errors[] = 'Price must be a number between 0.01 and 1000.';
        }
        $item = $itemId === 0 ? new MenuItem() : $this->getItem($staff, $itemId);
        if ($item === null) {
            $errors[] = 'Item not found in your restaurant.';
        }
        if ($errors !== []) {
            return $errors;
        }

        $item->restaurantId = $staff->restaurantId;
        $item->name = trim($name);
        $item->description = trim($description);
        $item->price = round((float) $price, 2);
        $item->available = $available;
        $item->save();
        return [];
    }
}
