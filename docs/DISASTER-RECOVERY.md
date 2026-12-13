# Backup and Disaster Recovery Plan

## Recovery sources

- Amazon RDS automated backups are enabled with a configured one-day retention period.
- A manual RDS snapshot was initiated; verify that its status is `Available` before treating it as a completed recovery point.
- S3 bucket versioning is enabled for product objects.

## Recovery procedure

1. For database loss or corruption, identify the required recovery point and restore the RDS database from an available automated backup or manual snapshot.
2. Wait for the restored database to become available.
3. Update the application database endpoint in the protected `/etc/shopsphere-db.php` file.
4. Validate database connectivity and product rendering through the application.
5. For an overwritten or deleted S3 object, restore the required previous object version.
6. If an application instance fails, allow the Auto Scaling Group to replace it and verify target-group health.

## Recovery objectives

Planning estimates only; these have not been validated by a full recovery exercise.

- Database RPO: up to approximately 24 hours with one-day backup retention; actual recovery-point availability depends on backup completion and retention settings.
- Database RTO: approximately 30–90 minutes as a planning estimate.
- S3 object recovery: typically minutes, depending on object size and operator response.

Cross-region disaster recovery is not configured. Perform and document a restore test before treating these estimates as proven.
