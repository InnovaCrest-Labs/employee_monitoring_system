# ⚡ Quick Start Guide - Employee Monitoring System

## 🚀 Get Running in 5 Minutes

### Step 1: Extract & Navigate
```bash
cd c:\xampp\htdocs\employee_monitoring_system
```

### Step 2: Open Browser
```
http://localhost/employee_monitoring_system/setup.php
```

### Step 3: Follow Setup Wizard
- **Phase 1**: Test database connection
- **Phase 2**: Create database tables
- **Phase 3**: Create admin account

### Step 4: Login
```
URL: http://localhost/employee_monitoring_system/auth/login.php
Email: admin@employeemonitor.com
Password: admin123
```

---

## 📋 First-Time Admin Setup (5 Steps)

1. **Login as Admin**
   - Go to login page
   - Use admin credentials

2. **Add Employees**
   - Admin → Manage Employees → Add New
   - Fill details (name, email, department, role)
   - Assign role (Employee or Manager)
   - Save

3. **Create Projects**
   - Admin → Settings → Add Project
   - Enter project name
   - Set timeline
   - Save

4. **Configure Settings**
   - Admin → Settings
   - Set timezone: UTC or your local timezone
   - Set attendance requirements
   - Set screenshot interval (if using monitoring)

5. **Assign Managers**
   - Select employees as managers
   - Assign them to departments
   - They can now manage teams

---

## 👥 Manager Setup (3 Steps)

1. **Review Team**
   - Login as manager
   - Check Manager Dashboard
   - See assigned employees

2. **Assign Tasks**
   - Manager → Team Tasks
   - Click "Assign Task"
   - Select employee
   - Add task details
   - Submit

3. **Approve Leave**
   - Manager Dashboard
   - See pending leave requests
   - Click Approve or Reject
   - Add comments (optional)

---

## 👤 Employee First Login (4 Steps)

1. **Login**
   - Go to login page
   - Use assigned email/password

2. **Clock In**
   - Go to Dashboard
   - Click "Clock In" button
   - System records entry time

3. **Check Tasks**
   - View "My Tasks"
   - See assigned tasks
   - Update progress

4. **Clock Out**
   - At end of day
   - Click "Clock Out" button
   - System calculates hours worked

---

## 🔑 Login URLs

| Role | URL | Default Email | Default Password |
|------|-----|--|--|
| Admin | `/auth/login.php` | admin@employeemonitor.com | admin123 |
| Manager | `/auth/login.php` | Via admin setup | Via admin setup |
| Employee | `/auth/login.php` | Via admin setup | Via admin setup |

---

## 📂 Important File Locations

| Purpose | File |
|---------|------|
| Database Config | `config/database.php` |
| Main Setup | `setup.php` |
| Admin Setup | `setup_admin.php` |
| Reset Admin | `reset_admin.php` |
| Database Schema | `sql/database.sql` |
| Migrations | `migrations/index.php` |
| Screenshots | `uploads/screenshots/` |

---

## 🔐 Default Passwords (⚠️ CHANGE THESE!)

After first login, IMMEDIATELY change passwords:

**For Admin**:
1. Login as admin
2. Go to Profile
3. Click Change Password
4. Enter new password
5. Save

**For All Users**:
1. Go to Profile
2. Click Change Password
3. Enter current password
4. Enter new password
5. Save

---

## 🆘 Common First-Time Issues

### "Setup.php not found"
```
✅ Solution: Check URL is correct
http://localhost/employee_monitoring_system/setup.php
```

### "Cannot connect to database"
```
✅ Solution: Verify MySQL is running
- Open XAMPP Control Panel
- Start Apache and MySQL
- Wait for them to be running (green)
```

### "Tables not created"
```
✅ Solution: Check setup logs
- Run setup.php again
- Check Phase 2 carefully
- Skip if tables already exist
```

### "Cannot login"
```
✅ Solution: 
1. Check email is typed correctly
2. Reset password via reset_admin.php
3. Verify cookies are enabled in browser
```

---

## 📱 Main Dashboards

**Admin Dashboard**: `admin/dashboard.php`
- System stats
- Total employees
- Total tasks
- Pending leave requests

**Manager Dashboard**: `manager/dashboard.php`
- Team statistics
- Pending tasks
- Leave approval requests
- Team attendance

**Employee Dashboard**: `employees/dashboard.php`
- Clock in/out
- My tasks
- My attendance
- Request leave

---

## ✅ Post-Setup Checklist

After completing setup, verify:

- [ ] Can login as admin
- [ ] Can add new employee
- [ ] Can assign manager role
- [ ] Manager can login
- [ ] Manager can see team
- [ ] Employee can login
- [ ] Employee can clock in
- [ ] Employee can submit leave request
- [ ] Manager can approve leave
- [ ] Admin can view reports
- [ ] All pages load correctly
- [ ] No error messages in console

---

## 🎯 Your Next Steps

1. **Complete Setup** → Run setup.php
2. **Add Test Employees** → Admin panel
3. **Create Test Tasks** → Admin panel
4. **Test Manager Features** → Manager login
5. **Test Employee Features** → Employee login
6. **Enable Monitoring** (Optional) → Settings
7. **Go Live** → Configure backups and HTTPS

---

## 📖 Full Documentation

For detailed information, see:
- **README.md** - Complete feature documentation
- **DEPLOYMENT_GUIDE.md** - Production deployment steps
- **migrations/README.md** - Database migration info

---

## 💬 Quick Help

**Need to reset?**
```
1. Run reset_admin.php
2. It will reset admin password to default
```

**Need to restart?**
```
1. Run setup.php again
2. Choose to skip existing tables
3. Create new admin account
```

**Need to backup?**
```bash
mysqldump -u root -p employee_monitoring_db > backup.sql
```

**Need to restore?**
```bash
mysql -u root -p employee_monitoring_db < backup.sql
```

---

**You're ready! 🎉**

Start with [setup.php](setup.php) and follow the wizard!
