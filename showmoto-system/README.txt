SHOWMOTO SYSTEM - XAMPP INSTALLATION
====================================

1. Copy/extract this folder to:
   C:\xampp\htdocs\showmoto-system

2. Start Apache and MySQL from the XAMPP Control Panel.

3. Open:
   http://localhost/showmoto-system/

4. The database is created automatically on first PHP request:
   Database: showmoto_db
   MySQL user: root
   MySQL password: (blank - default XAMPP)

5. Starter administrator:
   Username: admin
   Password: ChangeMe123!
   CHANGE THIS PASSWORD immediately after first login. Do not deploy with defaults.

6. PHP extensions required:
   pdo_mysql, fileinfo
   PHP 8.1+ recommended.

7. Payment proof uploads are stored in uploads/payment-proofs.
   Keep this directory non-executable on a production server.

IMPORTANT
- This build preserves all original assets/*.js and assets/*.css files.
- The SQL schema is created automatically by config/database.php.
- The schema uses InnoDB, primary keys, foreign keys, unique constraints, and PDO prepared statements.
- This is a local development setup. Before public deployment, configure a non-root DB user,
  change APP_URL if the folder name changes, enable HTTPS, configure upload limits, and add
  a proper admin password-change screen.
