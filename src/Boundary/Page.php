<?php
/** Parent of all pages: common layout, form security and redirects. */
abstract class Page
{
    protected LoginControl $loginControl;
    protected ?User $user;

    public function __construct()
    {
        $this->loginControl = new LoginControl();
        $this->user = $this->loginControl->getCurrentUser();
    }

    /** Reads the request and shows the page. */
    abstract public function show(): void;

    /** Stops the request if the user does not have the needed role. */
    protected function requireRole(string $role): void
    {
        if ($this->user === null) {
            $this->redirect('login', 'Please log in first.');
        }
        if ($this->user->role !== $role) {
            $this->redirect($this->user->isStaff() ? 'staff-orders' : 'menu', 'You cannot open that page.');
        }
    }

    /** True only for a POST request that has the correct security token (CSRF). */
    protected function isSubmitted(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST'
            && hash_equals($this->token(), $this->input('token'));
    }

    /** Reads a text value from the form or the link. */
    protected function input(string $name): string
    {
        $value = $_POST[$name] ?? $_GET[$name] ?? '';
        return is_string($value) ? $value : '';
    }

    /** Escapes text before printing it, to prevent XSS. */
    protected function e(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES);
    }

    protected function money(float $amount): string
    {
        return '₪' . number_format($amount, 2);
    }

    protected function tokenField(): string
    {
        return '<input type="hidden" name="token" value="' . $this->token() . '">';
    }

    protected function errorList(array $errors): string
    {
        $html = '';
        foreach ($errors as $error) {
            $html .= '<p class="message error">' . $this->e($error) . '</p>';
        }
        return $html;
    }

    protected function badge(string $status): string
    {
        return '<span class="badge ' . strtolower(str_replace(' ', '-', $status)) . '">' . $status . '</span>';
    }

    /** Opens another page, with an optional message shown once. */
    protected function redirect(string $page, string $message = '', string $extra = ''): never
    {
        if ($message !== '') {
            $_SESSION['message'] = $message;
        }
        header("Location: index.php?page=$page$extra");
        exit;
    }

    /** Prints the full HTML page around the given content. */
    protected function render(string $title, string $content): void
    {
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);
        $links = '<a href="?page=menu">Restaurants</a>';
        if ($this->user === null) {
            $links .= '<a href="?page=login">Login</a><a class="button" href="?page=register">Register</a>';
        } else {
            $links = $this->user->isStaff()
                ? '<a href="?page=staff-orders">Orders</a><a href="?page=manage-menu">Menu</a>'
                : $links . '<a href="?page=track">My Orders</a><a href="?page=cart">Cart (' . Cart::current()->countItems() . ')</a>';
            $links .= '<span class="hello">' . $this->e($this->user->fullName) . '</span>'
                . '<form method="post" action="?page=logout">' . $this->tokenField() . '<button class="link">Logout</button></form>';
        }
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>' . $this->e($title) . ' | Food Ordering System</title><link rel="stylesheet" href="style.css"></head><body>'
            . '<header><a class="logo" href="index.php">🍽️ Food Ordering</a><nav>' . $links . '</nav></header><main>'
            . ($message !== '' ? '<p class="message">' . $this->e($message) . '</p>' : '')
            . '<h1>' . $this->e($title) . '</h1>' . $content . '</main></body></html>';
    }

    private function token(): string
    {
        return $_SESSION['token'] ??= bin2hex(random_bytes(16));
    }
}
