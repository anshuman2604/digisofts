<?php
// ============================================================
//  DIGISOFT — SECRETS TEMPLATE  (safe to commit)
// ============================================================
//  This is a TEMPLATE. On a new server:
//    1. Copy this file and rename the copy to  "secrets.php"
//    2. Fill in your real keys below.
//    3. Log in to the Admin / Settings panels and use the
//       "Change Password" button to set your own passwords.
//
//  The real "secrets.php" is gitignored and never uploaded.
//
//  To generate a password hash manually you can run:
//    php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT);"
// ============================================================
return array (
  'groq_api_key'           => 'YOUR_GROQ_API_KEY_HERE',
  'serpapi_key'            => '',
  'google_apps_script_url' => '',
  'admin_password_hash'    => '', // set via the Admin panel "Change Password"
  'settings_password_hash' => '', // set via the Settings panel "Change Password"
);
