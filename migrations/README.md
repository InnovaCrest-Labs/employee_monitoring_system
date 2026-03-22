# Database Migrations

This folder manages database schema updates and versioning for the Employee Monitoring System.

## Overview

Migrations provide a way to version control your database. Each migration file represents a set of database changes that can be applied in sequence.

## How Migrations Work

1. **File Naming**: Files are named with a sequence number and descriptive name
   - Example: `001_create_core_tables.sql`
   - Example: `002_add_screenshot_tracking.sql`

2. **Execution**: Migrations are executed in alphabetical order
3. **Tracking**: Once executed, a migration is recorded in the `database_migrations` table
4. **Skip Already Run**: Migrations that have been executed are skipped automatically

## Available Migrations

### 001_create_core_tables.sql
Creates the initial database schema including:
- Users table (admin, managers, employees)
- Attendance tracking
- Tasks management
- Leave requests
- Activity logs
- Reports

### 002_add_screenshot_tracking.sql
Adds screenshot and advanced monitoring features:
- Screenshots table
- Enhanced activity logging
- Monitoring indices for performance

## Running Migrations

### Via Web Interface
1. Go to: `http://localhost/employee_monitoring_system/migrations/`
2. Click "Run Pending Migrations" button
3. Monitor the execution log

### Via Command Line
```bash
php migrate.php run
```

## Creating New Migrations

1. Create a new SQL file in this directory:
   - Name it with the next sequence number: `003_your_migration_name.sql`
   - Example: `003_add_leave_balance_tracking.sql`

2. Write your SQL statements in the file

3. The migration system will automatically detect and execute it

## Migration File Format

```sql
-- Migration: 003_add_new_feature
-- Description: Brief description of what this does
-- Date: YYYY-MM-DD

-- Your SQL statements here
CREATE TABLE IF NOT EXISTS new_table (
    id INT PRIMARY KEY AUTO_INCREMENT,
    -- columns
);

ALTER TABLE existing_table ADD COLUMN new_column VARCHAR(100);

CREATE INDEX idx_column ON table_name(column_name);
```

## Viewing Migration History

- **Via Web Interface**: Visit the migrations folder and check the "Migration Status" section
- **Via Database**: Query the `database_migrations` table

## Rollback (Caution)

Currently, the migration system is forward-only. Always back up your database before running migrations.

To manually rollback a migration:
1. Backup your database
2. Execute the reverse SQL statements
3. Delete the migration record from `database_migrations` table

## Best Practices

- ✅ Always include `IF NOT EXISTS` or `IF EXISTS` in CREATE/DROP statements
- ✅ Test migrations in a development environment first
- ✅ Backup production database before running migrations
- ✅ Keep SQL statements simple and clear
- ✅ Use meaningful names for your migrations
- ✅ Add comments explaining complex changes

## Troubleshooting

**Migration Failed**
- Check the error message in the migration log
- Verify your SQL syntax
- Ensure the migration doesn't duplicate existing tables/columns

**Migration Not Running**
- Check if it's already in `database_migrations` table
- Verify file permissions on the migrations folder
- Check database connection credentials

**Need Help?**
- Review the migration files for examples
- Check the migration log for specific error messages
- Consult the main README.md for system setup
