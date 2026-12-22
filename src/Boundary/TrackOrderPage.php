<?php
/** Screen of the "Track Order" use case: the customer's orders and their status. */
class TrackOrderPage extends Page
{
    public function show(): void
    {
        $this->requireRole(User::CUSTOMER);
        $content = '';
        foreach ((new OrderControl())->getCustomerOrders($this->user) as $order) {
            $items = '';
            foreach ($order->items as $item) {
                $items .= '<li>' . $item->quantity . ' × ' . $this->e($item->itemName) . '</li>';
            }
            $content .= '<div class="card"><div class="row"><h2>Order #' . $order->id . '</h2>' . $this->badge($order->status) . '</div>'
                . '<p>' . $this->e(Restaurant::findById($order->restaurantId)->name) . ' · ' . $order->createdAt . '</p><ul>' . $items . '</ul>'
                . '<div class="row"><strong>' . $this->money($order->total) . '</strong><span>' . $order->paymentMethod . '</span></div>'
                . ($order->status === Order::AWAITING_PAYMENT
                    ? '<a class="button" href="?page=payment&order=' . $order->id . '">Pay now</a>' : '') . '</div>';
        }
        $this->render('My Orders', $content !== '' ? $content : '<p>You have no orders yet.</p>');
    }
}
