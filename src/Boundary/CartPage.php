<?php
/** Screen of the "Place Order" use case: the cart and the order form. */
class CartPage extends Page
{
    public function show(): void
    {
        $this->requireRole(User::CUSTOMER);
        $control = new OrderControl();
        $cart = Cart::current();
        $errors = [];

        if ($this->isSubmitted()) {
            switch ($this->input('action')) {
                case 'add':
                    $error = $control->addToCart((int) $this->input('item'));
                    $item = MenuItem::findById((int) $this->input('item'));
                    $this->redirect('menu', $error ?? 'Added to your cart.', '&restaurant=' . ($item->restaurantId ?? 0));
                case 'quantity':
                    $cart->setQuantity((int) $this->input('item'), (int) $this->input('quantity'));
                    $this->redirect('cart');
                case 'place':
                    $result = $control->placeOrder($this->user, $this->input('address'), $this->input('payment'));
                    if ($result instanceof Order) {
                        $result->paymentMethod === Order::CARD
                            ? $this->redirect('payment', '', "&order=$result->id")
                            : $this->redirect('track', "Order #$result->id was sent to the restaurant.");
                    }
                    $errors[] = $result;
            }
        }
        $this->render('Your Cart', $this->errorList($errors) . $this->cartContent($cart));
    }

    private function cartContent(Cart $cart): string
    {
        $lines = $cart->getLines();
        if ($lines === []) {
            return '<p>Your cart is empty. <a href="?page=menu">Choose a restaurant</a></p>';
        }
        $rows = '';
        foreach ($lines as $line) {
            $rows .= '<tr><td>' . $this->e($line->itemName) . '</td><td>' . $this->money($line->unitPrice) . '</td>'
                . '<td><form method="post" class="row">' . $this->tokenField()
                . '<input type="hidden" name="action" value="quantity"><input type="hidden" name="item" value="' . $line->menuItemId . '">'
                . '<input type="number" aria-label="Quantity" name="quantity" min="0" max="' . Cart::MAX_QUANTITY . '" value="' . $line->quantity . '">'
                . '<button class="link">Update</button></form></td><td>' . $this->money($line->getSubtotal()) . '</td></tr>';
        }
        return '<div class="card"><table><tr><th>Item</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>' . $rows
            . '<tr class="total"><td colspan="3">Total</td><td>' . $this->money($cart->getTotal()) . '</td></tr></table></div>
            <form method="post" class="card">' . $this->tokenField() . '<input type="hidden" name="action" value="place">
                <label>Delivery address <input name="address" value="' . $this->e($this->input('address')) . '" required></label>
                <fieldset><legend>Payment method</legend>
                    <label class="choice"><input type="radio" name="payment" value="' . Order::CASH . '" checked> Cash on delivery</label>
                    <label class="choice"><input type="radio" name="payment" value="' . Order::CARD . '"> Card (online)</label>
                </fieldset>
                <button>Place order</button>
            </form>';
    }
}
