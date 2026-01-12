# ✅ Installation Checklist

Follow this checklist to ensure proper setup of the Laravel Business Portfolio Application.

---

## Pre-Installation Requirements

- [ ] PHP 8.1 or higher installed
- [ ] Composer installed
- [ ] MySQL 5.7+ or MariaDB installed
- [ ] Web server (Apache/Nginx) or PHP built-in server
- [ ] Git (optional, for version control)

---

## Installation Steps

### Step 1: Project Setup
- [ ] Navigate to project directory `cd c:\xampp\htdocs\eko`
- [ ] Run `composer install` to install dependencies
- [ ] Wait for all packages to download (may take a few minutes)

### Step 2: Environment Configuration
- [ ] Copy `.env.example` to `.env`
- [ ] Open `.env` file in text editor
- [ ] Update `DB_DATABASE` to `laravel_business`
- [ ] Update `DB_USERNAME` (default: root)
- [ ] Update `DB_PASSWORD` (your MySQL password)
- [ ] Save `.env` file

### Step 3: Application Key
- [ ] Run `php artisan key:generate`
- [ ] Verify `APP_KEY` is set in `.env` file

### Step 4: Database Setup
- [ ] Open MySQL client or phpMyAdmin
- [ ] Create database: `CREATE DATABASE laravel_business;`
- [ ] Verify database exists

### Step 5: Run Migrations
- [ ] Run `php artisan migrate`
- [ ] Verify no errors
- [ ] Check that all 9 tables were created

### Step 6: Seed Demo Data
- [ ] Run `php artisan db:seed`
- [ ] Verify 6 users were created
- [ ] Verify 3 questionnaires were created

### Step 7: Start Application
- [ ] Run `php artisan serve`
- [ ] Note the URL (usually http://localhost:8000)
- [ ] Keep terminal window open

---

## Verification Tests

### Test 1: Access Application
- [ ] Open browser
- [ ] Go to http://localhost:8000
- [ ] Should redirect to login page

### Test 2: Login as Admin
- [ ] Email: `admin@test.com`
- [ ] Password: `password`
- [ ] Click Login
- [ ] Should see Admin Dashboard with statistics

### Test 3: Navigation
- [ ] Click "Appointments" in navigation
- [ ] Click "Chat" in navigation
- [ ] Click "Questionnaires" in navigation
- [ ] Click "Users" in navigation (Admin only)
- [ ] All pages should load without errors

### Test 4: User Features (Login as User)
- [ ] Logout from admin
- [ ] Login with: `user@test.com` / `password`
- [ ] Try booking an appointment
- [ ] Try starting a chat
- [ ] Try taking a questionnaire

### Test 5: Chat System
- [ ] Login as user
- [ ] Start a chat with staff
- [ ] Send a message
- [ ] Login as staff in another browser/tab
- [ ] Check if message appears (wait 2-3 seconds)
- [ ] Reply to message
- [ ] Verify auto-scroll works

### Test 6: Appointment System
- [ ] Login as user
- [ ] Book an appointment
- [ ] Select future date and time
- [ ] Add notes
- [ ] Submit
- [ ] Login as staff/admin
- [ ] View the appointment
- [ ] Approve the appointment
- [ ] Verify status changed

### Test 7: Questionnaire System
- [ ] Login as user
- [ ] Go to Questionnaires
- [ ] Select a questionnaire
- [ ] Answer all questions
- [ ] Submit answers
- [ ] View your result and score

### Test 8: Export Functionality (Admin)
- [ ] Login as admin
- [ ] Go to Dashboard
- [ ] Click "Export Appointments PDF"
- [ ] Verify PDF downloads
- [ ] Click "Export Appointments Excel"
- [ ] Verify Excel file downloads

### Test 9: API Endpoints (Optional)
- [ ] Use Postman or similar tool
- [ ] POST to `/api/login` with credentials
- [ ] Get authentication token
- [ ] Test GET `/api/appointments`
- [ ] Verify JSON response

---

## Common Issues & Solutions

### Issue: "No application encryption key"
**Solution:** Run `php artisan key:generate`

### Issue: "SQLSTATE[HY000] [1049] Unknown database"
**Solution:** 
- Verify database name in `.env`
- Ensure database was created in MySQL

### Issue: "Class 'Illuminate\Foundation\Application' not found"
**Solution:** Run `composer install`

### Issue: Chat not updating
**Solution:**
- Check browser console for JavaScript errors
- Verify CSRF token in page source
- Check Network tab for polling requests

### Issue: 500 Internal Server Error
**Solution:**
- Check `storage/logs/laravel.log` for error details
- Verify file permissions (755 for directories, 644 for files)
- Clear cache: `php artisan cache:clear`

### Issue: Styles not loading
**Solution:**
- Check internet connection (Tailwind CSS loads from CDN)
- View page source to verify CSS link is present

---

## File Permissions (Linux/Mac)

If deploying on Linux/Mac, set proper permissions:

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

---

## Post-Installation

### Security Checklist
- [ ] Change default passwords after demo
- [ ] Review `.env` security settings
- [ ] Set `APP_DEBUG=false` for production
- [ ] Set `APP_ENV=production` for production
- [ ] Configure proper email settings if needed

### Customization
- [ ] Update app name in `.env` and config
- [ ] Customize email templates if needed
- [ ] Adjust polling interval in chat if desired
- [ ] Add custom questionnaires
- [ ] Update logo and branding

### Backup
- [ ] Export database regularly
- [ ] Keep backups of `.env` file
- [ ] Version control your customizations

---

## Success Indicators

✅ All pages load without errors  
✅ Can login with all 3 demo accounts  
✅ Chat messages appear after 2-3 seconds  
✅ Appointments can be created and approved  
✅ Questionnaires can be taken and scored  
✅ PDF and Excel exports work  
✅ No errors in browser console  
✅ No errors in `storage/logs/laravel.log`  

---

## Getting Help

If you encounter issues:

1. **Check the logs:** `storage/logs/laravel.log`
2. **Read the documentation:** README.md, SETUP.md, FEATURES.md
3. **Review the error message** carefully
4. **Check browser console** for JavaScript errors
5. **Verify database connection** settings in `.env`

---

## Deployment to Production

When ready to deploy:

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Configure production database credentials
- [ ] Set up SSL certificate
- [ ] Configure email settings
- [ ] Test all features on production
- [ ] Set up regular backups

---

**Once all checkboxes are complete, your application is ready to use! 🎉**
