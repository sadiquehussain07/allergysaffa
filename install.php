<?php
/**
 * Allergysaffa WordPress Installation Script
 * 
 * This script helps set up the WordPress site with the custom theme
 */

// Check if WordPress is already installed
if (file_exists('wp-config.php')) {
    echo "WordPress appears to be already configured.\n";
    echo "If you need to reinstall, please remove wp-config.php first.\n";
    exit;
}

echo "=== Allergysaffa WordPress Site Installation ===\n\n";

// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    echo "ERROR: PHP 7.4 or higher is required. Current version: " . PHP_VERSION . "\n";
    exit;
}

echo "✓ PHP version check passed: " . PHP_VERSION . "\n";

// Check if required directories exist
$required_dirs = ['wp-admin', 'wp-content', 'wp-includes'];
foreach ($required_dirs as $dir) {
    if (!is_dir($dir)) {
        echo "ERROR: Required directory '$dir' not found.\n";
        echo "Please ensure WordPress files are properly extracted.\n";
        exit;
    }
}

echo "✓ WordPress core files found\n";

// Check if theme directory exists
if (!is_dir('wp-content/themes/allergysaffa')) {
    echo "ERROR: Allergysaffa theme not found.\n";
    echo "Please ensure the theme files are properly placed.\n";
    exit;
}

echo "✓ Allergysaffa theme found\n";

// Create wp-config.php from sample
if (file_exists('wp-config-sample.php')) {
    echo "\nCreating wp-config.php...\n";
    
    $config_content = file_get_contents('wp-config-sample.php');
    
    // Generate unique keys
    $keys = [
        'AUTH_KEY' => generateRandomString(64),
        'SECURE_AUTH_KEY' => generateRandomString(64),
        'LOGGED_IN_KEY' => generateRandomString(64),
        'NONCE_KEY' => generateRandomString(64),
        'AUTH_SALT' => generateRandomString(64),
        'SECURE_AUTH_SALT' => generateRandomString(64),
        'LOGGED_IN_SALT' => generateRandomString(64),
        'NONCE_SALT' => generateRandomString(64)
    ];
    
    foreach ($keys as $key => $value) {
        $config_content = str_replace("'put your unique phrase here'", "'$value'", $config_content);
    }
    
    if (file_put_contents('wp-config.php', $config_content)) {
        echo "✓ wp-config.php created successfully\n";
    } else {
        echo "ERROR: Could not create wp-config.php\n";
        exit;
    }
} else {
    echo "WARNING: wp-config-sample.php not found. You'll need to create wp-config.php manually.\n";
}

// Create .htaccess file
echo "\nCreating .htaccess file...\n";
$htaccess_content = "# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /
RewriteRule ^index\\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress";

if (file_put_contents('.htaccess', $htaccess_content)) {
    echo "✓ .htaccess file created successfully\n";
} else {
    echo "WARNING: Could not create .htaccess file\n";
}

// Create uploads directory
$uploads_dir = 'wp-content/uploads';
if (!is_dir($uploads_dir)) {
    if (mkdir($uploads_dir, 0755, true)) {
        echo "✓ Uploads directory created\n";
    } else {
        echo "WARNING: Could not create uploads directory\n";
    }
}

echo "\n=== Installation Complete ===\n\n";
echo "Next steps:\n";
echo "1. Set up your database and update wp-config.php with your credentials\n";
echo "2. Navigate to your domain in a web browser\n";
echo "3. Complete the WordPress installation wizard\n";
echo "4. Activate the 'Allergysaffa' theme in Appearance > Themes\n";
echo "5. Customize your site content and settings\n\n";
echo "For detailed instructions, see README.md\n";

/**
 * Generate a random string for security keys
 */
function generateRandomString($length = 64) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
?>