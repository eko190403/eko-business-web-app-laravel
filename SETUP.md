# 🚀 Quick Setup Guide

Follow these steps to get the application running:

## Step 1: Install Composer Dependencies

Open a terminal in the project directory and run:

```bash
composer install
```

If you don't have Composer installed, download it from [getcomposer.org](https://getcomposer.org/)

## Step 2: Configure Environment

Copy the environment file:

```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

## Step 3: Generate Application Key

```bash
php artisan key:generate
```

## Step 4: Create Database

1. Open phpMyAdmin or MySQL command line
2. Create a new database:

```sql
CREATE DATABASE laravel_business;
```

## Step 5: Update Database Configuration

Edit the `.env` file and update these lines:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_business
DB_USERNAME=root
DB_PASSWORD=
```

Change `DB_USERNAME` and `DB_PASSWORD` to match your MySQL credentials.

## Step 6: Run Migrations

```bash
php artisan migrate
```

## Step 7: Seed Demo Data

```bash
php artisan db:seed
```

This creates demo accounts:
- **Admin:** admin@test.com / password
- **Staff:** staff@test.com / password
- **User:** user@test.com / password

## Step 8: Start the Application

### Option A: Using PHP Built-in Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

### Option B: Using XAMPP

1. Make sure Apache and MySQL are running in XAMPP
2. Access via: `http://localhost/eko/public`

Or configure a virtual host pointing to the `public` directory.

## ✅ Verification

After setup, you should be able to:

1. Visit the login page
2. Login with any demo account
3. See the appropriate dashboard based on role
4. Book appointments (User)
5. Chat with staff (User)
6. Manage users (Admin)
7. Create questionnaires (Admin)

## 🔧 Troubleshooting

### "No application encryption key has been specified"
```bash
php artisan key:generate
```

### "SQLSTATE[HY000] [1049] Unknown database"
- Verify database name in `.env` matches the created database
- Check MySQL credentials

### "Class 'Illuminate\Foundation\Application' not found"
```bash
composer install
```

### Permission Issues (Linux/Mac)
```bash
chmod -R 755 storage bootstrap/cache
```

### Chat Not Working
- Check browser console for errors
- Verify CSRF token in page source
- Check network tab for polling requests

## 📱 Next Steps

1. **Explore the application** with different roles
2. **Create appointments** as a user
3. **Test the chat system** between user and staff
4. **Create a questionnaire** as admin
5. **Export data** to PDF/Excel

## 📚 Need Help?

Check the main [README.md](README.md) for:
- Detailed feature documentation
- API endpoint reference
- Deployment instructions
- Customization guide

---

**Happy coding! 🎉**
