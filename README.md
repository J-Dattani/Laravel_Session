# Laravel_Session — Windows Setup Guide

GitHub: https://github.com/J-Dattani/Laravel_Session

This project is run directly with Laravel's built-in server.

**You do NOT need to put the project inside `htdocs` or `www`.**

The project is started with:

```cmd
php artisan serve --host=0.0.0.0
```

---

## 1. Install the required software

Install these first:

| Software | Download |
|---|---|
| Git for Windows | https://git-scm.com/install/windows |
| PHP | https://www.php.net/downloads.php |
| Composer | https://getcomposer.org/download/ |
| XAMPP | https://www.apachefriends.org/download.html |

---

# 2. Install Git

Download:

https://git-scm.com/install/windows

Install Git with the normal/default options.

Open **CMD** and check:

```cmd
git --version
```

You should get a Git version.

---

# 3. Install XAMPP

Download:

https://www.apachefriends.org/download.html

Install XAMPP, for example:

```text
C:\xampp
```

XAMPP gives you:

- PHP
- MySQL/MariaDB
- phpMyAdmin

Open XAMPP Control Panel.

For the database, start:

```text
MySQL
```

You do **not** need to start Apache to run this project with `php artisan serve`.

---

# 4. Check PHP

If you installed XAMPP in `C:\xampp`, run:

```cmd
C:\xampp\php\php.exe -v
```

You should see the PHP version.

Then check what Windows uses for `php`:

```cmd
php -v
```

If `php` is not recognized, add this folder to Windows PATH:

```text
C:\xampp\php
```

Then close CMD and open a new CMD window.

Check again:

```cmd
php -v
```

Also check:

```cmd
where php
```

---

# 5. Install Composer

Download:

https://getcomposer.org/download/

For Windows, use the Composer installer.

During installation, select your PHP executable if asked.

For XAMPP this is normally:

```text
C:\xampp\php\php.exe
```

Close CMD after installation and open a new CMD window.

Check:

```cmd
composer --version
```

Also check:

```cmd
php -v
```

---

# 6. Clone the project

You can put the project anywhere. **It does not have to be in `htdocs` or `www`.**

Example:

```cmd
cd C:\
git clone https://github.com/J-Dattani/Laravel_Session.git
cd Laravel_Session
```

Or use another folder, for example:

```cmd
mkdir C:\Projects
cd C:\Projects
git clone https://github.com/J-Dattani/Laravel_Session.git
cd Laravel_Session
```

Check that you are inside the project:

```cmd
dir
```

You should see Laravel files, including `artisan` and `composer.json`.

---

# 7. Install the Laravel project dependencies

Inside the project folder, run:

```cmd
composer install
```

Wait for Composer to finish.

If it finishes successfully, the PHP/Laravel packages are installed.

---

# 8. Create the `.env` file

Laravel uses `.env` for local configuration.

First check whether the project already has one:

```cmd
dir /a
```

If `.env` does not exist and `.env.example` exists, run:

```cmd
copy .env.example .env
```

Then generate the Laravel application key:

```cmd
php artisan key:generate
```

Check:

```cmd
php artisan about
```

If the command works, Laravel is loading correctly.

---

# 9. Create the Laravel database in phpMyAdmin

Start **MySQL** in the XAMPP Control Panel.

Open phpMyAdmin in your browser:

```text
http://localhost/phpmyadmin
```

### Create the database

1. Open **phpMyAdmin**.
2. Click **New** in the left sidebar.
3. Enter a database name.

```text
laravel
```

4. For **Collation**, `utf8mb4_unicode_ci` is a good default for a Laravel/MySQL database.
5. Click **Create**.

You should now see the new database in the left sidebar.

### Configure Laravel `.env`

Open the project `.env` file and set the database configuration. For the normal local XAMPP MySQL setup, use:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

The important part is:

```env
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### About `DB_USERNAME` and `DB_PASSWORD`

For a default XAMPP local MySQL setup, the username is commonly:

```env
DB_USERNAME=root
```

The password is commonly blank, so leave it as:

```env
DB_PASSWORD=
```

Do **not** type a space or quotes after `=` when the password is blank.

If you changed the MySQL root password in XAMPP, put that password after `DB_PASSWORD=` instead.

### Check the database connection

After saving `.env`, run:

```cmd
php artisan optimize:clear
php artisan migrate
```

If the migration completes successfully, Laravel can connect to the database.

# 10. Run the database migrations

From the project folder:

```cmd
php artisan migrate
```

If the project already contains seeders and needs sample/default data, use:

```cmd
php artisan db:seed
```

Or, when appropriate for the project:

```cmd
php artisan migrate --seed
```

Do not use `migrate:fresh` unless you are okay with existing tables/data being deleted.

---

# 11. Storage link

Some Laravel projects need the public storage link.

Run:

```cmd
php artisan storage:link
```

If Laravel says the link already exists, that is normally fine.

---

# 12. Clear Laravel caches

After changing `.env` or configuration, run:

```cmd
php artisan optimize:clear
```

---

# 13. Start the project

Go to the project directory:

```cmd
cd C:\Projects\Laravel_Session
```

Use your actual project path if different.

Start Laravel on all network interfaces:

```cmd
php artisan serve --host=0.0.0.0
```

Laravel will normally show a URL such as:

```text
INFO  Server running on [http://0.0.0.0:8000].
```

### Open the project on the same PC

Use:

```text
http://127.0.0.1:8000
```

or:

```text
http://localhost:8000
```

### Open the project from another device on the same network

Find the Windows PC's local IP:

```cmd
ipconfig
```

Look for the IPv4 Address, for example:

```text
192.168.1.50
```

Then another device can open:

```text
http://192.168.1.50:8000
```

Windows Firewall may ask for permission the first time. Allow access on the appropriate private network if you want other devices on your LAN to connect.

---

# 14. Stop the Laravel server

In the CMD window running Laravel, press:

```text
Ctrl + C
```

---

# 15. Start it again later

Every time you want to run the project:

```cmd
cd C:\Projects\Laravel_Session
php artisan serve --host=0.0.0.0
```

Replace the path with your actual project folder.

---

# 16. Updating the project from GitHub

Go to the project folder:

```cmd
cd C:\Projects\Laravel_Session
```

Pull the latest code:

```cmd
git pull
```

Then update PHP dependencies:

```cmd
composer install
```

If the project has changed its database structure, run:

```cmd
php artisan migrate
```

Then clear caches:

```cmd
php artisan optimize:clear
```

---

# 17. Useful Laravel commands

Check Laravel:

```cmd
php artisan --version
```

List all Artisan commands:

```cmd
php artisan list
```

Check routes:

```cmd
php artisan route:list
```

Clear caches:

```cmd
php artisan optimize:clear
```

Run migrations:

```cmd
php artisan migrate
```

Create storage link:

```cmd
php artisan storage:link
```

Start server:

```cmd
php artisan serve --host=0.0.0.0
```

---

# 18. Common errors

## `php is not recognized`

Check:

```cmd
where php
```

If nothing is returned, add your PHP folder to PATH.

For XAMPP:

```text
C:\xampp\php
```

Close CMD and open it again.

---

## `composer is not recognized`

Reinstall Composer from:

https://getcomposer.org/download/

Then close and reopen CMD.

Check:

```cmd
composer --version
```

---

## `Could not open input file: artisan`

You are not inside the Laravel project folder.

Run:

```cmd
dir
```

You should see:

```text
artisan
composer.json
```

Then run the Artisan command again.

---

## `No application encryption key has been specified`

Run:

```cmd
php artisan key:generate
```

---

## Database connection error

Check these values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

Make sure MySQL is running in XAMPP.

Then run:

```cmd
php artisan optimize:clear
```

---

## Port 8000 is already being used

Use another port:

```cmd
php artisan serve --host=0.0.0.0 --port=8001
```

Open:

```text
http://127.0.0.1:8001
```

---

# 19. Google Drive files

The provided Drive files:

1. https://drive.google.com/file/d/1vJiVS9n35kIDRSWDM0olnUGxjHh-HfqF/view
2. https://drive.google.com/file/d/1LqqAZeyJhqChTiP4pIT9qBCYKZQEwZoJ/view
3. https://drive.google.com/file/d/1Bl8MNp5Qawo9S0ROVOh-jwW83xEhO3AZ/view
4. https://drive.google.com/file/d/1ciS5KeVq2rGu_evlMR9KHDaLEAx42l3D/viewn

The fourth link was provided with `viewn` at the end. If that was a typo, replace it with the correct Google Drive URL.

---

# 20. Complete setup — copy/paste version

After Git, XAMPP/PHP, and Composer are installed:

```cmd
cd C:\Projects
git clone https://github.com/J-Dattani/Laravel_Session.git
cd Laravel_Session
composer install
copy .env.example .env
php artisan key:generate
```

Configure the database in `.env`, start MySQL in XAMPP, then:

```cmd
php artisan migrate
php artisan storage:link
php artisan optimize:clear
php artisan serve --host=0.0.0.0
```

Open on the same PC:

```text
http://127.0.0.1:8000
```

Open from another device on the same network:

```text
http://YOUR-PC-IP:8000
```

Example:

```text
http://192.168.1.50:8000
```

---

# Requirements summary

```text
Git       -> clone the project
XAMPP     -> PHP + MySQL/MariaDB + phpMyAdmin
Composer  -> install Laravel/PHP dependencies
Laravel   -> project framework
Node/npm  -> NOT required for this setup
Apache    -> NOT required to serve this project
htdocs    -> NOT required
www       -> NOT required
```
