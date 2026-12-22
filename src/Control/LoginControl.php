<?php
/** Controls the "Login" use case and remembers the logged-in user in the session. */
class LoginControl
{
    /** Checks the email and password. Returns the user, or null if they are wrong. */
    public function login(string $email, string $password): ?User
    {
        $user = User::findByEmail(trim($email));
        if ($user === null || !$user->verifyPassword($password)) {
            return null;
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);   // prevents session fixation
        }
        $_SESSION['user_id'] = $user->id;
        return $user;
    }

    /** Returns the logged-in user, or null for a visitor. */
    public function getCurrentUser(): ?User
    {
        return isset($_SESSION['user_id']) ? User::findById($_SESSION['user_id']) : null;
    }

    public function logout(): void
    {
        $_SESSION = [];
    }
}
