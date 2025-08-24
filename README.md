# SEGHANA - Skills Enhancement Ghana System

A comprehensive web-based management system for Skills Enhancement Ghana, designed to manage learners, training programs, hubs, and administrative functions.

## 🚀 Features

### Core Functionality
- **Multi-role Authentication System** - Admin, Hub Manager, Training Manager, Finance, M&E, Procurement, Private Sector, Project Manager, and Learner roles
- **Learner Management** - Registration, status tracking, course enrollment
- **Hub Management** - Training hub administration and coordination
- **Course Management** - Training program administration
- **Attendance Tracking** - Daily attendance monitoring
- **Portfolio Management** - File upload and management system
- **Reporting System** - Comprehensive analytics and reports
- **User Management** - Role-based access control

### User Roles & Permissions
- **Admin** - Full system access and control
- **Hub Manager** - Hub-specific learner and course management
- **Training Manager** - Training program oversight
- **Finance** - Financial reporting and stipend management
- **Monitoring & Evaluation** - Data analysis and reporting
- **Procurement** - Procurement-related learner tracking
- **Private Sector** - Private sector learner management
- **Project Manager** - Project oversight and reporting
- **Learner** - Self-service portal access

## 🛠️ Technology Stack

- **Backend**: PHP 8.2+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Tailwind CSS
- **Icons**: Font Awesome 6
- **Charts**: Chart.js
- **Server**: XAMPP (Apache + MySQL)

## 📋 Prerequisites

- XAMPP (or similar local server stack)
- PHP 8.2 or higher
- MySQL 5.7 or higher
- Modern web browser

## 🚀 Installation & Setup

### 1. Clone/Download the Project
```bash
# Download and extract to your XAMPP htdocs folder
# Example: C:\xampp\htdocs\se-ghana\
```

### 2. Database Setup
1. **Start XAMPP** and ensure Apache and MySQL are running
2. **Open phpMyAdmin** (http://localhost/phpmyadmin)
3. **Create a new database** named `se-ghana`
4. **Import the SQL file**:
   - Use the `se-ghana-fixed.sql` file (recommended)
   - Or use the original `.sql` file if you prefer

### 3. Database Configuration
1. **Edit** `config/db.php`
2. **Update database credentials** if needed:
   ```php
   $host = "localhost";
   $db   = "se-ghana";
   $user = "root";
   $pass = "";
   ```

### 4. Access the System
1. **Open your browser** and navigate to:
   ```
   http://localhost/se-ghana/
   ```

## 🔐 Default Login Credentials

### Admin Account (Hardcoded in PHP)
- **Email**: unlimitedstar@seghana.net
- **Password**: BrianDollar12....
- **Role**: Admin
- **Status**: ✅ Hardcoded in system (no database dependency)
- **Features**: 
  - Full system access, can query all database data
  - **Role Switching**: Can access any role dashboard (Hub Manager, Training Manager, Private Sector, Learner)
  - **Master Dashboard**: Comprehensive system overview with role-specific views
  - **Testing Capability**: Test all role functionalities without creating separate accounts

### Creating New Accounts
- **Learners**: Use the registration form on the landing page
- **Staff**: Admin can create new staff accounts through the dashboard

## 📁 Project Structure

```
se-ghana/
├── assets/                 # CSS, JS, and image files
├── auth/                   # Authentication files
│   ├── login.php          # Login system (with hardcoded admin)
│   ├── register.php       # Learner registration
│   └── logout.php         # Logout functionality
├── config/                 # Configuration files
│   └── db.php             # Database connection
├── includes/               # PHP includes and functions
│   ├── auth.php           # Authentication helpers
│   ├── roles.php          # Role management
│   ├── header.php         # Header template
│   └── sidebar.php        # Sidebar template
├── pages/                  # Main application pages
│   ├── dashboard.php      # Main dashboard
│   ├── learners/          # Learner management
│   ├── courses/           # Course management
│   ├── hubs/              # Hub management
│   ├── attendance/        # Attendance tracking
│   ├── portfolios/        # Portfolio management
│   ├── reports/           # Reporting system
│   ├── users/             # User management
│   └── settings/          # System settings
├── index.php              # Landing page
├── se-ghana-fixed.sql     # Fixed database schema
└── README.md              # This file
```

## 🔧 System Features

### Landing Page
- Modern, responsive design with Tailwind CSS
- Clear navigation for learners and staff
- Course information and system overview
- Professional branding with SEGHANA colors

### Registration System
- Comprehensive learner registration form
- File upload support (Ghana Card, passport photo)
- Validation and error handling
- Automatic learner status creation

### Dashboard System
- Role-based dashboard views
- Real-time metrics and statistics
- Interactive charts and visualizations
- Quick action buttons
- Responsive sidebar navigation

### Authentication System
- **Hardcoded Admin Login** - Reliable admin access without database dependency
- **Role Switching System** - Admin can switch between all roles to test their dashboards
- **Dual Login System** - Staff vs Learner authentication
- **Role-based Access Control** - Permission-based navigation
- **Session Management** - Secure session handling
- **Secure Password Handling** - Bcrypt encryption for database users

## 🎨 Design Features

### Color Scheme
- **Primary**: SEGHANA Orange (#FF6B35)
- **Secondary**: White and Gray tones
- **Accent**: Blue, Green, Purple for metrics

### UI/UX Features
- **Responsive Design** - Works on all device sizes
- **Modern Interface** - Clean, professional appearance
- **Interactive Elements** - Hover effects and transitions
- **Icon Integration** - Font Awesome icons throughout
- **Card-based Layout** - Organized information display

## 📊 Database Schema

### Core Tables
- `users` - Staff user accounts
- `learners` - Learner profiles and information
- `roles` - User role definitions
- `permissions` - System permissions
- `role_permissions` - Role-permission mappings
- `hubs` - Training hub information
- `courses` - Training course details
- `learner_status` - Learner progress tracking
- `attendance` - Daily attendance records
- `portfolios` - Learner portfolio files
- `stipends` - Financial stipend management

### Views
- `learner_details` - Comprehensive learner information
- `attendance_summary` - Attendance statistics
- `stipend_summary` - Financial summaries

## 🔒 Security Features

- **Hardcoded Admin Access** - Reliable admin login without database dependency
- **Password Hashing** - Bcrypt password encryption for database users
- **Session Management** - Secure session handling
- **SQL Injection Prevention** - Prepared statements
- **XSS Protection** - Output escaping
- **Role-based Access Control** - Permission-based navigation
- **CSRF Protection** - Form security tokens

## 🚀 Getting Started

### For Learners
1. Visit the landing page
2. Click "Register as Learner"
3. Fill out the registration form
4. Upload required documents
5. Submit and wait for approval
6. Login with your credentials

### For Staff
1. Contact system administrator for account creation
2. Login with your assigned credentials
3. Select your role during login
4. Access role-specific dashboard features

### For Administrators
1. **Use hardcoded admin credentials** (always available)
2. Access full system functionality
3. Create and manage user accounts
4. Monitor system statistics
5. Generate reports and analytics
6. **Switch between roles** to test all system functionalities

## 🐛 Troubleshooting

### Common Issues

#### Database Connection Error
- Verify XAMPP is running
- Check database credentials in `config/db.php`
- Ensure database `se-ghana` exists

#### Admin Login Issues
- **Admin login is hardcoded** - no database dependency
- Use exact credentials: `unlimitedstar@seghana.net` / `BrianDollar12....`
- Select "Admin" role during login
- If still having issues, check PHP error logs

#### Registration Form Not Displaying
- Check file permissions
- Verify PHP error reporting
- Check browser console for JavaScript errors

#### Login Issues (Non-Admin)
- Verify email and password
- Check role selection for staff
- Ensure account is active

#### File Upload Errors
- Check file size limits
- Verify upload directory permissions
- Check PHP upload settings

### Error Logs
- Check XAMPP error logs
- Enable PHP error reporting
- Monitor browser console

## 🔄 Updates & Maintenance

### Regular Maintenance
- Monitor system performance
- Review user accounts and permissions
- Backup database regularly
- Update system security patches

### System Updates
- Backup before updates
- Test in development environment
- Update database schema if needed
- Verify all functionality works

## 📞 Support

For technical support or questions:
- **Email**: admin@seghana.net
- **System**: Use the built-in help system
- **Documentation**: Refer to this README

## 📄 License

This system is developed for Skills Enhancement Ghana (SEGHANA) and is proprietary software.

## 🎯 Future Enhancements

- Mobile application development
- Advanced analytics and reporting
- Integration with external systems
- Enhanced security features
- Performance optimization
- Multi-language support

---

**SEGHANA System** - Empowering Ghana's youth with practical skills for sustainable development.

*Last updated: August 2025*
