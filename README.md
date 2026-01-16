# FastAction Registration System

Simple registration system using HTML/CSS, PHP, and MySQL.

## What is included
- `db.sql` — SQL to create the database and `users` table
- `db.php` — PDO database connection helper
- `register.php` — registration form and backend processing
- `css/style.css` — basic styles

## Setup (Windows, XAMPP)
1. Install XAMPP and start Apache + MySQL.
2. Put this project folder into `C:\xampp\htdocs\` (or configure your web root).
3. Import `db.sql` into MySQL using phpMyAdmin or the mysql CLI:
   - phpMyAdmin: Import `db.sql` or
   - CLI: `mysql -u root -p < db.sql`
4. Update DB credentials in `db.php` if you use a non-default user/password.
5. Open `http://localhost/fastaction/register.php` in your browser.

## Notes
- Passwords are hashed with `password_hash()` (bcrypt).
- All user inputs are validated server-side; prepared statements are used to prevent SQL injection.

