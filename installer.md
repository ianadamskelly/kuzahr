# OrangeHRM 5.8 Installation Wizard Guide

OrangeHRM comes with a built-in web-based installation wizard that handles the entire setup process. It validates your server environment, configures the database, and sets up your initial admin account. 

The installation code is isolated entirely in the `installer/` directory.

Here is a step-by-step walkthrough of what happens when you run the OrangeHRM 5.8 web installer:

## 1. Welcome Screen
When you first navigate to the OrangeHRM directory in your browser, the `index.php` router directs you to the Vue.js-powered Welcome Screen. This page simply welcomes you to the setup process.

## 2. License Acceptance
OrangeHRM is distributed under the GNU General Public License (GPL). In this step, you must review and accept the terms of the open-source license. The installation cannot proceed until you agree.

## 3. Database Configuration
The wizard connects OrangeHRM to your database server. You will be prompted to enter:
- **Database Host & Port:** Usually `localhost` and `3306`.
- **Database Name:** The name of the database where tables will be created (e.g., `orangehrm_db`).
- **Database Credentials:** You must provide a highly privileged database user (like `root` or an admin user) so the installer has permission to create tables.
- **OrangeHRM Database User:** For security, you can instruct the installer to create a dedicated, restrictive database user just for OrangeHRM rather than using the `root` user for daily operations.

## 4. System Check
Before installing, OrangeHRM performs a thorough system compatibility check:
- Validates the **PHP Version** (checks against the min/max allowed versions defined in `installer/config/system_requirements.php`).
- Verifies that all required **PHP Extensions** are installed (like `pdo`, `curl`, `json`, `mbstring`, `zip`, `gd`).
- Checks **File Permissions** to ensure the web server has write access to necessary directories (like `src/config/` for configuration files).

## 5. Instance & Admin User Creation
This step sets up the core identity of the application:
- **Organization Name:** The name of your company.
- **Admin Account Login:** You will create the master 'Admin' username and strong password. Keep these secure, as this grants full access to the HR system.
- **Admin Details:** First Name, Last Name, and Work Email of the person managing the installation.

## 6. Confirmation
The wizard displays a summary screen summarizing all the database configurations, system settings, and admin user details you provided. You have one last chance to go back and fix any typos before the database is permanently modified.

## 7. Installation Process (The Backend Work)
When you click 'Install', a progress bar appears while the backend executes the following operations (found in `cli_install.php` and `AppSetupUtility.php`):
1. **Database Creation:** Creates the empty database schema.
2. **Migrations:** Runs Doctrine bulk migrations to generate all the necessary tables, columns, and relations.
3. **Data Seeding:** Inserts default system configurations, currency data, country codes, and saves your newly created Admin User into the database.
4. **Write Configurations:** Writes the `parameters.yml`/`.env` style configuration files and encryption keys onto the server's disk so the main application knows how to connect to the DB going forward.

## 8. Completion
Once step 7 finishes successfully, the Installer Complete screen appears. It will provide a button to launch the OrangeHRM login page, where you can now log in using the Admin credentials you created in Step 5.
