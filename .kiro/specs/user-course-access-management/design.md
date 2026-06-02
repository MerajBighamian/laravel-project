# Design Document

## Overview

این سیستم یک رابط کاربری برای مدیریت دسترسی کاربران به دوره‌ها فراهم می‌کند. سیستم از Livewire برای ایجاد یک تجربه کاربری تعاملی و real-time استفاده می‌کند.

## Architecture

سیستم از معماری Laravel Livewire استفاده می‌کند:

- **Frontend**: Blade components با Livewire برای تعاملات real-time
- **Backend**: Laravel controllers و Eloquent ORM
- **Database**: MySQL با جدول pivot `course_user`

### Component Structure

```
app/Livewire/Admin/CourseAccess/
├── Index.php          # لیست دسترسی‌ها
└── Create.php         # افزودن دسترسی جدید

resources/views/livewire/admin/course-access/
├── index.blade.php    # نمایش لیست
└── create.blade.php   # فرم افزودن
```

## Components and Interfaces

### 1. CourseAccess Index Component

**مسئولیت‌ها:**
- نمایش لیست تمام دسترسی‌ها
- جستجو در دسترسی‌ها
- تغییر وضعیت دسترسی (فعال/غیرفعال)
- حذف دسترسی
- صفحه‌بندی

**Properties:**
```php
public string $search = '';
public int $perPage = 10;
```

**Methods:**
```php
public function render(): View
public function toggleStatus(int $userId, int $courseId): void
public function deleteAccess(int $userId, int $courseId): void
public function updatingSearch(): void
```

### 2. CourseAccess Create Component

**مسئولیت‌ها:**
- جستجوی کاربران
- جستجوی دوره‌ها
- انتخاب کاربر و دوره
- ایجاد دسترسی جدید
- اعتبارسنجی ورودی‌ها

**Properties:**
```php
public string $userSearch = '';
public string $courseSearch = '';
public ?int $selectedUserId = null;
public ?int $selectedCourseId = null;
public string $selectedUserName = '';
public string $selectedCourseName = '';
public array $userResults = [];
public array $courseResults = [];
public bool $showUserDropdown = false;
public bool $showCourseDropdown = false;
```

**Methods:**
```php
public function render(): View
public function updatedUserSearch(): void
public function updatedCourseSearch(): void
public function selectUser(int $userId, string $userName): void
public function selectCourse(int $courseId, string $courseName): void
public function grantAccess(): void
public function resetForm(): void
```

## Data Models

### User Model (موجود)

```php
class User extends Authenticatable
{
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_user')
            ->withPivot('status', 'created_at')
            ->withTimestamps();
    }
}
```

### Course Model (موجود)

```php
class Course extends Model
{
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_user')
            ->withPivot('status', 'created_at')
            ->withTimestamps();
    }
}
```

### Pivot Table: course_user (موجود)

```
- id
- user_id (foreign key)
- course_id (foreign key)
- status (enum: 'active', 'inactive')
- created_at
- updated_at
- unique(user_id, course_id)
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*


### Property Reflection

بعد از بررسی تمام properties شناسایی شده، موارد زیر را می‌توان ترکیب یا حذف کرد:

- Properties 1.1 و 2.1 (جستجو) می‌توانند به یک property کلی‌تر تبدیل شوند
- Properties 1.2 و 2.2 (حداقل 2 کاراکتر) می‌توانند ترکیب شوند
- Properties 5.3 و 5.4 می‌توانند به یک property واحد تبدیل شوند

### User Search Properties

Property 1: جستجوی کاربران دقیق است
*برای هر* متن جستجو با طول حداقل 2 کاراکتر، تمام نتایج برگشتی باید شامل متن جستجو در نام یا نام خانوادگی باشند
**Validates: Requirements 1.1, 1.2**

Property 2: نتایج جستجوی کاربر شامل اطلاعات کامل است
*برای هر* کاربری که در نتایج جستجو نمایش داده می‌شود، خروجی HTML باید شامل نام کامل، ایمیل و شماره تلفن باشد
**Validates: Requirements 1.3**

Property 3: انتخاب کاربر صحیح است
*برای هر* کاربری که از لیست انتخاب می‌شود، شناسه و نام کامل کاربر باید در state component ذخیره شود
**Validates: Requirements 1.4**

### Course Search Properties

Property 4: جستجوی دوره‌ها دقیق است
*برای هر* متن جستجو با طول حداقل 2 کاراکتر، تمام نتایج برگشتی باید شامل متن جستجو در نام دوره باشند
**Validates: Requirements 2.1, 2.2**

Property 5: نتایج جستجوی دوره شامل اطلاعات کامل است
*برای هر* دوره‌ای که در نتایج جستجو نمایش داده می‌شود، خروجی HTML باید شامل نام دوره و قیمت باشد
**Validates: Requirements 2.3**

Property 6: انتخاب دوره صحیح است
*برای هر* دوره‌ای که از لیست انتخاب می‌شود، شناسه و نام دوره باید در state component ذخیره شود
**Validates: Requirements 2.4**

### Access Grant Properties

Property 7: ایجاد دسترسی صحیح است
*برای هر* ترکیب معتبر کاربر و دوره، ایجاد دسترسی باید یک رکورد در جدول course_user با وضعیت 'active' ایجاد کند
**Validates: Requirements 3.1**

Property 8: فرم بعد از ایجاد دسترسی پاک می‌شود
*برای هر* عملیات موفق ایجاد دسترسی، تمام فیلدهای فرم (selectedUserId, selectedCourseId, selectedUserName, selectedCourseName) باید null یا خالی شوند
**Validates: Requirements 3.2**

Property 9: دسترسی تکراری ممنوع است
*برای هر* ترکیب کاربر و دوره که از قبل دسترسی دارد، تلاش برای ایجاد دسترسی مجدد باید با خطا مواجه شود و هیچ رکورد جدیدی ایجاد نشود
**Validates: Requirements 3.3**

Property 10: دکمه افزودن دسترسی فقط با انتخاب کامل فعال است
*برای هر* حالت component، دکمه افزودن دسترسی باید فقط زمانی فعال باشد که هم selectedUserId و هم selectedCourseId مقدار داشته باشند
**Validates: Requirements 3.4**

### Access List Properties

Property 11: نمایش اطلاعات کامل دسترسی
*برای هر* دسترسی در لیست، خروجی HTML باید شامل نام کاربر، نام دوره، وضعیت و تاریخ ایجاد باشد
**Validates: Requirements 4.2**

Property 12: فیلتر جستجو دقیق است
*برای هر* متن جستجو، تمام نتایج فیلتر شده باید شامل متن جستجو در نام کاربر یا نام دوره باشند
**Validates: Requirements 4.4**

### Status Toggle Properties

Property 13: تغییر وضعیت صحیح است
*برای هر* دسترسی، تغییر وضعیت باید وضعیت را از 'active' به 'inactive' یا بالعکس تغییر دهد و در دیتابیس ذخیره کند
**Validates: Requirements 5.1, 5.3, 5.4**

Property 14: پیام موفقیت بعد از تغییر وضعیت نمایش داده می‌شود
*برای هر* عملیات موفق تغییر وضعیت، یک پیام flash موفقیت باید در session ذخیره شود
**Validates: Requirements 5.2**

### Access Deletion Properties

Property 15: حذف دسترسی صحیح است
*برای هر* دسترسی موجود، عملیات حذف باید رکورد را از دیتابیس حذف کند
**Validates: Requirements 6.2**

Property 16: پیام موفقیت بعد از حذف نمایش داده می‌شود
*برای هر* عملیات موفق حذف، یک پیام flash موفقیت باید در session ذخیره شود و لیست باید به‌روزرسانی شود
**Validates: Requirements 6.3**

## Error Handling

### Validation Errors

1. **کاربر یا دوره انتخاب نشده**: نمایش پیام خطا "لطفاً کاربر و دوره را انتخاب کنید"
2. **دسترسی تکراری**: نمایش پیام خطا "این کاربر قبلاً به این دوره دسترسی دارد"
3. **کاربر یا دوره نامعتبر**: نمایش پیام خطا "کاربر یا دوره انتخاب شده معتبر نیست"

### Database Errors

1. **خطای ایجاد دسترسی**: نمایش پیام خطا "خطا در ایجاد دسترسی. لطفاً دوباره تلاش کنید"
2. **خطای حذف دسترسی**: نمایش پیام خطا "خطا در حذف دسترسی. لطفاً دوباره تلاش کنید"
3. **خطای تغییر وضعیت**: نمایش پیام خطا "خطا در تغییر وضعیت. لطفاً دوباره تلاش کنید"

### User Experience

- تمام پیام‌های خطا به زبان فارسی نمایش داده می‌شوند
- پیام‌های موفقیت با رنگ سبز و پیام‌های خطا با رنگ قرمز نمایش داده می‌شوند
- بعد از هر عملیات موفق، فرم به حالت اولیه برمی‌گردد

## Testing Strategy

### Unit Testing

از PHPUnit برای تست‌های واحد استفاده می‌شود:

1. **Component Tests**: تست متدهای Livewire components
2. **Model Tests**: تست روابط Eloquent
3. **Validation Tests**: تست قوانین اعتبارسنجی

### Property-Based Testing

از PHPUnit با کتابخانه `eris/eris` برای property-based testing استفاده می‌شود:

- هر property-based test باید حداقل 100 iteration اجرا شود
- هر تست باید با کامنت مشخص کند که کدام property از design document را پیاده‌سازی می‌کند
- فرمت کامنت: `**Feature: user-course-access-management, Property {number}: {property_text}**`

### Integration Testing

1. **End-to-End Tests**: تست کامل فرآیند افزودن دسترسی
2. **UI Tests**: تست تعاملات کاربر با رابط کاربری
3. **Database Tests**: تست صحت عملیات دیتابیس

### Test Coverage Goals

- حداقل 80% coverage برای کد PHP
- تست تمام properties تعریف شده
- تست تمام edge cases شناسایی شده

## UI/UX Design

### Search Interface

- **Autocomplete**: نمایش نتایج جستجو به صورت dropdown
- **Debouncing**: تأخیر 300ms برای جستجو
- **Keyboard Navigation**: امکان استفاده از کیبورد برای انتخاب
- **Clear Button**: دکمه پاک کردن انتخاب

### Access List

- **Table Layout**: نمایش دسترسی‌ها در قالب جدول
- **Status Badge**: نمایش وضعیت با badge رنگی
- **Action Buttons**: دکمه‌های تغییر وضعیت و حذف
- **Pagination**: صفحه‌بندی برای لیست‌های بلند
- **Search Bar**: جستجو در لیست دسترسی‌ها

### Responsive Design

- **Mobile First**: طراحی ابتدا برای موبایل
- **Breakpoints**: 
  - Mobile: < 768px
  - Tablet: 768px - 1024px
  - Desktop: > 1024px

## Performance Considerations

1. **Eager Loading**: استفاده از `with()` برای جلوگیری از N+1 queries
2. **Pagination**: محدود کردن تعداد نتایج در هر صفحه
3. **Caching**: cache کردن لیست کاربران و دوره‌ها برای جستجو
4. **Indexing**: ایجاد index برای ستون‌های جستجو

## Security Considerations

1. **Authorization**: فقط مدیران می‌توانند به این صفحات دسترسی داشته باشند
2. **CSRF Protection**: استفاده از توکن CSRF Laravel
3. **Input Validation**: اعتبارسنجی تمام ورودی‌های کاربر
4. **SQL Injection Prevention**: استفاده از Eloquent ORM
