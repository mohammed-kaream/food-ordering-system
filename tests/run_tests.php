<?php
/**
 * Unit tests written without any framework.
 * Run with: php tests/run_tests.php
 * The tests use a temporary database in memory, so the real data is not changed.
 */
require __DIR__ . '/../src/autoload.php';

$_SESSION = [];
$passed = 0;
$failed = 0;

/** Prints the result of one check. */
function check(string $name, bool $condition): void
{
    global $passed, $failed;
    $condition ? $passed++ : $failed++;
    echo ($condition ? 'PASS' : 'FAIL') . "  $name\n";
}

Database::useTestDatabase();
$register = new RegisterControl();
$login = new LoginControl();
$orders = new OrderControl();
$statusControl = new OrderStatusControl();
$menuManagement = new MenuManagementControl();
$payments = new PaymentControl(new TestPaymentGateway());

// Register
check('Register: valid data creates the account',
    $register->register('Test Customer', 'test@example.com', '0591234567', 'secret123', 'secret123') === []);
check('Register: repeated email is refused',
    $register->register('Test Customer', 'TEST@example.com', '0591234567', 'secret123', 'secret123') === ['This email is already registered.']);
check('Register: four wrong fields give four errors', count($register->register('A', 'wrong', '123', 'short', 'short')) === 4);
check('Register: different passwords are refused',
    $register->register('Other User', 'other@example.com', '0591234567', 'secret123', 'secret124') === ['The two passwords do not match.']);
$row = Database::getInstance()->selectOne('SELECT password_hash FROM users WHERE email = ?', ['test@example.com']);
check('Register: password is saved as a hash', $row['password_hash'] !== 'secret123' && password_verify('secret123', $row['password_hash']));

// Login
check('Login: wrong password is refused', $login->login('test@example.com', 'wrong-pass') === null);
check('Login: unknown email is refused', $login->login('nobody@example.com', 'secret123') === null);
$customer = $login->login('test@example.com', 'secret123');
check('Login: correct data returns the user', $customer?->fullName === 'Test Customer');
check('Login: the session remembers the user', $login->getCurrentUser()?->id === $customer->id);

// Browse menu
$menu = new MenuControl();
check('Browse Menu: hidden items are not shown', count($menu->getMenu(1)) === 4);
check('Browse Menu: search finds the matching items', count($menu->getMenu(1, 'chicken')) === 2);

// Place order
check('Place Order: empty cart is refused', $orders->placeOrder($customer, 'Gaza, Al-Rimal', Order::CASH) === 'Your cart is empty.');
check('Place Order: hidden item cannot be added', $orders->addToCart(5) !== null);
$orders->addToCart(1);
$orders->addToCart(1);
$orders->addToCart(4);
check('Place Order: item of another restaurant is refused', $orders->addToCart(6) !== null);
check('Place Order: total is 2 x 12 + 7.5 = 31.5', Cart::current()->getTotal() === 31.5);
check('Place Order: short address is refused', is_string($orders->placeOrder($customer, 'x', Order::CASH)));
$order = $orders->placeOrder($customer, 'Gaza, Al-Rimal', Order::CASH);
check('Place Order: cash order is saved as Pending', $order instanceof Order && Order::findById($order->id)->status === Order::PENDING);
check('Place Order: the order has two lines', count(Order::findById($order->id)->items) === 2);
check('Place Order: the cart is empty after ordering', Cart::current()->isEmpty());

// Pay online
$orders->addToCart(6);
$cardOrder = $orders->placeOrder($customer, 'Gaza, Al-Rimal', Order::CARD);
$pizzaStaff = User::findByEmail('pizza@example.com');
check('Pay Online: unpaid order is hidden from the restaurant', $statusControl->getRestaurantOrders($pizzaStaff) === []);
check('Pay Online: short card number is refused', $payments->pay($cardOrder, '1234') === 'Card number must be 16 digits.');
check('Pay Online: declined card keeps the order unpaid',
    $payments->pay($cardOrder, '4000000000000002') !== null && Payment::findByOrder($cardOrder->id) === null);
check('Pay Online: test card is accepted', $payments->pay($cardOrder, '4242 4242 4242 4242') === null);
check('Pay Online: payment is saved and order is Pending',
    Payment::findByOrder($cardOrder->id)?->amount === 22.0 && Order::findById($cardOrder->id)->status === Order::PENDING);
check('Pay Online: the order cannot be paid twice', $payments->pay($cardOrder, TestPaymentGateway::TEST_CARD) !== null);

// Track order
check('Track Order: the customer sees his two orders', count($orders->getCustomerOrders($customer)) === 2);
$stranger = new User();
$stranger->id = 999;
check('Track Order: another customer cannot open the order', $orders->getCustomerOrder($stranger, $order->id) === null);

// View new orders and update order status
$grillStaff = User::findByEmail('grill@example.com');
check('View New Orders: staff see only their restaurant', count($statusControl->getRestaurantOrders($grillStaff)) === 1);
check('Update Status: Pending to Delivered is refused', $statusControl->updateStatus($grillStaff, $order->id, Order::DELIVERED) !== null);
check('Update Status: other restaurant is refused', $statusControl->updateStatus($pizzaStaff, $order->id, Order::PREPARING) !== null);
foreach ([Order::PREPARING, Order::ON_THE_WAY, Order::DELIVERED] as $status) {
    check("Update Status: change to $status", $statusControl->updateStatus($grillStaff, $order->id, $status) === null
        && Order::findById($order->id)->status === $status);
}

// Manage menu
check('Manage Menu: new item is added', $menuManagement->saveItem($grillStaff, 0, 'Falafel', 'Six pieces', '8', true) === []
    && count($menu->getMenu(1, 'falafel')) === 1);
check('Manage Menu: zero price is refused', $menuManagement->saveItem($grillStaff, 0, 'Falafel', '', '0', true) !== []);
check('Manage Menu: item of another restaurant is refused', $menuManagement->saveItem($grillStaff, 6, 'Pizza', '', '10', true) !== []);
$menuManagement->saveItem($grillStaff, 1, 'Chicken Shawarma', '', '15', true);
check('Manage Menu: new price does not change old orders', Order::findById($order->id)->items[0]->unitPrice === 12.0);

echo "\n$passed passed, $failed failed\n";
exit($failed === 0 ? 0 : 1);
