# Book Library System (PHP + MySQL)

A feature-rich book library management system with user authentication, built using PHP, PDO, and MySQL. Users can add, search, edit, and delete books from a secure, authenticated dashboard.

---

## ✨ Features

- ✅ **User Authentication** - Login and registration system with secure session management
- ✅ **Add Books** - Add new books to the library with title, author, and publication year
- ✅ **Search Books** - Search by title or author name
- ✅ **Edit Books** - Update book information via modal form
- ✅ **Delete Books** - Remove books from the library
- ✅ **Prepared Statements** - SQL injection protection using PDO prepared statements
- ✅ **Responsive Dashboard** - Modern UI with gradient styling and smooth interactions
- ✅ **Book Cover Upload** - Infrastructure ready for cover image uploads
- ✅ **Session Management** - User login tracking and logout functionality

---

## 🛠 Requirements

- XAMPP or any local server (Apache + MySQL)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Safari, Edge)

---

## 📋 Installation Guide

### 1. Clone the repository

```bash
git clone https://github.com/yourusername/books.git
cd books
```

### 2. Move project to server directory

If using XAMPP, move the folder to:

```
C:\xampp\htdocs\books
```

Or for macOS/Linux:
```
/Applications/XAMPP/htdocs/books
```

### 3. Start the server

Open XAMPP and start:
- Apache
- MySQL

### 4. Create the database

Open phpMyAdmin at `http://localhost/phpmyadmin` and run:

```sql
CREATE DATABASE library_db;

USE library_db;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Books table
CREATE TABLE IF NOT EXISTS books (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    year INT(11) DEFAULT NULL,
    cover_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
```

### 5. Configure database connection

The `db.php` file is already configured for the default XAMPP setup:

```php
$dsn = "mysql:host=localhost;dbname=library_db;charset=utf8mb4";
$pdo = new PDO($dsn, 'root', '');
```

If your MySQL credentials are different, edit `db.php` accordingly.

### 6. Run the project

Open your browser and navigate to:

```
http://localhost/books/
```

---

## 🚀 How It Works

### Register & Login
1. Click "Create Account" on the login page
2. Enter a username and password
3. Click "Register"
4. Log in with your credentials

### Add a Book
1. On the dashboard, fill out the form in the left panel
   - **Title** (required)
   - **Author** (required)
   - **Publication Year** (optional)
2. Click "Add to Library"
3. The book will appear in the table on the right

### Search for Books
1. Use the search bar at the top right
2. Enter a keyword (title or author name)
3. Click "Search"
4. Matching results will be displayed below

### Edit a Book
1. Find the book in the table
2. Click the **✏️ Edit** button
3. Update the information in the modal
4. Click "Save Changes"

### Delete a Book
1. Find the book in the table
2. Click the **🗑️ Delete** button
3. Confirm the deletion
4. The book will be removed from the library

---

## 📁 Project Structure

```
books/
├── db.php                 # Database connection (PDO)
├── session.php            # Session & authentication functions
├── login.php              # Login form & page
├── register.php           # User registration page
├── authenticate.php       # Login form handler
├── dashboard.php          # Main library dashboard (add, search, edit, delete)
├── add.php                # Book add form (direct entry page)
├── logout.php             # Logout handler
├── style.css              # Styling (legacy)
├── users.sql              # User table schema
├── README.md              # This file
└── .git/                  # Git version control
```

---

## 🔒 Security Features

- ✅ **Prepared Statements** - All database queries use PDO prepared statements to prevent SQL injection
- ✅ **Session Security** - User sessions regenerated on login to prevent session fixation attacks
- ✅ **Password Hashing** - Passwords stored using `password_hash()` with PHP's default algorithm
- ✅ **Input Validation** - All user inputs are trimmed and validated
- ✅ **Output Escaping** - All outputs use `htmlspecialchars()` to prevent XSS attacks
- ✅ **Login Required** - All dashboard operations require authentication

---

## 📊 Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Books Table
```sql
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    year INT,
    cover_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🎨 UI Features

- **Modern Dashboard** - Gradient backgrounds with gold accents
- **Responsive Design** - Works on desktop, tablet, and mobile
- **Modal Editing** - Edit books without leaving the page
- **Search Highlighting** - Easily filter books in real-time
- **Success/Error Messages** - User feedback for all operations
- **Accessibility** - Clean typography and high contrast

---

## 🚧 Future Enhancements

- [ ] Add book categories/genres
- [ ] Book rating system
- [ ] User profiles and personal libraries
- [ ] Advanced search filters (by year, rating, etc.)
- [ ] Book cover image uploads and gallery
- [ ] Export/import book lists (CSV, PDF)
- [ ] Admin panel for user management
- [ ] API endpoints for mobile apps
- [ ] Dark mode toggle
- [ ] Multiple language support

---

## 📝 Notes

- This is a learning-focused project demonstrating PHP, MySQL, and web development basics
- All database queries use prepared statements for security
- User authentication is implemented with session-based login
- No external dependencies required (vanilla HTML, CSS, JavaScript, and PHP)

---

## 👨‍💻 Developer Notes

### Testing the System

1. **Register a test user**: Username `admin`, Password `admin123`
2. **Add sample books**: Try adding 5-10 books to test search and edit features
3. **Test all operations**: Add, search, edit, and delete to ensure functionality

### Debugging

If you encounter issues:

1. Check that MySQL is running in XAMPP
2. Verify the database `library_db` exists
3. Check `db.php` for correct credentials
4. Look at browser console for JavaScript errors
5. Check XAMPP Apache error logs for PHP errors

---

## 📄 License

This project is open source and available for educational purposes.

---

**Made with ❤️ for learning PHP and MySQL**
