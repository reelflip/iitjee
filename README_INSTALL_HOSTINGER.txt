IIT JEE Prep Tracker - Install Guide (Shared Hosting)

1) Create MySQL database in Hostinger hPanel. Note DB name, user and password.

2) Upload files:
   - Upload the contents of this ZIP to your public_html/ folder using File Manager or FTP.

3) Import database:
   - Go to hPanel -> Databases -> phpMyAdmin
   - Import file: /sql/iit_prep.sql

4) Update config:
   - Open public_html/config.php in File Manager and update db_host, db_name, db_user, db_pass and base_url.

5) Create admin:
   - Visit https://your-domain.com/install_admin.php (replace domain)
   - This will create admin@iit.com with password admin123
   - IMPORTANT: Delete install_admin.php after use.

6) Login:
   - Go to https://your-domain.com and login as admin to add tests.

7) Notes:
   - If register page throws "Email already registered" it means the email exists.
   - For security, enable HTTPS/SSL and delete install_admin.php after admin creation.
