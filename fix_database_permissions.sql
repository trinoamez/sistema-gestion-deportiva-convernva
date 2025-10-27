-- MySQL Commands to Fix Database Access Denied Error
-- Run these commands as MySQL root user

-- 1. First, connect to MySQL as root
-- mysql -u root -p

-- 2. Check if the database exists
SHOW DATABASES LIKE 'serviclubesled1';

-- 3. Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS serviclubesled1 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- 4. Check if the user exists
SELECT User, Host FROM mysql.user WHERE User = 'servi_user';

-- 5. Create the user if it doesn't exist (replace 'your_password' with actual password)
CREATE USER IF NOT EXISTS 'servi_user'@'localhost' IDENTIFIED BY 'your_password';

-- 6. Grant all privileges on the database to the user
GRANT ALL PRIVILEGES ON serviclubesled1.* TO 'servi_user'@'localhost';

-- 7. If you want to grant specific privileges instead of ALL:
-- GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, ALTER, INDEX ON serviclubesled1.* TO 'servi_user'@'localhost';

-- 8. Flush privileges to apply changes
FLUSH PRIVILEGES;

-- 9. Verify the user has the correct privileges
SHOW GRANTS FOR 'servi_user'@'localhost';

-- 10. Test the connection (optional)
-- You can test this by trying to connect:
-- mysql -u servi_user -p serviclubesled1