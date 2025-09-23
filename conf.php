<?php
// Site timezone
$conf['site_timezone'] = 'AFRICA/NAIROBI';

// Site information
$conf['site_name'] = 'ICS Academy';
$conf['site_url'] = 'http://localhost/IAP-ICS2.2/';
$conf['site_email'] = 'info@icsacademy.com';

// Site language
$conf['site_lang'] = 'en';

// Database Constants
$conf['DB_TYPE'] = 'mysqli';
$conf['DB_HOST'] = 'localhost';
$conf['DB_USER'] = 'root';
$conf['DB_PASS'] = '1234';
$conf['DB_NAME'] = 'iap_ics2_2';

// Email configuration
$conf['mail_type'] = 'smtp'; // mail or smtp
$conf['smtp_host'] = 'smtp.gmail.com'; // SMTP Host Address
$conf['smtp_user'] = 'example@gmail.com'; // SMTP Username
$conf['smtp_pass'] = ''; // SMTP Password
$conf['smtp_port'] = 465; // SMTP Port - 587 for tls, 465 for ssl
$conf['smtp_secure'] = 'ssl'; // Encryption - ssl or tls


// Valid domain
$conf['valid_domain'] = ['gmail.com', 'icsacademy.com', 'yahoo.com', 'outlook.com', 'strathmore.edu'];

// Valid password length
$conf['valid_password_length'] = 4; // minimum password length

// Generate activation code
$conf['activation_code'] = rand(100000, 999999);

// activation code expiry time in minutes
$conf['activation_code_expiry'] = 10; // in minutes