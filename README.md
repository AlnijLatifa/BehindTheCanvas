# Behind the Canvas 🎨

**Behind the Canvas** is an art guide website that helps users explore famous paintings and discover the stories, meanings, mysteries, and symbolism behind each artwork.

The website also provides information about artists and museums, creating a richer way to explore the world of art.

## Screenshots

### Homepage
![Behind the Canvas Homepage](screenshots/homepage.png)

### Paintings
![Paintings Page](screenshots/paintings.png)

### Artists
![Artists Page](screenshots/artists.png)

### Museums & Locations
![Museums and Locations Page](screenshots/locations.png)

## Features

- **Explore Paintings:** Browse artworks and discover their stories, hidden meanings, mysteries, colors, and symbols.
- **Artists:** Explore artists' biographies and artistic styles.
- **Museums & Locations:** Discover museums associated with artworks and view their locations.
- **Trending & Featured Paintings:** Explore selected and featured artworks.
- **Admin Dashboard:** Manage paintings, artists, and museums through an administrative interface.
- **Image Management:** Upload and manage images for paintings, artists, and museums.

## Technologies Used

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript

## Project Structure

```text
BehindTheCanvas/
│
├── images/
│   ├── artists/
│   └── museums/
│
├── includes/
│   ├── artist-functions.php
│   ├── auth.php
│   ├── connection-db.example.php
│   ├── footer.php
│   ├── header.php
│   └── museum-functions.php
│
├── database.sql
├── museums_link_paintings.sql
├── museums_migration.sql
│
├── index.php
├── paintings.php
├── artists.php
├── locations.php
├── admin-login.php
└── README.md
```

## Requirements

- PHP 8.0 or later
- MySQL or MariaDB
- A local web server with PHP support

## Installation & Setup

### 1. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
cd BehindTheCanvas
```

### 2. Create the Database

Create a database named:

```sql
CREATE DATABASE behindthecanvas
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;
```

Import `database.sql` into the newly created database.

### 3. Configure Database Connection

Copy the example connection file:

```bash
cp includes/connection-db.example.php includes/connection-db.php
```

Open `includes/connection-db.php` and update the database credentials to match your local environment.

**Important:** Never commit or publish `connection-db.php`. It contains local database credentials.

### 4. Add Museum Data

After importing `database.sql`, run:

```text
museums_link_paintings.sql
```

This script adds the required museum records and links verified paintings to their corresponding museums.

**Note:** `database.sql` already includes the `image` column in the museums table. Therefore, do not run `museums_migration.sql` when setting up a fresh database.

`museums_migration.sql` is intended only for older database installations that do not yet have the museums image column.

### 5. Create an Admin Account

The public database dump does not include administrator accounts.

To create your own administrator account, generate a password hash using PHP:

```bash
php -r 'echo password_hash("YOUR_STRONG_PASSWORD", PASSWORD_DEFAULT), PHP_EOL;'
```

Replace `YOUR_STRONG_PASSWORD` with a strong password.

Copy the generated hash and insert the account into the `admins` table using phpMyAdmin:

```sql
INSERT INTO admins (username, password)
VALUES ('your_username', 'YOUR_GENERATED_HASH');
```

Replace the username and hash with your own values.

The application uses PHP's `password_verify()` to verify administrator passwords.

### 6. Run the Project

From the project directory, run:

```bash
php -S localhost:8000
```

Open your browser and visit:

```text
http://localhost:8000/
```

To access the admin dashboard:

```text
http://localhost:8000/admin-login.php
```

## Security Notes

- Database credentials are excluded from the public repository.
- The original database backup containing real administrator records is not included.
- The public database dump does not contain administrator login credentials.
- Administrative pages require an authenticated session.

## Database Files

| File | Purpose |
|---|---|
| `database.sql` | Creates the database tables and imports the main project data. |
| `museums_link_paintings.sql` | Adds museum records and links verified paintings to museums. |
| `museums_migration.sql` | Adds the museums image column to older database installations. |

## Project Information

**Project:** Behind the Canvas
**Category:** Art Guide Website
**Purpose:** Exploring the stories and meanings behind artworks.