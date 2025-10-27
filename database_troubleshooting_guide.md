# Database Access Denied Error - Troubleshooting Guide

## Error Description
```
Fatal error: Uncaught PDOException: SQLSTATE[HY000] [1044] Access denied for user 'servi_user'@'localhost' to database 'serviclubesled1'
```

## Common Causes and Solutions

### 1. Database User Doesn't Have Permissions

**Problem**: The user `servi_user` exists but doesn't have access to the database `serviclubesled1`.

**Solution**: Grant proper permissions to the user.

```sql
-- Connect as MySQL root user
mysql -u root -p

-- Grant permissions
GRANT ALL PRIVILEGES ON serviclubesled1.* TO 'servi_user'@'localhost';
FLUSH PRIVILEGES;
```

### 2. Database Doesn't Exist

**Problem**: The database `serviclubesled1` doesn't exist.

**Solution**: Create the database.

```sql
CREATE DATABASE serviclubesled1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. User Doesn't Exist

**Problem**: The user `servi_user` doesn't exist in MySQL.

**Solution**: Create the user with proper password.

```sql
CREATE USER 'servi_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON serviclubesled1.* TO 'servi_user'@'localhost';
FLUSH PRIVILEGES;
```

### 4. Wrong Host Configuration

**Problem**: User exists but for different host (e.g., '%' instead of 'localhost').

**Solution**: Check user host and create for correct host.

```sql
-- Check existing users
SELECT User, Host FROM mysql.user WHERE User = 'servi_user';

-- Create user for localhost if needed
CREATE USER 'servi_user'@'localhost' IDENTIFIED BY 'password';
```

## Step-by-Step Fix Process

### Step 1: Access MySQL as Root
```bash
# On Windows (WAMP)
mysql -u root -p

# On Linux
sudo mysql -u root -p
```

### Step 2: Check Database Existence
```sql
SHOW DATABASES LIKE 'serviclubesled1';
```

### Step 3: Check User Existence and Permissions
```sql
SELECT User, Host FROM mysql.user WHERE User = 'servi_user';
SHOW GRANTS FOR 'servi_user'@'localhost';
```

### Step 4: Apply Fixes
Run the commands from `fix_database_permissions.sql` file.

### Step 5: Test Connection
```php
<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=serviclubesled1",
        "servi_user",
        "your_password"
    );
    echo "Connection successful!";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
```

## Prevention Tips

1. **Use Environment Variables**: Store database credentials in environment variables instead of hardcoding them.

2. **Proper Error Handling**: Implement proper error handling in your PHP code (see `config/db.php`).

3. **Least Privilege Principle**: Grant only necessary permissions to database users.

4. **Regular Backups**: Always backup your database before making permission changes.

## WAMP-Specific Notes

If you're using WAMP on Windows:

1. Access phpMyAdmin: `http://localhost/phpmyadmin`
2. Use the SQL tab to run the permission commands
3. Restart WAMP services after making changes
4. Check WAMP MySQL service is running (green icon)

## Additional Debugging

### Enable MySQL Error Logging
Add to your MySQL configuration (`my.ini` on Windows):
```ini
[mysqld]
log-error = "mysql_error.log"
general-log = 1
general-log-file = "mysql_general.log"
```

### PHP Error Reporting
Add to your PHP file for debugging:
```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

## Contact Information
If these solutions don't work, check:
- MySQL server status
- Firewall settings
- MySQL configuration files
- PHP MySQL extension installation