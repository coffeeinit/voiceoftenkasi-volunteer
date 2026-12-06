# PgBouncer

Connection pooling between Laravel and PostgreSQL.

1. Copy `userlist.txt.example` to `userlist.txt` and add the SCRAM hashes. Do not commit it.
2. Start PgBouncer with `pgbouncer.ini` and `userlist.txt` mounted at `/etc/pgbouncer/`.
3. In the Laravel `.env` (production):

   ```dotenv
   DB_HOST=pgbouncer
   DB_PORT=6432
   DB_DATABASE=volunteer
   ```

4. Check it works: `php artisan migrate:status`, then open `/pulse` and confirm the database response times look normal.

Migrations should run against PostgreSQL directly (port 5432), not through the pooler, if you run them from a pooled host. Use `DB_PORT=5432` for `php artisan migrate`.
