<?php
/** Screen of the "Register" use case. */
class RegisterPage extends Page
{
    public function show(): void
    {
        $errors = [];
        if ($this->isSubmitted()) {
            $control = new RegisterControl();
            $errors = $control->register(
                $this->input('full_name'), $this->input('email'), $this->input('phone'),
                $this->input('password'), $this->input('confirm')
            );
            if ($errors === []) {
                $this->redirect('login', 'Your account is ready. Please log in.');
            }
        }

        $this->render('Create Account', $this->errorList($errors) . '
            <form method="post" class="card narrow">' . $this->tokenField() . '
                <label>Full name <input name="full_name" value="' . $this->e($this->input('full_name')) . '" required></label>
                <label>Email <input type="email" name="email" value="' . $this->e($this->input('email')) . '" required></label>
                <label>Phone <input name="phone" placeholder="05XXXXXXXX" value="' . $this->e($this->input('phone')) . '" required></label>
                <label>Password <input type="password" name="password" required></label>
                <label>Confirm password <input type="password" name="confirm" required></label>
                <button>Register</button>
                <p>Already have an account? <a href="?page=login">Login</a></p>
            </form>');
    }
}
