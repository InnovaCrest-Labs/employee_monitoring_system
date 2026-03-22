# 🔍 Employee Monitoring System

A comprehensive web-based system for monitoring employee productivity, managing tasks, tracking attendance, and handling leave requests.

![Status](https://img.shields.io/badge/status-production%20ready-brightgreen)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-blue)
![License](https://img.shields.io/badge/license-proprietary-red)

---

## 📖 Table of Contents

- [Features](#features)
- [Quick Start](#quick-start)
- [System Architecture](#system-architecture)
- [User Roles](#user-roles)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage Guide](#usage-guide)
- [API Documentation](#api-documentation)
- [Troubleshooting](#troubleshooting)
- [Security](#security)
- [Maintenance](#maintenance)

---

## ✨ Features

### 👥 User Management
- Role-based access control (Admin, Manager, Employee)
- User profiles with customizable information
- Department-based organization
- Employee activity tracking

### ⏰ Attendance System
- Clock in/out functionality
- Real-time attendance tracking
- Attendance reports by employee/department
- Late arrival tracking
- Customizable attendance statuses

### 📋 Task Management
- Create and assign tasks
- Task priority levels (Low, Medium, High, Urgent)
- Task status tracking (Pending, In-Progress, Completed, Cancelled)
- Task progress monitoring
- Task history and completion dates
- Project-based task organization

### 📅 Leave Management
- Leave request submission
- Leave types (Annual, Sick, Emergency, Unpaid)
- Manager approval workflow
- Leave request history
- Leave balance tracking (extendable)

### 📊 Reports & Analytics
- Attendance reports
- Task completion reports
- Individual employee reports
- Department reports
- CSV export functionality
- Date range filtering

### 📸 Activity Monitoring (Optional)
- Periodic screenshots
- Activity logging
- User action tracking
- Screen time analytics
- Tab switching detection

### 🔧 Admin Panel
- Comprehensive dashboard
- System statistics
- Employee management
- Task management
- Report generation
- System settings configuration

---

## 🚀 Quick Start

### Prerequisites
```bash
# Check requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite
- Modern web browser
```

### Installation (3 Steps)

**1. Extract Files**
```bash
unzip employee_monitoring_system.zip
cd employee_monitoring_system
```

**2. Import Database**
```bash
mysql -u root -p < sql/database.sql
```

**3. Open Setup**
```
http://localhost/employee_monitoring_system/setup.php
```

Follow the setup wizard to:
- Verify database connection
- Create admin account
- Add sample data (optional)
- Complete configuration

---

## 🏗️ System Architecture

```
employee_monitoring_system/
├── admin/                      # Admin interfaces
│   ├── dashboard.php
│   ├── employees.php
│   ├── tasks.php
│   ├── reports.php
│   └── settings.php
├── manager/                    # Manager interfaces
│   ├── dashboard.php
│   ├── team.php
│   ├── tasks.php
│   ├── attendance.php
│   └── reports.php
├── employees/                  # Employee interfaces
│   ├── dashboard.php
│   ├── tasks.php
│   ├── attendance.php
│   ├── leave.php
│   └── profile.php
├── auth/                       # Authentication
│   ├── login.php
│   ├── logout.php
│   └── register.php
├── api/                        # API endpoints
│   └── monitoring.php
├── ajax/                       # AJAX handlers
│   └── update_progress.php
├── config/                     # Configuration
│   └── database.php
├── includes/                   # Shared includes
│   ├── auth.php
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── assets/                     # Frontend assets
│   ├── css/
│   ├── js/
│   └── images/
├── migrations/                 # Database migrations
│   ├── 001_create_core_tables.sql
│   └── 002_add_screenshot_tracking.sql
├── uploads/                    # User uploads
│   └── screenshots/
├── sql/                        # Database schema
│   └── database.sql
└── setup.php                   # Installation wizard
```

---

## 👤 User Roles

### Admin
**Full system control**
- Add/edit/delete employees
- Create and manage tasks
- Configure system settings
- View all reports and analytics
- Manage user roles

**Access**: `http://localhost/admin/dashboard.php`

### Manager  
**Department management**
- Manage team members
- Assign tasks to employees
- Approve/reject leave requests
- Monitor team attendance
- Generate team reports

**Access**: `http://localhost/manager/dashboard.php`

### Employee
**Personal workspace**
- Clock in/out for attendance
- View assigned tasks
- Request leave
- Update personal profile
- View personal reports

**Access**: `http://localhost/employee/dashboard.php`

---

## 💾 Installation Details

### Database Setup

```bash
# Create database
mysql -u root -p
CREATE DATABASE employee_monitoring_db;
EXIT;

# Import schema
mysql -u root -p employee_monitoring_db < sql/database.sql

# Verify tables created
mysql -u root -p employee_monitoring_db -e "SHOW TABLES;"
```

### Configuration

**File**: `config/database.php`

```php
define('DB_HOST', 'localhost');      // Database host
define('DB_USER', 'root');           // Database user
define('DB_PASS', 'password');       // Database password
define('DB_NAME', 'employee_monitoring_db');  // Database name
```

### Directory Permissions

```bash
# Set proper permissions
chmod 755 /path/to/system
chmod 755 uploads/
chmod 755 uploads/screenshots/
chmod 600 config/database.php
```

---

## ⚙️ Configuration

### System Settings

**Location**: Admin Dashboard → Settings

Available settings:
- Site name
- Timezone
- Attendance requirements
- Screenshot interval
- Session timeout

### Environment Variables

Create `.env` file in root directory:
```
DB_HOST=localhost
DB_USER=root
DB_PASS=your_password
DB_NAME=employee_monitoring_db
DEBUG=false
```

---

## 📖 Usage Guide

### For Employees

**Daily Workflow**:
1. Login: `http://localhost/employee/dashboard.php`
2. Clock In (arrival time)
3. View assigned tasks
4. Update task progress
5. Clock Out (departure time)
6. Request leave (if needed)

**Clock In/Out**:
- Navigate to Dashboard
- Click "Clock In" button
- Work on assigned tasks
- Click "Clock Out" when done

**Task Management**:
- Go to "My Tasks" tab
- Update task status
- Add progress comments
- Mark as complete

**Leave Requests**:
- Go to "Leave Request" tab  
- Select leave type
- Choose dates
- Add reason (optional)
- Submit request

### For Managers

**Team Management**:
1. View team member list
2. Assign tasks to team
3. Monitor task progress
4. Review attendance records
5. Approve/reject leave requests
6. Generate team reports

**Assigning Tasks**:
- Go to "Team Tasks"
- Click "Assign New Task"
- Select employee
- Set priority and due date
- Add description
- Submit

**Leave Approvals**:
- Check pending requests
- Click "View Details"
- Add comments (optional)
- Approve or Reject

### For Admin

**System Management**:
1. Monitor all employees
2. Create/manage tasks
3. Configure settings
4. Generate reports
5. Manage user accounts
6. View activity logs

**Adding Employees**:
- Go to "Manage Employees"
- Click "Add New Employee"
- Fill required information
- Assign role and department
- Set password
- Save

---

## 🔌 API Documentation

### Monitoring API

**Endpoint**: `/api/monitoring.php`

**Methods**:

#### Log Activity
```javascript
POST /api/monitoring.php
{
  "action": "log_activity",
  "activity_type": "page_view",
  "details": "Viewed dashboard"
}
```

#### Upload Screenshot
```javascript
POST /api/monitoring.php
{
  "action": "upload_screenshot",
  "screenshot": "data:image/png;base64,...",
  "screenshot_time": "2026-03-22T10:30:00Z"
}
```

#### Get Activities
```javascript
POST /api/monitoring.php
{
  "action": "get_activity",
  "hours": 24
}
```

**Response**:
```json
{
  "success": true,
  "message": "Success",
  "activities": [...]
}
```

---

## 🐛 Troubleshooting

### Common Issues

**1. Cannot Connect to Database**
```
Error: Connection failed: Access denied for user 'root'@'localhost'
```
✅ **Solution**:
- Check database credentials in `config/database.php`
- Verify MySQL is running
- Test: `mysql -u root -p`

**2. Blank White Pages**
```
No content displays, page is blank
```
✅ **Solution**:
- Check PHP error logs
- Enable debug mode in config
- Verify all files are uploaded
- Check PHP version (7.4+)

**3. 404 Errors**
```
The requested resource was not found
```
✅ **Solution**:
- Enable Apache mod_rewrite
- Check `.htaccess` file exists
- Verify directory permissions
- Check file paths

**4. Permission Denied**
```
Cannot write to uploads/ directory
```
✅ **Solution**:
- Set correct permissions: `chmod 755 uploads/`
- Verify web server owns files
- Check disk space

**5. Login Always Fails**
```
Invalid credentials message repeatedly
```
✅ **Solution**:
- Check admin account was created
- Verify database connection
- Clear browser cache/cookies
- Reset admin password

### Debug Mode

Enable debugging in `config/database.php`:
```php
define('DEBUG', true);
```

This will display:
- Database queries
- Error messages
- System information
- Performance metrics

---

## 🔐 Security

### Authentication
- Password hashing using bcrypt
- Session management
- Role-based access control
- Login attempt limiting (recommended)

### Data Protection
- SQL query parameterization (plan)
- Input validation and sanitization
- HTTPS enforcement (recommended)
- Secure cookies

### Admin Recommendations

1. **Change Default Password**
   - Login as admin
   - Go to Profile
   - Change password
   - Save

2. **Enable HTTPS**
   - Install SSL certificate
   - Configure web server
   - Update configuration

3. **Regular Backups**
   - Schedule daily backups
   - Test backup restoration
   - Keep multiple backup copies

4. **Monitor Activity**
   - Review activity logs regularly
   - Check for suspicious access
   - Monitor failed login attempts

---

## 🔧 Maintenance

### Regular Tasks

**Daily**
- Monitor system logs
- Check error reports
- Verify backup completion

**Weekly**
- Review user activity
- Check attendance patterns
- Monitor disk usage

**Monthly**
- Database optimization
- Security audit
- Performance review
- Backup verification

### Database Backup

```bash
# Manual backup
mysqldump -u root -p employee_monitoring_db > backup_$(date +%Y%m%d).sql

# Compressed backup
mysqldump -u root -p employee_monitoring_db | gzip > backup_$(date +%Y%m%d).sql.gz

# Restore backup
mysql -u root -p employee_monitoring_db < backup_20260322.sql
```

### Database Migrations

Manage schema updates:
```
http://localhost/employee_monitoring_system/migrations/
```

Features:
- Version control for database
- Track executed migrations
- Apply new changes safely
- Maintain data integrity

---

## 📞 Support

### Getting Help

1. **Documentation**: Review this README and DEPLOYMENT_GUIDE.md
2. **Troubleshooting**: Check Troubleshooting section
3. **Logs**: Review error logs in system
4. **Admin Panel**: Settings → System Information

### System Information

Access via: Admin Dashboard → Settings → System Info

Shows:
- PHP version
- MySQL version
- Configuration status
- Performance metrics

---

## 📄 Files Reference

### Key Files

| File | Purpose |
|------|---------|
| `setup.php` | Installation wizard |
| `config/database.php` | Database configuration |
| `sql/database.sql` | Database schema |
| `migrations/` | Database migrations |
| `migrations/index.php` | Migration management UI |
| `uploads/` | File storage for screenshots |

### Important Directories

| Directory | Purpose |
|-----------|---------|
| `admin/` | Admin interfaces |
| `manager/` | Manager interfaces |
| `employees/` | Employee interfaces |
| `auth/` | Authentication pages |
| `api/` | API endpoints |
| `ajax/` | AJAX handlers |

---

## 🎯 Next Steps

1. **Installation**
   - Extract files
   - Import database
   - Run `setup.php`

2. **Configuration**
   - Create admin account
   - Configure settings
   - Add employees

3. **Testing**
   - Test admin login
   - Test manager login
   - Test employee workflows

4. **Deployment**
   - Security hardening
   - Enable HTTPS
   - Configure backups
   - Go live

---

## 📊 System Status

✅ **All Modules Functional**
- Authentication System
- Attendance Tracking
- Task Management
- Leave Management
- Reports & Analytics
- Activity Logging
- Admin Panel
- Manager Dashboard
- Employee Dashboard

---

## 📝 Version History

**v1.0.0** - March 22, 2026
- Initial release
- All core features implemented
- Production ready

---

## 📜 License

**Proprietary License**

This system is proprietary software. All rights reserved.

---

## 🎉 Ready to Deploy!

Your Employee Monitoring System is ready for deployment!

**Quick Links**:
- 🚀 [Setup Wizard](setup.php)
- 📖 [Deployment Guide](DEPLOYMENT_GUIDE.md)
- 🗄️ [Database Schema](sql/database.sql)
- 🔄 [Migrations](migrations/)

**Default Login** (if sample data added):
- Admin: `admin@employeemonitor.com` / `admin123`
- Manager: `john.doe@company.com` / `manager123`
- Employee: `jane.smith@company.com` / `employee123`

⚠️ **Important**: Change all default passwords before going to production!

---

**Last Updated**: March 22, 2026  
**Version**: 1.0.0  
**Status**: ✅ Production Ready
