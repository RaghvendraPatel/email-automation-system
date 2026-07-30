# Email Automation System

A PHP and MySQL email automation application built with XAMPP and PHPMailer.

## Features

- Contact management
- Email template management
- Campaign management
- Queued email sending through SMTP
- Email logs and dashboard

## Requirements

- PHP 8+
- MySQL / MariaDB
- Composer
- XAMPP (recommended for local development)

## Setup

1. Clone the repository.
2. Install dependencies:

   ```bash
   composer install
   ```

3. Import `database/email_automation.sql` with phpMyAdmin.
4. Copy `config/mail.example.php` to `config/mail.php` and add your Gmail SMTP credentials. Do not commit this file.
5. Start Apache and MySQL in XAMPP.
6. Open `http://localhost/email-automation-system/`.

## Security

SMTP credentials are intentionally excluded from version control. Use a Gmail App Password for the local SMTP configuration.
