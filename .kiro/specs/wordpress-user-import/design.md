# Design Document

## Overview

The WordPress User Import feature allows administrators to bulk import users from WordPress by uploading a JSON file. The system will parse the WordPress user data, handle missing fields intelligently, generate secure passwords, and provide detailed feedback on the import process.

## Architecture

### Component Structure

```
Settings Component (Livewire)
    ├── File Upload Handler
    ├── JSON Parser
    ├── User Importer Service
    │   ├── Data Validator
    │   ├── Password Generator
    │   ├── User Creator
    │   └── Import Reporter
    └── UI Feedback System
```

### Data Flow

1. Administrator uploads JSON file via Settings page
2. Livewire component receives file and validates format
3. JSON Parser extracts user data array
4. User Importer Service processes each user:
   - Validates data
   - Checks for duplicates
   - Generates password
   - Creates user record
5. Import Reporter collects results
6. UI displays summary and detailed report

## Components and Interfaces

### 1. Settings Component Enhancement

**File:** `app/Livewire/Admin/Settings.php`

**New Properties:**
```php
public $importFile;
public $importResults = null;
public $previewMode = false;
public $previewData = [];
```

**New Methods:**
```php
public function importUsers()
public function previewImport()
public function downloadReport()
public function resetImport()
```

### 2. WordPress User Importer Service

**File:** `app/Services/WordPressUserImporter.php`

**Interface:**
```php
class WordPressUserImporter
{
    public function import(array $users, bool $preview = false): ImportResult
    public function validateJsonStructure(string $json): bool
    public function parseUserData(array $wpUser): array
    public function generateSecurePassword(): string
    public function checkDuplicate(string $email, ?string $phone): bool
}
```

### 3. Import Result DTO

**File:** `app/DTOs/ImportResult.php`

**Structure:**
```php
class ImportResult
{
    public int $total;
    public int $successful;
    public int $failed;
    public int $skipped;
    public array $errors;
    public array $details;
}
```

## Data Models

### User Model Enhancement

No changes needed to the User model structure. The existing fields are sufficient:
- `name` (string)
- `family` (string)
- `email` (string, unique)
- `phone` (string, nullable, unique)
- `password` (string, hashed)
- `role` (string, default: 'user')

### WordPress JSON Structure

**Input Format:**
```json
[
  {
    "id": 12,
    "full_name": "Meraj Bighamian",
    "phone": "09121234567",
    "email": "meraj@example.com",
    "password": "$P$Bz7H1k...."
  }
]
```

**Field Mapping:**
- `full_name` → Split into `name` and `family`
- `email` → `email` (required)
- `phone` → `phone` (optional)
- `password` → Ignored, generate new password

### Data Transformation Rules

1. **Full Name Processing:**
   - If `full_name` exists: Split by space, first part = name, rest = family
   - If `full_name` is empty: Extract name from email (part before @)
   - If only one word in full_name: Use as name, family = empty string

2. **Phone Processing:**
   - If phone exists: Validate Iranian phone format (09xxxxxxxxx)
   - If phone is empty/null: Set to null
   - If phone is invalid: Log error and skip user

3. **Email Processing:**
   - Required field
   - Must be valid email format
   - Must be unique in database

4. **Password Generation:**
   - Length: 12 characters minimum
   - Include: uppercase, lowercase, numbers, special characters
   - Use Laravel's `Str::random()` with custom character set

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: JSON Validation Completeness
*For any* uploaded file, if the file is not valid JSON format, then the system should reject it and display an error message before attempting to parse user data.
**Validates: Requirements 1.2**

### Property 2: Duplicate Prevention
*For any* user in the import data, if a user with the same email already exists in the database, then that user should be skipped and counted in the skipped users report.
**Validates: Requirements 5.1, 5.3**

### Property 3: Password Security
*For any* generated password, the password should contain at least one uppercase letter, one lowercase letter, one number, and one special character, and be at least 12 characters long.
**Validates: Requirements 3.2, 3.3**

### Property 4: Name Extraction Consistency
*For any* user entry without full_name, extracting the name from the email address should always produce a non-empty name field.
**Validates: Requirements 2.2**

### Property 5: Transaction Atomicity
*For any* import operation, if any critical error occurs during processing, then all database changes should be rolled back and no partial data should be saved.
**Validates: Requirements 6.2**

### Property 6: Role Assignment Consistency
*For any* imported user, the assigned role should always be "user" and never "admin".
**Validates: Requirements 7.1, 7.2**

### Property 7: Import Report Completeness
*For any* import operation, the sum of successful + failed + skipped users should equal the total number of users in the input JSON.
**Validates: Requirements 4.1, 4.2, 4.3, 4.4**

## Error Handling

### Validation Errors

1. **Invalid JSON Format:**
   - Error Message: "فایل آپلود شده فرمت JSON معتبری ندارد"
   - Action: Reject upload, display error

2. **File Too Large:**
   - Error Message: "حجم فایل نباید بیشتر از 5 مگابایت باشد"
   - Action: Reject upload, display error

3. **Missing Required Fields:**
   - Error Message: "فیلد email برای کاربر {index} الزامی است"
   - Action: Skip user, log in report

4. **Invalid Email Format:**
   - Error Message: "ایمیل {email} فرمت معتبری ندارد"
   - Action: Skip user, log in report

### Runtime Errors

1. **Database Connection Error:**
   - Action: Rollback transaction, display error
   - Message: "خطا در اتصال به پایگاه داده"

2. **Duplicate Email:**
   - Action: Skip user, count as skipped
   - Message: "کاربر با ایمیل {email} قبلاً وجود دارد"

3. **Duplicate Phone:**
   - Action: Skip user, count as skipped
   - Message: "کاربر با شماره تلفن {phone} قبلاً وجود دارد"

## Testing Strategy

### Unit Tests

1. **JSON Parser Tests:**
   - Test valid JSON parsing
   - Test invalid JSON rejection
   - Test empty file handling

2. **Name Extraction Tests:**
   - Test full_name splitting
   - Test email-based name extraction
   - Test single-word names

3. **Password Generator Tests:**
   - Test password length
   - Test character variety
   - Test uniqueness

4. **Duplicate Detection Tests:**
   - Test email duplicate detection
   - Test phone duplicate detection
   - Test case-insensitive email matching

### Property-Based Tests

Property-based tests will be implemented using PHPUnit with custom generators to verify the correctness properties defined above. Each test will run a minimum of 100 iterations with randomly generated data.

**Test Configuration:**
- Framework: PHPUnit
- Iterations per test: 100
- Test data generators: Custom generators for user data, emails, phone numbers

**Property Test Tags:**
Each property-based test will be tagged with the format:
`@test Feature: wordpress-user-import, Property {number}: {property_text}`

### Integration Tests

1. **Full Import Flow:**
   - Upload valid JSON file
   - Verify all users created
   - Check password hashing
   - Verify role assignment

2. **Error Handling Flow:**
   - Upload invalid JSON
   - Verify error messages
   - Verify no data saved

3. **Duplicate Handling Flow:**
   - Create existing users
   - Import with duplicates
   - Verify skipped count
   - Verify existing data unchanged

## UI/UX Design

### Settings Page Enhancement

**New Section: "ورود کاربران از وردپرس"**

**Layout:**
```
┌─────────────────────────────────────────┐
│ ورود کاربران از وردپرس                 │
├─────────────────────────────────────────┤
│                                         │
│ [📁 انتخاب فایل JSON]                  │
│                                         │
│ ☐ حالت پیش‌نمایش (بدون ذخیره)         │
│                                         │
│ [آپلود و ورود کاربران]                │
│                                         │
│ ─────────────────────────────────────   │
│                                         │
│ نتایج ورود:                            │
│ ✓ موفق: 45                             │
│ ✗ ناموفق: 2                            │
│ ⊘ رد شده: 3                            │
│                                         │
│ [دانلود گزارش کامل]                    │
│                                         │
└─────────────────────────────────────────┘
```

**Interactive Elements:**

1. **File Upload:**
   - Drag & drop support
   - File type validation (JSON only)
   - Size validation (max 5MB)
   - Preview file name after selection

2. **Preview Checkbox:**
   - When checked: Validate and show results without saving
   - When unchecked: Perform actual import

3. **Import Button:**
   - Disabled until file selected
   - Loading state during processing
   - Success/error feedback

4. **Results Display:**
   - Color-coded statistics
   - Expandable error details
   - Download report button

### User Feedback

**Success Message:**
```
✓ ورود کاربران با موفقیت انجام شد
45 کاربر با موفقیت اضافه شدند
```

**Error Message:**
```
✗ خطا در ورود کاربران
فایل آپلود شده فرمت JSON معتبری ندارد
```

**Warning Message:**
```
⚠ ورود با هشدار انجام شد
45 کاربر اضافه شد، 3 کاربر به دلیل تکراری بودن رد شدند
```

## Security Considerations

1. **File Upload Security:**
   - Validate MIME type
   - Limit file size
   - Sanitize file content

2. **Password Security:**
   - Never store WordPress passwords
   - Generate strong random passwords
   - Use Laravel's bcrypt hashing

3. **Access Control:**
   - Only admin users can access import feature
   - Verify admin middleware on route

4. **Data Validation:**
   - Validate all input data
   - Sanitize email and phone
   - Prevent SQL injection

5. **Transaction Safety:**
   - Use database transactions
   - Rollback on errors
   - Prevent partial imports

## Performance Considerations

1. **Batch Processing:**
   - Process users in chunks of 100
   - Prevent memory overflow
   - Show progress indicator

2. **Database Optimization:**
   - Use bulk insert where possible
   - Index email and phone fields
   - Optimize duplicate checks

3. **File Handling:**
   - Stream large files
   - Don't load entire file in memory
   - Clean up temporary files

## Implementation Notes

1. **Livewire File Upload:**
   - Use `WithFileUploads` trait
   - Temporary file storage
   - Validate before processing

2. **JSON Processing:**
   - Use `json_decode()` with error handling
   - Validate structure before iteration
   - Handle malformed JSON gracefully

3. **Password Generation:**
   - Use `Illuminate\Support\Str::random()`
   - Custom character set for complexity
   - Ensure uniqueness (though unlikely to collide)

4. **Report Generation:**
   - Store results in session
   - Generate CSV for download
   - Include timestamp and summary
