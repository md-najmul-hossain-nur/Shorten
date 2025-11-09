# URL Shortener Application

A powerful URL shortening service built with CakePHP. Create short, memorable links for your long URLs.

## Features

- Shorten long URLs to compact links
- Track click statistics
- User authentication system
- API support
- Mobile-friendly interface

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or MariaDB 10.4+
- Apache/Nginx web server
- Composer
- PHP Extensions:
  - intl
  - mbstring
  - xml
  - mysqli

## Quick Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/addlink.git
cd addlink
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Database Setup

#### Using phpMyAdmin
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `url_short`
3. Create a user:
   - Username: `url_short`
   - Host: `localhost`
   - No password (for development)
4. Grant all privileges to the user on `url_short` database

#### Using Command Line (MySQL/MariaDB)
```bash
# Login to MySQL
mysql -u root

# Create database and user
CREATE DATABASE url_short;
CREATE USER 'url_short'@'localhost';
GRANT ALL PRIVILEGES ON url_short.* TO 'url_short'@'localhost';
FLUSH PRIVILEGES;
exit;
```

### 4. Configuration

1. Copy the example config file:
```bash
cp config/app_local.example.php config/app_local.php
```

2. Edit `config/app_local.php` with your database settings:
```php
'Datasources' => [
    'default' => [
        'host' => 'localhost',
        'username' => 'url_short',
        'password' => '',  // No password for development
        'database' => 'url_short',
        'encoding' => 'utf8mb4',
    ],
],
```

### 5. Run Migrations

```bash
bin/cake migrations migrate
```

### 6. Start Development Server (Optional)

```bash
bin/cake server
```
Visit http://localhost:8765

## XAMPP Installation Guide

1. Install XAMPP with PHP 7.4 or higher
2. Clone repository to `C:\xampp\htdocs\addlink`
3. Open XAMPP Control Panel
4. Start Apache and MySQL
5. Set up database using phpMyAdmin
6. Access the site: http://localhost/addlink

## Production Deployment

For production environments:

1. Set secure database password
2. Update `app_local.php` with production settings
3. Set `debug = false` in configuration
4. Configure secure SSL certificate
5. Set proper file permissions
6. Configure server-level caching

## Common Issues & Solutions

### PHP intl Extension Missing

If you see "intl extension required" error:

#### XAMPP (Windows)
1. Open `php.ini` (usually in `C:\xampp\php\php.ini`)
2. Uncomment: `extension=intl`
3. Restart Apache

#### Linux
```bash
# Ubuntu/Debian
sudo apt-get install php-intl

# CentOS/RHEL
sudo yum install php-intl

# Restart web server
sudo service apache2 restart  # or nginx
```

### Database Connection Failed

1. Verify MySQL is running
2. Check database credentials in `app_local.php`
3. Ensure user has correct permissions

## Development

### Running Tests

```bash
composer test
```

### Code Style

```bash
composer cs-check
composer cs-fix
```

## Contributing

1. Fork the repository
2. Create your feature branch
3. Write tests for new features
4. Commit changes
5. Push to your branch
6. Create Pull Request

## License

MIT License - see LICENSE file for details

## Support

- Create an issue on GitHub
- Check documentation in `/docs`
- Contact: your@email.com

## Acknowledgments

- Built with CakePHP
- Uses Bootstrap for UI
- Icons from FontAwesome