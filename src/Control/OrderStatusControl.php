<?php
/** Controls the "View New Orders" and "Update Order Status" use cases. */
class OrderStatusControl
{
    /** Returns the orders of the restaurant where the staff member works. */
    public function getRestaurantOrders(User $staff): array
    {
        return Order::findByRestaurant($staff->restaurantId);
    }

    /** Moves an order to a new status. Returns an error message, or null on success. */
    public function updateStatus(User $staff, int $orderId, string $newStatus): ?string
    {
        $order = Order::findById($orderId);
        if ($order === null || $order->restaurantId !== $staff->restaurantId) {
            return 'Order not found in your restaurant.';
        }
        if ($order->status === Order::AWAITING_PAYMENT || !$order->changeStatus($newStatus)) {
            return 'This status change is not allowed.';
        }
        return null;
    }
}
