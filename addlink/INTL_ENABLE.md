# Enabling PHP intl extension

This project requires the PHP `intl` extension. If you see an error saying "You must enable the intl extension to use the script", follow the steps below depending on your environment.

## Quick diagnostic

1. Open in a browser: `http://<your-host>/check_intl.php` (if using this project copy `webroot/check_intl.php` into your webroot).
2. The script prints whether the `intl` extension is enabled and the `php.ini` path.

## Windows / XAMPP (local)

1. Find the `php.ini` file. The diagnostic script prints the loaded php.ini path. Common locations:
   - `C:\xampp\php\php.ini`
   - `C:\xampp\apache\bin\php.ini`

2. Open `php.ini` in a text editor (run as Administrator).
3. Search for the `intl` line. It may look like:

   ;extension=php_intl.dll

   Remove the leading semicolon so it becomes:

   extension=php_intl.dll

4. Save `php.ini`.
5. Restart Apache.
   - Using XAMPP Control Panel: Stop and Start Apache.
   - Or PowerShell (example):

```powershell
# If Apache is a Windows service named 'Apache2.4'
Restart-Service -Name 'Apache2.4' -ErrorAction SilentlyContinue
# Or using the XAMPP apache binary (adjust path if needed)
& 'C:\xampp\apache\bin\httpd.exe' -k restart
```

6. Reload `check_intl.php` and confirm `RESULT: intl extension is ENABLED`.

Notes: If `php_intl.dll` is missing, ensure you installed XAMPP for the correct PHP version or reinstall XAMPP. The ICU DLLs (named icu*.dll) must be present in the PHP or Apache bin folder.

## Linux (Debian/Ubuntu)

1. Install the intl package matching your PHP version. Example for PHP 8.1:

```bash
sudo apt update
sudo apt install php8.1-intl
# or for the generic package (may install default PHP version):
sudo apt install php-intl
```

2. Restart Apache or PHP-FPM:

```bash
sudo systemctl restart apache2
# or, if using php-fpm:
sudo systemctl restart php8.1-fpm
```

3. Verify with `check_intl.php` or run `php -m | grep intl` on the command line.

## CentOS/RHEL (yum/dnf)

```bash
sudo dnf install php-intl
sudo systemctl restart httpd
# or restart php-fpm if used
sudo systemctl restart php-fpm
```

## cPanel / Shared hosting

Many shared hosts require you to enable extensions via cPanel > Select PHP Version or by asking support. If there's a GUI, check `Select PHP Version` and tick `intl`, then `Save`.

## Message to send to hosting support (copy/paste)

Hello,

My application requires the PHP `intl` extension but it's not currently enabled. Could you please enable `intl` for my account (or for the PHP version used by my site)?

Details you may need:
- Please enable the `intl` extension (php_intl / php-intl) for PHP {please insert the PHP version your site uses}.
- If it requires installing a package, please install the appropriate `php-intl` package for the server PHP version and restart Apache or PHP-FPM.
- If additional steps are required (I have no access to php.ini), please enable it on my behalf or tell me how to enable it via cPanel/selector.

Thank you,
[Your name]

## If you still see errors

- Double-check the PHP version you are running and enable the extension for that PHP version.
- On Windows/XAMPP ensure the `php_intl.dll` and ICU DLLs are present in the PHP folder.
- If you get errors about missing ICU DLLs, reinstall XAMPP or copy matching icu*.dll files into the Apache/PHP bin directory.

## Verification commands (quick)

PowerShell (Windows/XAMPP):

```powershell
# Show php.ini path and check for intl in loaded extensions (CLI)
php -i | Select-String -Pattern "Loaded Configuration File|intl"
php -m | Select-String -Pattern "intl"
```

Linux (bash):

```bash
php -i | grep "Loaded Configuration File"
php -m | grep intl
```

---

If you want, I can also add a small runtime check in the application that fails gracefully with a helpful message when `intl` is missing. Let me know if you want that behavior implemented automatically in `index.php` or at the app bootstrap.
