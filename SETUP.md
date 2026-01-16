# Setup & Testing

## Import database

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Click "Import" and choose `db.sql` in this project to create the `fastaction` DB and `users` table.

## Configure DB credentials

- Edit `db.php` and update `$user` and `$pass` if your MySQL root account uses a password.

## Test registration

1. Open `http://localhost/fastaction/register.php`.
2. Fill the form and click Register.
3. On success, you will see a confirmation message.
4. Verify the user was created in phpMyAdmin by checking `fastaction.users` table.

## Troubleshooting

- "Database connection failed": check host/username/password in `db.php`, and ensure MySQL is running.
- If you get SQL errors, enable `display_errors` in PHP local dev (not in production) or check Apache/PHP error logs.

