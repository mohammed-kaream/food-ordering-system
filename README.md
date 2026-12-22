# Food Ordering System

Course project for Software Engineering (CSCI 2313), Islamic University of Gaza, 1st Semester 2026/2027.

**Student:** Mohammed Kareem Mohamed Awad Kohail – 120230957
**Teacher:** Dr. Abdelkareem Alashqar

A website for ordering food from different restaurants. It is written in PHP from scratch, without any framework.

## Use cases

- **Customer:** Register, Login, Browse Menu, Place Order, Pay Online, Track Order
- **Restaurant staff:** Login, View New Orders, Update Order Status, Manage Menu

The online payment is simulated. No real money is moved, and card numbers are not saved.

## How to run

You need PHP 8.1 or newer with the `pdo_sqlite` extension.

```
php -S localhost:8000 -t public
```

Open http://localhost:8000 in the browser. The database is created automatically on the first run.
To start again with clean data, stop the server and delete `database/food_ordering.sqlite`.

## Demo accounts

| Role | Email | Password |
|---|---|---|
| Staff of Al-Bahar Grill | grill@example.com | demo12345 |
| Staff of Pizza Corner | pizza@example.com | demo12345 |

Create a customer account from the Register page. The test card is `4242 4242 4242 4242`.

## Tests

```
php tests/run_tests.php
```

## Folders

| Folder | Content |
|---|---|
| `public` | Entry point and style sheet |
| `src/Boundary` | Pages and the payment gateway interface |
| `src/Control` | The logic of the use cases |
| `src/Entity` | The data of the system |
| `src/Database` | Database connection |
| `database` | Tables and demo data |
| `tests` | Unit tests |
| `docs/diagrams` | UML, Gantt and network diagrams |
