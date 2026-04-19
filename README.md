# User Registration & Login (PHP + MySQL)

## Requirements
- XAMPP (Apache + MySQL + PHP)
- phpMyAdmin (included with XAMPP)

## Setup
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Create a database named `sneha_auth` in phpMyAdmin.
3. Run the SQL in `sql/schema.sql` (it creates the `users` table).
4. If your MySQL username/password or database name differs, update `config.php`.
5. Open the app:
   - `http://localhost/SnehaWTAssignment/`

## Pages
- `register.php`: create a new user
- `login.php`: log in
- `dashboard.php`: protected page (requires login)
- `logout.php`: end the session

## Notes
- Passwords are stored securely using `password_hash()` and verified with `password_verify()`.
- Queries use prepared statements.
- Session cookies use `HttpOnly` and `SameSite=Lax`. On HTTPS they also use `Secure`.

