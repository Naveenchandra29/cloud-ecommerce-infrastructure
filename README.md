# ShopSphere – Cloud-Based E-Commerce Infrastructure on AWS

A cloud-based e-commerce application deployed using Amazon Web Services (AWS), demonstrating network design, compute deployment, load balancing, database integration, storage, security, monitoring and backup configuration.

## 1. Project Overview

ShopSphere demonstrates the deployment of a PHP-based e-commerce application on AWS. The application retrieves product information from a managed MySQL database and serves it through an internet-facing Application Load Balancer.

The infrastructure uses a custom Virtual Private Cloud (VPC), public and private subnets across two Availability Zones, EC2 Auto Scaling, Amazon RDS, Amazon S3, IAM and Amazon CloudWatch.

## 2. Architecture

![ShopSphere AWS Architecture](architecture/ShopSphere_AWS_Architecture.png)

**Editable architecture source:** `architecture/ShopSphere_AWS_Architecture.drawio`

## 3. AWS Services Used

| AWS Service | Purpose |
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

## 4. Technology Stack

- **Cloud:** Amazon Web Services
- **Application:** PHP, HTML, CSS
- **Database:** MySQL 8.4
- **Web Server:** Nginx and PHP-FPM
- **Operating System:** Amazon Linux 2023
- **Monitoring:** Amazon CloudWatch
- **Storage:** Amazon S3
- **Version Control:** Git and GitHub

## 5. Key Implementation Details

- Created a custom VPC with CIDR `10.0.0.0/16`.
- Configured two public and two private subnets across two Availability Zones.
- Attached an Internet Gateway and configured public and private route tables.
- Deployed an internet-facing Application Load Balancer.
- Configured an EC2 Auto Scaling Group with CPU-based target tracking at 50%.
- Integrated the PHP application with a private Amazon RDS MySQL database.
- Stored product images and application archives in Amazon S3.
- Enabled S3 bucket versioning and default server-side encryption.
- Enabled S3 Block Public Access.
- Configured IAM roles for EC2 service access.
- Enabled root account multi-factor authentication.
- Configured CloudWatch CPU monitoring and SNS notifications.
- Enabled automated RDS backups and created a manual database snapshot.

## 6. Application Verification

The following deployment checks were performed:

- Nginx and PHP-FPM services running successfully.
- Application returned HTTP 200 locally.
- Database connectivity from the application instance verified.
- Product records retrieved successfully from MySQL.
- Application accessible through the Load Balancer.
- Both registered Load Balancer targets reported healthy during verification.

## 7. Security Measures

- Database access restricted through security-group rules referencing application security groups.
- Application traffic forwarded through the Application Load Balancer.
- IAM roles used for EC2 service access.
- Root account MFA enabled.
- S3 Block Public Access enabled.
- S3 default encryption configured using SSE-S3.
- Database configuration stored outside the web root.
- RDS configured without public accessibility.

## 8. Monitoring and Backup

- CloudWatch CPU utilization alarm configured with a threshold above 70%.
- SNS notification topic configured with a confirmed email subscription.
- Auto Scaling target tracking policy configured for 50% average CPU utilization.
- RDS automated backups enabled with one-day retention.
- Manual RDS snapshot created successfully.
- S3 bucket versioning enabled.

## 9. Cost Estimation

The AWS Pricing Calculator produced an indicative infrastructure estimate of:

**USD 129.12 per month**

This estimate is based on selected workload assumptions and is not an actual AWS bill. Actual charges depend on running instances, NAT Gateway usage, data transfer, storage and other services.

Refer to [COST-ESTIMATE.md](docs/COST-ESTIMATE.md) for the detailed estimate and assumptions.

## 10. Repository Structure

```text
cloud-ecommerce-infrastructure/
├── app/
│   └── index.php
├── application/
│   └── index.html
├── architecture/
│   ├── ShopSphere_AWS_Architecture.drawio
│   └── ShopSphere_AWS_Architecture.png
├── config/
│   └── db.example.php
├── docs/
│   ├── DEPLOYMENT.md
│   ├── SECURITY.md
│   ├── DISASTER-RECOVERY.md
│   └── COST-ESTIMATE.md
├── deployment-evidence/
│   ├── README.md
│   └── AWS deployment screenshots
├── .gitignore
├── LICENSE
└── README.md
```

## 11. Future Improvements

- Configure HTTPS using AWS Certificate Manager.
- Configure a custom DNS name using Amazon Route 53.
- Integrate private S3 product images into the application.
- Configure CloudFront after account verification.
- Implement cross-region disaster recovery.
- Automate infrastructure provisioning using Terraform or AWS CloudFormation.

## 12. Disclaimer

This project is a cloud infrastructure learning and deployment exercise. Some production enhancements, including HTTPS, CDN integration and cross-region disaster recovery, remain future improvements.

The Auto Scaling Group is configured across two Availability Zones, with a current desired capacity of one instance and a maximum capacity of two.

## 13. Author

**Naveen Chandra**

GitHub: https://github.com/Naveenchandra29
