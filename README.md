<h1 align="center">
    <img src="public/logo.png" width="256"/><br/>
    HortusFox
</h1>

<p align="center">
    A self-hosted collaborative plant management system<br/>
    (C) 2023 - 2026 by Daniel Brendel
</p>

<p align="center">
    <a href="https://www.hortusfox.com/">www.hortusfox.com</a>
</p>

<p align="center">
    <img src="https://img.shields.io/badge/web-php-orange" alt="web-php"/>
    <img src="https://img.shields.io/badge/db-mariadb-pink" alt="db-mariadb"/>
    <img src="https://img.shields.io/badge/license-MIT-blue" alt="license-mit"/>
    <img src="https://img.shields.io/badge/maintained-yes-green" alt="maintained-yes"/>
</p>

<p align="center">
    <a href="https://www.hortusfox.com/support"><img src="https://img.shields.io/badge/support-00CC55?style=for-the-badge&logoColor=white" alt="support"></a>
    <a href="https://www.hortusfox.com/faq"><img src="https://img.shields.io/badge/faq-FFDE23?style=for-the-badge&logoColor=white" alt="faq"></a>
    <a href="https://www.hortusfox.com/documentation"><img src="https://img.shields.io/badge/documentation-5735FF?style=for-the-badge&logoColor=white" alt="documentation"></a>
    <a href="https://www.danielbrendel.com"><img src="https://img.shields.io/badge/daniel%20brendel-00A3FF?style=for-the-badge&logoColor=white" alt="Daniel Brendel"></a>
</p>

<p align="center">
    <a href="https://github.com/sponsors/danielbrendel" target="_blank"><img height="35" style="border:0px;height:35px;" src="https://img.shields.io/static/v1?label=Sponsor&message=%E2%9D%A4&logo=GitHub&color=%23fe8e86" alt="Sponsor me on GitHub"/></a>&nbsp;
    <a href='https://ko-fi.com/danielbrendel' target='_blank'><img height='35' style='border:0px;height:35px;' src='https://storage.ko-fi.com/cdn/kofi2.png?v=3' border='0' alt='Support me on Ko-fi' /></a>
</p>

<p align="center">
    <img src="app/resources/gfx/screenshot-desktop.png"/><br/>
</p>

## Table of Contents

- [Description](#description)
- [Features](#features)
- [Resources](#resources)
- [Installation](#installation)
  - [Docker](#docker)
  - [Installer](#installer)
  - [Manual](#manual)
  - [AquaShell](#aquashell)
- [Cronjobs](#cronjobs)
- [Application testing](#application-testing)
- [System requirements](#system-requirements)
- [External services](#external-services)
  - [App icons](#app-icons)
  - [Weather forecast](#weather-forecast)
  - [Plant identification](#plant-identification)
  - [Plant information](#plant-information)
- [Console commands](#console-commands)
- [Maintenance scripts](#maintenance-scripts)
- [Tech stack](#tech-stack)
- [Contributing](#contributing)
- [Security](#security)

## Description

HortusFox is a free, open-source, and self-hosted collaborative system to manage all your plants. It provides an extensive amount of features to assist you in keeping track, taking care, and journal all things about your plants. The system is designed using a per-location approach, which means that plants are always assigned to locations. Not only does the app allow you to manage attributes, photos, notes, logs and many other things around your plants, it does also provide task management, inventory management, an extensive search feature, a calendar, a collaborative group chat and many, many more features. Your personal workspace can be customized via the integrated theme system, allowing for an individual look and feel while managing your plants. Furthermore, developers can leverage the integrated API to create their own third-party custom software for various scenarios. Please see a list of features below.

## Features

- 🪴 Plant management
- 🏠 Custom locations
- 📜 Tasks system
- 📖 Inventory system
- 📆 Calendar system
- 🔍 Search feature
- 🕰️ History feature
- 🌦️ Weather feature
- 💬 Group chat
- ⚙️ Profile management
- 🦋 Themes
- 🔑 Admin dashboard
- 📢 Reminders
- 💾 Backups
- 💻 REST API
- 📱 QR Codes
- 🔬 Plant identification

## Resources

- [Official Homepage](https://www.hortusfox.com/)
- [Documentation](https://www.hortusfox.com/documentation)

## Installation

### Docker

You can use Docker and Docker Compose to simplify the setup process and ensure consistency across different environments.

Prerequisites

- Docker installed on your system
- Docker Compose installed on your system

Follow these steps:

1. Clone the repository:

```shell
git clone https://github.com/danielbrendel/hortusfox-web.git
cd hortusfox-web
```

2. Set environment variables in the `docker-compose.yml`.

Set your admin user e-mail and password in order to login
```yaml
# Admin login credentials
# services.app.environment
APP_ADMIN_EMAIL: "admin@example.com"
APP_ADMIN_PASSWORD: "password"
```

Set your preferred timezone. Default is UTC.
```yaml
# Timezone setting
# services.app.environment
APP_TIMEZONE: "UTC"
```

You can specify whether debug mode shall be on or off. For production, this setting should be set to `false` due to error messages and their related information being disclosed to the client.
```yaml
# Debug mode
# services.app.environment
APP_DEBUG: "true"
```

If you want composer dependencies to be updated when the app container starts, set the following setting
```yaml
# Update composer dependencies during start if set to true
# services.app.environment
APP_UPDATEDEPS: "true"
```

Set database settings if required. It is recommended to set custom passwords due to security reasons. All other settings can be left unaltered.
```yaml
# Settings used to establish connections to the database
# services.app.environment
DB_HOST: db
DB_PORT: 3306
DB_DATABASE: hortusfox
DB_USERNAME: user
DB_PASSWORD: password
DB_CHARSET: "utf8mb4"

# Settings of the database container
# services.db.environment
MARIADB_ROOT_PASSWORD: my-secret-pw
MARIADB_DATABASE: hortusfox
MARIADB_USER: user
MARIADB_PASSWORD: password
```

You can set `APACHE_SERVER_NAME` to a valid resolvable domain, which will be used internally as hostname. This will also set `UseCanonicalName` to `On` to ensure only the serverside configured hostname will be used. Setting `APACHE_SERVER_NAME` is optional, but it may provide another layer of security.

```yaml
# services.app.environment
APACHE_SERVER_NAME: "your-hostname-here.tld"
```

Also, you can optionally specify proxy authentication settings for your app
```yaml
# services.app.environment
PROXY_ENABLE: "true"
PROXY_HEADER_EMAIL: "Your e-mail header identifier here"
PROXY_HEADER_USERNAME: "Your username header identifier here"
PROXY_AUTO_SIGNUP: "true"
PROXY_WHITELIST: ""
PROXY_HIDE_LOGOUT: "true"
PROXY_OVERWRITE_VALUES: "true"
```
Note: Setting `PROXY_OVERWRITE_VALUES` to `true` is mandatory if you want to update your proxy authentication settings upon container launch.

3. Pull the image and run the application:

```shell
docker compose pull
docker compose up -d
```

Note: This particular step is also the correct way to upgrade to a new version.

4. The application should now be running on http://localhost:8080.

5. You can now go to the <a href="http://localhost:8080/admin">admin dashboard</a> in order to adjust your workspace settings and also go to your <a href="http://localhost:8080/profile">profile page</a> in order to adjust your user preferences.

### Installer

You can also use the integrated installer in order to install the product. In order for that to do, be sure that you are not running the
system via the internal asatru development server. Instead you might want to, for instance, run the system from the context of a webserver
environment like XAMPP. If you do that, just create a file named do_install (no file extension) in the root directory of the project and
browse to the installer and the system will guide you through the installation process.

```
http://localhost/install
```

Be sure that PHP is installed and both your webserver and mariadb server are running. If there is no vendor folder already created then
the system will try to run Composer in order to install all required dependencies. For that to work you need to have Composer installed
on your system. Although the system tries to create the database for you, sometimes this might fail, so you will have to create the
database before running the installation. However all table migrations will then be created by the system. The system can then be managed
via the admin section (e.g. environment settings, users, locations).

### Manual

In order to manually install HortusFox you need to first setup a PHP environment along with a MariaDB database
and also Composer. Afterwards you can clone or download the repository. Then go to the root directory
of the project and let Composer install the required dependencies.

```shell
composer install
```

Now we need to configure the project. Create a .env file from the .env.example, open it and manage the following variables:

```sh
# URL to the official service backend. Used for e.g. version comparison
APP_SERVICE_URL="https://www.hortusfox.com"

# URL to the repository of the project
APP_GITHUB_URL="https://github.com/danielbrendel/hortusfox-web"

# This must be set to true for the product to work in order to enable database connection
DB_ENABLE=true

# Enter your hostname or IP address of your MariaDB database server
DB_HOST=localhost

# Enter the database username
DB_USER=root

# Enter the database user password
DB_PASSWORD=""

# Database connection port. Normally this doesn't need to be changed
DB_PORT=3306

# The actual database of your MariaDB server to be used
DB_DATABASE=hortusfox

# Database driver. This needs to be unaltered for now
DB_DRIVER=mysql

# The name of the e-mail sender
SMTP_FROMNAME="Test"

# The e-mail address of the sender
SMTP_FROMADDRESS="test@domain.tld"

# Hostname or address to your SMTP mail provider
SMTP_HOST=""

# Port to be used for connecting to the host
SMTP_PORT=587

# Your SMTP username
SMTP_USERNAME=""

# Your SMTP password for authentication
SMTP_PASSWORD=""

# Communication encryption
SMTP_ENCRYPTION=tls
```

After saving the file you can now let the product create all necessary tables via the following command:

```shell
php asatru migrate:fresh
```

Now you need to insert your initial app settings profile into the database. There are many more settings available, but you can adjust them later in the admin dashboard.
```sql
INSERT INTO `AppModel` (id, workspace, language, created_at) VALUES (
    NULL, 
    'My workspace name', 
    'en', 
    CURRENT_TIMESTAMP
);
```

Next you should let the system perform some initial operations
```shell
# Add default plant attributes
php asatru plants:attributes

# Add default calendar classes
php asatru calendar:classes
```

You might now want to start your web server to host the application. If you want to quickly use the inbuilt webserver
you can start it via:

```shell
php asatru serve
```

Now browse to http://localhost:8000/ and you should be redirected to the authentication page.
At this point you need to create your first user. Go to your database control panel and switch to the users table.
Add the user account that should get access to the application with admin privileges. The following is an example:

```sql
INSERT INTO `UserModel` (`name`, `email`, `password`, `admin`) VALUES
(
    'Username',
    'name@example.com',
    'your_password_token_here',
    1
);
```

As you might have noticed the values that you need to customize are name, email, password and admin. All others are left with their default values.
The password hash must be created manually. For testing purposes you might just want to quickly use something like:

```shell
php -r "echo password_hash('test', PASSWORD_BCRYPT);"
```

You may now login with your initial admin user account using your e-mail address and the password of which you have stored the hash in the table.
After logging in, you should then be redirected to the dashboard. Further users can now be created via the admin area. Users can change their
passwords in their profile preferences. They can also reset their password. Therefore an e-mail will be sent to them with restoration instructions.
Each new created user can get a confirmation e-mail with an automatically generated password in order to log in. It is recommended that users change
their passwords after their first login.
Last but not least you need to add all your locations of your local environment to the database. You can do that either via the admin section or
manually by inserting entries into the locations table.

```sql
INSERT INTO `LocationsModel` (`id`, `name`, `icon`, `active`, `created_at`) VALUES
(
    NULL,
    'Name of location',
    NULL,
    1,
    CURRENT_TIMESTAMP
);
```

The mandatory field is the name of the location (e.g. garden, living room, kitchen, etc).

### AquaShell

If you have [AquaShell](https://github.com/danielbrendel/dnyAquaShell) installed, you can also use the installer script to install the project
on your machine. Therefore the following requirements must be met:
- Web server with PHP and MariaDB installed
- Composer package manager installed
- PHP, MariaDB and Composer must be available via the commandline
- Create a `do_install` file in the project root directory, so that the installer is enabled

If all these requirements are met, you can launch the installer script either interactively or via script arguments.

#### Interactive usage

Run the installer script
```sh
aquashell scripts/install.dnys --launch
```

The installer will prompt you with all required input fields. The `--launch` argument will lead the script to launch `http://localhost` in your default browser when finished.

#### Usage with script arguments

If you want to run the installer script without any prompts, you can just pass every required input field as script arguments
```sh
aquashell scripts/install.dnys --workspace "Your workspace name" --username "Your admin profile name" --email "your@loginmail.tld" --password "your-login-password" --database "hortusfox" --dbhost "localhost" --dbport "3306" --dbuser "root" --dbpw "your-access-password" --continue --launch
```

Since there is a confirmation prompt once all input fields are provided, you can use the `--continue` argument to skip this confirmation.

**Note**: If you don't have a database access password (e.g. due to a local XAMPP installation), you can pass `--dbpw "!"` to specify an empty password.

## Cronjobs

Cronjobs are used to regularly execute specific tasks. For each cronjob you need to set the cronjob token via `cronpw` as sent data payload. The following cronjobs are available:

```sh
# Used to inform users about overdue tasks. Should be called multiple times per day.
POST /cronjob/tasks/overdue

# Used to inform users about tasks that are due tomorrow. Should be called multiple times per day.
POST /cronjob/tasks/tomorrow

# Used to check for recurring tasks and reset them accordingly. Should be called at least once, or better multiple times per day.
POST /cronjob/tasks/recurring

# Used to inform users about due calendar dates
POST /cronjob/calendar/reminder

# Used to perform the automatic backup of your workspace data
POST /cronjob/backup/auto
```

## Application testing

**WARNING: Application testing is currently under construction and will progress with further development.**

### Introduction

Application tests are useful to verify that specific parts of the application are still working after an update.

There are two types of tests whose purpose depend on the use case.

### Feature

Feature tests are used to test an entire workflow. In order to achieve this, you simulate a call to a specific route of the application.
Afterwards the returned result is checked if it matches the assumption. The assumption can depend on the calling context and request data (if any).
Often calling a route will encompass various parts of the application during the process, such as Models, Modules, Helper functions, etc.

### Unit

Unit tests are useful to test against specific parts of the application. For instance, you can test various methods of a Model or a Module. 
This is especially useful if you employ a test-driven-development approach to verify that a method works as expected in various scenarios.

### Running the tests

In order to run all application tests, please issue the following command in the context of the root project directory:
```sh
"vendor/bin/phpunit" --stderr
```

In order to run the Feature suite, please issue the following command:
```sh
"vendor/bin/phpunit" --stderr --testsuite Feature
```

In order to run the Unit suite, please issue the following command:
```sh
"vendor/bin/phpunit" --stderr --testsuite Unit
```

### Test data

Testing data should be specified as environment variables in the `php` section via the `phpunit.xml`.

## System requirements

- PHP ^8.3
- MariaDB ^11.4
- SMTP server for e-mailing
- Docker with Docker Compose for containerization

## External services

There are features that rely on external services. Some of these features are mandatory, while others can be enabled if desired.

### App icons

The project uses <a href="https://fontawesome.com/">FontAwesome</a> free to display icons on various occasions. Please see the free license <a href="https://fontawesome.com/license/free">here</a>.

### Weather forecast

In order to provide the weather forecast feature, the project uses [OpenWeatherMap](https://openweathermap.org/) to get the weather data. 
In order to use this feature you need to create an account and get your own API key.

### Plant identification

The project uses the [Pl@ntNet API](https://my.plantnet.org/) to identify plants. In order to use this feature you need to create an account and get your own API key. Furthermore, returned plant name assumptions link to an image search using the [Ecosia](https://www.ecosia.org/) search engine in order to quickly view photos of a given plant.

### Plant information

The project uses the [Global Biodiversity Information Facility](https://techdocs.gbif.org/en/) in order to query plant data on various occasions. As of now you do not need to obtain an extra API key in order for this to work.

## Console commands

HortusFox provides various console commands in addition to the inbuilt commands. These are mostly useful for development, testing or deployment purposes. Here is a list of all available app specific console commands.

| Command  | Description | Parameters |
| ------------- | ------------- | ------------- |
| php asatru product:version | Show current product version | _none_ |
| php asatru product:info | Show product and system info | _none_ |
| php asatru migrate:version | Incrementially update the current product version | _none_ |
| php asatru migrate:email | Update product contact E-Mail address | `mailbox@domain.tld` new e-mail address |
| php asatru migrate:upgrade  | Perform upgrade from last version to current version | _none_ |
| php asatru migrate:specific  | Perform version specific migration upgrade | `version` for the version, e.g. `5.3` |
| php asatru calendar:classes  | Add default calendar classes | `--force` to drop all previous classes |
| php asatru plants:attributes  | Add default plant attributes | `--force` to drop all previous attributes |
| php asatru cache:clear  | Clear the entire cache | _none_ |
| php asatru theme:list  | List all installed themes | _none_ |
| php asatru theme:install  | Install a theme | `theme` name of the theme |
| php asatru theme:remove  | Remove an installed theme | `theme` name of the theme |
| php asatru backup:export  | Export workspace data as a backup archive | `locations=0/1` `plants=0/1` `gallery=0/1` `tasks=0/1` `inventory=0/1` `calendar=0/1` |
| php asatru backup:import  | Import workspace data from a backup archive | `archive` `locations=0/1` `plants=0/1` `gallery=0/1` `tasks=0/1` `inventory=0/1` `calendar=0/1` |
| php asatru aquashell:config  | Create config file for AquaShell scripts | _none_ |

## Maintenance scripts

There are various [AquaShell](https://github.com/danielbrendel/dnyAquaShell) scripts in the `/scripts` directory that can be used for maintenance tasks. These are for local development only, and are optional. 

Some scripts require specific configuration files. You can manually create them via the following command:

```shell
php asatru aquashell:config
```

The following scripts are currently available:

- **clear-cache.dnys**: A script to clear the current application cache (both database and folders).
- **install.dnys**: A script to install the project to the local system.
- **launch.dnys**: A script to quickly launch a web server and open the project in the default browser.
- **update.dnys**: A script to update various project meta data
- **themes.dnys**: A script to manage local theme installations
- **vercheck.dnys**: A script that prints the local version of the project, the latest available version, and whether there is a new version available or not.
- **backup-export.dnys**: A script to export workspace data to a backup archive file
- **backup-import.dnys**: A script to import workspace data from a backup archive file

The following directories do also exist in the `/scripts` directory:

- **incl**: This directory contains useful helper scripts that can be used by entry-point scripts.
- **tmp**: This directory contains scripts, or other files, that are intended to be temporary and/or automatically generated/overwritten.

## Tech stack

The following technologies are used by HortusFox.

| Technology  | Notes | Link |
| ------------- | ------------- | ------------- |
| PHP | General-purpose scripting language geared towards the web | [https://www.php.net](https://www.php.net) |
| Asatru PHP  | A lightweight PHP framework  | [https://www.asatru-php.com](https://www.asatru-php.com) |
| MariaDB  | Relational database management system  | [https://github.com/MariaDB/server](https://github.com/MariaDB/server) |
| Composer  | Dependency manager for PHP  | [https://getcomposer.org](https://getcomposer.org) |
| phpmailer/phpmailer | E-Mail sending library for PHP | [https://github.com/PHPMailer/PHPMailer](https://github.com/PHPMailer/PHPMailer) |
| nesbot/carbon  | API extension library for PHP DateTime  | [https://github.com/briannesbitt/Carbon](https://github.com/briannesbitt/Carbon) |
| chillerlan/php-qrcode | QR-code library for PHP | [https://github.com/chillerlan/php-qrcode](https://github.com/chillerlan/php-qrcode) |
| tecnickcom/tcpdf | PHP library to generate PDF documents | [https://github.com/tecnickcom/TCPDF](https://github.com/tecnickcom/TCPDF) |
| ezyang/htmlpurifier | HTML filtering library for PHP  | [https://github.com/ezyang/htmlpurifier](https://github.com/ezyang/htmlpurifier) |
| erusev/parsedown | Markdown parser for PHP | [https://github.com/erusev/parsedown](https://github.com/erusev/parsedown) |
| npm | Package manager for JavaScript | [https://www.npmjs.com](https://www.npmjs.com) |
| webpack | A bundler for JavaScript and other assets | [https://github.com/webpack/webpack](https://github.com/webpack/webpack) |
| Vue  | A progressive JavaScript framework  | [https://vuejs.org](https://vuejs.org) |
| Bulma  | A modern CSS framework  | [https://bulma.io](https://bulma.io) |
| FontAwesome  | A popular icon library  | [https://fontawesome.com](https://fontawesome.com) |
| chart.js | A charts library using the canvas tag | [https://github.com/chartjs/Chart.js](https://github.com/chartjs/Chart.js) |
| Docker  | An ecosystem for containerization  | [https://www.docker.com](https://www.docker.com) |
| AquaShell  | An extendable scripting environment  | [https://www.aquashell-scripting.com](https://www.aquashell-scripting.com) |

## Contributing

Please view the [contribution guidelines](CONTRIBUTING.md) if you intend to contribute to this repository.

## Security

If you discover any security vulnerability, please refer to the [security guidelines](SECURITY.md) on how to proceed.