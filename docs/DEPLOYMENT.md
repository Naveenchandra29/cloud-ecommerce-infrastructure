# Deployment Notes

## Current deployment shape

1. Browser traffic reaches the internet-facing Application Load Balancer.
2. The ALB forwards HTTP traffic to the ShopSphere target group.
3. EC2 instances in the Auto Scaling Group run the web application.
4. The PHP application connects to the private Amazon RDS for MySQL endpoint.
5. Product image objects are stored in a private S3 bucket.

## Application files

The web application entry point is `app/index.php`. In the deployed environment, it is installed under `/var/www/shopsphere/`.

The application loads database settings from `/etc/shopsphere-db.php`. Keep this file outside the document root and restrict its permissions. Do not copy real database credentials into this repository.

## Runtime requirements

- Amazon Linux 2023
- Nginx and PHP-FPM
- PHP MySQLi extension
- Network access from the application security group to the RDS security group on TCP 3306

## Verification

From an application instance, verify the local web server responds successfully and verify the database connection without printing credentials. Then verify the ALB endpoint and target group health in the AWS console.
