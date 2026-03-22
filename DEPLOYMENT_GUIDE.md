# 🚀 Employee Monitoring System - Complete Deployment Guide

## Welcome! 

This comprehensive guide will help you deploy the Employee Monitoring System successfully.

---

## 📋 Quick Start Checklist

- [ ] System Requirements Met
- [ ] Database Imported
- [ ] Admin Account Created
- [ ] Sample Data Added (Optional)
- [ ] System Configuration
- [ ] Access Pre-Deployment Checklist

---

## 🔧 System Requirements

### Server Requirements
- **PHP**: 7.4+ (8.0+ recommended)  
- **MySQL/MariaDB**: 5.7+
- **Apache/Nginx**: With mod_rewrite enabled
- **RAM**: 512MB minimum
- **Disk Space**: 500MB minimum

### Browser Compatibility
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

### PHP Extensions Required
- `mysqli` - Database connectivity
- `json` - JSON processing
- `gd` - Image processing (for screenshots)
- `curl` - HTTP requests
- `fileinfo` - File validation

---

## 💻 Installation Steps

### Step 1: Extract Files
```bash
# Extract to your web server directory
unzip employee_monitoring_system.zip -d /path/to/webroot/
```

### Step 2: Configure Database
```bash
# Copy configuration template (if needed)
cp config/database.example.php config/database.php

# Edit database credentials in config/database.php
```

**Database Configuration**
```php
define('DB_HOST', 'localhost');      # Your MySQL host
define('DB_USER', 'root');           # MySQL username
define('DB_PASS', 'password');       # MySQL password
define('DB_NAME', 'employee_monitoring_db');  # Database name
```

### Step 3: Create Database
```bash
# Create database in MySQL
mysql -u root -p -e "CREATE DATABASE employee_monitoring_db;"

# Import schema
mysql -u root -p employee_monitoring_db < sql/database.sql
```

### Step 4: Run Setup Wizard
Visit: `http://localhost/employee_monitoring_system/setup.php`

Follow the 4-step setup process:
1. Database Configuration Check
2. Admin Account Creation
3. Sample Data (Optional)
4. System Ready!

---

## 🛠️ Configuration

### System Settings
- **Location**: Admin Dashboard → Settings
- Configure these options after login:
  - System name
  - Timezone
  - Attendance requirements
  - Screenshot intervals (monitoring)

### Environment Setup
Edit `/config/database.php`:
```php
// Production settings
define('DEBUG', false);              // Disable debug output
define('LOG_ERRORS', true);          // Log errors to file
define('SECURE_COOKIE', true);       // HTTPS cookies only
```

---

## 👥 User Roles & Permissions

### Admin Role
- ✅ Manage all employees
- ✅ Create/edit/delete tasks
- ✅ View all reports
- ✅ Configure system settings
- ✅ Manage attendance records

### Manager Role
- ✅ Manage team members
- ✅ Assign tasks to team
- ✅ Approve/reject leave requests
- ✅ View team attendance & reports
- ❌ Cannot delete users or access other departments

### Employee Role
- ✅ Clock in/out (attendance)
- ✅ View assigned tasks
- ✅ Request leave
- ✅ Update profile
- ✅ View personal reports
- ❌ Cannot access admin or manager features

---

## 🔐 Security Checklist

### Pre-Production

- [ ] Change admin default password (login → profile → change password)
- [ ] Configure HTTPS/SSL certificate
- [ ] Set secure database credentials
- [ ] Remove or rename `setup.php` after deployment
- [ ] Delete `testme.php`, `simple_test.php`, `login_test.php` test files
- [ ] Configure firewall rules
- [ ] Enable database backups
- [ ] Set proper file permissions:
  ```bash
  chmod 755 /path/to/system
  chmod 755 uploads/
  chmod 600 config/database.php
  ```

### Ongoing Security

- [ ] Regular database backups (daily)
- [ ] Monitor activity logs for suspicious activity
- [ ] Update PHP and MySQL regularly
- [ ] Use strong, unique passwords
- [ ] Enable HTTPS everywhere
- [ ] Implement rate limiting on login page
- [ ] Regular security audits

---

## 📊 Database Migrations

The system includes migration management for future updates:

**Access Migrations**: `http://localhost/employee_monitoring_system/migrations/`

This allows you to:
- Track database schema versions
- Apply future updates safely
- Rollback changes when needed
- Maintain development/staging/production parity

**Current Migrations**:
- `001_create_core_tables.sql` - Initial schema
- `002_add_screenshot_tracking.sql` - Monitoring features

---

## 📸 Screenshot System (Optional)

The system includes optional employee activity monitoring:

### Enable Screenshots
1. Login as Admin
2. Go to Settings
3. Set screenshot interval (recommended: 30 minutes)
4. Enable in monitoring settings

### How It Works
- System periodically captures screen images
- Stored securely in `/uploads/screenshots/`
- Managers can review team activity
- Only visible to managers of that team

### Requirements for Screenshots
- `html2canvas` library (auto-loaded)
- Sufficient disk space
- Browser permissions

---

## 📧 Email Configuration (Optional)

To enable automated emails (leave approvals, task assignments):

Edit `/config/database.php`:
```php
// Email configuration
define('MAIL_FROM', 'noreply@company.com');
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USER', 'your-email@gmail.com');
define('MAIL_PASS', 'app-password');
```

---

## 🧪 Testing the System

### Test Accounts (if sample data created)

**Admin Account**
- Email: `admin@employeemonitor.com`
- Password: `admin123` (change after login)

**Manager Account**  
- Email: `john.doe@company.com`
- Password: `manager123`

**Employee Accounts**
- `jane.smith@company.com` / `employee123`
- `bob.johnson@company.com` / `employee123`
- `alice.williams@company.com` / `employee123`

### Test Workflows

1. **Employee Workflow**
   - Clock in/out in dashboard
   - View assigned tasks
   - Request leave
   - Update profile

2. **Manager Workflow**
   - View team members
   - Assign new tasks
   - Review attendance
   - Approve/reject leave

3. **Admin Workflow**
   - Add/edit employees
   - Create system tasks
   - View all reports
   - Configure settings

---

## 🔍 Troubleshooting

### Common Issues

**1. Database Connection Error**
```
Error: Connection failed: Access denied for user...
```
✅ Solution:
- Verify credentials in `config/database.php`
- Check MySQL is running
- Verify database exists

**2. Blank Pages**
```
No output, white page
```
✅ Solution:
- Check PHP error logs
- Enable debug in `config/database.php`
- Verify PHP version (7.4+)

**3. 404 Errors on Pages**
✅ Solution:
- Verify `.htaccess` exists
- Check Apache `mod_rewrite` is enabled
- Correct file permissions

**4. Permission Denied Errors**
✅ Solution:
- Set directory permissions: `chmod 755`
- Set file permissions: `chmod 644`
- Verify web server owns files

**5. Screenshots Not Storing**
✅ Solution:
- Check `/uploads/` directory writable
- Verify `html2canvas` loaded
- Check browser permissions

---

## 📋 Pre-Launch Checklist

### Security
- [ ] Changed all default passwords
- [ ] Configured database backups
- [ ] Set up HTTPS/SSL
- [ ] Removed test files
- [ ] Reviewed firewall rules

### Functionality
- [ ] Tested admin login
- [ ] Tested manager login
- [ ] Tested employee login
- [ ] Tested attendance clock in/out
- [ ] Tested task assignment
- [ ] Tested leave requests
- [ ] Tested report generation

### Performance
- [ ] Database optimization queries
- [ ] Enabled database indexing
- [ ] Configured caching (if available)
- [ ] Tested with 100+ employees

### Support
- [ ] Documented API endpoints
- [ ] Created user manuals
- [ ] Set up monitoring/logging
- [ ] Established backup procedures

---

## 📞 Support & Maintenance

### Regular Maintenance Tasks

**Daily**
- Monitor error logs
- Check system alerts
- Verify backups completed

**Weekly**  
- Review user activity
- Check attendance patterns
- Monitor performance

**Monthly**
- Review system logs
- Update user accounts as needed
- Audit database size
- Test backup restoration

### System Backups

**Full Database Backup**
```bash
# Automated backup script
mysqldump -u root -p employee_monitoring_db > backup_$(date +%Y%m%d).sql

# Compress backup
gzip backup_$(date +%Y%m%d).sql
```

### Log Files Location
- PHP Errors: `/apache/logs/error.log`
- Database Logs: MySQL data directory
- Application Logs: `/logs/application.log` (future)

---

## 🚀 Production Deployment

### Before Going Live

1. **Final Testing**
   - All modules tested
   - Performance validated
   - Security reviewed

2. **Data Migration**
   - Employee data imported
   - Initial records created
   - Backup tested

3. **User Training**
   - Admin team trained
   - Manager team trained
   - Employee documentation ready

4. **Monitoring Setup**
   - Error tracking configured
   - Performance monitoring active
   - Backup processes verified

### Go-Live Steps

1. Schedule maintenance window
2. Final database backup
3. Deploy to production
4. Run migrations/setup
5. Verify all systems operational
6. Announce to users
7. Monitor closely first 24 hours

---

## 📚 Additional Resources

- **Main README**: `/README.md`
- **Database Schema**: `/sql/database.sql`
- **Migrations**: `/migrations/README.md`
- **API Documentation**: `/api/README.md` (coming soon)
- **User Manual**: `/docs/USER_MANUAL.md` (coming soon)

---

## ✅ System Ready!

Once you've completed all steps above, your Employee Monitoring System is ready for production use.

**Key Features Available**:
- ✅ Employee attendance tracking
- ✅ Task management system
- ✅ Leave request workflows
- ✅ Department-based access control
- ✅ Activity logging & reporting
- ✅ Optional screenshot monitoring
- ✅ Role-based dashboards

---

**Last Updated**: March 22, 2026  
**Version**: 1.0.0  
**Status**: Production Ready ✅

For questions or issues, refer to the troubleshooting section or contact your system administrator.
