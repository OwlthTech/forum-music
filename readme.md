# WordPress Multisite Setup (WAMP, Subdomains)

This guide explains how to set up a **WordPress Multisite** installation in a WAMP local environment using **subdomains** (`site1.multisite.test`, `site2.multisite.test`) and migrate the provided theme & database.

---

## 1. Requirements
- **WAMP** (64-bit recommended)
- **PHP** version compatible with your WordPress installation
- **MySQL** / MariaDB
- WordPress Multisite-ready installation files (provided in the ZIP)
- Basic knowledge of editing Apache and Windows host files

---

## 2. Directory Structure
Place the project in your WAMP `www` directory:

```

C:/wamp64/www/multisite

```

---

## 3. Apache Virtual Hosts Configuration

Edit your `httpd-vhosts.conf` file, typically located at:
```

C:/wamp64/bin/apache/apacheX.X.X/conf/extra/httpd-vhosts.conf

````

Add the following entries:

```apache
<VirtualHost *:80>
    ServerName multisite.test
    DocumentRoot "C:/wamp64/www/multisite"
    <Directory "C:/wamp64/www/multisite">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>

<VirtualHost *:80>
    ServerName site1.multisite.test
    DocumentRoot "C:/wamp64/www/multisite"
    <Directory "C:/wamp64/www/multisite">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>

<VirtualHost *:80>
    ServerName site2.multisite.test
    DocumentRoot "C:/wamp64/www/multisite"
    <Directory "C:/wamp64/www/multisite">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
````

---

## 4. Update Windows Hosts File

Edit your Windows hosts file:

```
C:/Windows/System32/drivers/etc/hosts
```

Add:

```
127.0.0.1 multisite.test
127.0.0.1 site1.multisite.test
127.0.0.1 site2.multisite.test
```

---

## 5. Restart WAMP

Restart Apache from WAMP to apply the configuration changes.

---

## 6. Database Import

1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database `multisite`.
3. Import the `.sql` file from the ZIP package into the newly created database.

---

## 7. Configure `wp-config.php`

In `C:/wamp64/www/multisite/wp-config.php`, update config from wp-config.php extracted from zip file.


---

## 8. Access the Sites

* Main site: [http://multisite.test](http://multisite.test)
* Subsite 1: [http://site1.multisite.test](http://site1.multisite.test)
* Subsite 2: [http://site2.multisite.test](http://site2.multisite.test)

---

## 9. Provided ZIP Contents

The provided `.zip` file contains:

* `/travel/` — Theme folder to be placed inside `/wp-content/themes/`
* `/multisite.sql` — SQL dump file for direct import into MySQL

---

## 10. Notes

* Ensure **Apache `mod_rewrite`** is enabled.
* If subdomains do not resolve, clear your DNS cache:

  ```
  ipconfig /flushdns
  ```
* If using a different PHP version in WAMP, adjust the `httpd-vhosts.conf` path accordingly.
