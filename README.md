<<<<<<< HEAD
# SOUND Music Platform

Procedural PHP + simple `mysqli_query()` (no OOP, no prepared statements).

## Setup (XAMPP)

1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Open phpMyAdmin: http://localhost/phpmyadmin
3. Import `database.sql` (creates `sound_db` with sample data).
4. Edit `config.php` if your MySQL user/password differ from `root` / empty password.
5. Open the site: http://localhost/project/

## Demo logins

| Role  | Email             | Password  |
|-------|-------------------|-----------|
| Admin | admin@sound.com   | admin123  |
| User  | ali@example.com   | user123   |
| User  | sara@example.com  | user123   |

## Features

- **Home**: site info + latest 5 songs & 5 videos with flashing **New** badge
- **Users**: register (unique USERID), search, reviews/ratings
- **Admin**: songs, videos, categories (Year/Artist/Album/Genre), artists, albums, playlists, users, reviews
- **Validation**: name, address, phone, email required on registration

## Folder structure

```
project/
  config.php
  database.sql
  index.php, music.php, videos.php, search.php
  login.php, register.php
  song_detail.php, video_detail.php
  includes/   (header, footer, functions)
  admin/      (dashboard + CRUD)
  css/
  uploads/    (audio, video, images)
```

## Troubleshooting

If a page shows a database error, check Apache `error_log`. Failed queries are logged via `db_query()` in `includes/functions.php`.
=======
# Sound
Music full stack website HTML , CSS , Javascript , PHP
>>>>>>> 20a4a9ac50e7996171f9f3ce397c1d15917b2c5b
