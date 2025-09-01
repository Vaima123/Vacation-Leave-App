# University Leave Application System - Entity Relationship Diagram

## Database Schema

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        timestamp email_verified_at
        string password
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    employees {
        bigint id PK
        string employee_id UK
        string full_name
        string designation
        string department
        string faculty
        string email UK
        string mobile_number
        string category
        string password
        timestamp created_at
        timestamp updated_at
    }

    countries {
        bigint id PK
        string name UK
        timestamp created_at
        timestamp updated_at
    }

    leaves {
        bigint id PK
        bigint employee_id FK
        string applicant_name
        string designation
        string department
        string faculty
        string email
        string mobile
        string category
        string leave_type
        date commencement_date
        date completion_date
        int duration_months
        int duration_days
        boolean falls_within_vacation_period
        text purpose_remarks
        text previous_leave_records
        string teaching_cover_person
        string administrative_cover_person
        string other_cover_person
        string work_coverage_pdf
        timestamp applicant_declaration_date
        string ma_status
        text ma_remarks
        timestamp ma_date
        string ma_signature_name
        boolean ma_can_edit_applicant_data
        string hod_status
        text hod_remarks
        timestamp hod_date
        string hod_signature_name
        string dean_status
        text dean_remarks
        timestamp dean_date
        string dean_signature_name
        string vc_status
        text vc_remarks
        timestamp vc_date
        string vc_signature_name
        string ma_final_review_status
        text ma_final_review_remarks
        timestamp ma_final_review_date
        timestamp created_at
        timestamp updated_at
    }

    leave_travels {
        bigint id PK
        bigint leave_id FK
        string country
        datetime from_datetime
        datetime to_datetime
        timestamp created_at
        timestamp updated_at
    }

    cache {
        string key PK
        text value
        timestamp expiration
    }

    jobs {
        bigint id PK
        string queue
        longtext payload
        tinyint attempts
        bigint reserved_at
        bigint available_at
        bigint created_at
    }

    %% Relationships
    employees ||--o{ leaves : "submits"
    leaves ||--o{ leave_travels : "has"
    countries ||--o{ leave_travels : "referenced_by"

    %% Notes
    %% users table: Laravel default authentication
    %% employees table: Custom employee authentication
    %% countries table: Reference data for travel destinations
    %% leaves table: Main leave applications with approval workflow
    %% leave_travels table: Multiple overseas travel entries per leave
    %% cache table: Laravel cache system
    %% jobs table: Laravel queue system
```

## Key Relationships

### 1. **Employee → Leave** (One-to-Many)
- One employee can submit multiple leave applications
- Each leave application belongs to one employee

### 2. **Leave → LeaveTravel** (One-to-Many)
- One leave application can have multiple overseas travel entries
- Each travel entry belongs to one leave application

### 3. **Country → LeaveTravel** (One-to-Many)
- One country can be referenced by multiple travel entries
- Each travel entry references one country

## Approval Workflow

```
Employee (Applicant) → MA → HOD → Dean → VC → MA (Final Review)
```

### Status Fields in `leaves` table:
- `ma_status`: pending, reviewed, rejected_by_ma
- `hod_status`: pending, recommended, not_recommended, skipped
- `dean_status`: pending, recommended, not_recommended, skipped
- `vc_status`: pending, approved, not_approved
- `ma_final_review_status`: pending, acknowledged

## File Storage

- `work_coverage_pdf`: Stores path to uploaded PDF files
- Files stored in: `storage/app/public/work_coverage_pdfs/`

## Authentication

- **Users**: Laravel default authentication (if used)
- **Employees**: Custom authentication for university staff
- **Guards**: 'employee' guard for leave application system 