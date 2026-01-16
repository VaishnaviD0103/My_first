# Testing Checklist

Manual test cases:

1. Register with valid data ✅
   - Expect: success message and user visible in `users` table.

2. Register with existing email ❌
   - Expect: error 'Email is already registered.' and no new row inserted.

3. Short password (<8) ❌
   - Expect: validation error 'Password must be at least 8 characters.'

4. Mismatched passwords ❌
   - Expect: client-side notice "Passwords do not match." and server-side error.

5. Invalid email format ❌
   - Expect: validation 'Valid email is required.'

6. Submit without CSRF token / with wrong token ❌
   - Expect: error 'Invalid form submission.'

Debugging tips:
- Check Apache/PHP error log (XAMPP: Control Panel » Logs).
- Ensure MySQL is running and `db.php` credentials match.
- Use browser dev tools to inspect network requests and JS console.
