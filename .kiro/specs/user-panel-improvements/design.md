# Design Document: User Panel Improvements

## Overview

این سند طراحی جامع بهبودهای پنل کاربری را ارائه می‌دهد. هدف اصلی، بهبود کیفیت کد از طریق سازماندهی CSS، افزایش امنیت ویدیوها، و تکمیل قابلیت‌های پنل کاربر است. این طراحی بر اساس معماری موجود Laravel + Livewire پیاده‌سازی می‌شود.

## Architecture

### Current Architecture
- **Backend**: Laravel 11.x
- **Frontend**: Livewire 3.x + Bootstrap 5
- **Database**: SQLite (قابل تغییر به MySQL/PostgreSQL)
- **Asset Management**: Vite
- **Video Storage**: Local storage در `storage/app/public`

### Proposed Changes
1. **CSS Organization**: جداسازی استایل‌ها از Blade templates به فایل‌های CSS مجزا
2. **Asset Loading**: تغییر از CDN به local assets
3. **Video Security Layer**: اضافه کردن لایه امنیتی JavaScript برای محافظت از ویدیوها
4. **Progress Tracking**: اضافه کردن جدول `lesson_progress` برای ردیابی پیشرفت کاربران

## Components and Interfaces

### 1. CSS Structure

```
public/css/
├── bootstrap.min.css (existing)
├── bootstrap-icons.css (existing)
├── user-panel.css (new)
└── video-player.css (new)
```

#### user-panel.css
شامل تمام استایل‌های مربوط به layout، header، sidebar، course cards، و responsive design

#### video-player.css
شامل استایل‌های مربوط به video player، controls، watermark، و loading states

### 2. JavaScript Components

```
public/js/
├── bootstrap.bundle.min.js (existing)
├── video-security.js (new)
└── video-player.js (new)
```

#### video-security.js
مسئول پیاده‌سازی مکانیزم‌های امنیتی:
- غیرفعال کردن right-click
- جلوگیری از keyboard shortcuts
- غیرفعال کردن DevTools inspection
- غیرفعال کردن picture-in-picture

#### video-player.js
مسئول قابلیت‌های پخش‌کننده:
- کنترل سرعت پخش
- کنترل صدا
- keyboard shortcuts (Space, Arrow keys)
- ذخیره و بازیابی موقعیت پخش

### 3. Database Schema

#### New Table: lesson_progress

```sql
CREATE TABLE lesson_progress (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    lesson_id BIGINT UNSIGNED NOT NULL,
    course_id BIGINT UNSIGNED NOT NULL,
    progress_percentage TINYINT UNSIGNED DEFAULT 0,
    last_position INT UNSIGNED DEFAULT 0,
    completed BOOLEAN DEFAULT FALSE,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_lesson (user_id, lesson_id)
);
```

#### Update lessons table

```sql
ALTER TABLE lessons 
ADD COLUMN title VARCHAR(255) AFTER name,
ADD COLUMN video_path VARCHAR(500) AFTER video_link,
ADD COLUMN duration VARCHAR(20) AFTER description;
```

### 4. Livewire Components

#### Dashboard Component
```php
class Dashboard extends Component
{
    public function render()
    {
        $courses = Auth::user()->courses()
            ->wherePivot('status', 'active')
            ->withCount('lessons')
            ->with(['lessons' => function($query) {
                $query->with(['progress' => function($q) {
                    $q->where('user_id', Auth::id());
                }]);
            }])
            ->get();
            
        return view('livewire.user.dashboard', compact('courses'));
    }
}
```

#### CourseShow Component
```php
class CourseShow extends Component
{
    public $courseId;
    public $selectedLessonId;
    public $lastPosition = 0;
    
    protected $listeners = ['updateProgress'];
    
    public function mount($courseId)
    {
        // Verify access
        // Load last watched lesson
    }
    
    public function selectLesson($lessonId)
    {
        // Load lesson
        // Get last position
    }
    
    public function updateProgress($lessonId, $position, $percentage)
    {
        // Update progress in database
    }
    
    public function markComplete($lessonId)
    {
        // Mark lesson as completed
    }
}
```

### 5. Models

#### LessonProgress Model
```php
class LessonProgress extends Model
{
    protected $fillable = [
        'user_id',
        'lesson_id', 
        'course_id',
        'progress_percentage',
        'last_position',
        'completed',
        'completed_at'
    ];
    
    protected $casts = [
        'completed' => 'boolean',
        'completed_at' => 'datetime'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
```

#### Updated Lesson Model
```php
class Lesson extends Model
{
    protected $fillable = [
        'course_id',
        'name',
        'title',
        'video_link',
        'video_path',
        'description',
        'duration',
        'sort',
    ];
    
    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }
    
    public function userProgress()
    {
        return $this->hasOne(LessonProgress::class)
            ->where('user_id', Auth::id());
    }
}
```

## Data Models

### Lesson Progress Flow

```
User watches video
    ↓
JavaScript tracks position every 5 seconds
    ↓
Livewire event: updateProgress(lessonId, position, percentage)
    ↓
Update/Create LessonProgress record
    ↓
If percentage >= 90%, mark as completed
```

### Video Security Flow

```
Page loads
    ↓
video-security.js initializes
    ↓
Attach event listeners:
    - contextmenu → preventDefault
    - keydown → block Ctrl+S, Ctrl+Shift+S
    - DevTools detection → show warning
    ↓
Set video attributes:
    - controlsList="nodownload"
    - disablePictureInPicture
    - oncontextmenu="return false"
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: CSS Consistency
*For any* page in the user panel, after moving inline styles to external CSS files, the visual appearance should remain identical to the original inline-styled version.
**Validates: Requirements 1.7**

### Property 2: Asset Loading
*For any* layout file, all Bootstrap resources (CSS, JS, Icons) should load from local files in the `public` directory, not from CDN.
**Validates: Requirements 1.1, 1.2, 1.3**

### Property 3: Video Download Prevention
*For any* video element in the course player, right-click context menu and browser download controls should be disabled.
**Validates: Requirements 2.1, 2.2**

### Property 4: Progress Tracking Accuracy
*For any* lesson being watched, when the video position changes, the progress percentage should be calculated as (current_position / total_duration) * 100.
**Validates: Requirements 3.5**

### Property 5: Lesson Completion
*For any* lesson, when progress_percentage reaches or exceeds 90%, the lesson should be marked as completed with completed_at timestamp.
**Validates: Requirements 5.3**

### Property 6: Access Control
*For any* course page request, if the user does not have active access to that course, the system should return a 403 error.
**Validates: Requirements 3.1**

### Property 7: Last Position Resume
*For any* lesson with saved progress, when the user returns to that lesson, the video should start from the last_position.
**Validates: Requirements 5.4**

### Property 8: Keyboard Shortcut Functionality
*For any* video player, pressing Space should toggle play/pause, and Arrow keys should seek forward/backward.
**Validates: Requirements 5.7**

### Property 9: Model Field Consistency
*For any* Lesson model operation, the fields video_path, title, and duration should be accessible and fillable.
**Validates: Requirements 4.1, 4.2, 4.3**

### Property 10: Responsive Design
*For any* screen size below 768px width, the lessons sidebar should stack below the video player instead of beside it.
**Validates: Requirements 3.7**

## Error Handling

### Video Loading Errors
```javascript
video.addEventListener('error', function(e) {
    switch(e.target.error.code) {
        case e.target.error.MEDIA_ERR_ABORTED:
            showError('بارگذاری ویدیو لغو شد');
            break;
        case e.target.error.MEDIA_ERR_NETWORK:
            showError('خطا در اتصال به شبکه');
            break;
        case e.target.error.MEDIA_ERR_DECODE:
            showError('خطا در رمزگشایی ویدیو');
            break;
        case e.target.error.MEDIA_ERR_SRC_NOT_SUPPORTED:
            showError('فرمت ویدیو پشتیبانی نمی‌شود');
            break;
    }
});
```

### Progress Save Errors
- اگر ذخیره progress با خطا مواجه شد، در localStorage ذخیره شود
- در بارگذاری بعدی، ابتدا localStorage چک شود
- پس از ذخیره موفق در database، localStorage پاک شود

### Access Denied Handling
```php
if (!$hasAccess) {
    abort(403, 'شما به این دوره دسترسی ندارید');
}
```

### Missing Video File
```php
if (!Storage::exists($lesson->video_path)) {
    session()->flash('error', 'فایل ویدیو یافت نشد');
    return redirect()->route('user.dashboard');
}
```

## Testing Strategy

### Unit Tests

#### CSS Migration Tests
- Test: بررسی وجود فایل `user-panel.css`
- Test: بررسی عدم وجود استایل inline در layout files
- Test: بررسی لود شدن local Bootstrap files

#### Model Tests
- Test: بررسی fillable fields در Lesson model
- Test: بررسی relationships در LessonProgress model
- Test: بررسی cast types در models

#### Component Tests
- Test: Dashboard component loads user courses
- Test: CourseShow component verifies access
- Test: Progress update method saves correctly

### Integration Tests

#### Video Player Integration
- Test: کلیک روی lesson، ویدیو را لود می‌کند
- Test: تغییر lesson، video player را آپدیت می‌کند
- Test: ذخیره progress در database

#### Access Control Integration
- Test: کاربر بدون دسترسی، 403 دریافت می‌کند
- Test: کاربر با دسترسی inactive، 403 دریافت می‌کند
- Test: کاربر با دسترسی active، صفحه را می‌بیند

### Browser Tests (Manual)

#### Video Security
- Test: Right-click روی ویدیو کار نمی‌کند
- Test: Ctrl+S ویدیو را دانلود نمی‌کند
- Test: Picture-in-picture غیرفعال است
- Test: DevTools inspection محدود است

#### Responsive Design
- Test: در موبایل، sidebar زیر video قرار می‌گیرد
- Test: در تبلت، layout مناسب نمایش داده می‌شود
- Test: در دسکتاپ، sidebar کنار video است

#### User Experience
- Test: Hover روی course card، animation نمایش می‌دهد
- Test: Active lesson در sidebar highlight می‌شود
- Test: Loading state هنگام بارگذاری ویدیو نمایش داده می‌شود
- Test: Error message هنگام خطا نمایش داده می‌شود

### Property-Based Tests

از آنجایی که این پروژه PHP/Laravel است و property-based testing در PHP محدود است، از PHPUnit برای تست‌های معمولی استفاده می‌کنیم. اما می‌توانیم از کتابخانه `eris/eris` برای property-based testing استفاده کنیم.

#### Progress Calculation Property Test
```php
// Test that progress percentage is always between 0 and 100
// For any valid position and duration
```

#### Access Control Property Test
```php
// Test that for any user without active access,
// accessing course returns 403
```

## Implementation Notes

### CSS Migration Strategy
1. ابتدا فایل `user-panel.css` ایجاد شود
2. استایل‌های inline از `user.blade.php` کپی شوند
3. استایل‌های inline از `course-show.blade.php` کپی شوند
4. استایل‌های inline از `dashboard.blade.php` کپی شوند
5. تگ `<link>` به layout اضافه شود
6. استایل‌های inline حذف شوند
7. تست visual regression انجام شود

### Video Security Implementation
1. فایل `video-security.js` ایجاد شود
2. Event listeners اضافه شوند
3. DevTools detection پیاده‌سازی شود
4. Watermark overlay اضافه شود
5. در Blade template لود شود

### Progress Tracking Implementation
1. Migration برای `lesson_progress` ایجاد شود
2. Model `LessonProgress` ایجاد شود
3. Relationships به models اضافه شوند
4. JavaScript برای tracking position نوشته شود
5. Livewire method برای update progress نوشته شود
6. UI برای نمایش progress اضافه شود

### Performance Considerations
- Progress updates هر 5 ثانیه یکبار ارسال شوند (نه هر ثانیه)
- از debouncing برای جلوگیری از request های زیاد استفاده شود
- Video files در storage/app/public ذخیره شوند
- از Laravel's storage link برای دسترسی استفاده شود

### Security Considerations
- Video paths نباید مستقیماً در URL قرار گیرند
- از signed URLs برای دسترسی به ویدیوها استفاده شود (optional)
- Access control در هر request بررسی شود
- CSRF protection برای تمام forms فعال باشد
