# Requirements Document

## Introduction

This feature enables administrators to import users from WordPress by uploading a JSON file. The system will parse the WordPress user data and create corresponding user accounts in the Laravel application, handling missing data gracefully and generating secure passwords automatically.

## Glossary

- **System**: The Laravel-based educational management system
- **Administrator**: A user with admin role who can access the admin panel
- **WordPress User Data**: JSON formatted user information exported from WordPress
- **Import Process**: The automated process of reading JSON data and creating user accounts
- **Generated Password**: A secure random password created by the system when WordPress password is not usable

## Requirements

### Requirement 1

**User Story:** As an administrator, I want to upload a JSON file containing WordPress users, so that I can quickly migrate users from WordPress to the Laravel system.

#### Acceptance Criteria

1. WHEN an administrator accesses the settings page THEN the System SHALL display a file upload section for WordPress user import
2. WHEN an administrator selects a JSON file THEN the System SHALL validate that the file is valid JSON format
3. WHEN the file size exceeds 5MB THEN the System SHALL reject the upload and display an error message
4. WHEN the JSON structure is invalid THEN the System SHALL display a clear error message indicating the format issue

### Requirement 2

**User Story:** As an administrator, I want the system to parse WordPress user data correctly, so that user information is accurately transferred to the new system.

#### Acceptance Criteria

1. WHEN the System parses a user entry with full_name THEN the System SHALL split it into name and family fields
2. WHEN the System parses a user entry without full_name THEN the System SHALL extract name from email address before @ symbol
3. WHEN the System parses a user entry with phone number THEN the System SHALL validate and store the phone number
4. WHEN the System parses a user entry without phone number THEN the System SHALL set phone to null
5. WHEN the System parses a user entry with email THEN the System SHALL validate the email format

### Requirement 3

**User Story:** As an administrator, I want the system to handle password migration securely, so that users can access their accounts safely.

#### Acceptance Criteria

1. WHEN the System processes a WordPress user THEN the System SHALL ignore the WordPress password hash
2. WHEN the System creates a new user account THEN the System SHALL generate a secure random password of at least 12 characters
3. WHEN the System generates a password THEN the password SHALL contain uppercase, lowercase, numbers, and special characters
4. WHEN the System completes user import THEN the System SHALL hash passwords using Laravel's default bcrypt algorithm

### Requirement 4

**User Story:** As an administrator, I want to see detailed import results, so that I can verify which users were imported successfully and which failed.

#### Acceptance Criteria

1. WHEN the import process completes THEN the System SHALL display the total number of users processed
2. WHEN users are imported successfully THEN the System SHALL display the count of successful imports
3. WHEN users fail to import THEN the System SHALL display the count of failed imports with reasons
4. WHEN a user already exists (duplicate email) THEN the System SHALL skip that user and report it as skipped
5. WHEN the import completes THEN the System SHALL display a downloadable report with all results

### Requirement 5

**User Story:** As an administrator, I want duplicate users to be handled gracefully, so that existing user data is not overwritten accidentally.

#### Acceptance Criteria

1. WHEN the System encounters a user with an existing email THEN the System SHALL skip creating that user
2. WHEN the System encounters a user with an existing phone THEN the System SHALL skip creating that user
3. WHEN a user is skipped due to duplication THEN the System SHALL log the reason in the import report
4. WHEN the import completes THEN the System SHALL display the count of skipped users

### Requirement 6

**User Story:** As an administrator, I want the import process to be safe and reversible, so that I can test imports without affecting production data.

#### Acceptance Criteria

1. WHEN the administrator starts an import THEN the System SHALL wrap the process in a database transaction
2. WHEN any critical error occurs during import THEN the System SHALL rollback all changes
3. WHEN the administrator views the import form THEN the System SHALL display a preview option before actual import
4. WHEN the administrator enables preview mode THEN the System SHALL validate data without saving to database

### Requirement 7

**User Story:** As a system, I want to assign appropriate roles to imported users, so that they have correct access permissions.

#### Acceptance Criteria

1. WHEN the System creates a user from WordPress data THEN the System SHALL assign the role as "user" by default
2. WHEN the System creates a user THEN the System SHALL NOT assign admin role automatically
3. WHEN the import completes THEN all imported users SHALL have access to the user panel only
