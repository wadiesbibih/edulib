# Implementation Plan: Laravel EduLib API Restructure

## Overview

This implementation plan restructures the Laravel EduLib application into a comprehensive educational platform API with:
- Branch-based organization (IT and Gestion)
- Role-based access control (متدرب trainee and مدير admin)
- Lessons management with PDF/video upload support
- Interactive exercises system with automatic scoring
- Books library with PDF upload capabilities
- Complete removal of borrowing system
- Standardized JSON responses with Arabic messages
- Admin middleware protection for create/delete operations
- FormRequest validation with Arabic error messages
- CORS configuration for cross-origin API access

**Implementation Language**: PHP with Laravel Framework

## Tasks

### 1. Database Schema Setup

- [-] 1.1 Create branches table migration
  - Create migration file `create_branches_table.php`
  - Add columns: id (primary key), name (string), timestamps
  - _Requirements: 1.1, 1.2, 14.2_

- [-] 1.2 Create migration to update users table with role and branch_id
  - Add role enum column with values ['متدرب', 'مدير'], default 'متدرب'
  - Add branch_id foreign key referencing branches(id) with cascade delete
  - _Requirements: 1.4, 2.1, 14.1_

- [-] 1.3 Create migration to update books table
  - Add branch_id foreign key referencing branches(id) with cascade delete
  - Add pdf_url column (string, nullable)
  - Remove unnecessary columns: available_copies, total_copies, isbn, cover_image
  - Keep: id, title, author, category, year, timestamps
  - _Requirements: 1.5, 4.6, 14.3_

- [-] 1.4 Create lessons table migration
  - Create migration file `create_lessons_table.php`
  - Add columns: id, title (string), type enum['pdf','video'], file_url (string), branch_id (foreign key), timestamps
  - Foreign key branch_id references branches(id) with cascade delete
  - _Requirements: 1.6, 5.3, 14.4_

- [ ] 1.5 Create exercises table migration
  - Create migration file `create_exercises_table.php`
  - Add columns: id, title (string), branch_id (foreign key), timestamps
  - Foreign key branch_id references branches(id) with cascade delete
  - _Requirements: 1.7, 6.5, 14.5_

- [ ] 1.6 Create questions table migration
  - Create migration file `create_questions_table.php`
  - Add columns: id, exercise_id (foreign key), text (text), points (integer), timestamps
  - Foreign key exercise_id references exercises(id) with cascade delete
  - _Requirements: 6.6, 14.6_

- [ ] 1.7 Create answers table migration
  - Create migration file `create_answers_table.php`
  - Add columns: id, question_id (foreign key), text (string), is_correct (boolean), timestamps
  - Foreign key question_id references questions(id) with cascade delete
  - _Requirements: 6.7, 14.7_

- [ ] 1.8 Create migration to drop borrows table and related schema
  - Create migration file `drop_borrows_table.php`
  - Drop borrows table completely
  - Remove any borrow-related columns or constraints from other tables
  - _Requirements: 14.8_

- [ ] 1.9 Run migrations and verify database schema
  - Execute `php artisan migrate`
  - Verify all tables created correctly with proper columns and foreign keys
  - Check enum values are correct (role, lesson type)
  - Verify cascade delete behavior on foreign keys
  - _Requirements: 14.1-14.9_

### 2. Models and Relationships

- [ ] 2.1 Create Branch model with relationships
  - Create `app/Models/Branch.php`
  - Define fillable fields: ['name']
  - Add relationships: hasMany(User), hasMany(Book), hasMany(Lesson), hasMany(Exercise)
  - _Requirements: 1.1-1.3_

- [ ] 2.2 Update User model with role and branch relationship
  - Update `app/Models/User.php`
  - Add 'role', 'branch_id' to fillable fields
  - Add relationship: belongsTo(Branch)
  - Cast role as string, ensure password hashing mutator exists
  - _Requirements: 2.1, 1.4_

- [ ] 2.3 Update Book model with branch relationship and pdf_url
  - Update `app/Models/Book.php`
  - Update fillable fields: ['title', 'author', 'category', 'year', 'branch_id', 'pdf_url']
  - Remove borrowing-related methods and fields (available_copies, total_copies)
  - Add relationship: belongsTo(Branch)
  - _Requirements: 1.5, 4.6_

- [ ] 2.4 Create Lesson model with relationships
  - Create `app/Models/Lesson.php`
  - Define fillable fields: ['title', 'type', 'file_url', 'branch_id']
  - Add relationship: belongsTo(Branch)
  - Cast type as string
  - _Requirements: 1.6, 5.3_

- [ ] 2.5 Create Exercise model with relationships
  - Create `app/Models/Exercise.php`
  - Define fillable fields: ['title', 'branch_id']
  - Add relationships: belongsTo(Branch), hasMany(Question)
  - _Requirements: 1.7, 6.5_

- [ ] 2.6 Create Question model with relationships
  - Create `app/Models/Question.php`
  - Define fillable fields: ['exercise_id', 'text', 'points']
  - Add relationships: belongsTo(Exercise), hasMany(Answer)
  - Cast points as integer
  - _Requirements: 6.6_

- [ ] 2.7 Create Answer model with relationships
  - Create `app/Models/Answer.php`
  - Define fillable fields: ['question_id', 'text', 'is_correct']
  - Add relationship: belongsTo(Question)
  - Cast is_correct as boolean
  - _Requirements: 6.7_

- [ ] 2.8 Remove Borrow model and related models
  - Delete `app/Models/Borrow.php` if exists
  - Remove any borrowing-related models (Loan, etc.)
  - _Requirements: Requirement 14.8_

### 3. Admin Middleware Implementation

- [ ] 3.1 Create AdminMiddleware class
  - Create `app/Http/Middleware/AdminMiddleware.php`
  - Implement handle method to verify user role === 'مدير'
  - Return 403 Forbidden with {status: false, message: "غير مصرح"} if not admin
  - _Requirements: 12.1, 12.2, 12.4_

- [ ] 3.2 Register AdminMiddleware in Kernel
  - Update `app/Http/Kernel.php`
  - Add 'admin' alias to $middlewareAliases array
  - Map to \App\Http\Middleware\AdminMiddleware::class
  - _Requirements: 12.1_

### 4. FormRequest Validation Classes

- [ ] 4.1 Create LoginRequest validation
  - Create `app/Http/Requests/Api/LoginRequest.php`
  - Add validation rules: email (required, email), password (required), branch_id (required, exists:branches,id)
  - Add Arabic error messages in messages() method
  - _Requirements: 3.5, 10.1_

- [ ] 4.2 Create CreateBookRequest validation
  - Create `app/Http/Requests/Api/CreateBookRequest.php`
  - Add validation rules: title, author, category, year, branch_id, pdf (required, mimes:pdf, max:10240)
  - Add Arabic error messages
  - _Requirements: 4.3, 8.2, 8.8, 10.2_

- [ ] 4.3 Create CreateLessonRequest validation
  - Create `app/Http/Requests/Api/CreateLessonRequest.php`
  - Add validation rules: title, type (enum:pdf,video), branch_id, file (required, file, max)
  - Add custom validation for file type matching lesson type
  - Add Arabic error messages
  - _Requirements: 5.4, 5.6, 8.3, 8.9, 10.3_

- [ ] 4.4 Create CreateExerciseRequest validation
  - Create `app/Http/Requests/Api/CreateExerciseRequest.php`
  - Add nested validation for: title, branch_id, questions array (min:1)
  - Add validation for questions.*.text, questions.*.points (integer, min:1)
  - Add validation for questions.*.answers array (min:2)
  - Add validation for questions.*.answers.*.text, questions.*.answers.*.is_correct (boolean)
  - Add Arabic error messages
  - _Requirements: 6.2, 6.3, 6.4, 10.4_

- [ ] 4.5 Create SubmitExerciseRequest validation
  - Create `app/Http/Requests/Api/SubmitExerciseRequest.php`
  - Add validation for answers array
  - Add validation for answers.*.question_id (required, exists:questions,id)
  - Add validation for answers.*.answer_id (required, exists:answers,id)
  - Add Arabic error messages
  - _Requirements: 7.1, 7.5, 10.5_

### 5. Authentication Controller

- [ ] 5.1 Update AuthController login method
  - Update `app/Http/Controllers/Api/AuthController.php`
  - Use LoginRequest for validation
  - Accept branch_id parameter
  - Return standardized JSON response with token and user data (including role, branch_id)
  - Return Arabic error message on failure: "بيانات الدخول غير صحيحة"
  - _Requirements: 3.1, 3.3, 9.1_

- [ ] 5.2 Implement AuthController me method
  - Implement GET /api/auth/me endpoint
  - Return authenticated user data including role and branch_id
  - Use standardized JSON response format
  - _Requirements: 3.2, 9.1_

- [ ] 5.3 Implement AuthController logout method
  - Implement POST /api/auth/logout endpoint
  - Delete current Sanctum token
  - Return standardized JSON response
  - _Requirements: 3.4, 9.1_

### 6. Book Controller with File Uploads

- [ ] 6.1 Implement BookController index method
  - Update `app/Http/Controllers/Api/BookController.php`
  - Accept branch_id query parameter
  - Filter books by branch_id
  - Return paginated results with standardized JSON format
  - Include accessible PDF URLs using asset() or Storage::url()
  - _Requirements: 4.1, 4.7, 9.1_

- [ ] 6.2 Implement BookController store method
  - Use CreateBookRequest for validation
  - Handle multipart/form-data file upload
  - Validate PDF mime type (application/pdf)
  - Store file in storage/app/public/pdfs/ using Laravel Storage
  - Save pdf_url to database
  - Apply Admin_Middleware protection (route configuration)
  - Return 201 Created with book data including PDF URL
  - _Requirements: 4.2, 4.3, 8.1, 8.2, 8.4, 9.1, 12.5_

- [ ] 6.3 Implement BookController destroy method
  - Accept book ID parameter
  - Apply Admin_Middleware protection (route configuration)
  - Delete book record from database
  - Optionally delete associated PDF file from storage
  - Return standardized JSON response
  - _Requirements: 4.4, 4.5, 9.1, 12.5_

### 7. Lesson Controller with File Uploads

- [ ] 7.1 Implement LessonController index method
  - Create `app/Http/Controllers/Api/LessonController.php`
  - Accept branch_id query parameter
  - Filter lessons by branch_id
  - Return lessons with standardized JSON format
  - Include accessible file URLs
  - _Requirements: 5.1, 9.1_

- [ ] 7.2 Implement LessonController store method
  - Use CreateLessonRequest for validation
  - Handle multipart/form-data file upload
  - Validate file type matches lesson type (pdf → application/pdf, video → video/mp4)
  - Store PDF files in storage/app/public/pdfs/
  - Store video files in storage/app/public/videos/
  - Save file_url to database
  - Apply Admin_Middleware protection (route configuration)
  - Return 201 Created with lesson data
  - _Requirements: 5.2, 5.4, 5.6, 8.3, 8.4, 8.5, 9.1, 12.6_

- [ ] 7.3 Implement LessonController destroy method
  - Accept lesson ID parameter
  - Apply Admin_Middleware protection (route configuration)
  - Delete lesson record from database
  - Optionally delete associated file from storage
  - Return standardized JSON response
  - _Requirements: 5.5, 5.7, 9.1, 12.6_

### 8. Exercise Controller with Nested Resources

- [ ] 8.1 Implement ExerciseController index method
  - Create `app/Http/Controllers/Api/ExerciseController.php`
  - Accept branch_id query parameter
  - Filter exercises by branch_id
  - Optionally eager load questions and answers for detail view
  - Return standardized JSON format
  - _Requirements: 6.1, 9.1_

- [ ] 8.2 Implement ExerciseController store method
  - Use CreateExerciseRequest for validation
  - Wrap creation in database transaction (DB::transaction)
  - Create exercise record
  - Loop through questions array and create question records
  - For each question, loop through answers array and create answer records
  - Rollback transaction on any failure
  - Apply Admin_Middleware protection (route configuration)
  - Return 201 Created with complete exercise data (including questions and answers)
  - _Requirements: 6.2, 6.3, 6.4, 6.8, 9.1, 12.7_

- [ ] 8.3 Implement ExerciseController submit method
  - Use SubmitExerciseRequest for validation
  - Load exercise with questions and answers using eager loading
  - Validate each submitted answer_id belongs to corresponding question_id
  - Implement scoring algorithm: iterate through questions, check if submitted answer's is_correct === true, sum points
  - Calculate total_points (sum of all question points)
  - Calculate percentage ((score / total_points) * 100)
  - Return standardized JSON response with {score, total_points, percentage}
  - Apply auth:sanctum middleware (allow both trainee and admin)
  - _Requirements: 7.1, 7.2, 7.3, 7.4, 7.5, 7.6, 9.1_

### 9. File Storage Configuration

- [ ] 9.1 Configure file storage directories
  - Ensure storage/app/public/pdfs/ directory exists
  - Ensure storage/app/public/videos/ directory exists
  - Run `php artisan storage:link` to create symbolic link
  - Verify public/storage symbolic link points to storage/app/public
  - _Requirements: 8.4, 8.5_

- [ ] 9.2 Update filesystem configuration if needed
  - Review `config/filesystems.php`
  - Ensure 'public' disk is properly configured
  - Verify Storage facade can access public disk
  - _Requirements: 8.4, 8.5, 8.6_

### 10. CORS Configuration

- [ ] 10.1 Update CORS configuration
  - Update `config/cors.php`
  - Set 'allowed_origins' to ['*'] (allow all origins)
  - Set 'allowed_methods' to ['*'] (allow all methods)
  - Set 'allowed_headers' to ['*'] (allow all headers)
  - _Requirements: 11.1, 11.2, 11.3_

- [ ] 10.2 Clear configuration cache
  - Run `php artisan config:clear`
  - Verify CORS changes are applied
  - _Requirements: 11.4_

### 11. Route Configuration

- [ ] 11.1 Configure API routes
  - Update `routes/api.php`
  - Define public routes: POST /api/auth/login, GET /api/books, GET /api/lessons, GET /api/exercises
  - Define authenticated routes (auth:sanctum): GET /api/auth/me, POST /api/auth/logout, POST /api/exercises/{id}/submit
  - Define admin routes (auth:sanctum + admin): POST /api/books, DELETE /api/books/{id}, POST /api/lessons, DELETE /api/lessons/{id}, POST /api/exercises
  - _Requirements: 13.2, 13.3, 13.4, 13.5_

- [ ] 11.2 Verify route middleware order
  - Ensure auth:sanctum runs before admin middleware in route definitions
  - Test that unauthenticated requests to admin routes return 401, not 403
  - _Requirements: 12.3, 13.1_

### 12. Data Seeding

- [ ] 12.1 Create Branch seeder
  - Create `database/seeders/BranchSeeder.php`
  - Seed exactly two branches: 'IT' and 'Gestion'
  - _Requirements: 1.2_

- [ ] 12.2 Update DatabaseSeeder to call BranchSeeder
  - Update `database/seeders/DatabaseSeeder.php`
  - Call BranchSeeder in run() method
  - Ensure branches are seeded before users/books/lessons/exercises
  - _Requirements: 1.2_

### 13. Response Format Standardization

- [ ] 13.1 Update global exception handler
  - Update `app/Exceptions/Handler.php`
  - Override render() method to return JSON responses for all exceptions
  - Format validation exceptions as {status: false, message: "خطأ في البيانات", errors: {...}}
  - Format authentication exceptions as {status: false, message: "غير مصادق عليه"} with 401
  - Format authorization exceptions as {status: false, message: "غير مصرح"} with 403
  - Format model not found exceptions as {status: false, message: "المورد غير موجود"} with 404
  - Format general exceptions as {status: false, message: "خطأ في الخادم"} with 500
  - _Requirements: 9.1, 9.2, 9.3, 9.4, 9.6_

- [ ] 13.2 Ensure all controller methods return standardized JSON format
  - Review all controller methods
  - Ensure success responses use {status: true, message: "...", data: {...}} format
  - Ensure error responses use {status: false, message: "..."} format
  - Use Arabic messages consistently
  - _Requirements: 9.1, 9.2, 9.5_

### 14. Cleanup and Removal

- [ ] 14.1 Remove BorrowController
  - Delete `app/Http/Controllers/Api/BorrowController.php` if exists
  - Remove borrow-related routes from routes/api.php
  - _Requirements: Requirement 14.8_

- [ ] 14.2 Clean up unused views
  - Remove any web views that are no longer used (API-only application)
  - Keep only necessary views if any admin panel remains
  - _Requirements: 9.6_

### 15. Final Verification and Testing

- [ ] 15.1 Run all migrations fresh
  - Execute `php artisan migrate:fresh --seed`
  - Verify database schema is correct
  - Verify branches are seeded
  - _Requirements: 14.1-14.9_

- [ ] 15.2 Test authentication flow
  - Test POST /api/auth/login with valid credentials and branch_id
  - Test GET /api/auth/me with valid token
  - Test POST /api/auth/logout
  - Verify token lifecycle
  - _Requirements: 3.1, 3.2, 3.4_

- [ ] 15.3 Test book CRUD operations
  - Test GET /api/books?branch_id=1 returns only IT books
  - Test POST /api/books as admin with PDF upload succeeds
  - Test POST /api/books as trainee returns 403
  - Test DELETE /api/books/{id} as admin succeeds
  - Test DELETE /api/books/{id} as trainee returns 403
  - Verify PDF files are stored correctly and URLs are accessible
  - _Requirements: 4.1, 4.2, 4.4, 4.5, 4.7, 8.6_

- [ ] 15.4 Test lesson CRUD operations
  - Test GET /api/lessons?branch_id=2 returns only Gestion lessons
  - Test POST /api/lessons with PDF upload as admin succeeds
  - Test POST /api/lessons with video upload as admin succeeds
  - Test POST /api/lessons with type='pdf' but video file returns validation error
  - Test POST /api/lessons as trainee returns 403
  - Test DELETE /api/lessons/{id} as admin succeeds
  - Verify file type validation and storage
  - _Requirements: 5.1, 5.2, 5.4, 5.5, 5.6, 8.6_

- [ ] 15.5 Test exercise creation and submission
  - Test GET /api/exercises?branch_id=1
  - Test POST /api/exercises with nested questions/answers as admin succeeds
  - Test POST /api/exercises as trainee returns 403
  - Test POST /api/exercises/{id}/submit with correct answers
  - Test POST /api/exercises/{id}/submit with mix of correct/incorrect answers
  - Verify scoring algorithm calculates correctly (score, total_points, percentage)
  - Test submission with answer_id from different question returns validation error
  - _Requirements: 6.1, 6.2, 7.1, 7.2, 7.3, 7.4, 7.5_

- [ ] 15.6 Test CORS configuration
  - Send OPTIONS preflight request to API endpoints
  - Verify Access-Control-Allow-Origin: * header
  - Verify Access-Control-Allow-Methods includes required methods
  - Verify Access-Control-Allow-Headers includes Authorization and Content-Type
  - _Requirements: 11.1, 11.2, 11.3, 11.5_

- [ ] 15.7 Test file size validation
  - Test uploading PDF > 10MB to /api/books returns validation error
  - Test uploading video > 100MB to /api/lessons returns validation error
  - Verify error messages are in Arabic
  - _Requirements: 8.7, 8.8, 8.9_

- [ ] 15.8 Verify branch filtering across all resources
  - Create books in both IT and Gestion branches
  - Verify GET /api/books?branch_id=1 returns only IT books
  - Create lessons in both branches
  - Verify GET /api/lessons?branch_id=2 returns only Gestion lessons
  - Create exercises in both branches
  - Verify GET /api/exercises?branch_id=1 returns only IT exercises
  - _Requirements: 1.1-1.7, 4.1, 5.1, 6.1_

- [ ] 15.9 Final checkpoint - Ensure all tests pass
  - Run all automated tests if any exist
  - Verify all manual tests from tasks 15.1-15.8 pass
  - Ensure no errors in logs
  - Ensure API responses are consistent and properly formatted
  - Ask the user if questions arise or if any issues need clarification

## Notes

- **Implementation Language**: PHP with Laravel framework (version 13.x based on composer.json)
- **Database**: MySQL or SQLite (configured in database/database.sqlite)
- **Authentication**: Laravel Sanctum for token-based API authentication
- **File Storage**: Laravel Storage facade with public disk (storage/app/public/)
- **Testing Framework**: PHPUnit is available (pest can be added for property-based testing if needed)

- **Tasks marked with checkpoints** (15.9): These are verification tasks to ensure all features work correctly before considering the implementation complete. They validate integration between components.

- **Admin Middleware Chain**: The admin middleware MUST be applied AFTER auth:sanctum middleware (route group nesting order matters). This ensures users are authenticated before checking admin role.

- **Transaction Rollback**: Exercise creation with nested questions/answers MUST use DB::transaction() to ensure atomicity - if any part fails, entire operation rolls back.

- **File Upload Error Handling**: If file upload succeeds but database save fails, the uploaded file MUST be deleted to prevent orphaned files in storage.

- **Branch Filtering**: All content resources (books, lessons, exercises) MUST be filtered by branch_id to maintain proper branch-based organization.

- **JSON Response Consistency**: ALL API endpoints must return standardized JSON format. Never return view() responses. All messages should be in Arabic.

- **CORS Configuration**: After updating config/cors.php, ALWAYS run `php artisan config:clear` to ensure changes take effect.

- **Enum Values**: Role enum ['متدرب', 'مدير'] and lesson type enum ['pdf', 'video'] must be properly defined in migrations. Laravel 11+ uses native PHP enums or string enums.

- **Cascade Deletes**: All foreign keys use onDelete('cascade') - deleting a branch will delete all associated users/books/lessons/exercises. This is intentional for data integrity.

- **File Size Limits**: PDF max 10MB (10240 KB), video max 100MB (102400 KB). These limits are enforced in FormRequest validation rules.

- **Storage Link**: The `php artisan storage:link` command creates a symbolic link from public/storage to storage/app/public. This must be run for uploaded files to be publicly accessible.

- **Borrowing System Removal**: The old borrowing system (Borrow model, BorrowController, borrows table) must be completely removed as it's no longer part of the application requirements.

- **Arabic Validation Messages**: All FormRequest classes must override the messages() method to provide field-specific error messages in Arabic.

- **Eager Loading**: When loading exercises with questions/answers, use eager loading (with('questions.answers')) to avoid N+1 query problems.

- **Testing Strategy**: The design document includes comprehensive property-based testing strategy using Pest PHP and Eris library. While implementing core features is priority, tests can be added iteratively.

## Task Dependency Graph

```json
{
  "waves": [
    {
      "id": 0,
      "tasks": ["1.1", "1.2", "1.3", "1.4", "1.5", "1.6", "1.7", "1.8"]
    },
    {
      "id": 1,
      "tasks": ["1.9", "12.1"]
    },
    {
      "id": 2,
      "tasks": ["2.1", "2.2", "2.3", "2.4", "2.5", "2.6", "2.7", "2.8", "12.2"]
    },
    {
      "id": 3,
      "tasks": ["3.1", "4.1", "4.2", "4.3", "4.4", "4.5", "9.1"]
    },
    {
      "id": 4,
      "tasks": ["3.2", "9.2", "13.1"]
    },
    {
      "id": 5,
      "tasks": ["5.1", "5.2", "5.3", "6.1"]
    },
    {
      "id": 6,
      "tasks": ["6.2", "6.3", "7.1"]
    },
    {
      "id": 7,
      "tasks": ["7.2", "7.3", "8.1"]
    },
    {
      "id": 8,
      "tasks": ["8.2", "8.3", "10.1", "14.1", "14.2"]
    },
    {
      "id": 9,
      "tasks": ["10.2", "11.1", "13.2"]
    },
    {
      "id": 10,
      "tasks": ["11.2", "15.1"]
    },
    {
      "id": 11,
      "tasks": ["15.2", "15.3", "15.4", "15.5", "15.6", "15.7", "15.8"]
    },
    {
      "id": 12,
      "tasks": ["15.9"]
    }
  ]
}
```
