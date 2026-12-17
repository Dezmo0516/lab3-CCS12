# Task Distribution Plan

**Group name:** ______  **Repository:** ______

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
|-------------|------|---------------------------|----------------|-------------|
| Lumpay | Project Lead / Repo Maintainer | Repo setup, branch protection, review and merge PRs, Projects board | `feature/repo-setup` | |
| | Database Engineer | `database/init.sql`, `src/config/db.php` | `feature/database` | |
| | Backend Developer | Add / edit / delete books | `feature/add-book`, `feature/edit-delete-book` | |
| | Backend Developer | List, search / filter, categories | `feature/list-search`, `feature/categories` | |
| | DevOps / Docker | Dockerfile, docker-compose.yml, `.env.example` | `feature/docker` | |
| | QA / Documentation | Testing, bug Issues, README, screenshots | `feature/readme` | |

## Team agreements
- **Branch naming:** `feature/<short-name>`, `fix/<short-name>` (example: `feature/add-book`)
- **Commit message format:** short verb-first message (example: `Add search by author on book list`)
- **Review rule:** every Pull Request needs at least 1 approval from another member before merging
- **No one pushes directly to `main`**
- **Communication:** (group chat / meetings)
