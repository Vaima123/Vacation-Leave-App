# Leave Application System - Troubleshooting Guide

## 🚨 Common Issues and Solutions

### 1. **Empty Leave Applications After Submission**

**Problem**: Leave applications appear empty when viewed after being filled and submitted.

**Root Causes & Solutions**:

#### A. **Database Issues**
```bash
# Check if data is actually being saved
php artisan tinker --execute="dd(\App\Models\Leave::first()->toArray());"

# Reset database and seed with test data
php artisan db:reset-seed
```

#### B. **Authentication Issues**
- **Check current user**: Ensure you're logged in as the correct user
- **Check user permissions**: Verify the user has the correct role/designation
- **Check session**: Clear session and re-login

#### C. **View Issues**
- **Clear view cache**: `php artisan view:clear`
- **Check debug info**: Enable debug mode in `.env` file
- **Check logs**: Review `storage/logs/laravel.log`

### 2. **"Call to undefined method middleware()" Error**

**Solution**: Fixed in base Controller class
```php
// app/Http/Controllers/Controller.php
abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
```

### 3. **"Call to a member function format() on null" Error**

**Solution**: Added null checks to all date fields in views
```php
// Before
{{ $leave->commencement_date->format('Y-m-d') }}

// After
{{ $leave->commencement_date ? $leave->commencement_date->format('Y-m-d') : 'N/A' }}
```

### 4. **Authentication Problems**

**Check Authentication**:
```bash
# Check current user
php artisan tinker --execute="dd(Auth::guard('employee')->user());"

# Check user roles
php artisan tinker --execute="dd(Auth::guard('employee')->user()->designation);"
```

### 5. **Database Connection Issues**

**Check Database**:
```bash
# Test database connection
php artisan tinker --execute="dd(DB::connection()->getPdo());"

# Check tables
php artisan tinker --execute="dd(DB::select('SHOW TABLES'));"
```

## 🔧 **Quick Fix Commands**

### **Complete System Reset**
```bash
# 1. Reset database and seed with test data
php artisan db:reset-seed

# 2. Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# 3. Restart the application
php artisan serve
```

### **Debug Mode**
```bash
# Enable debug mode in .env
APP_DEBUG=true

# Check logs
tail -f storage/logs/laravel.log
```

### **Test Data Verification**
```bash
# Check employees
php artisan tinker --execute="dd(\App\Models\Employee::all()->toArray());"

# Check leaves
php artisan tinker --execute="dd(\App\Models\Leave::with('employee')->get()->toArray());"
```

## 👥 **Test Accounts**

After running `php artisan db:reset-seed`, use these test accounts:

| Role | Email | Password | Employee ID |
|------|-------|----------|-------------|
| MA | john.doe@university.edu | password123 | EMP001 |
| HOD | jane.smith@university.edu | password123 | EMP002 |
| Dean | bob.wilson@university.edu | password123 | EMP003 |
| VC | alice.brown@university.edu | password123 | EMP004 |
| Applicant | charlie.davis@university.edu | password123 | EMP005 |

## 🔍 **Debugging Steps**

### **Step 1: Check Logs**
```bash
# View recent logs
tail -n 100 storage/logs/laravel.log

# Search for specific errors
grep "ERROR" storage/logs/laravel.log
```

### **Step 2: Check Database**
```bash
# Verify data exists
php artisan tinker --execute="echo 'Employees: ' . \App\Models\Employee::count(); echo 'Leaves: ' . \App\Models\Leave::count();"
```

### **Step 3: Check Authentication**
```bash
# Verify current user
php artisan tinker --execute="dd(Auth::guard('employee')->check() ? Auth::guard('employee')->user()->toArray() : 'Not authenticated');"
```

### **Step 4: Check Views**
```bash
# Clear view cache
php artisan view:clear

# Check if views are compiled
ls storage/framework/views/
```

## 🚀 **Performance Optimization**

### **Enable Caching**
```bash
# Cache routes
php artisan route:cache

# Cache config
php artisan config:cache

# Cache views
php artisan view:cache
```

### **Database Optimization**
```bash
# Add indexes to migrations
# Check slow queries in logs
# Optimize database queries
```

## 📝 **Logging Configuration**

### **Enable Detailed Logging**
```env
# .env file
LOG_LEVEL=debug
LOG_CHANNEL=daily
```

### **Custom Logging**
```php
// In controllers
Log::info('Debug message', ['data' => $data]);
Log::error('Error message', ['error' => $e->getMessage()]);
```

## 🔒 **Security Checklist**

- [ ] CSRF protection enabled
- [ ] Input validation implemented
- [ ] SQL injection prevention
- [ ] XSS protection
- [ ] Authentication middleware
- [ ] Role-based access control
- [ ] Secure password hashing

## 📞 **Support**

If issues persist:

1. **Check logs**: `storage/logs/laravel.log`
2. **Enable debug mode**: `APP_DEBUG=true` in `.env`
3. **Reset database**: `php artisan db:reset-seed`
4. **Clear caches**: All cache clear commands
5. **Check file permissions**: Ensure storage is writable

## 🎯 **Quick Test Workflow**

1. **Reset system**: `php artisan db:reset-seed`
2. **Login as MA**: john.doe@university.edu / password123
3. **Create leave application**: Fill form and submit
4. **View application**: Check if data displays correctly
5. **Test approval flow**: MA → HOD → Dean → VC
6. **Check logs**: Monitor for any errors

This should resolve the empty application issue and provide a fully functional leave management system. 