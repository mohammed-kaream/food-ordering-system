<?php
/** Screen of the "Login" use case. */
class LoginPage extends Page
{
    public function show(): void
    {
        $errors = [];
        if ($this->isSubmitted()) {
            $user = $this->loginControl->login($this->input('email'), $this->input('password'));
            if ($user !== null) {
                $this->redirect($user->isStaff() ? 'staff-orders' : 'menu', "Welcome, $user->fullName!");
            }
            // One general message, so nobody can discover which emails are registered
            $errors[] = 'Email or password is wrong.';
        }

        $this->render('Login', $this->errorList($errors) . '
            <form method="post" class="card narrow">' . $this->tokenField() . '
                <label>Email <input type="email" name="email" value="' . $this->e($this->input('email')) . '" required></label>
                <label>Password <input type="password" name="password" required></label>
                <button>Login</button>
                <p>New customer? <a href="?page=register">Create an account</a></p>
            </form>');
    }

    /** Ends the session of the user. */
    public function logout(): void
    {
        if ($this->isSubmitted()) {
            $this->loginControl->logout();
        }
        $this->redirect('login', 'You are logged out.');
    }
}
