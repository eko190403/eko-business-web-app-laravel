# Laravel 10 Business Portfolio Application

A complete, production-ready Laravel 10 web application designed for portfolio demonstrations and client showcases. This application features a comprehensive appointment scheduling system, real-time chat functionality using AJAX polling, dynamic questionnaires, role-based access control, and a full admin dashboard.

## 🎯 Key Features

### Authentication & Authorization
- ✅ Complete authentication system (login, register, logout)
- ✅ Role-based access control with middleware
- ✅ Three user roles: User, Staff, and Admin
- ✅ Protected routes based on permissions

### Appointment/Scheduling System
- ✅ Users can book appointments with date & time
- ✅ Automatic conflict detection (prevents double booking)
- ✅ Appointment statuses: pending, approved, canceled
- ✅ Staff/Admin can approve or reject appointments
- ✅ View upcoming appointments with filtering
- ✅ Full CRUD operations for Admin

### Near Real-Time Chat System
- ✅ AJAX polling-based chat (no WebSocket/Pusher required)
- ✅ Polls for new messages every 2 seconds
- ✅ Chat between Users and Staff/Admin
- ✅ Conversation management
- ✅ Auto-scroll to latest messages
- ✅ Message timestamps
- ✅ Fully compatible with shared hosting

### Questionnaire/Form System
- ✅ Dynamic questionnaire creation (Admin only)
- ✅ Multiple question types: text, multiple choice, rating
- ✅ Automatic scoring logic
- ✅ Results tracking and viewing
- ✅ Admin can view all responses
- ✅ Export results to PDF/Excel

### Admin Dashboard
- ✅ Comprehensive overview with statistics
- ✅ User management (CRUD operations)
- ✅ Appointment management
- ✅ Questionnaire results monitoring
- ✅ Pagination on all lists
- ✅ Export data to PDF and Excel

### API Support
- ✅ RESTful API endpoints
- ✅ Token-based authentication (Laravel Sanctum)
- ✅ API endpoints for appointments and chat
- ✅ JSON responses

## 🛠️ Technology Stack

- **Framework:** Laravel 10
- **Database:** MySQL
- **Frontend:** Blade templates with Tailwind CSS (CDN)
- **Authentication:** Laravel built-in auth
- **API:** Laravel Sanctum
- **PDF Export:** DomPDF
- **Excel Export:** Laravel Excel (Maatwebsite)
- **Architecture:** MVC pattern

## 📋 Requirements

- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Apache/Nginx web server
- Node.js & NPM (optional, for asset compilation)

## 🚀 Installation

### 1. Clone or Download the Project

```bash
cd c:\xampp\htdocs\eko
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the `.env.example` file to `.env`:

```bash
copy .env.example .env
```

Edit `.env` file and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_business
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Create Database

Create a MySQL database named `laravel_business`:

```sql
CREATE DATABASE laravel_business;
```

### 6. Run Migrations

```bash
php artisan migrate
```

### 7. Seed Demo Data

```bash
php artisan db:seed
```

This will create demo accounts:
- **Admin:** admin@test.com / password
- **Staff:** staff@test.com / password
- **User:** user@test.com / password

### 8. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 🔐 Demo Accounts

After seeding, you can login with:

| Role  | Email              | Password |
|-------|-------------------|----------|
| Admin | admin@test.com    | password |
| Staff | staff@test.com    | password |
| User  | user@test.com     | password |

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/                    # API Controllers
│   │   ├── AuthController.php     # Authentication
│   │   ├── DashboardController.php # Role-based dashboards
│   │   ├── AppointmentController.php
│   │   ├── ChatController.php     # Chat with AJAX polling
│   │   ├── QuestionnaireController.php
│   │   ├── UserController.php     # User management
│   │   └── ExportController.php   # PDF/Excel exports
│   ├── Middleware/
│   │   └── RoleMiddleware.php     # Role-based access control
│   └── Kernel.php
├── Models/
│   ├── User.php
│   ├── Appointment.php
│   ├── Conversation.php
│   ├── Message.php
│   ├── Questionnaire.php
│   └── QuestionnaireAnswer.php
├── Exports/                        # Excel export classes
└── Providers/

database/
├── migrations/                     # Database schema
└── seeders/                        # Demo data seeders

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php          # Main layout
    ├── auth/                       # Login & Register
    ├── dashboard/                  # Role-specific dashboards
    ├── appointments/               # Appointment views
    ├── chat/                       # Chat interface with AJAX
    ├── questionnaires/             # Questionnaire system
    ├── users/                      # User management
    └── exports/                    # PDF templates

routes/
├── web.php                         # Web routes
└── api.php                         # API routes
```

## 🎨 Features by Role

### User Role
- Book appointments
- View their appointments
- Start chat conversations with Staff/Admin
- Take questionnaires
- View their results

### Staff Role
- View assigned appointments
- Approve/reject appointments
- Chat with users
- View questionnaire results

### Admin Role
- Full user management (CRUD)
- Manage all appointments
- Create questionnaires
- View all results
- Export data to PDF/Excel
- Access to all features

## 💬 Chat System Details

The chat system uses **AJAX polling** instead of WebSockets, making it:
- ✅ Compatible with shared hosting
- ✅ No external services required (no Pusher/Firebase)
- ✅ No queue workers needed
- ✅ Production-ready and stable

**How it works:**
1. JavaScript polls `/chat/{conversation}/messages?after={lastMessageId}` every 2 seconds
2. Backend returns new messages since the last ID
3. Messages are automatically indexed by `created_at` for performance
4. Auto-scroll to latest messages

## 📊 Database Schema

### Users Table
- id, name, email, password, role, timestamps

### Appointments Table
- id, user_id, staff_id, date, time, status, notes, timestamps
- Indexed: date, time, status, user_id, staff_id

### Conversations Table
- id, user_id, staff_id, timestamps
- Indexed: user_id, staff_id, updated_at

### Messages Table
- id, conversation_id, sender_id, sender_type, message, is_read, timestamps
- Indexed: conversation_id, sender_id, created_at

### Questionnaires Table
- id, title, description, questions (JSON), is_active, timestamps

### Questionnaire Answers Table
- id, questionnaire_id, user_id, answers (JSON), score, timestamps

## 🔌 API Endpoints

All API endpoints require authentication via Laravel Sanctum.

### Authentication
```
GET  /api/user                     # Get authenticated user
```

### Appointments
```
GET    /api/appointments           # List appointments
POST   /api/appointments           # Create appointment
GET    /api/appointments/{id}      # Show appointment
PUT    /api/appointments/{id}      # Update appointment
DELETE /api/appointments/{id}      # Delete appointment
```

### Chat
```
GET  /api/chat/conversations                      # List conversations
POST /api/chat/conversations                      # Create conversation
GET  /api/chat/conversations/{id}/messages        # Get messages
POST /api/chat/conversations/{id}/messages        # Send message
```

## 📤 Export Features

### PDF Export
- Appointments report
- Questionnaire results

### Excel Export
- Appointments data
- Questionnaire results with scores

Access via Admin Dashboard or routes:
```
GET /exports/appointments/pdf
GET /exports/appointments/excel
GET /exports/questionnaire/{id}/pdf
GET /exports/questionnaire/{id}/excel
```

## 🔒 Security Features

- CSRF protection on all forms
- Password hashing with bcrypt
- Role-based middleware
- SQL injection prevention via Eloquent ORM
- XSS protection via Blade templating
- Input validation on all forms
- Authorization checks in controllers

## 🚀 Deployment to Shared Hosting

This application is specifically designed for shared hosting:

1. **Upload files** to your hosting directory
2. **Point domain** to `/public` directory
3. **Import database** and run migrations
4. **Configure .env** with production settings
5. **Set permissions** on `storage` and `bootstrap/cache` (755/777)

No special requirements:
- ❌ No WebSocket server needed
- ❌ No queue workers required
- ❌ No Redis/Memcached required
- ✅ Works with standard PHP/MySQL hosting

## 🧪 Testing

Run migrations and seeders in a test environment:

```bash
php artisan migrate:fresh --seed
```

## 📝 Customization

### Adding New Roles
Edit `app/Models/User.php` and add role methods:
```php
public function isCustomRole(): bool
{
    return $this->role === 'custom';
}
```

### Modifying Chat Polling Interval
Edit `resources/views/chat/show.blade.php`:
```javascript
setTimeout(pollMessages, 2000); // Change 2000 to desired ms
```

### Custom Questionnaire Scoring
Edit `app/Models/Questionnaire.php` `calculateScore()` method.

## 🐛 Troubleshooting

### Database Connection Error
- Check `.env` database credentials
- Ensure MySQL is running
- Verify database exists

### Chat Not Updating
- Check browser console for JavaScript errors
- Verify CSRF token is present in meta tags
- Check network tab for polling requests

### PDF Export Blank
- Clear cache: `php artisan cache:clear`
- Check file permissions on `storage/`

## 📚 Documentation Links

- [Laravel 10 Documentation](https://laravel.com/docs/10.x)
- [Laravel Sanctum](https://laravel.com/docs/10.x/sanctum)
- [DomPDF Documentation](https://github.com/barryvdh/laravel-dompdf)
- [Laravel Excel](https://laravel-excel.com/)

## 🎓 Learning Resources

This project demonstrates:
- MVC architecture
- RESTful API design
- Role-based access control
- AJAX polling for real-time features
- Database relationships
- Form validation
- Export functionality
- Blade templating

## 📄 License

This project is open-source and available for portfolio and educational purposes.

## 👤 Author

Built with Laravel 10 as a comprehensive business application demo.

## 🤝 Contributing

This is a portfolio/demo project. Feel free to fork and customize for your needs.

## ⭐ Support

If you find this project helpful, please consider giving it a star!

---

**Note:** This application is production-ready but should be reviewed and customized according to your specific security and business requirements before deploying to a live environment.
