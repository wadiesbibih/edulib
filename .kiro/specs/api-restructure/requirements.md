# Requirements Document

## Introduction
Restructure the Laravel EduLib application to be a comprehensive educational platform API with branch-based organization (IT and Gestion), role-based access control (متدرب and مدير), lessons management with PDF/video support, exercises with scoring system, and books library with file uploads. The system uses Laravel Sanctum for authentication with proper JSON responses, CORS configuration, and standardized API patterns.

## Glossary

- **API_System**: The restructured Laravel EduLib API application
- **Auth_Controller**: API controller handling user authentication operations with branch and role support
- **Book_Controller**: API controller managing book CRUD operations with PDF uploads
- **Lesson_Controller**: API controller managing lessons with PDF/video file uploads
- **Exercise_Controller**: API controller managing exercises, questions, answers, and submissions
- **Branch**: Educational division (IT or Gestion) that organizes content
- **Trainee_Role**: User role 'متدرب' with browse and solve permissions
- **Admin_Role**: User role 'مدير' with full CRUD permissions plus all Trainee_Role permissions
- **Sanctum_Token**: Laravel Sanctum authentication token for API access
- **Form_Request**: Laravel validation request classes for input validation
- **JSON_Response**: Standardized JSON response format for all API endpoints
- **CORS_Config**: Cross-Origin Resource Sharing configuration for API access
- **Admin_Middleware**: Middleware that verifies user role is 'مدير'
- **Lesson_Type**: Enum type for lessons ['pdf', 'video']
- **File_Upload**: Multipart form-data file handling for PDFs and videos

## Requirements

### Requirement 1: Branch System

**User Story:** As a system administrator, I want to organize content by branches (IT and Gestion), so that students access relevant materials for their division.

#### Acceptance Criteria

1. THE API_System SHALL maintain a branches table with id and name fields
2. THE API_System SHALL support exactly two Branch records: 'IT' and 'Gestion'
3. WHEN retrieving branch information THEN the API_System SHALL return branch id and name
4. THE users table SHALL reference Branch via branch_id foreign key
5. THE books table SHALL reference Branch via branch_id foreign key
6. THE lessons table SHALL reference Branch via branch_id foreign key
7. THE exercises table SHALL reference Branch via branch_id foreign key

### Requirement 2: Role-Based Access Control System

**User Story:** As a system administrator, I want role-based access control with trainees and admins, so that permissions are properly enforced.

#### Acceptance Criteria

1. THE users table SHALL include role enum field with values ['متدرب', 'مدير']
2. WHEN a user with Trainee_Role authenticates THEN they SHALL browse books, lessons, and solve exercises
3. WHEN a user with Admin_Role authenticates THEN they SHALL have all Trainee_Role permissions plus CRUD operations
4. THE Admin_Middleware SHALL verify authenticated user role equals 'مدير'
5. IF user role is not 'مدير' WHEN accessing admin endpoint THEN the API_System SHALL return 403 Forbidden status with {status: false, message: "غير مصرح"}

### Requirement 3: Authentication with Branch and Role

**User Story:** As a user, I want to authenticate with branch selection and role assignment, so that I can access appropriate content.

#### Acceptance Criteria

1. WHEN a user registers via POST /api/auth/login THEN the Auth_Controller SHALL validate credentials, branch_id, and return {status: true, token: "xxx", user: {id, name, email, role, branch_id}}
2. WHEN a user requests profile via GET /api/auth/me THEN the Auth_Controller SHALL return authenticated user data including role and branch_id
3. IF authentication fails THEN the Auth_Controller SHALL return {status: false, message: "بيانات الدخول غير صحيحة"}
4. WHEN a user logs out THEN the Auth_Controller SHALL delete the current Sanctum_Token
5. THE Auth_Controller SHALL use LoginRequest Form_Request for validation with branch_id required

### Requirement 4: Books Management with File Uploads

**User Story:** As an admin, I want to manage books with PDF uploads for each branch and year, so that students can access digital book content.

#### Acceptance Criteria

1. WHEN fetching books via GET /api/books?branch_id=1 THEN the Book_Controller SHALL return books filtered by branch_id with pagination
2. WHEN creating a book via POST /api/books THEN the Book_Controller SHALL accept File_Upload for PDF, validate file type, store in storage/app/public/pdfs/, and save pdf_url to database
3. WHEN creating a book THEN the Book_Controller SHALL require title, author, category, year, branch_id, and pdf file
4. WHEN deleting a book via DELETE /api/books/{id} THEN the Book_Controller SHALL verify Admin_Role via Admin_Middleware and remove book record
5. IF user lacks Admin_Role WHEN accessing POST or DELETE book endpoints THEN the API_System SHALL return 403 Forbidden
6. THE books table SHALL include fields: id, title, author, category, year, branch_id, pdf_url, timestamps
7. WHEN returning book data THEN the Book_Controller SHALL return accessible PDF URL for downloads

### Requirement 5: Lessons Management with File Uploads

**User Story:** As an admin, I want to manage lessons with PDF or video uploads, so that students can access learning materials.

#### Acceptance Criteria

1. WHEN fetching lessons via GET /api/lessons?branch_id=1 THEN the Lesson_Controller SHALL return lessons filtered by branch_id
2. WHEN creating a lesson via POST /api/lessons THEN the Lesson_Controller SHALL accept File_Upload, validate type (pdf or mp4), store in storage/app/public/pdfs/ or storage/app/public/videos/, and save file_url
3. THE lessons table SHALL include Lesson_Type enum field with values ['pdf', 'video']
4. WHEN creating a lesson THEN the Lesson_Controller SHALL require title, type, branch_id, and corresponding file upload
5. WHEN deleting a lesson via DELETE /api/lessons/{id} THEN the Lesson_Controller SHALL verify Admin_Role and remove lesson record
6. IF uploaded file type doesn't match Lesson_Type THEN the Lesson_Controller SHALL return validation error
7. THE Lesson_Controller SHALL use Admin_Middleware for POST and DELETE endpoints

### Requirement 6: Exercises Management System

**User Story:** As an admin, I want to create exercises with questions and answers, so that students can practice and be assessed.

#### Acceptance Criteria

1. WHEN fetching exercises via GET /api/exercises?branch_id=1 THEN the Exercise_Controller SHALL return exercises filtered by branch_id
2. WHEN creating an exercise via POST /api/exercises THEN the Exercise_Controller SHALL require title, branch_id, and nested questions array
3. WHEN creating an exercise THEN each question SHALL require text, points, and answers array
4. WHEN creating answers THEN each answer SHALL require text and is_correct boolean
5. THE exercises table SHALL include fields: id, title, branch_id, timestamps
6. THE questions table SHALL include fields: id, exercise_id, text, points, timestamps
7. THE answers table SHALL include fields: id, question_id, text, is_correct, timestamps
8. THE Exercise_Controller SHALL use Admin_Middleware for POST /api/exercises endpoint

### Requirement 7: Exercise Submission and Scoring

**User Story:** As a trainee, I want to submit exercise answers and receive scores, so that I can track my learning progress.

#### Acceptance Criteria

1. WHEN submitting an exercise via POST /api/exercises/{id}/submit THEN the Exercise_Controller SHALL accept array of {question_id, answer_id} pairs
2. WHEN calculating score THEN the Exercise_Controller SHALL verify each answer's is_correct field
3. WHEN calculating total score THEN the Exercise_Controller SHALL sum points for questions with correct answers
4. WHEN submission completes THEN the Exercise_Controller SHALL return {status: true, score: X, total_points: Y, percentage: Z}
5. IF submitted answer_id doesn't belong to question_id THEN the Exercise_Controller SHALL return validation error
6. THE Exercise_Controller SHALL allow authenticated users (Trainee_Role or Admin_Role) to submit exercises

### Requirement 8: File Upload Validation and Storage

**User Story:** As a system administrator, I want robust file upload validation and secure storage, so that only valid files are accepted.

#### Acceptance Criteria

1. WHEN accepting File_Upload THEN the API_System SHALL validate multipart/form-data content type
2. WHEN uploading PDF files THEN the API_System SHALL validate mime type is 'application/pdf'
3. WHEN uploading video files THEN the API_System SHALL validate mime type is 'video/mp4'
4. WHEN storing PDF files THEN the API_System SHALL save to storage/app/public/pdfs/ directory
5. WHEN storing video files THEN the API_System SHALL save to storage/app/public/videos/ directory
6. WHEN file upload succeeds THEN the API_System SHALL return publicly accessible file URL
7. IF file validation fails THEN the API_System SHALL return {status: false, message: "نوع الملف غير صالح"}
8. THE API_System SHALL limit PDF file size to 10MB maximum
9. THE API_System SHALL limit video file size to 100MB maximum

### Requirement 9: Standardized JSON Response Format

**User Story:** As an API consumer, I want consistent JSON response formats, so that I can reliably parse API responses.

#### Acceptance Criteria

1. FOR ALL successful API responses THEN the API_System SHALL return JSON with {status: true, message: "...", data: {...}}
2. FOR ALL error responses THEN the API_System SHALL return JSON with {status: false, message: "..."}
3. FOR ALL validation errors THEN the API_System SHALL return JSON with {status: false, message: "خطأ في البيانات", errors: {...}}
4. THE API_System SHALL use appropriate HTTP status codes (200, 201, 400, 401, 403, 404, 500)
5. THE API_System SHALL support Arabic messages in all JSON_Response objects
6. THE API_System SHALL never return view() responses, only JSON responses

### Requirement 10: FormRequest Validation System

**User Story:** As a system administrator, I want robust input validation, so that invalid data is rejected with clear error messages.

#### Acceptance Criteria

1. THE Auth_Controller SHALL use LoginRequest Form_Request for login validation with branch_id
2. THE Book_Controller SHALL use CreateBookRequest Form_Request for book creation validation
3. THE Lesson_Controller SHALL use CreateLessonRequest Form_Request for lesson creation validation
4. THE Exercise_Controller SHALL use CreateExerciseRequest Form_Request for exercise creation validation
5. THE Exercise_Controller SHALL use SubmitExerciseRequest Form_Request for submission validation
6. WHEN validation fails THEN the API_System SHALL return validation error JSON_Response with field-specific errors
7. THE Form_Request classes SHALL define validation rules and custom error messages in Arabic

### Requirement 11: CORS Configuration

**User Story:** As a frontend developer, I want proper CORS configuration, so that web applications can access the API from different domains.

#### Acceptance Criteria

1. THE CORS_Config SHALL allow all origins (*) for API access
2. THE CORS_Config SHALL allow all HTTP methods (*) for flexibility
3. THE CORS_Config SHALL allow all headers (*) for comprehensive access
4. AFTER CORS changes THEN the API_System SHALL clear configuration cache using `php artisan config:clear`
5. WHEN frontend makes API request THEN appropriate CORS headers SHALL be returned including Access-Control-Allow-Origin

### Requirement 12: Admin Middleware Protection

**User Story:** As a security administrator, I want admin-only endpoints protected by middleware, so that only authorized users can modify content.

#### Acceptance Criteria

1. THE Admin_Middleware SHALL verify authenticated user exists via auth:sanctum
2. THE Admin_Middleware SHALL check user role equals 'مدير'
3. IF user is not authenticated WHEN accessing admin endpoint THEN the API_System SHALL return 401 Unauthorized
4. IF user role is not 'مدير' WHEN accessing admin endpoint THEN the API_System SHALL return 403 Forbidden with {status: false, message: "غير مصرح"}
5. THE Admin_Middleware SHALL protect POST /api/books, DELETE /api/books/{id}
6. THE Admin_Middleware SHALL protect POST /api/lessons, DELETE /api/lessons/{id}
7. THE Admin_Middleware SHALL protect POST /api/exercises

### Requirement 13: Protected Route Configuration

**User Story:** As a security administrator, I want proper token-based authentication protection, so that API access is secure and scalable.

#### Acceptance Criteria

1. THE API_System SHALL use Laravel Sanctum middleware (auth:sanctum) for authenticated routes
2. AUTHENTICATED routes SHALL include: /api/auth/me, /api/exercises/{id}/submit
3. ADMIN-PROTECTED routes SHALL include: POST /api/books, DELETE /api/books/{id}, POST /api/lessons, DELETE /api/lessons/{id}, POST /api/exercises
4. PUBLIC routes SHALL include: POST /api/auth/login, GET /api/books, GET /api/lessons, GET /api/exercises
5. WHEN accessing authenticated endpoints without valid Sanctum_Token THEN the API_System SHALL return 401 Unauthorized status
6. WHEN Sanctum_Token is expired or invalid THEN the API_System SHALL return 401 Unauthorized status

### Requirement 14: Database Schema Requirements

**User Story:** As a database administrator, I want properly structured tables with foreign key relationships, so that data integrity is maintained.

#### Acceptance Criteria

1. THE users table SHALL include: id, name, email, password, role enum['متدرب','مدير'], branch_id foreign key, timestamps
2. THE branches table SHALL include: id, name, timestamps
3. THE books table SHALL include: id, title, author, category, year, branch_id foreign key, pdf_url, timestamps
4. THE lessons table SHALL include: id, title, type enum['pdf','video'], file_url, branch_id foreign key, timestamps
5. THE exercises table SHALL include: id, title, branch_id foreign key, timestamps
6. THE questions table SHALL include: id, exercise_id foreign key, text, points, timestamps
7. THE answers table SHALL include: id, question_id foreign key, text, is_correct boolean, timestamps
8. THE API_System SHALL remove borrows table and all borrowing-related schema
9. ALL foreign keys SHALL use onDelete('cascade') for referential integrity