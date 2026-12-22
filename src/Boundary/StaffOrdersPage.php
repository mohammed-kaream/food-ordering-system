<?php
/** Screen of the "View New Orders" and "Update Order Status" use cases. */
class StaffOrdersPage extends Page
{
    public function show(): void
    {
        $this->requireRole(User::STAFF);
        $control = new OrderStatusControl();
        $errors = [];

        if ($this->isSubmitted()) {
            $error = $control->updateStatus($this->user, (int) $this->input('order'), $this->input('status'));
            if ($error === null) {
                $this->redirect('staff-orders', 'Order #' . (int) $this->input('order') . ' is now ' . $this->input('status') . '.');
            }
            $errors[] = $error;
        }

        $content = '';
        foreach ($control->getRestaurantOrders($this->user) as $order) {
            $content .= $this->orderCard($order);
        }
        $this->render('Restaurant Orders', $this->errorList($errors) . ($content !== '' ? $content : '<p>No orders yet.</p>'));
    }

    private function orderCard(Order $order): string
    {
        $customer = User::findById($order->customerId);
        $items = '';
        foreach ($order->items as $item) {
            $items .= '<li>' . $item->quantity . ' × ' . $this->e($item->itemName) . '</li>';
        }
        $buttons = '';
        foreach ($order->getNextStatuses() as $status) {
            $buttons .= '<button name="status" value="' . $status . '">' . $status . '</button> ';
        }
        return '<div class="card"><div class="row"><h2>Order #' . $order->id . '</h2>' . $this->badge($order->status) . '</div>'
            . '<p>' . $this->e($customer->fullName) . ' · ' . $this->e($customer->phone) . ' · ' . $this->e($order->address) . '</p>'
            . '<ul>' . $items . '</ul><p><strong>' . $this->money($order->total) . '</strong> · ' . $order->paymentMethod . ' · ' . $order->createdAt . '</p>'
            . ($buttons !== '' ? '<form method="post">' . $this->tokenField() . '<input type="hidden" name="order" value="' . $order->id . '">Move to: ' . $buttons . '</form>' : '')
            . '</div>';
    }
}
