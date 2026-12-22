<?php
/** User entity: a customer or a member of the restaurant staff. */
class User
{
    public const CUSTOMER = 'customer';
    public const STAFF = 'staff';

    public ?int $id = null;
    public string $fullName = '';
    public string $email = '';
    public string $phone = '';
    public string $role = self::CUSTOMER;
    public ?int $restaurantId = null;   // only for staff
    private string $passwordHash = '';

    /** Finds a user by email, or returns null. */
    public static function findByEmail(string $email): ?User
    {
        $row = Database::getInstance()->selectOne('SELECT * FROM users WHERE email = ?', [strtolower($email)]);
        return $row ? self::fromRow($row) : null;
    }

    /** Finds a user by id, or returns null. */
    public static function findById(int $id): ?User
    {
        $row = Database::getInstance()->selectOne('SELECT * FROM users WHERE id = ?', [$id]);
        return $row ? self::fromRow($row) : null;
    }

    /** Saves only the hash of the password, never the password itself. */
    public function setPassword(string $password): void
    {
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    public function isStaff(): bool
    {
        return $this->role === self::STAFF;
    }

    /** Inserts the new user in the database. */
    public function save(): void
    {
        $this->id = Database::getInstance()->execute(
            'INSERT INTO users (full_name, email, phone, password_hash, role, restaurant_id) VALUES (?, ?, ?, ?, ?, ?)',
            [$this->fullName, strtolower($this->email), $this->phone, $this->passwordHash, $this->role, $this->restaurantId]
        );
    }

    private static function fromRow(array $row): User
    {
        $user = new User();
        $user->id = $row['id'];
        $user->fullName = $row['full_name'];
        $user->email = $row['email'];
        $user->phone = $row['phone'];
        $user->role = $row['role'];
        $user->restaurantId = $row['restaurant_id'];
        $user->passwordHash = $row['password_hash'];
        return $user;
    }
}
