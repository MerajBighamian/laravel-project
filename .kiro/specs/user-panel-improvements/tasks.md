# Implementation Plan

- [x] 1. Update database schema and models
  - [x] 1.1 Create migration for lesson_progress table
    - Create migration file with all required fields (user_id, lesson_id, course_id, progress_percentage, last_position, completed, completed_at)
    - Add foreign key constraints and unique index
    - _Requirements: 3.5_
  
  - [x] 1.2 Create LessonProgress model
    - Define fillable fields
    - Add casts for boolean and datetime fields
    - Define relationships (user, lesson, course)
    - _Requirements: 3.5_
  
  - [x] 1.3 Update Lesson model
    - Add video_path, title, duration to fillable array
    - Add progress() and userProgress() relationships
    - _Requirements: 4.1, 4.2, 4.3_
  
  - [x] 1.4 Update User model relationships
    - Verify courses() relationship includes progress data
    - _Requirements: 3.1_
  
  - [x] 1.5 Run migrations and verify database structure
    - Execute php artisan migrate
    - Verify tables and columns exist
    - _Requirements: 4.5_

- [x] 2. Create and organize CSS files
  - [x] 2.1 Create public/css/user-panel.css
    - Extract all inline styles from user.blade.php layout
    - Extract all inline styles from dashboard.blade.php
    - Organize styles by component (header, sidebar, cards, etc.)
    - Add responsive media queries
    - _Requirements: 1.5, 1.6, 1.7_
  
  - [x] 2.2 Create public/css/video-player.css
    - Extract video player styles from course-show.blade.php
    - Add custom control styles
    - Add watermark overlay styles
    - Add loading state styles
    - _Requirements: 2.6, 2.7, 5.5_
  
  - [x] 2.3 Update layout files to use local Bootstrap assets
    - Replace CDN links with local files in user.blade.php
    - Replace CDN links with local files in guest.blade.php
    - Add links to new CSS files
    - _Requirements: 1.1, 1.2, 1.3, 1.4_
  
  - [x] 2.4 Remove all inline styles from Blade templates
    - Remove style attributes from user.blade.php
    - Remove style attributes from dashboard.blade.php
    - Remove style attributes from course-show.blade.php
    - Replace with appropriate CSS classes
    - _Requirements: 1.6, 1.7_

- [x] 3. Implement video security features
  - [x] 3.1 Create public/js/video-security.js
    - Implement right-click prevention
    - Implement keyboard shortcut blocking (Ctrl+S, Ctrl+Shift+S)
    - Implement DevTools detection
    - Implement picture-in-picture disabling
    - Add watermark overlay with user info
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5, 2.9_
  
  - [x] 3.2 Create public/js/video-player.js
    - Implement playback speed controls (0.5x to 2x)
    - Implement volume controls
    - Implement keyboard shortcuts (Space, Arrow keys)
    - Implement position tracking every 5 seconds
    - Implement error handling for video loading
    - _Requirements: 2.6, 2.7, 5.6, 5.7_
  
  - [x] 3.3 Update course-show.blade.php to include security scripts
    - Add script tags for video-security.js
    - Add script tags for video-player.js
    - Update video element attributes (controlsList, disablePictureInPicture)
    - _Requirements: 2.1, 2.2, 2.3_

- [x] 4. Implement progress tracking system
  - [x] 4.1 Add Livewire methods to CourseShow component
    - Implement updateProgress($lessonId, $position, $percentage) method
    - Implement markComplete($lessonId) method
    - Add logic to auto-complete when progress >= 90%
    - _Requirements: 3.5, 5.3_
  
  - [x] 4.2 Update CourseShow mount() method
    - Load last watched lesson for the course
    - Load last position for selected lesson
    - _Requirements: 5.4_
  
  - [x] 4.3 Update CourseShow selectLesson() method
    - Load lesson progress data
    - Emit event to JavaScript with last position
    - _Requirements: 3.3, 5.4_
  
  - [x] 4.4 Integrate JavaScript progress tracking with Livewire
    - Call Livewire.emit('updateProgress') every 5 seconds
    - Send current position and calculated percentage
    - Implement debouncing to prevent excessive requests
    - _Requirements: 3.5_
  
  - [x] 4.5 Add progress indicators to UI
    - Add progress bar to lesson items in sidebar
    - Add completion checkmark for completed lessons
    - Add "Resume" indicator for partially watched lessons
    - _Requirements: 3.5, 5.2, 5.3_

- [x] 5. Enhance user dashboard
  - [x] 5.1 Update Dashboard component to load progress data
    - Eager load lesson progress for each course
    - Calculate overall course completion percentage
    - _Requirements: 3.1, 3.2_
  
  - [x] 5.2 Add course progress indicators to dashboard
    - Show completion percentage on course cards
    - Show "Continue Learning" button for in-progress courses
    - Show "Start Course" button for new courses
    - _Requirements: 3.1, 5.1_
  
  - [x] 5.3 Implement hover effects and transitions
    - Add smooth transitions to course cards
    - Add hover state animations
    - _Requirements: 5.1_

- [x] 6. Improve course show page UX
  - [x] 6.1 Add loading states
    - Show spinner while video is loading
    - Show skeleton loader for lesson list
    - _Requirements: 5.5_
  
  - [x] 6.2 Add error handling UI
    - Display user-friendly error messages for video load failures
    - Add retry button for failed videos
    - _Requirements: 5.6_
  
  - [x] 6.3 Enhance lesson sidebar
    - Add active lesson highlighting
    - Add completion status icons
    - Add lesson duration display
    - Make sidebar sticky on desktop
    - _Requirements: 3.6, 5.2_
  
  - [x] 6.4 Implement responsive design improvements
    - Test and adjust layout for mobile devices
    - Ensure sidebar stacks properly on small screens
    - Optimize touch interactions for mobile
    - _Requirements: 3.7_

- [ ] 7. Add access control verification
  - [ ] 7.1 Enhance CourseShow access check
    - Verify user has active access in mount()
    - Return 403 for unauthorized access
    - Add helpful error message
    - _Requirements: 3.1_
  
  - [ ] 7.2 Add middleware for course access routes
    - Create middleware to check course access
    - Apply to all user course routes
    - _Requirements: 3.1_

- [ ] 8. Testing and validation
  - [ ]* 8.1 Write unit tests for models
    - Test LessonProgress model relationships
    - Test Lesson model fillable fields
    - Test progress calculation logic
    - _Requirements: 4.1, 4.2, 4.3_
  
  - [ ]* 8.2 Write integration tests for components
    - Test Dashboard component loads courses correctly
    - Test CourseShow component access control
    - Test progress update functionality
    - _Requirements: 3.1, 3.5_
  
  - [ ]* 8.3 Write feature tests for user flows
    - Test user can view their courses
    - Test user can watch lessons
    - Test progress is saved correctly
    - Test unauthorized access is blocked
    - _Requirements: 3.1, 3.3, 3.4, 3.5_

- [ ] 9. Final checkpoint
  - Ensure all tests pass, ask the user if questions arise.
  - Verify visual consistency after CSS migration
  - Test video security features in browser
  - Test responsive design on multiple devices
  - Verify progress tracking works correctly
