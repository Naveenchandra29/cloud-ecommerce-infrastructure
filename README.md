# ShopSphere – Cloud-Based E-Commerce Infrastructure on AWS

A scalable, secure, and highly available cloud infrastructure deployment for a sample e-commerce application using Amazon Web Services (AWS).

## Project Overview

ShopSphere demonstrates the deployment of a PHP-based e-commerce application on AWS. The application retrieves product information from a managed MySQL database and serves it through an internet-facing Application Load Balancer.

The infrastructure uses a Virtual Private Cloud (VPC), public and private subnets, EC2 Auto Scaling, Amazon RDS, Amazon S3, IAM, and Amazon CloudWatch.

## Architecture

![ShopSphere AWS Architecture](architecture/ShopSphere_AWS_Architecture.png)

## AWS Services Used

| Service | Purpose |
|---|---|
| Amazon VPC | Isolated cloud network |
| Public and Private Subnets | Network segmentation across two Availability Zones |
| Internet Gateway | Public internet connectivity |
| NAT Gateway | Outbound internet access for private resources |
| Amazon EC2 | Hosts the PHP application |
| Application Load Balancer | Distributes incoming HTTP traffic |
| Auto Scaling Group | Manages application instance capacity |
| Amazon RDS for MySQL | Stores product information |
| Amazon S3 | Stores product images and application archive |
| AWS IAM | Manages roles and permissions |
| Amazon CloudWatch | Monitors infrastructure and CPU utilization |
| Amazon SNS | Sends alarm notifications |

## Technology Stack

- **Cloud:** Amazon Web Services
- **Application:** PHP, HTML, CSS
- **Database:** MySQL 8.4
- **Web Server:** Nginx and PHP-FPM
- **Operating System:** Amazon Linux 2023
- **Monitoring:** Amazon CloudWatch
- **Storage:** Amazon S3
- **Version Control:** Git and GitHub

## Key Implementation Details

- Configured a custom VPC with four subnets across two Availability Zones.
- Deployed an internet-facing Application Load Balancer.
- Configured an EC2 Auto Scaling Group with CPU-based target tracking.
- Integrated the PHP application with a private Amazon RDS MySQL database.
- Stored product images and application archives in Amazon S3.
- Enabled S3 versioning and default encryption.
- Configured IAM roles for EC2 management access.
- Enabled root account multi-factor authentication.
- Configured CloudWatch CPU monitoring and SNS notifications.
- Enabled automated RDS backups.

## Application Verification

The following deployment checks were performed:

- Nginx and PHP-FPM services running successfully.
- Application returned HTTP 200 locally.
- Database connectivity from the application instance verified.
- Product records retrieved successfully from MySQL.
- Application accessible through the Load Balancer.
- Load Balancer target health verified.

## Security Measures

- Private database access with security-group restrictions.
- Application traffic routed through the Load Balancer.
- IAM roles used for EC2 service access.
- Root account MFA enabled.
- S3 Block Public Access and default encryption enabled.
- Database configuration stored outside the web root.

## Cost Estimation

The AWS Pricing Calculator estimate for the modeled infrastructure was approximately:

**USD 129.12 per month**

This is an indicative estimate based on selected usage assumptions, not an actual AWS bill. Actual costs depend on running instances, NAT Gateway usage, data transfer, storage, and other services.

Refer to [`docs/COST-ESTIMATE.md`](docs/COST-ESTIMATE.md).

## Repository Structure

```text
cloud-ecommerce-infrastructure/
├── app/
│   └── index.php
├── application/
│   └── index.html
├── architecture/
│   └── ShopSphere_AWS_Architecture.png
├── config/
│   └── db.example.php
├── docs/
│   ├── DEPLOYMENT.md
│   ├── SECURITY.md
│   ├── DISASTER-RECOVERY.md
│   └── COST-ESTIMATE.md
├── .gitignore
└── README.md
```

## Future Improvements

- Configure HTTPS using AWS Certificate Manager.
- Integrate private S3 product images into the application.
- Configure CloudFront after account verification.
- Implement cross-region disaster recovery.
- Automate infrastructure provisioning using Terraform or AWS CloudFormation.

## Disclaimer

This project is a cloud infrastructure learning and deployment exercise. Some production enhancements and disaster recovery capabilities remain future improvements.

## Author

**Naveen Chandra**

GitHub: [Naveenchandra29](https://github.com/Naveenchandra29)
