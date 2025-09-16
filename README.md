# 81araba Web Site (Created in 2014)

This project is a PHP-based web application for managing and listing vehicles. It includes features for vehicle search, user authentication, company registration, messaging, and more. The project structure is organized for easy management of both frontend and backend components.

## Features
- Vehicle listing and search
- User login and authentication
- Company registration and management
- Messaging system
- RSS feeds
- Image upload and resizing
- Admin panel for managing vehicles, companies, categories, and messages
- Contact and information pages

## Project Structure
- `index.php` - Main landing page
- `araclar.php`, `aracekleme.php`, `arac.php` - Vehicle management
- `login.php`, `cikis.php` - User authentication
- `firmakayit.php`, `firmalar.php` - Company management
- `mesajlar.php` - Messaging system
- `rss.php`, `rss2.php`, `rssreader.php` - RSS feed functionality
- `image.php`, `simpleimage.php`, `class.boyutlandir.php` - Image handling
- `admin/` - Admin panel and related resources
- `css/`, `js/`, `img/`, `fonts/` - Static assets
- `config.php` - Configuration file
- `arabacom_81.sql`, `brk.sql` - Database schema files

## Requirements
- PHP 5.6 or higher
- MySQL or compatible database
- Web server (Apache, Nginx, etc.)

## Setup
1. Clone or download the repository.
2. Import the provided SQL file (e.g., `arabacom_81.sql`) into your MySQL database.
3. Update `config.php` with your database credentials and other settings.
4. Place the project files on your web server.
5. Access the site via your browser.

## Security Notes
- Ensure proper permissions for file uploads.
- Change default credentials after setup.
- Keep your PHP version up to date.

## License
See the `LICENSE` file for license information.

## Contact
For support or questions, please use the contact form on the website or reach out to the project maintainer.
