<?php
/** Controls the "Register" use case. */
class RegisterControl
{
    public const MIN_PASSWORD_LENGTH = 8;

    /** Creates a customer account. Returns the list of errors (empty = success). */
    public function register(string $fullName, string $email, string $phone, string $password, string $confirm): array
    {
        $errors = $this->validate($fullName, $email, $phone, $password, $confirm);
        if ($errors !== []) {
            return $errors;
        }

        $user = new User();
        $user->fullName = trim($fullName);
        $user->email = trim($email);
        $user->phone = trim($phone);
        $user->setPassword($password);
        $user->save();
        return [];
    }

    /** Checks all fields before the account is created. */
    private function validate(string $fullName, string $email, string $phone, string $password, string $confirm): array
    {
        $errors = [];
        if (mb_strlen(trim($fullName)) < 3) {
            $errors[] = 'Full name must have at least 3 letters.';
        }
        if (!filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email address is not valid.';
        } elseif (User::findByEmail(trim($email)) !== null) {
            $errors[] = 'This email is already registered.';
        }
        if (!preg_match('/^05[0-9]{8}$/', trim($phone))) {
            $errors[] = 'Phone must be 10 digits and start with 05.';
        }
        if (strlen($password) < self::MIN_PASSWORD_LENGTH) {
            $errors[] = 'Password must have at least 8 characters.';
        } elseif ($password !== $confirm) {
            $errors[] = 'The two passwords do not match.';
        }
        return $errors;
    }
}
