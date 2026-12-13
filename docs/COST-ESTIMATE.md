# Cost Estimate

The AWS Pricing Calculator estimate captured during this project showed approximately **USD 129.12 per month** (**USD 1,549.44 per year**) for the modeled configuration in the Mumbai region.

Indicative breakdown from the saved estimate:
- EC2: USD 8.91/month
- Elastic Load Balancing: USD 18.03/month
- RDS: USD 61.02/month
- S3: USD 0.00/month at the modeled usage
- VPC/NAT: USD 41.16/month

## Important assumptions and limitations

This is a calculator estimate, not an AWS invoice or guaranteed charge. It excludes applicable taxes and may not include all actual usage. The calculator model showed one `t3.micro`, while the deployed environment also included a separately launched EC2 instance and an Auto Scaling Group instance; continuous operation of both can increase compute cost. NAT gateway configuration and data processing assumptions should be checked against the actual deployed NAT gateway. S3 storage, requests, and data transfer can increase with usage.

Review the AWS Billing console and current Pricing Calculator inputs before making cost commitments. Delete billable resources only after collecting required deployment evidence and confirming they are no longer needed.
