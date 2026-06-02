# Requirements Document

## Introduction

این سند نیازمندی‌های بهبود پنل کاربری سیستم آموزشی را مشخص می‌کند. هدف اصلی، بهبود کیفیت کد، امنیت ویدیوها، و تکمیل قابلیت‌های پنل کاربر است.

## Glossary

- **System**: سیستم مدیریت آموزش آنلاین مبتنی بر Laravel و Livewire
- **User Panel**: پنل کاربری که دانشجویان از آن برای دسترسی به دوره‌ها استفاده می‌کنند
- **Video Player**: پخش‌کننده ویدیو که برای نمایش درس‌ها استفاده می‌شود
- **Inline Styles**: استایل‌های CSS که مستقیماً در تگ‌های HTML تعریف شده‌اند
- **Local Assets**: فایل‌های استاتیک (CSS, JS) که به صورت محلی در پروژه ذخیره شده‌اند
- **CDN**: شبکه توزیع محتوا که برای لود کردن منابع خارجی استفاده می‌شود
- **Video Security**: مکانیزم‌های امنیتی برای جلوگیری از دانلود غیرمجاز ویدیوها

## Requirements

### Requirement 1: CSS Organization and Asset Management

**User Story:** به عنوان توسعه‌دهنده، می‌خواهم تمام استایل‌های inline در یک فایل CSS مجزا سازماندهی شوند، تا کد تمیزتر و قابل نگهداری‌تر باشد.

#### Acceptance Criteria

1. WHEN the System loads layout files THEN the System SHALL use local Bootstrap CSS files instead of CDN links
2. WHEN the System loads layout files THEN the System SHALL use local Bootstrap JS files instead of CDN links
3. WHEN the System loads layout files THEN the System SHALL use local Bootstrap Icons instead of CDN links
4. WHEN the System renders user panel pages THEN the System SHALL load all styles from dedicated CSS files
5. THE System SHALL create a dedicated CSS file named `user-panel.css` in the `public/css` directory
6. THE System SHALL move all inline styles from user layout components to the dedicated CSS file
7. THE System SHALL maintain visual consistency after moving styles to external files

### Requirement 2: Video Player Security Enhancement

**User Story:** به عنوان مدیر سیستم، می‌خواهم ویدیوهای آموزشی از امنیت بالایی برخوردار باشند، تا کاربران نتوانند آن‌ها را دانلود کنند.

#### Acceptance Criteria

1. WHEN a user views a video THEN the System SHALL disable right-click context menu on the video element
2. WHEN a user views a video THEN the System SHALL disable browser download controls using `controlsList` attribute
3. WHEN a user views a video THEN the System SHALL disable picture-in-picture mode
4. WHEN a user attempts keyboard shortcuts for saving THEN the System SHALL prevent download shortcuts (Ctrl+S, Ctrl+Shift+S)
5. WHEN a user views a video THEN the System SHALL disable video element inspection through DevTools protection
6. WHEN a user views a video THEN the System SHALL provide playback speed controls (0.5x, 0.75x, 1x, 1.25x, 1.5x, 2x)
7. WHEN a user views a video THEN the System SHALL provide volume controls
8. THE System SHALL implement HLS streaming protocol for better video security
9. THE System SHALL add watermark overlay with user information on video player

### Requirement 3: User Panel Completion

**User Story:** به عنوان دانشجو، می‌خواهم پنل کاربری کامل و کاربردی داشته باشم، تا بتوانم به راحتی به دوره‌ها و درس‌های خود دسترسی داشته باشم.

#### Acceptance Criteria

1. WHEN a user accesses the dashboard THEN the System SHALL display all courses with active access status
2. WHEN a user views course details THEN the System SHALL display course information including name, description, and lesson count
3. WHEN a user selects a lesson THEN the System SHALL load and play the video for that lesson
4. WHEN a user navigates between lessons THEN the System SHALL update the video player without page reload
5. THE System SHALL add a progress tracking feature to show lesson completion status
6. THE System SHALL add a sidebar with lesson list and current lesson indicator
7. THE System SHALL implement responsive design for mobile devices

### Requirement 4: Data Model Consistency

**User Story:** به عنوان توسعه‌دهنده، می‌خواهم مدل‌های داده با view ها سازگار باشند، تا خطاهای runtime کاهش یابند.

#### Acceptance Criteria

1. THE Lesson model SHALL include `video_path` field in fillable attributes
2. THE Lesson model SHALL include `title` field in fillable attributes  
3. THE Lesson model SHALL include `duration` field in fillable attributes
4. WHEN the System creates or updates a lesson THEN the System SHALL validate video_path field
5. THE System SHALL update database migration to include all required fields

### Requirement 5: User Experience Improvements

**User Story:** به عنوان دانشجو، می‌خواهم تجربه کاربری بهتری در پنل داشته باشم، تا یادگیری راحت‌تر باشد.

#### Acceptance Criteria

1. WHEN a user hovers over a course card THEN the System SHALL provide visual feedback with smooth transitions
2. WHEN a user selects a lesson THEN the System SHALL highlight the active lesson in the sidebar
3. WHEN a user completes a lesson THEN the System SHALL mark it as completed with a visual indicator
4. WHEN a user returns to a course THEN the System SHALL resume from the last watched lesson
5. THE System SHALL display loading states during video loading
6. THE System SHALL show error messages when video fails to load
7. THE System SHALL provide keyboard shortcuts for video control (Space for play/pause, Arrow keys for seek)
