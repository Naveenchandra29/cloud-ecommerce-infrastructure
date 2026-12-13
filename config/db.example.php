<?php
// Example only. Do not put real credentials in GitHub.
// On the EC2 server, keep the real configuration outside the web root,
// for example at /etc/shopsphere-db.php, with restrictive file permissions.

$db_host = 'YOUR_RDS_ENDPOINT';
$db_user = 'YOUR_DB_USERNAME';
$db_pass = 'YOUR_DB_PASSWORD';
$db_name = 'shopsphere';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    error_log('Database connection failed: ' . $conn->connect_error);
    http_response_code(500);
    exit('Service temporarily unavailable.');
}
?>
