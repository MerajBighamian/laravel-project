# Design Document

## Overview

این سند طراحی راه‌حل برای رفع مشکلات داشبورد مدیریت را ارائه می‌دهد. هدف اصلی، اتصال صحیح داده‌های داینامیک از دیتابیس به view و رفع مشکلات موجود در نمایش اطلاعات است.

## Architecture

معماری فعلی بر اساس Laravel Livewire است که شامل:
- **Component Layer**: کامپوننت `Dashboard` که منطق بیزینس را مدیریت می‌کند
- **View Layer**: فایل Blade که UI را رندر می‌کند
- **Model Layer**: مدل‌های Eloquent برای تعامل با دیتابیس
- **Database Layer**: جداول MySQL/SQLite

### Current Issues:
1. View از متغیرهای کامپوننت استفاده نمی‌کند
2. داده‌های استاتیک به جای داینامیک نمایش داده می‌شوند
3. جدول pivot فاقد `updated_at` است
4. فرمت‌دهی تاریخ به شمسی انجام نمی‌شود

## Components and Interfaces

### 1. Dashboard Component (`app/Livewire/Admin/Dashboard.php`)

**Public Properties:**
- `$userCount`: تعداد کل کاربران
- `$courseCount`: تعداد کل دوره‌ها
- `$lessonCount`: تعداد کل درس‌ها
- `$recentUsers`: آرایه ۵ کاربر اخیر
- `$recentCourses`: آرایه ۵ دوره اخیر

**Methods:**
- `mount()`: بارگذاری اولیه داده‌ها
- `loadStats()`: خواندن آمار از دیتابیس

**Changes Needed:**
- اضافه کردن متد helper برای فرمت تاریخ شمسی
- بهبود error handling
- اضافه کردن eager loading برای بهینه‌سازی

### 2. View Template (`resources/views/livewire/admin/dashboard.blade.php`)

**Changes Needed:**
- جایگزینی داده‌های استاتیک با `{{ $variableName }}`
- اضافه کردن حلقه‌های `@foreach` برای نمایش لیست‌ها
- اضافه کردن `@forelse` برای مدیریت حالت خالی بودن
- استفاده از directives Blade برای فرمت‌دهی

### 3. Migration Fix

**File:** `database/migrations/2025_12_13_105430_create_course_user_table.php`

**Changes Needed:**
- اضافه کردن `updated_at` به جدول pivot
- تغییر `timestamp('created_at')` به `timestamps()`

## Data Models

### User Model
```php
- id
- name
- family
- email
- phone
- role
- created_at
- updated_at
```

**Relationships:**
- `courses()`: BelongsToMany با Course

**Accessors:**
- `full_name`: ترکیب name و family

### Course Model
```php
- id
- name
- slug
- description
- price
- created_at
- updated_at
```

**Relationships:**
- `lessons()`: HasMany با Lesson
- `users()`: BelongsToMany با User

**Accessors:**
- `formatted_price`: قیمت با فرمت تومان

### Lesson Model
```php
- id
- course_id
- name
- video_link
- description
- sort
- created_at
- updated_at
```

**Relationships:**
- `course()`: BelongsTo با Course

### CourseUser Pivot Model
```php
- id
- user_id
- course_id
- status (enum: active, inactive)
- created_at
- updated_at (needs to be added)
```

## Data Flow

1. **Component Mount:**
   ```
   User visits /admin/dashboard
   → Route calls Dashboard component
   → mount() method executes
   → loadStats() fetches data from DB
   → Properties populated
   → View rendered with data
   ```

2. **Stats Loading:**
   ```
   loadStats() called
   → User::count() → $userCount
   → Course::count() → $courseCount
   → Lesson::count() → $lessonCount
   → User::latest()->take(5)->get() → $recentUsers
   → Course::withCount('lessons')->latest()->take(5)->get() → $recentCourses
   ```

3. **View Rendering:**
   ```
   Blade template receives properties
   → Stats cards display counts
   → @forelse loops through recent data
   → Formats dates and prices
   → Displays in tables
   ```



## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property Reflection

بعد از بررسی اولیه، properties زیر را شناسایی کردیم. برخی properties که overlap داشتند یا redundant بودند، ترکیب شدند:

- Properties 1.1, 1.2, 1.3 می‌توانند در یک property جامع‌تر ترکیب شوند
- Properties 2.1, 3.1 الگوی مشابهی دارند (محدودیت ۵ آیتم)
- Properties 1.4, 2.4, 3.5, 5.1, 5.3 همگی درباره مدیریت حالت خالی هستند و می‌توانند ترکیب شوند

### Properties

**Property 1: Stats accuracy**
*For any* dashboard state, the displayed counts for users, courses, and lessons should exactly match the actual counts in the database
**Validates: Requirements 1.1, 1.2, 1.3**

**Property 2: Recent items limit**
*For any* dashboard load with N items in database (where N >= 5), the system should display exactly 5 most recent items ordered by creation date descending
**Validates: Requirements 2.1, 3.1**

**Property 3: User data completeness**
*For any* user displayed in the recent users table, the rendered output should contain the user's full name (name + family), email, role, and formatted creation date
**Validates: Requirements 2.2, 2.3**

**Property 4: Course data completeness**
*For any* course displayed in the recent courses table, the rendered output should contain the course title, description, actual lesson count from database, and formatted price with thousand separators and "تومان" suffix
**Validates: Requirements 3.2, 3.3, 3.4**

**Property 5: Date formatting consistency**
*For any* date displayed in the dashboard, the output should be in Persian (Jalali) calendar format
**Validates: Requirements 2.5**

**Property 6: Pivot timestamps integrity**
*For any* new record inserted into course_user pivot table, both created_at and updated_at timestamps should be populated with valid datetime values
**Validates: Requirements 4.3**

**Property 7: Error resilience**
*For any* database error during data loading, the system should log the error and display default values (zero for counts, empty arrays for lists) without throwing exceptions to the user
**Validates: Requirements 5.2**

**Property 8: Single load efficiency**
*For any* dashboard mount operation, the system should execute loadStats() exactly once and populate all properties in a single batch
**Validates: Requirements 5.4**

## Error Handling

### Database Errors
- Wrap all database queries in try-catch blocks
- Log errors using Laravel's Log facade
- Return default values (0 for counts, empty arrays for collections)
- Never expose database errors to end users

### Empty State Handling
- Use `@forelse` directive in Blade for lists
- Display appropriate Persian messages when no data exists
- Ensure zero counts don't break UI layout
- Maintain consistent styling for empty states

### Data Integrity
- Validate that relationships exist before accessing
- Use null coalescing operators for optional fields
- Ensure timestamps are always present in pivot tables
- Handle missing or malformed data gracefully

## Testing Strategy

### Unit Testing Approach

We will use PHPUnit (Laravel's default testing framework) for unit tests:

**Unit Test Coverage:**
- Test Dashboard component's `loadStats()` method with various database states
- Test empty database scenario (edge case from 1.4, 2.4, 3.5)
- Test Model accessors (`full_name`, `formatted_price`)
- Test that view renders without errors when properties are set
- Test error handling when database queries fail

**Example Unit Tests:**
```php
- test_dashboard_loads_correct_user_count()
- test_dashboard_handles_empty_database()
- test_user_full_name_accessor_combines_name_and_family()
- test_course_formatted_price_includes_thousand_separator()
```

### Property-Based Testing Approach

We will use **Pest with Pest Faker Plugin** for property-based testing in Laravel:

**Configuration:**
- Each property test should run minimum 100 iterations
- Use Pest's `dataset()` feature for generating random test data
- Tag each test with the property number from design doc

**Property Test Coverage:**
- Property 1: Generate random numbers of users/courses/lessons, verify counts match
- Property 2: Generate N items (N > 5), verify only 5 most recent shown
- Property 3: Generate random users, verify all fields present in output
- Property 4: Generate random courses with lessons, verify data completeness
- Property 5: Generate random dates, verify Persian format
- Property 6: Generate random pivot records, verify timestamps exist
- Property 7: Simulate database errors, verify graceful handling
- Property 8: Monitor query count during mount, verify single batch load

**Property Test Format:**
```php
/**
 * Feature: dashboard-dynamic-data-fix, Property 1: Stats accuracy
 * For any dashboard state, counts should match database
 */
test('property 1: dashboard stats match database counts')
    ->with('random_database_states') // 100 iterations
    ->expect(/* assertions */);
```

### Integration Testing

- Test full dashboard page load with Livewire testing utilities
- Test that view correctly binds to component properties
- Test database migrations run successfully
- Test seeders populate data correctly

### Testing Workflow

1. **Implementation First**: Implement the feature/fix
2. **Write Property Tests**: Create property-based tests for universal behaviors
3. **Write Unit Tests**: Add unit tests for specific examples and edge cases
4. **Run Tests**: Execute test suite and verify all pass
5. **Refactor**: Improve code while keeping tests green

This dual approach ensures:
- Property tests catch general correctness issues across many inputs
- Unit tests verify specific behaviors and edge cases
- Together they provide comprehensive coverage
