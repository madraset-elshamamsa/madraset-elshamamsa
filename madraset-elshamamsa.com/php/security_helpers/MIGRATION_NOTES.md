# Login System Security Migration

## What Was Changed

The `loginCheck.php` and `register.php` files have been completely rewritten to use modern security practices:

### Security Improvements

1. **SQL Injection Prevention**: Replaced raw SQL queries with prepared statements using the PDO Database helper
2. **Password Security**: Implemented bcrypt password hashing with automatic legacy password migration
3. **Secure Cookies**: Added `httponly` and `secure` flags to cookies
4. **Input Validation**: Added proper input validation and sanitization
5. **Timing Attack Prevention**: Used `hash_equals()` for password comparison

### Page Specific Updates

#### Login (loginCheck.php)

- Supports legacy password migration (plaintext -> bcrypt)
- Handles both legacy and modern users seamlessly

#### Registration (register.php)

- Now hashes passwords immediately upon registration (no more plaintext storage)
- checks for existing email addresses before insertion (prevents duplicates)
- Uses secure cookies upon successful registration

### How It Works

The new system supports both **legacy** and **modern** users:

#### Legacy Users (Existing Users)

- Users with plaintext passwords in the `Password` column
- On successful login, their password is automatically upgraded to bcrypt
- The plaintext password is cleared from the database
- They can continue logging in without any interruption

#### Modern Users (New Users or Migrated Users)

- Users with bcrypt hashes in the `password_hash` column
- Passwords are verified using `password_verify()`
- Automatic rehashing if PHP's password algorithm is updated

## Required Database Changes

You need to add two new columns to the `BasicInfo` table:

```sql
ALTER TABLE BasicInfo
ADD COLUMN password_hash VARCHAR(255) NULL AFTER Password,
ADD COLUMN password_algo VARCHAR(20) DEFAULT 'legacy' AFTER password_hash;
```

### Column Descriptions

- **password_hash**: Stores the bcrypt hash of the password (for modern users)
- **password_algo**: Stores the algorithm used ('legacy' or 'bcrypt')

## Migration Process

### Option 1: Gradual Migration (Recommended)

1. Add the database columns as shown above
2. Deploy the new `loginCheck.php`
3. Users will be automatically migrated when they log in
4. Monitor the migration progress

### Option 2: Bulk Migration

If you want to migrate all users at once, you can create a migration script:

```php
<?php
require_once __DIR__ . '/php/security_helpers/db.php';
require_once __DIR__ . '/php/security_helpers/security.php';

$db = db();

// Get all users with legacy passwords
$users = $db->select('SELECT UserID, Password FROM BasicInfo WHERE Password IS NOT NULL');

foreach ($users as $user) {
    $hash = Security::hashPassword(trim($user['Password']));

    $db->update(
        'UPDATE BasicInfo SET password_hash = ?, password_algo = ?, Password = NULL WHERE UserID = ?',
        [$hash, 'bcrypt', $user['UserID']]
    );

    echo "Migrated user: " . $user['UserID'] . "\n";
}

echo "Migration complete!\n";
?>
```

**⚠️ WARNING**: Option 2 will hash the plaintext passwords, so make sure to backup your database first!

## Testing

1. **Test with existing user**: Login with an existing account to verify legacy password migration works
2. **Test with migrated user**: Login again with the same account to verify modern password verification works
3. **Test with wrong password**: Verify error messages are shown correctly
4. **Test with non-existent user**: Verify appropriate error message

## Rollback Plan

If you need to rollback:

1. Restore the original `loginCheck.php` from git history
2. The database columns can remain (they won't interfere with the old code)
3. Users who were migrated will still have their old passwords in the `Password` column (unless you used `clearLegacyPassword`)

## Security Notes

- The legacy password hint (showing first 3 characters) is maintained for backward compatibility but only shown for legacy users
- Modern users get a generic "wrong password" message
- All database queries use prepared statements to prevent SQL injection
- Cookies are set with `httponly` and `secure` flags for better security
- Input validation prevents empty submissions

## Next Steps

1. Run the database migration SQL
2. Test the login functionality thoroughly
3. Monitor error logs for any issues
4. Consider implementing additional security features:
   - Rate limiting for failed login attempts
   - CSRF protection
   - Session management improvements

## Password Reset System

### Database Changes

To support the new password reset functionality, you must run the following SQL:

**Add Password Reset Columns to BasicInfo**:

```sql
ALTER TABLE BasicInfo
ADD COLUMN password_reset_token VARCHAR(64) DEFAULT NULL,
ADD COLUMN password_reset_expires_at DATETIME DEFAULT NULL,
ADD COLUMN password_changed_at DATETIME DEFAULT NULL;

-- Add index for faster token lookups
CREATE INDEX idx_password_reset_token ON BasicInfo(password_reset_token);
```

### Frontend Pages Created

- `forgot-password.php`: Page where users request a password reset
- `reset-password.php`: Page where users set a new password using the token
- Updated `login.php`: Added "Forgot Password?" link

### API Endpoints Implemented

- `POST /api/auth/forgot-password.php`: Initiates reset flow
- `POST /api/auth/reset-password.php`: Completes reset flow

### User Flow

1. User clicks "Forgot Password?" on login page
2. User enters their email on `forgot-password.php`
3. System sends email with reset link (valid for 24 hours)
4. User clicks link and is taken to `reset-password.php?token=...`
5. User enters new password
6. System updates password and redirects to login page
7. All existing sessions are invalidated (via `password_changed_at` timestamp)

### Security Features

- Tokens are 64 characters (32 bytes hex-encoded)
- Tokens are hashed (SHA-256) before storage
- Tokens expire after 24 hours
- Tokens are one-time use (deleted after successful reset)
- Generic email responses prevent user enumeration
- All sessions invalidated on password change

# Legacy Query Parameterization (December 2026)

The legacy library pages and their like/share/count/e7faz endpoints used to
build SQL by concatenating request and database values. They now go through
`db_query()` in `db_query.php`, which `php/Config.php` loads:

```php
$sql = 'SELECT * FROM LikedAl7an WHERE UserID = ? AND La7nID = ?';
$result = db_query($db, $sql, [$userID, $la7nId]);
```

- `db_query()` returns the same values as `mysqli_query()` (a result for
  SELECT, `true` for other statements, `false` on failure), so the code around
  each call is unchanged.
- JSON endpoints read numeric IDs with `legacy_post_int()`, which answers
  HTTP 400 for a missing or non-integer value.
- Table and column names that vary (post of the day, social posts, search)
  come only from fixed lists in the same file; every value is bound.
- New code must not concatenate values into SQL. Use `db_query()` on the
  legacy connection, or prepared statements on PDO.
