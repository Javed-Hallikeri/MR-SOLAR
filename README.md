# ☀️ MR Solar – Solar Proposal & Quotation Management System

A PHP and MySQL-based web application for creating, managing, and generating professional solar energy proposals and quotations.

MR Solar helps solar businesses organize customer proposal details and generate documents for presenting solar installation solutions.

## 🚀 Features

- Admin login and authentication
- Solar proposal and quotation management
- Create, update, view, and delete proposals
- Customer and project information management
- Generate proposal documents in PDF format
- Export proposal details for documentation
- MySQL database integration
- Responsive web interface
- CSRF protection for sensitive actions
- Session-based authentication

## 🛠️ Tech Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database |
| HTML5 | Page structure |
| CSS3 | Styling |
| JavaScript | Client-side functionality |
| PDO | Secure database connectivity |
| FPDF | PDF generation |
| XAMPP | Local development environment |

## 📂 Project Structure

```text
mrphpnew/
├── config.php
├── db.php
├── index.php
├── login.php
├── logout.php
├── dashboard.php
├── save_proposal.php
├── delete_proposal.php
├── generate_pdf.php
├── generate_docx.php
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── includes/
├── database/
│   └── mrsolar_db.sql
└── README.md
```

*Note: File and folder names may differ depending on your project version.*

## 💻 Installation – Local XAMPP

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
```

### 2. Move the project

Copy the project folder into:

```text
C:\xampp\htdocs\mrphpnew
```

### 3. Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Create the database

Open phpMyAdmin:

http://localhost/phpmyadmin

Create a database named:

```text
mrsolar_db
```

Import your project's SQL database file into the database.

### 5. Configure the database

Open `config.php` and configure your local database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mrsolar_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
```

### 6. Configure admin login

Generate a secure password hash using PHP:

```bash
php -r "echo password_hash('YourStrongPassword', PASSWORD_DEFAULT), PHP_EOL;"
```

Copy the generated hash into your `config.php`:

```php
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', 'YOUR_GENERATED_HASH');
```

Login using the username `admin` and the original password you used to generate the hash.

### 7. Run the application

Open your browser:

http://localhost/mrphpnew/

## 🌐 Deployment – InfinityFree

To deploy the project on InfinityFree:

1. Create an InfinityFree hosting account.
2. Create a MySQL database from the hosting control panel.
3. Upload the project files into the website's `htdocs` directory.
4. Import the SQL database using phpMyAdmin.
5. Update the database credentials in `config.php` using the values provided by InfinityFree.
6. Configure the admin username and password hash.
7. Enable HTTPS for your domain.
8. Test login, proposal creation, and PDF generation.

**Important:** InfinityFree's database hostname is different from your local XAMPP hostname. Use the exact MySQL hostname shown in your InfinityFree control panel.

## 🔐 Security Notes

- Never commit database passwords or private credentials to GitHub.
- Use a strong admin password.
- Store password hashes instead of plaintext passwords.
- Keep debugging disabled on production hosting.
- Use HTTPS for public deployment.
- Do not expose private configuration files or database backups.
- Rotate any credentials that have been accidentally published.

## 🧪 Local Development

Recommended environment:

- PHP 8.1 or newer
- MySQL 5.7+ or compatible MariaDB
- Apache server
- XAMPP

Make sure the PHP PDO MySQL extension is enabled.

## 📸 Screenshots

Add screenshots of your application here:

```text
screenshots/
├── home.png
├── login.png
├── dashboard.png
└── proposal.png
```

Example:

```markdown
![MR Solar Dashboard](screenshots/dashboard.png)
```

## 👨‍💻 Developer

**Javed Hallikeri**

Computer Engineering | PHP | MySQL | Web Development

## 📄 License

This project is available for educational and demonstration purposes. Add a suitable license file if you intend to distribute or allow reuse of the source code.
