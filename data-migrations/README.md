# Data Migrations (MAMP)

This folder contains a full MySQL schema + core seed SQL for the SchoolHub system:

- `schoolhub_full_mysql.sql`

## 1) Start MAMP

1. Open MAMP.
2. Start **Apache** and **MySQL**.
3. Confirm MySQL port (default MAMP is `8889`).

## 2) Import the SQL

Use either phpMyAdmin or terminal.

### Option A: phpMyAdmin

1. Open `http://localhost:8888/phpMyAdmin` (or your MAMP URL).
2. Go to **Import**.
3. Select `data-migrations/schoolhub_full_mysql.sql`.
4. Run import.

### Option B: Terminal

```bash
/Applications/MAMP/Library/bin/mysql -h127.0.0.1 -P8889 -uroot -proot < data-migrations/schoolhub_full_mysql.sql
```

Or use the helper script:

```bash
./data-migrations/import_mamp.sh
```

If needed, override mysql binary explicitly:

```bash
MYSQL_BIN=/Applications/MAMP/Library/bin/mysql80/bin/mysql ./data-migrations/import_mamp.sh
```

## 3) Configure Laravel for MAMP

Update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=8889
DB_DATABASE=schoolhub
DB_USERNAME=root
DB_PASSWORD=root
```

Then run:

```bash
php artisan optimize:clear
php artisan serve --host=127.0.0.1 --port=8000
```

## 4) Super Admin Login

- Email: `superadmin@schoolhub.test`
- Password: `Password123!`
