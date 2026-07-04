# Blog Database — Laravel Project

A complete blog database implementation with 6 tables, Eloquent models, factories, and seeders.

## Requirements

- PHP 8.2+
- Laravel 11+
- MySQL 8.0+ (required for `fullText` index on `posts`)

---

## Setup

### 1. Create a new Laravel project

```bash
composer create-project laravel/laravel blog
cd blog
```

### 2. Copy project files

Copy the following directories into your Laravel project root:

```
app/Models/          → app/Models/
database/migrations/ → database/migrations/
database/factories/  → database/factories/
database/seeders/    → database/seeders/
```

### 3. Configure your database

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Run migrations

```bash
php artisan migrate
```

### 5. Seed the database

```bash
php artisan db:seed
```

Or fresh install with seed:

```bash
php artisan migrate:fresh --seed
```

---

## Database Structure

| Table       | Description                          |
|-------------|--------------------------------------|
| `users`     | Authors, admins, and regular users   |
| `categories`| Hierarchical (parent_id tree)        |
| `posts`     | Blog posts with full-text search     |
| `tags`      | Labels with color                    |
| `post_tag`  | Many-to-many pivot                   |
| `comments`  | Nested comments with guest support   |

### ERD Relationships

```
users        1 → N  posts
categories   1 → N  posts
posts        N ↔ M  tags       (via post_tag)
posts        1 → N  comments
comments     1 → N  comments   (self-referencing replies)
categories   1 → N  categories (self-referencing sub-categories)
```

---

## Models & Key Features

### User
- Roles: `admin`, `author`, `user`
- `isAdmin()`, `isAuthor()` helpers
- Soft deletes

### Category
- Self-referencing tree via `parent_id`
- `children()`, `descendants()` (recursive)
- `scopeActive()`, `scopeRoots()`

### Post
- `reading_time` auto-computed on save via model observer (words ÷ 200)
- `views` uses `increment()` to avoid race conditions
- `scopePublished()`, `scopeFeatured()`, `scopeForCategory()`
- Composite index on `[status, published_at]`
- Full-text index on `[title, content]`
- Soft deletes

### Tag
- Color stored as 7-char hex (`#rrggbb`)
- Many-to-many with `Post`

### Comment
- Nullable `user_id` for guest comments
- Self-referencing `parent_id` for nested replies
- `replies()`, `allReplies()` (recursive)
- `getDisplayNameAttribute()` resolves user or guest name
- `scopeApproved()`, `scopeRoots()`

---

## Useful Artisan Commands

```bash
# Check migration status
php artisan migrate:status

# Rollback all and re-run with seed
php artisan migrate:fresh --seed

# Run only seeders
php artisan db:seed

# Run a specific seeder
php artisan db:seed --class=PostSeeder
```

---

## Senior Developer Notes

- **`posts.views`**: Use Redis + a scheduled job to batch-flush view counts in production.
- **Soft deletes** are applied to `users` and `posts`; cascade deletes are avoided where data preservation matters.
- **`reading_time`** is derived in the `Post::booted()` observer — it stays in sync without manual maintenance.
- **`author_email`** on `comments` is capped at 254 chars (RFC 5321 maximum).
- **Migration order** matters: `users` and `categories` must run before `posts`, `posts` and `tags` before `post_tag`, and `posts` and `users` before `comments`.
