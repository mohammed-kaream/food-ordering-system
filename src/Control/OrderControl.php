<?php
/** Controls the "Place Order" and "Track Order" use cases. */
class OrderControl
{
    /** Adds a menu item to the cart. Returns an error message, or null on success. */
    public function addToCart(int $itemId): ?string
    {
        $item = MenuItem::findById($itemId);
        if ($item === null || !$item->available) {
            return 'This item is not available now.';
        }
        if (!Cart::current()->add($item)) {
            return 'Your cart has items from another restaurant. Finish or empty it first.';
        }
        return null;
    }

    /**
     * Creates an order from the cart.
     * Returns the new Order, or an error message if the data is not valid.
     */
    public function placeOrder(User $customer, string $address, string $paymentMethod): Order|string
    {
        $cart = Cart::current();
        $lines = $cart->getLines();
        if ($lines === []) {
            return 'Your cart is empty.';
        }
        if (mb_strlen(trim($address)) < 5) {
            return 'Please write the full delivery address.';
        }
        if (!in_array($paymentMethod, [Order::CASH, Order::CARD], true)) {
            return 'Please choose a payment method.';
        }

        $order = new Order();
        $order->customerId = $customer->id;
        $order->restaurantId = $cart->restaurantId;
        $order->address = trim($address);
        $order->paymentMethod = $paymentMethod;
        // A card order waits for the payment before the restaurant sees it
        $order->status = $paymentMethod === Order::CARD ? Order::AWAITING_PAYMENT : Order::PENDING;
        $order->items = $lines;
        $order->total = $cart->getTotal();
        $order->save();

        $cart->clear();
        return $order;
    }

    public function getCustomerOrders(User $customer): array
    {
        return Order::findByCustomer($customer->id);
    }

    /** Returns the order only if it belongs to this customer. */
    public function getCustomerOrder(User $customer, int $orderId): ?Order
    {
        $order = Order::findById($orderId);
        return $order !== null && $order->customerId === $customer->id ? $order : null;
    }
}
