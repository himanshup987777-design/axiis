<?php
// Railway provides PORT env variable, default to 3000
$port = getenv('PORT') ?: '3000';
$host = '0.0.0.0';

echo "Starting PHP server on $host:$port...
";

// Use PHP's built-in server for Railway
$command = "php -S $host:$port -t /var/www/html 2>&1";
passthru($command);
?>
