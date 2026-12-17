# Book Management System

A small librarian tool to add, list, search/filter, edit and delete books, with categories stored in their own table.
Built by our group as a Git/GitHub collaboration project.

**Tech stack:** PHP 8.2 (Apache), MySQL 8.0, Docker Compose, PDO prepared statements.

## Features
- Add, list, edit and delete books (delete asks for confirmation)
- Search by title or author, filter by category
- Add / list categories

## Setup (one command)
```bash
cp .env.example .env        # then change the passwords inside .env
docker compose up -d --build
```
- App: http://localhost:8080
- phpMyAdmin: http://localhost:8081 (login with the `DB_USER` / `DB_PASSWORD` or `root` / `DB_ROOT_PASSWORD` from your `.env`)

The database, tables and sample data load automatically from `database/init.sql` on the first run.
To reset the database: `docker compose down -v`, then run `docker compose up -d --build` again.

> Never commit `.env`. Only `.env.example` is committed.

## Folder structure
```
database/init.sql      tables + seed data
src/config/db.php      PDO connection (host is the service name "db")
src/includes/          shared header, footer, helpers, book form
src/books/             add, list, edit, delete
src/categories/        add, list
src/assets/            css, js
src/index.php          home page
```

## Team workflow
- Branch names: `feature/<short-name>`, `fix/<short-name>`
- Commit messages: short, verb-first (e.g. `Add search by author on book list`)
- Every Pull Request needs 1 approval from another member; nobody pushes directly to `main`
- See [PLAN.md](PLAN.md) for roles and tasks

## Members and roles
| Member | Role |
|--------|------|
| Lumpay | Project Lead / Repo Maintainer |
| (name) | (role) |
| (name) | (role) |

## Screenshots
_Add screenshots here (home, book list, add book, categories)._

## Merge Conflict Log
_Add the screenshot of the conflict and of the resolution here, and write:_
- Which file / line conflicted:
- Which two branches / members:
- How it was resolved:
