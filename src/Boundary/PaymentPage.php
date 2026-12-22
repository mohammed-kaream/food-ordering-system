<?php
/** Screen of the "Pay Online" use case. */
class PaymentPage extends Page
{
    public function show(): void
    {
        $this->requireRole(User::CUSTOMER);
        $order = (new OrderControl())->getCustomerOrder($this->user, (int) $this->input('order'));
        if ($order === null || $order->status !== Order::AWAITING_PAYMENT) {
            $this->redirect('track', 'There is no payment waiting for this order.');
        }

        $errors = [];
        if ($this->isSubmitted()) {
            $control = new PaymentControl(new TestPaymentGateway());
            $error = $control->pay($order, $this->input('card'));
            if ($error === null) {
                $this->redirect('track', "Payment accepted. Order #$order->id was sent to the restaurant.");
            }
            $errors[] = $error;
        }

        $this->render('Pay for Order #' . $order->id, $this->errorList($errors) . '
            <form method="post" class="card narrow">' . $this->tokenField() . '
                <p>Amount: <strong>' . $this->money($order->total) . '</strong></p>
                <p class="note">This is a test payment. Do not enter a real card. Test card: 4242 4242 4242 4242</p>
                <label>Card number <input name="card" inputmode="numeric" autocomplete="off" required></label>
                <button>Pay now</button>
            </form>');
    }
}
