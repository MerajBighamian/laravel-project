# Implementation Plan

- [x] 1. Fix pivot table migration to include updated_at timestamp
  - Update migration file to use `timestamps()` instead of single `timestamp('created_at')`
  - This ensures both created_at and updated_at are managed by Laravel
  - _Requirements: 4.1_

- [ ]* 1.1 Write example test for pivot table structure
  - **Property 6: Pivot timestamps integrity**
  - **Validates: Requirements 4.3**

- [x] 2. Update Dashboard component to properly load and format data
  - Modify `loadStats()` to ensure single batch loading
  - Add helper method for Persian date formatting
  - Improve error handling with proper logging
  - Ensure all properties are initialized with safe defaults
  - _Requirements: 1.1, 1.2, 1.3, 5.2, 5.4_

- [x] 2.1 Write property test for stats accuracy
  - **Property 1: Stats accuracy**
  - **Validates: Requirements 1.1, 1.2, 1.3**

- [ ]* 2.2 Write property test for error resilience
  - **Property 7: Error resilience**
  - **Validates: Requirements 5.2**

- [ ]* 2.3 Write property test for single load efficiency
  - **Property 8: Single load efficiency**
  - **Validates: Requirements 5.4**

- [ ]* 2.4 Write unit test for empty database edge case
  - Test that component handles empty database without errors
  - Verify zero counts and empty arrays are returned
  - _Requirements: 1.4, 2.4, 3.5, 5.1, 5.3_

- [x] 3. Update dashboard view to display dynamic data for stats cards
  - Replace hardcoded values with `{{ $userCount }}`, `{{ $courseCount }}`, `{{ $lessonCount }}`
  - Ensure proper number formatting for display
  - _Requirements: 1.1, 1.2, 1.3_

- [x] 4. Update dashboard view to display recent users table with dynamic data
  - Replace static table rows with `@forelse` loop over `$recentUsers`
  - Display full name using accessor, email, role, and formatted date
  - Add empty state message when no users exist
  - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_

- [ ]* 4.1 Write property test for recent items limit
  - **Property 2: Recent items limit**
  - **Validates: Requirements 2.1, 3.1**

- [ ]* 4.2 Write property test for user data completeness
  - **Property 3: User data completeness**
  - **Validates: Requirements 2.2, 2.3**

- [ ]* 4.3 Write property test for date formatting
  - **Property 5: Date formatting consistency**
  - **Validates: Requirements 2.5**

- [x] 5. Update dashboard view to display recent courses table with dynamic data
  - Replace static table rows with `@forelse` loop over `$recentCourses`
  - Display course title, description, lesson count, and formatted price
  - Add empty state message when no courses exist
  - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5_

- [ ]* 5.1 Write property test for course data completeness
  - **Property 4: Course data completeness**
  - **Validates: Requirements 3.2, 3.3, 3.4**

- [ ]* 5.2 Write unit tests for model accessors
  - Test User model's `full_name` accessor
  - Test Course model's `formatted_price` accessor
  - _Requirements: 2.3, 3.4_

- [x] 6. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.
