# Security Notes

- The RDS database is configured for private access; it should not accept public internet connections.
- The RDS security group should allow MySQL (TCP 3306) only from the application security group.
- The ALB security group is the public entry point for web traffic.
- EC2 administration uses AWS Systems Manager where configured; avoid exposing SSH to the internet.
- The EC2 instance role should contain only the permissions needed by the application and management services.
- Root account MFA is enabled according to the deployment evidence.
- The S3 product-image bucket has Block Public Access enabled, versioning enabled, and default encryption enabled.
- Real database credentials remain in `/etc/shopsphere-db.php`, outside the web root. They must never be committed to Git.
- Review IAM policies periodically and remove unused permissions and resources.
