# Book Management System

PHP 8.3 + MySQL 8 + Docker Compose. Team project (Git/GitHub collaboration).

## Run
```
docker compose up -d --build
```
- Website: http://localhost:8080
- phpMyAdmin: http://localhost:8081 (user: root, password: root)

The database `bookdb` and sample data are loaded automatically from `database/bookdb.sql` on the first run.
To reset the database: `docker compose down -v`, then run the command above again.

## Folder structure
- `database/` - SQL file
- `src/config/` - database connection
- `src/includes/` - header and footer
- `src/pages/` - list, add, edit, delete pages
- `src/assets/` - css, js, images

## Team workflow
1. `git clone <repo-link>`
2. `git checkout -b feature/your-task`
3. Commit your changes, then `git push origin feature/your-task`
4. Open a Pull Request on GitHub; the leader reviews and merges.

## Members
- Lumpay (leader)
- (add the other members here)
