# Database backup and restore

The source archive does not contain your live production database or its `.env` credentials, so no real production data dump can be created from this upload. After deploying the updated code and configuring `.env`, run:

```bash
bash scripts/backup-database.sh
```

The script supports SQLite and MySQL/MariaDB and writes a timestamped backup under `storage/app/backups/`. Keep that directory private and copy backups to secure off-server storage. Do not commit `.env` or production backups to Git.

For MySQL restore, create/select the target database and run:

```bash
mysql -h DB_HOST -u DB_USERNAME -p DB_DATABASE < storage/app/backups/database_YYYYMMDD_HHMMSS.sql
```

For SQLite restore, stop the application and replace the configured SQLite database file with the corresponding `.sqlite` backup, then restore correct ownership and permissions.
