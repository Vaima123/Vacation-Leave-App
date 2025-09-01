# University Leave Application System - Documentation

## 1. Project Overview

The University Leave Application System is a web-based application built with Laravel PHP framework that manages leave applications for university staff. The system provides a streamlined workflow for submitting, processing, and approving vacation leave requests with multiple approval stages.

### Key Features

- **Public Access**: Employees can access the system using their employee number without requiring login
- **Multi-stage Approval Workflow**: MA → HOD → Dean → VC → MA Final Review
- **Comprehensive Employee Management**: Detailed employee profiles with personal, contact, employment, and academic information
- **Document Management**: PDF upload capabilities for work coverage and vacation period documents
- **Travel Information**: Detailed tracking of overseas travel during leave periods
- **Dashboard Views**: Role-specific dashboards for MA, HOD, Dean, and VC
- **Process State Tracking**: Detailed tracking of application status through each stage

## 2. Application Architecture

### 2.1 Technology Stack

- **Backend**: Laravel 10+ PHP Framework
- **Frontend**: Blade Templates with Bootstrap 5
- **Database**: MySQL (default) or SQLite
- **Authentication**: Custom employee-based authentication (no user login required)

### 2.2 System Components

```
├── app/
│   ├── Console/              # Custom commands
│   ├── Http/
│   │   ├── Controllers/      # Application controllers
│   │   └── Middleware/       # Custom middleware
│   ├── Models/               # Eloquent models
│   ├── Services/             # Business logic services
│   └── Providers/            # Service providers
├── database/
│   ├── migrations/           # Database schema migrations
│   └── seeders/              # Test data seeders
├── resources/
│   ├── views/                # Blade templates
│   └── lang/                 # Language files
├── routes/                   # Route definitions
├── public/                   # Public assets and entry point
└── storage/                  # File storage (PDF uploads)
```

## 3. Key Components

### 3.1 Models

#### Employee Model
Represents university staff members with comprehensive profile information:
- Personal details (name, DOB, gender, ID numbers)
- Contact information (phone, email, emergency contacts)
- Address information (current, permanent, city, country)
- Employment details (designation, department, faculty, salary)
- Academic/professional information (qualifications, specializations)
- Bank information (account details)
- Additional information (notes, status)

#### VacationLeave Model
Represents leave applications with the following key attributes:
- Reference number for tracking
- Employee information
- Leave type and duration
- Travel details for overseas trips
- Approval workflow status tracking
- Process state management

#### VacationLeaveTravel Model
Represents overseas travel details associated with leave applications:
- Country of travel
- Date/time of travel
- Multiple travel entries per leave application

### 3.2 Controllers

#### PublicLeaveController
Handles public access to the leave application system:
- Create new leave applications
- View existing applications
- Edit draft applications
- No authentication required

#### MaDashboardController
Manages MA (Manager Assistant) functionality:
- Dashboard with statistics and managed employees
- Leave application processing
- Employee information management
- Export capabilities

#### HodDashboardController
Manages HOD (Head of Department) functionality:
- Dashboard for department-level oversight
- Leave application processing for department employees
- Employee information management

#### DeanDashboardController
Manages Dean functionality:
- Dashboard for faculty-level oversight
- Leave application processing for faculty employees
- Employee information management

#### VcDashboardController
Manages VC (Vice Chancellor) functionality:
- Dashboard for university-wide oversight
- Final approval of leave applications
- Employee information management

### 3.3 Services

#### ProcessStateService
Manages the leave application workflow process states:
- Editing
- Process in MA
- Returned for Edit
- HOD Process
- Dean Process
- VC Approval
- MA Final Edit
- MA Finalize

## 4. Leave Application Workflow

### 4.1 Process States

1. **Editing**: Applicant is creating or modifying the application
2. **Process in MA**: Application submitted and being reviewed by Manager Assistant
3. **Returned for Edit**: Application sent back to applicant for corrections
4. **HOD Process**: Application being reviewed by Head of Department
5. **Dean Process**: Application being reviewed by Dean
6. **VC Approval**: Application being reviewed by Vice Chancellor
7. **MA Final Edit**: Application returned to MA for final adjustments
8. **MA Finalize**: Application finalized and ready for processing

### 4.2 Approval Path

The standard approval workflow follows this path:
```
Applicant → MA → HOD → Dean → VC → MA Final Review
```

Special cases:
- HOD applicants skip HOD approval
- Dean applicants skip Dean approval
- MA applicants follow the full path

## 5. User Roles and Permissions

### 5.1 Role-Based Access Control

| Role | Access Level | Permissions |
|------|--------------|-------------|
| **Applicant** | Personal applications only | View and create own leave applications |
| **MA (Manager Assistant)** | Assigned employees | Process leave applications, manage employee data |
| **HOD (Head of Department)** | Department employees | Process leave applications, manage department data |
| **Dean** | Faculty employees | Process leave applications, manage faculty data |
| **VC (Vice Chancellor)** | All employees | Final approval of leave applications |

### 5.2 Employee Management

Each administrative role can:
- View employee information within their scope
- Update employee details
- Process leave applications for their employees
- Export data for reporting

## 6. Database Structure

### 6.1 Key Tables

#### employees
Stores comprehensive employee information:
- Personal details (name, DOB, gender)
- Contact information (phone, email)
- Address details (current, permanent)
- Employment information (designation, department, faculty)
- Academic details (qualifications, specializations)
- Bank information
- Management relationships (assign_ma_user_id)

#### vacation_leave_requests
Main table for leave applications:
- Reference number
- Employee information
- Leave details (type, dates, duration)
- Approval workflow status
- Process state tracking
- Document paths (PDF uploads)

#### vacation_leave_travels
Overseas travel details:
- Country of travel
- Date/time of travel
- Relationship to leave request

#### countries
Reference table for country selection in travel forms.

### 6.2 Migration Approach

The system uses Laravel migrations for database schema management:
- Timestamp-based migration files
- Proper foreign key relationships
- Comprehensive field definitions

## 7. API Routes and Endpoints

### 7.1 Public Access Routes

```
GET  /leaves/{employeeNo}              # View employee's leave applications
GET  /leaves/{employeeNo}/create       # Create new leave application
POST /leaves/{employeeNo}              # Submit leave application
GET  /leaves/{employeeNo}/requests/{id} # View specific leave application
GET  /leaves/{employeeNo}/drafts/{id}/edit # Edit draft application
PUT  /leaves/{employeeNo}/drafts/{id}  # Update draft application
```

### 7.2 MA Dashboard Routes

```
GET  /MADashboard/                     # MA dashboard
GET  /MADashboard/applications/{id}    # View specific application
POST /MADashboard/applications/{id}/process # Process application
POST /MADashboard/applications/{id}/final-review # Final review
GET  /MADashboard/personal             # MA's personal leave applications
GET  /MADashboard/export               # Export data
GET  /MADashboard/employees/{employeeNo} # View employee info
PUT  /MADashboard/employees/{employeeNo} # Update employee info
```

### 7.3 HOD Dashboard Routes

```
GET  /HODDashboard/                    # HOD dashboard
GET  /HODDashboard/applications/{id}   # View specific application
POST /HODDashboard/applications/{id}/process # Process application
GET  /HODDashboard/export              # Export data
GET  /HODDashboard/employees/{employeeNo} # View employee info
PUT  /HODDashboard/employees/{employeeNo} # Update employee info
```

### 7.4 Dean Dashboard Routes

```
GET  /DeanDashboard/                   # Dean dashboard
GET  /DeanDashboard/applications/{id}  # View specific application
POST /DeanDashboard/applications/{id}/process # Process application
GET  /DeanDashboard/export             # Export data
GET  /DeanDashboard/employees/{employeeNo} # View employee info
PUT  /DeanDashboard/employees/{employeeNo} # Update employee info
```

### 7.5 VC Dashboard Routes

```
GET  /VCDashboard/                     # VC dashboard
GET  /VCDashboard/applications/{id}   # View specific application
POST /VCDashboard/applications/{id}/process # Process application
GET  /VCDashboard/export               # Export data
GET  /VCDashboard/employees/{employeeNo} # View employee info
PUT  /VCDashboard/employees/{employeeNo} # Update employee info
```

## 8. Installation and Setup

### 8.1 System Requirements

- PHP 8.1 or higher
- MySQL 5.7+ or SQLite 3.8.8+
- Composer
- Node.js and NPM (for frontend assets)

### 8.2 Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd university-leave-app
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   - Update .env with database credentials
   - Run migrations:
   ```bash
   php artisan migrate
   ```

5. **Seed database (optional)**
   ```bash
   php artisan db:seed
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

### 8.3 Configuration

Key configuration files:
- `.env`: Database and application settings
- `config/database.php`: Database connection settings
- `config/logging.php`: Logging configuration
- `config/mail.php`: Email settings

## 9. Troubleshooting and Common Issues

### 9.1 Database Issues

**Migration Conflicts**: If you encounter migration conflicts:
```bash
php artisan migrate:fresh
```

**Foreign Key Constraints**: Ensure tables are dropped in correct order:
```bash
php artisan db:reset-seed
```

### 9.2 File Upload Issues

**PDF Upload Problems**:
- Check file size limits in php.ini
- Verify storage permissions
- Ensure public disk is linked:
```bash
php artisan storage:link
```

### 9.3 Authentication Issues

**Public Access Not Working**:
- Verify routes are not commented out
- Check employee number validation
- Ensure database contains test employees

## 10. Development Guidelines

### 10.1 Code Structure

Follow Laravel conventions:
- Controllers in `app/Http/Controllers/`
- Models in `app/Models/`
- Views in `resources/views/`
- Migrations in `database/migrations/`

### 10.2 Database Changes

When modifying the database:
1. Create new migration files
2. Test locally
3. Run migrations in order
4. Update seeders if needed

### 10.3 Frontend Development

- Use Bootstrap 5 classes
- Maintain responsive design
- Follow existing CSS patterns
- Update views in `resources/views/`

## 11. Future Enhancements

### 11.1 Planned Features

- Email notifications for workflow updates
- Advanced reporting and analytics
- Mobile-responsive design improvements
- Multi-language support
- API for external integrations

### 11.2 Technical Improvements

- Replace hardcoded employee numbers with proper authentication
- Implement comprehensive logging system
- Add unit and feature tests
- Optimize database queries
- Implement caching for performance

## 12. Support and Maintenance

### 12.1 Regular Maintenance Tasks

- Database backups
- Log file rotation
- Security updates
- Performance monitoring
- User access reviews

### 12.2 Support Resources

- Application logs in `storage/logs/`
- Database schema documentation
- User guides and training materials
- Technical contact information