# API Restructure Design Document

## Overview

This document outlines the technical design for restructuring the existing Laravel EduLib application into a comprehensive educational platform API with branch-based organization, role-based access control, multimedia content management, and interactive exercise system.

The primary goals are:
1. Convert the application to be API-only with standardized JSON responses
2. Implement branch-based organization (IT and Gestion) for all content
3. Implement role-based access control (متدرب trainee and مدير admin)
4. Add lessons management with PDF and video file upload support
5. Add exercises system with questions, answers, and automatic scoring
6. Maintain books library with PDF upload capabilities
7. Remove borrowing system completely
8. Centralize validation using FormRequest classes with Arabic messages
9. Configure proper CORS headers and file storage for cross-origin API access
10. Implement Admin middleware for protecting creation/deletion endpoints

## Architecture

### Current State Analysis

The existing Laravel application has:
1. **Borrowing-centric system** - Book borrowing and returns with Borrow model
2. **Basic course structure** - Courses and enrollments
3. **No branch organization** - Content not organized by educational division
4. **No role-based access** - No distinction between trainees and administrators
5. **No multimedia content** - No lessons with PDF/video support
6. **No exercise system** - No interactive assessments or scoring

### Target Architecture

The restructured application will be a **comprehensive educational platform API** with the following characteristics:

```
┌─────────────────────────────────────────────────────────────┐
│                     Frontend Clients                        │
│            (Web App, Mobile App, Admin Panel)               │
└────────────────────────┬────────────────────────────────────┘
                         │ HTTPS + Bearer Token
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                    API Gateway Layer                         │
│         CORS Headers | Sanctum Auth | Admin Middleware      │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                   Controller Layer                           │
│  AuthController | BookController | LessonController |        │
│           ExerciseController (with nested resources)         │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                  Validation Layer                            │
│  FormRequest classes with Arabic validation messages         │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                    Model Layer                               │
│  User | Branch | Book | Lesson | Exercise |                 │
│         Question | Answer (with relationships)               │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                  Database (MySQL/SQLite)                     │
│     Tables: users, branches, books, lessons, exercises,      │
│               questions, answers                             │
└─────────────────────────────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│                  File Storage Layer                          │
│    storage/app/public/pdfs/ | storage/app/public/videos/    │
└─────────────────────────────────────────────────────────────┘
```

### Key Architectural Decisions

1. **API-Only Design**: All controllers return only JSON responses with standardized format {status, message, data/errors}
2. **Branch-Based Organization**: All content (books, lessons, exercises) organized by branch (IT or Gestion)
3. **Role-Based Access Control**: Two roles (متدرب trainee with read/solve, مدير admin with full CRUD)
4. **Stateless Authentication**: Laravel Sanctum token-based authentication for all protected endpoints
5. **File Upload Architecture**: Multipart/form-data handling with validation for PDFs (books, lessons) and videos (lessons)
6. **Nested Resource Creation**: Exercises created with questions and answers in single transaction
7. **Admin Middleware Protection**: Separate middleware verifies role === 'مدير' for creation/deletion endpoints
8. **FormRequest Validation**: Centralized validation with Arabic error messages
9. **No Borrowing System**: Complete removal of borrow-related functionality
10. **Exercise Scoring Algorithm**: Automatic calculation based on correct answers and question points

## Components and Interfaces

### 1. Controller Structure

All controllers will be located in `app/Http/Controllers/Api/` directory:

- **AuthController**: Handles authentication with branch and role support (login, me, logout)
- **BookController**: Manages books with PDF uploads and branch filtering (index, store, destroy)
- **LessonController**: Manages lessons with PDF/video uploads and branch filtering (index, store, destroy)
- **ExerciseController**: Manages exercises with nested questions/answers and submission scoring (index, store, submit)

**Removed Controllers**:
- **BorrowController**: Completely removed (no borrowing system)

### 2. Middleware Stack

- **CORS**: Cross-Origin Resource Sharing headers configured for all origins (*)
- **auth:sanctum**: Token-based authentication for protected endpoints
- **admin**: Custom middleware verifying user role === 'مدير' for admin-only endpoints
- **api**: API-specific middleware (JSON responses, Accept: application/json)

### 3. Admin Middleware Implementation

**File**: `app/Http/Middleware/AdminMiddleware.php`

**Strategy**:
1. Verify user is authenticated (auth:sanctum must run first)
2. Check if `$request->user()->role === 'مدير'`
3. Return 403 Forbidden with `{status: false, message: "غير مصرح"}` if check fails
4. Call `$next($request)` if check passes

**Registration**: Add to `app/Http/Kernel.php` in `$middlewareAliases` as `'admin' => \App\Http\Middleware\AdminMiddleware::class`

**Usage**: Apply to routes requiring admin access:
```php
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::post('/books', [BookController::class, 'store']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
    Route::post('/lessons', [LessonController::class, 'store']);
    Route::delete('/lessons/{id}', [LessonController::class, 'destroy']);
    Route::post('/exercises', [ExerciseController::class, 'store']);
});
```

### 4. Request Validation (FormRequest Classes)

FormRequest classes in `app/Http/Requests/Api/`:

- **LoginRequest**: Email, password, branch_id validation with Arabic messages
- **CreateBookRequest**: Title, author, category, year, branch_id, PDF file validation
- **CreateLessonRequest**: Title, type (pdf/video), branch_id, file validation matching type
- **CreateExerciseRequest**: Title, branch_id, nested questions array with answers validation
- **SubmitExerciseRequest**: Array of {question_id, answer_id} pairs validation

**Validation Strategy**:
- Use Laravel validation rules in `rules()` method
- Override `messages()` method to provide Arabic error messages
- File validation includes: required, mimes (pdf or mp4), max size (10MB for PDF, 100MB for video)
- Nested validation for exercise questions and answers using array validation

**Example Structure**:
```php
public function rules(): array
{
    return [
        'title' => 'required|string|max:255',
        'branch_id' => 'required|exists:branches,id',
        'questions' => 'required|array|min:1',
        'questions.*.text' => 'required|string',
        'questions.*.points' => 'required|integer|min:1',
        'questions.*.answers' => 'required|array|min:2',
        'questions.*.answers.*.text' => 'required|string',
        'questions.*.answers.*.is_correct' => 'required|boolean',
    ];
}
```

### 5. File Upload Architecture

**Storage Configuration** (`config/filesystems.php`):
- Public disk: `storage/app/public`
- Symbolic link: `php artisan storage:link` creates `public/storage` → `storage/app/public`
- PDF storage: `storage/app/public/pdfs/`
- Video storage: `storage/app/public/videos/`

**File Upload Strategy**:
1. Accept `multipart/form-data` requests
2. Validate file type using `mimes` rule
3. Store using Laravel's `$request->file('field')->store('pdfs', 'public')`
4. Save returned path to database (e.g., `pdfs/filename.pdf`)
5. Return accessible URL using `asset('storage/' . $path)` or `Storage::url($path)`

**Validation Middleware/Logic**:
- PDF files: `mimes:pdf|max:10240` (10MB = 10240 KB)
- Video files: `mimes:mp4|max:102400` (100MB = 102400 KB)
- Type matching: For lessons, validate file type matches lesson type enum

**File Serving**:
- Files served via `/storage/pdfs/filename.pdf` or `/storage/videos/filename.mp4`
- Laravel automatically handles serving from `public/storage` (symlinked to `storage/app/public`)
- URLs returned in API responses: `{"pdf_url": "http://domain.com/storage/pdfs/file.pdf"}`

### 6. Exercise Scoring Algorithm

**Implementation in ExerciseController::submit()**:

```php
// Pseudo-code algorithm:
1. Load exercise with questions and answers
2. Validate submitted answer_ids belong to their respective question_ids
3. Initialize score = 0, total_points = 0
4. For each question in exercise:
   a. total_points += question.points
   b. Find submitted answer_id for this question_id
   c. Load answer record and check is_correct
   d. If is_correct === true: score += question.points
5. Calculate percentage = (score / total_points) * 100
6. Return {status: true, score: X, total_points: Y, percentage: Z}
```

**Error Handling**:
- If submitted answer_id doesn't exist: validation error
- If answer_id doesn't belong to question_id: validation error "الإجابة لا تنتمي للسؤال"
- If question_id not in exercise: validation error

### 7. Response Format Standardization

All API responses follow this structure:

**Success Response**:
```json
{
  "status": true,
  "message": "عملية ناجحة",
  "data": { ... }
}
```

**Error Response**:
```json
{
  "status": false,
  "message": "رسالة الخطأ"
}
```

**Validation Error Response**:
```json
{
  "status": false,
  "message": "خطأ في البيانات",
  "errors": {
    "field_name": ["رسالة الخطأ"]
  }
}
```

**HTTP Status Codes**:
- 200 OK: Successful GET, POST (login), DELETE
- 201 Created: Successful POST (resource creation)
- 400 Bad Request: Business logic errors (e.g., no available copies)
- 401 Unauthorized: Missing or invalid authentication token
- 403 Forbidden: Valid token but insufficient permissions (not admin)
- 404 Not Found: Resource doesn't exist
- 422 Unprocessable Entity: Validation errors
- 500 Internal Server Error: Unexpected server errors

## Data Models

### 1. Branch Model (`App\Models\Branch`)
- `id`: Primary key
- `name`: Branch name (IT or Gestion)
- `created_at`, `updated_at`: Timestamps

**Relationships**:
- `hasMany(User::class)`: Users belong to this branch
- `hasMany(Book::class)`: Books belong to this branch
- `hasMany(Lesson::class)`: Lessons belong to this branch
- `hasMany(Exercise::class)`: Exercises belong to this branch

### 2. User Model (`App\Models\User`)
- `id`: Primary key
- `name`: User's full name
- `email`: Unique email address
- `password`: Bcrypt hashed password
- `role`: Enum ['متدرب', 'مدير'] - User role
- `branch_id`: Foreign key to Branch
- `created_at`, `updated_at`: Timestamps

**Relationships**:
- `belongsTo(Branch::class)`: User belongs to a branch

**Attributes**:
- `role` default value: 'متدرب'
- `password` automatically hashed using Laravel mutator

### 3. Book Model (`App\Models\Book`)
- `id`: Primary key
- `title`: Book title
- `author`: Author name
- `category`: Book category (e.g., برمجة, إدارة, قواعد بيانات)
- `year`: Academic year (e.g., السنة الأولى, السنة الثانية)
- `branch_id`: Foreign key to Branch
- `pdf_url`: Stored PDF file path (e.g., pdfs/book.pdf)
- `created_at`, `updated_at`: Timestamps

**Relationships**:
- `belongsTo(Branch::class)`: Book belongs to a branch

**Removed Fields**:
- ~~`available_copies`~~: No longer tracking inventory
- ~~`total_copies`~~: No longer tracking inventory
- ~~`isbn`~~: Removed
- ~~`cover_image`~~: Removed

### 4. Lesson Model (`App\Models\Lesson`)
- `id`: Primary key
- `title`: Lesson title
- `type`: Enum ['pdf', 'video'] - Lesson content type
- `file_url`: Stored file path (pdfs/lesson.pdf or videos/lesson.mp4)
- `branch_id`: Foreign key to Branch
- `created_at`, `updated_at`: Timestamps

**Relationships**:
- `belongsTo(Branch::class)`: Lesson belongs to a branch

**File Storage**:
- PDF lessons: Stored in `storage/app/public/pdfs/`
- Video lessons: Stored in `storage/app/public/videos/`

### 5. Exercise Model (`App\Models\Exercise`)
- `id`: Primary key
- `title`: Exercise title
- `branch_id`: Foreign key to Branch
- `created_at`, `updated_at`: Timestamps

**Relationships**:
- `belongsTo(Branch::class)`: Exercise belongs to a branch
- `hasMany(Question::class)`: Exercise has many questions

### 6. Question Model (`App\Models\Question`)
- `id`: Primary key
- `exercise_id`: Foreign key to Exercise
- `text`: Question text
- `points`: Points awarded for correct answer (integer)
- `created_at`, `updated_at`: Timestamps

**Relationships**:
- `belongsTo(Exercise::class)`: Question belongs to an exercise
- `hasMany(Answer::class)`: Question has many answers

### 7. Answer Model (`App\Models\Answer`)
- `id`: Primary key
- `question_id`: Foreign key to Question
- `text`: Answer text
- `is_correct`: Boolean indicating if this is the correct answer
- `created_at`, `updated_at`: Timestamps

**Relationships**:
- `belongsTo(Question::class)`: Answer belongs to a question

**Business Rules**:
- Each question should have at least one correct answer (is_correct = true)
- Each question should have multiple answers (minimum 2) for meaningful assessment

### Removed Models

- **Borrow Model**: Completely removed (no borrowing system)
- **Course Model**: Removed (replaced by Lesson and Exercise models)
- **Enrollment Model**: Removed (no enrollment tracking)

### Database Schema Relationships

```
┌─────────────┐
│   Branch    │
│  id, name   │
└──────┬──────┘
       │
       │ (one-to-many)
       │
       ├────────────────────────────────────────┐
       │                                        │
       ▼                                        ▼
┌──────────────────┐                    ┌──────────────────┐
│      User        │                    │      Book        │
│ id, name, email  │                    │  id, title, ...  │
│ role, branch_id  │                    │    branch_id     │
└──────────────────┘                    │     pdf_url      │
                                        └──────────────────┘
       │
       │ (one-to-many)
       │
       ├────────────────────────────────────────┐
       │                                        │
       ▼                                        ▼
┌──────────────────┐                    ┌──────────────────┐
│     Lesson       │                    │    Exercise      │
│  id, title,type  │                    │   id, title,     │
│    file_url,     │                    │    branch_id     │
│    branch_id     │                    └────────┬─────────┘
└──────────────────┘                             │
                                                 │ (one-to-many)
                                                 ▼
                                        ┌──────────────────┐
                                        │    Question      │
                                        │  id, text,       │
                                        │ exercise_id,     │
                                        │     points       │
                                        └────────┬─────────┘
                                                 │
                                                 │ (one-to-many)
                                                 ▼
                                        ┌──────────────────┐
                                        │     Answer       │
                                        │  id, text,       │
                                        │  question_id,    │
                                        │   is_correct     │
                                        └──────────────────┘
```

**Foreign Key Relationships**:
- `users.branch_id` → `branches.id` (onDelete cascade)
- `books.branch_id` → `branches.id` (onDelete cascade)
- `lessons.branch_id` → `branches.id` (onDelete cascade)
- `exercises.branch_id` → `branches.id` (onDelete cascade)
- `questions.exercise_id` → `exercises.id` (onDelete cascade)
- `answers.question_id` → `questions.id` (onDelete cascade)

**Cascade Delete Behavior**:
- Deleting a branch deletes all associated users, books, lessons, and exercises
- Deleting an exercise deletes all associated questions
- Deleting a question deletes all associated answers

### Indexes for Performance

```sql
-- User table
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role_branch ON users(role, branch_id);

-- Book table
CREATE INDEX idx_books_branch ON books(branch_id);
CREATE INDEX idx_books_category_branch ON books(category, branch_id);
CREATE INDEX idx_books_year_branch ON books(year, branch_id);

-- Lesson table
CREATE INDEX idx_lessons_branch ON lessons(branch_id);
CREATE INDEX idx_lessons_type_branch ON lessons(type, branch_id);

-- Exercise table
CREATE INDEX idx_exercises_branch ON exercises(branch_id);

-- Question table
CREATE INDEX idx_questions_exercise ON questions(exercise_id);

-- Answer table
CREATE INDEX idx_answers_question ON answers(question_id);
CREATE INDEX idx_answers_question_correct ON answers(question_id, is_correct);

-- Search optimization (if full-text search needed)
CREATE FULLTEXT INDEX idx_books_search ON books(title, author);
CREATE FULLTEXT INDEX idx_lessons_search ON lessons(title);
```

## API Endpoints Specification

### Authentication Endpoints

| Method | Endpoint | Description | Authentication | Admin Required | Response |
|--------|----------|-------------|----------------|----------------|----------|
| POST | `/api/auth/login` | Login with email, password, branch_id | None | No | 200 OK with token |
| GET | `/api/auth/me` | Get authenticated user data | Sanctum token | No | 200 OK with user |
| POST | `/api/auth/logout` | Logout and delete token | Sanctum token | No | 200 OK |

### Book Endpoints

| Method | Endpoint | Description | Authentication | Admin Required | Response |
|--------|----------|-------------|----------------|----------------|----------|
| GET | `/api/books?branch_id=1` | List books by branch with pagination | None | No | 200 OK with books |
| POST | `/api/books` | Create book with PDF upload | Sanctum token | Yes | 201 Created |
| DELETE | `/api/books/{id}` | Delete book | Sanctum token | Yes | 200 OK |

### Lesson Endpoints

| Method | Endpoint | Description | Authentication | Admin Required | Response |
|--------|----------|-------------|----------------|----------------|----------|
| GET | `/api/lessons?branch_id=1` | List lessons by branch | None | No | 200 OK with lessons |
| POST | `/api/lessons` | Create lesson with PDF/video upload | Sanctum token | Yes | 201 Created |
| DELETE | `/api/lessons/{id}` | Delete lesson | Sanctum token | Yes | 200 OK |

### Exercise Endpoints

| Method | Endpoint | Description | Authentication | Admin Required | Response |
|--------|----------|-------------|----------------|----------------|----------|
| GET | `/api/exercises?branch_id=1` | List exercises by branch | None | No | 200 OK with exercises |
| POST | `/api/exercises` | Create exercise with questions/answers | Sanctum token | Yes | 201 Created |
| POST | `/api/exercises/{id}/submit` | Submit exercise answers for scoring | Sanctum token | No | 200 OK with score |

### Request/Response Examples

#### Login Request
```json
POST /api/auth/login
Content-Type: application/json

{
  "email": "student@example.com",
  "password": "password123",
  "branch_id": 1
}
```

#### Login Response (Success)
```json
{
  "status": true,
  "message": "تم تسجيل الدخول بنجاح",
  "data": {
    "token": "1|abcdefghijklmnopqrstuvwxyz123456",
    "user": {
      "id": 1,
      "name": "محمد أحمد",
      "email": "student@example.com",
      "role": "متدرب",
      "branch_id": 1
    }
  }
}
```

#### Get Current User Request
```json
GET /api/auth/me
Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz123456
```

#### Get Current User Response
```json
{
  "status": true,
  "message": "تم استرجاع بيانات المستخدم",
  "data": {
    "id": 1,
    "name": "محمد أحمد",
    "email": "student@example.com",
    "role": "متدرب",
    "branch_id": 1
  }
}
```

#### Create Book Request (Multipart/Form-Data)
```http
POST /api/books
Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz123456
Content-Type: multipart/form-data

--boundary
Content-Disposition: form-data; name="title"

كتاب البرمجة الكائنية
--boundary
Content-Disposition: form-data; name="author"

د. أحمد محمد
--boundary
Content-Disposition: form-data; name="category"

برمجة
--boundary
Content-Disposition: form-data; name="year"

السنة الأولى
--boundary
Content-Disposition: form-data; name="branch_id"

1
--boundary
Content-Disposition: form-data; name="pdf"; filename="book.pdf"
Content-Type: application/pdf

[Binary PDF data]
--boundary--
```

#### Create Book Response (Success)
```json
{
  "status": true,
  "message": "تم إضافة الكتاب بنجاح",
  "data": {
    "id": 10,
    "title": "كتاب البرمجة الكائنية",
    "author": "د. أحمد محمد",
    "category": "برمجة",
    "year": "السنة الأولى",
    "branch_id": 1,
    "pdf_url": "http://domain.com/storage/pdfs/book_12345.pdf",
    "created_at": "2024-01-15T10:30:00Z"
  }
}
```

#### Get Books Request
```http
GET /api/books?branch_id=1&page=1
```

#### Get Books Response
```json
{
  "status": true,
  "message": "تم استرجاع الكتب بنجاح",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 10,
        "title": "كتاب البرمجة الكائنية",
        "author": "د. أحمد محمد",
        "category": "برمجة",
        "year": "السنة الأولى",
        "branch_id": 1,
        "pdf_url": "http://domain.com/storage/pdfs/book_12345.pdf"
      }
    ],
    "total": 25,
    "per_page": 15,
    "last_page": 2
  }
}
```

#### Create Lesson Request (Multipart/Form-Data with Video)
```http
POST /api/lessons
Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz123456
Content-Type: multipart/form-data

--boundary
Content-Disposition: form-data; name="title"

مقدمة في قواعد البيانات
--boundary
Content-Disposition: form-data; name="type"

video
--boundary
Content-Disposition: form-data; name="branch_id"

1
--boundary
Content-Disposition: form-data; name="file"; filename="lesson.mp4"
Content-Type: video/mp4

[Binary video data]
--boundary--
```

#### Create Lesson Response (Success)
```json
{
  "status": true,
  "message": "تم إضافة الدرس بنجاح",
  "data": {
    "id": 5,
    "title": "مقدمة في قواعد البيانات",
    "type": "video",
    "file_url": "http://domain.com/storage/videos/lesson_67890.mp4",
    "branch_id": 1,
    "created_at": "2024-01-15T11:00:00Z"
  }
}
```

#### Create Exercise Request (Nested JSON)
```json
POST /api/exercises
Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz123456
Content-Type: application/json

{
  "title": "تمرين البرمجة الكائنية",
  "branch_id": 1,
  "questions": [
    {
      "text": "ما هو الوراثة في البرمجة الكائنية؟",
      "points": 10,
      "answers": [
        {"text": "آلية لإعادة استخدام الكود", "is_correct": true},
        {"text": "آلية لإخفاء البيانات", "is_correct": false},
        {"text": "آلية لتعدد الأشكال", "is_correct": false}
      ]
    },
    {
      "text": "ما هي الكبسولة؟",
      "points": 5,
      "answers": [
        {"text": "إخفاء تفاصيل التنفيذ", "is_correct": true},
        {"text": "إنشاء كائنات جديدة", "is_correct": false}
      ]
    }
  ]
}
```

#### Create Exercise Response (Success)
```json
{
  "status": true,
  "message": "تم إضافة التمرين بنجاح",
  "data": {
    "id": 8,
    "title": "تمرين البرمجة الكائنية",
    "branch_id": 1,
    "questions": [
      {
        "id": 20,
        "text": "ما هو الوراثة في البرمجة الكائنية؟",
        "points": 10,
        "answers": [
          {"id": 60, "text": "آلية لإعادة استخدام الكود", "is_correct": true},
          {"id": 61, "text": "آلية لإخفاء البيانات", "is_correct": false},
          {"id": 62, "text": "آلية لتعدد الأشكال", "is_correct": false}
        ]
      },
      {
        "id": 21,
        "text": "ما هي الكبسولة؟",
        "points": 5,
        "answers": [
          {"id": 63, "text": "إخفاء تفاصيل التنفيذ", "is_correct": true},
          {"id": 64, "text": "إنشاء كائنات جديدة", "is_correct": false}
        ]
      }
    ],
    "created_at": "2024-01-15T12:00:00Z"
  }
}
```

#### Submit Exercise Request
```json
POST /api/exercises/8/submit
Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz123456
Content-Type: application/json

{
  "answers": [
    {"question_id": 20, "answer_id": 60},
    {"question_id": 21, "answer_id": 64}
  ]
}
```

#### Submit Exercise Response (Success)
```json
{
  "status": true,
  "message": "تم تسليم التمرين بنجاح",
  "data": {
    "score": 10,
    "total_points": 15,
    "percentage": 66.67
  }
}
```

#### Error Response (Admin Access Required)
```json
HTTP 403 Forbidden

{
  "status": false,
  "message": "غير مصرح"
}
```

#### Error Response (Validation)
```json
HTTP 422 Unprocessable Entity

{
  "status": false,
  "message": "خطأ في البيانات",
  "errors": {
    "branch_id": ["حقل الفرع مطلوب"],
    "pdf": ["يجب أن يكون الملف من نوع PDF"]
  }
}
```

#### Error Response (File Type Mismatch)
```json
HTTP 422 Unprocessable Entity

{
  "status": false,
  "message": "نوع الملف غير صالح"
}
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Branch Filtering Consistency

*For any* resource type (books, lessons, exercises) and any branch_id, querying with branch_id parameter SHALL return only resources belonging to that branch, and the result set SHALL NOT contain resources from other branches.

**Validates: Requirements 4.1, 5.1, 6.1**

### Property 2: Role-Based Access Control

*For any* authenticated user, API endpoints SHALL enforce role-based permissions where trainee role ('متدرب') can access GET endpoints and POST exercise submissions, while admin role ('مدير') can additionally access POST create endpoints and DELETE endpoints, and any attempt by non-admin to access admin-protected endpoints SHALL return 403 Forbidden with appropriate Arabic message.

**Validates: Requirements 2.2, 2.3, 2.4, 2.5, 4.5, 12.1, 12.2, 12.3, 12.4**

### Property 3: Authentication Token Lifecycle

*For any* valid user credentials with branch_id, successful login SHALL issue a Sanctum token that remains valid for accessing protected endpoints until explicitly revoked via logout, and after logout the token SHALL be invalid for further requests.

**Validates: Requirements 3.1, 3.2, 3.4, 13.1, 13.5, 13.6**

### Property 4: File Upload and Storage

*For any* valid file upload (PDF or video), the system SHALL validate mime type matches expected type (application/pdf for PDFs, video/mp4 for videos), store the file in the appropriate directory (storage/app/public/pdfs/ or storage/app/public/videos/), save the file path to database, and return a publicly accessible URL in the API response.

**Validates: Requirements 4.2, 4.7, 5.2, 8.2, 8.3, 8.4, 8.5, 8.6**

### Property 5: File Type Validation for Lessons

*For any* lesson creation attempt, IF the lesson type is 'pdf' THEN the uploaded file MUST have mime type application/pdf, and IF the lesson type is 'video' THEN the uploaded file MUST have mime type video/mp4, and any mismatch SHALL result in validation error with Arabic message.

**Validates: Requirements 5.6**

### Property 6: File Size Limits

*For any* file upload, the system SHALL enforce maximum file size limits where PDF files SHALL NOT exceed 10MB and video files SHALL NOT exceed 100MB, and any file exceeding these limits SHALL be rejected with appropriate validation error.

**Validates: Requirements 8.8, 8.9**

### Property 7: Exercise Scoring Algorithm

*For any* exercise submission with answer selections, the calculated score SHALL equal the sum of points from all questions where the selected answer has is_correct = true, the total_points SHALL equal the sum of all question points in the exercise, and percentage SHALL equal (score / total_points) * 100.

**Validates: Requirements 7.2, 7.3, 7.4**

### Property 8: Nested Resource Creation

*For any* exercise creation request with nested questions and answers arrays, the system SHALL create the exercise, all questions, and all answers within a single database transaction, and IF any part of the creation fails THEN the entire transaction SHALL roll back leaving no partial data.

**Validates: Requirements 6.2, 6.3, 6.4**

### Property 9: Answer-Question Relationship Validation

*For any* exercise submission, each submitted answer_id SHALL belong to the corresponding question_id in the submission, and any attempt to submit an answer_id that does not belong to the specified question_id SHALL result in validation error.

**Validates: Requirements 7.5**

### Property 10: Standardized JSON Response Format

*For any* API request, successful responses SHALL return JSON with {status: true, message: string, data: object/array} structure, error responses SHALL return {status: false, message: string} structure, validation errors SHALL additionally include {errors: object} field, and all messages SHALL support Arabic text, with appropriate HTTP status codes (200, 201, 400, 401, 403, 404, 422, 500).

**Validates: Requirements 9.1, 9.2, 9.3, 9.4, 9.5, 9.6**

### Property 11: Centralized FormRequest Validation

*For any* API endpoint requiring input validation, the system SHALL use dedicated FormRequest classes that define validation rules and return standardized validation error responses in Arabic when validation fails, with field-specific error messages.

**Validates: Requirements 3.5, 10.1, 10.2, 10.3, 10.4, 10.5, 10.6, 10.7**

### Property 12: Admin Middleware Protection

*For any* admin-protected endpoint (POST /api/books, DELETE /api/books/{id}, POST /api/lessons, DELETE /api/lessons/{id}, POST /api/exercises), the Admin middleware SHALL verify the authenticated user's role equals 'مدير', and IF the user is not authenticated THEN return 401 Unauthorized, and IF authenticated but role is not 'مدير' THEN return 403 Forbidden.

**Validates: Requirements 12.5, 12.6, 12.7**

## Error Handling

### Error Response Standardization

All error responses will follow a consistent pattern with Arabic messages:

1. **Validation Errors (422 Unprocessable Entity)**:
   ```json
   {
     "status": false,
     "message": "خطأ في البيانات",
     "errors": {
       "branch_id": ["حقل الفرع مطلوب"],
       "pdf": ["يجب أن يكون الملف من نوع PDF"]
     }
   }
   ```

2. **Authentication Errors (401 Unauthorized)**:
   ```json
   {
     "status": false,
     "message": "بيانات الدخول غير صحيحة"
   }
   ```

3. **Authorization Errors (403 Forbidden)**:
   ```json
   {
     "status": false,
     "message": "غير مصرح"
   }
   ```

4. **Not Found Errors (404 Not Found)**:
   ```json
   {
     "status": false,
     "message": "المورد غير موجود"
   }
   ```

5. **File Type Errors (422 Unprocessable Entity)**:
   ```json
   {
     "status": false,
     "message": "نوع الملف غير صالح"
   }
   ```

6. **File Size Errors (422 Unprocessable Entity)**:
   ```json
   {
     "status": false,
     "message": "حجم الملف كبير جداً"
   }
   ```

7. **Server Errors (500 Internal Server Error)**:
   ```json
   {
     "status": false,
     "message": "خطأ في الخادم"
   }
   ```

### Exception Handling Strategy

1. **Global Exception Handler**: Customize `App\Exceptions\Handler` to format all exceptions as JSON responses with Arabic messages
2. **Validation Exception**: Laravel's `ValidationException` automatically returns 422 with errors
3. **Authentication Exception**: `AuthenticationException` returns 401 Unauthorized
4. **Authorization Exception**: `AuthorizationException` returns 403 Forbidden (triggered by Admin middleware)
5. **Model Not Found Exception**: `ModelNotFoundException` returns 404 Not Found
6. **File Upload Exception**: Handle `FileException` for upload failures
7. **Custom Exceptions**: Create domain-specific exceptions for:
   - `FileMimeTypeMismatchException`: When lesson file type doesn't match lesson type enum
   - `InvalidAnswerQuestionException`: When submitted answer doesn't belong to question
   - `FileSizeLimitExceededException`: When file exceeds size limits

### Logging Strategy

1. **Structured Logging**: Use JSON format for all logs
2. **Sensitive Data Redaction**: Automatically redact passwords, tokens, and personal information
3. **Request/Response Logging**: Log all API requests with:
   - Request method, URL, headers (excluding Authorization)
   - Request body (sanitized)
   - Response status code and timing
   - User ID if authenticated
4. **Error Context**: Include:
   - Stack traces in development environment
   - Sanitized context in production
   - Request ID for tracing
5. **File Upload Logging**: Log file uploads with:
   - Original filename (sanitized)
   - File size
   - Mime type
   - Storage path
   - Upload duration

### Transaction Rollback

1. **Exercise Creation**: Wrap exercise, questions, and answers creation in database transaction
2. **File Uploads with Database**: If file upload succeeds but database save fails, delete uploaded file
3. **Rollback Strategy**:
   ```php
   DB::transaction(function () use ($data) {
       $exercise = Exercise::create($exerciseData);
       foreach ($questions as $questionData) {
           $question = $exercise->questions()->create($questionData);
           $question->answers()->createMany($answersData);
       }
   });
   ```

### File Upload Error Handling

1. **Storage Failures**: Catch storage exceptions and return 500 error with message "فشل في حفظ الملف"
2. **Validation Failures**: Return 422 with specific field errors
3. **Cleanup on Failure**: If database save fails after file upload, delete the uploaded file to prevent orphaned files
4. **Disk Space**: Check available disk space before large uploads (videos)

## Testing Strategy

### Dual Testing Approach

The API will use a combination of property-based tests, example-based tests, and integration tests:

1. **Property-Based Tests**: Verify universal properties across all inputs (branch filtering, role-based access, scoring algorithm, etc.)
2. **Example-Based Unit Tests**: Test specific scenarios, edge cases, and examples
3. **Integration Tests**: Verify file uploads, CORS configuration, database transactions, and middleware stack
4. **Smoke Tests**: Verify database schema, configuration, branches seeded, and basic functionality

### Testing Priorities by Feature

**High Priority for Property-Based Testing**:
- Branch filtering logic (applies to books, lessons, exercises)
- Role-based access control (trainee vs admin permissions)
- Exercise scoring algorithm (point calculation)
- Authentication token lifecycle
- JSON response format consistency
- Validation error format consistency
- Answer-question relationship validation

**High Priority for Integration Testing**:
- File upload and storage (PDFs and videos)
- Multipart/form-data handling
- File size validation
- CORS headers verification
- Database transaction rollback
- Admin middleware chain (auth:sanctum → admin)

**High Priority for Example-Based Testing**:
- Specific validation rules (email format, required fields)
- Edge cases (empty strings, null values, boundary values)
- Arabic message formatting
- Specific error scenarios

**Smoke Tests**:
- Database schema verification (tables, columns, foreign keys, enums)
- Branches table contains exactly 'IT' and 'Gestion'
- File storage directories exist and are writable
- CORS configuration loaded
- Admin middleware registered

### Property-Based Testing Configuration

**Library Selection**: Use **Pest PHP** with property-based testing support via **Eris** library for PHP property-based testing

**Installation**:
```bash
composer require --dev pestphp/pest
composer require --dev giorgiosironi/eris
```

**Test Configuration**:
- Minimum 100 iterations per property test
- Each property test references design document property
- Tag format in test docblock: `@property Feature: api-restructure, Property {number}: {property_title}`

**Generator Strategy**:

1. **Branch Generator**: Generate random branch IDs (1 or 2 for IT and Gestion)
2. **User Generator**: Generate users with random:
   - Names (Arabic and English)
   - Emails (valid format)
   - Roles ('متدرب' or 'مدير')
   - Branch IDs
3. **Book Generator**: Generate books with random:
   - Titles, authors, categories, years
   - Branch IDs
   - Mock PDF files (valid and invalid mime types)
4. **Lesson Generator**: Generate lessons with random:
   - Titles, types (pdf/video)
   - Branch IDs
   - Mock files matching/mismatching type
5. **Exercise Generator**: Generate exercises with:
   - Random number of questions (1-10)
   - Random points per question (1-20)
   - Random number of answers per question (2-5)
   - At least one correct answer per question
6. **Submission Generator**: Generate answer submissions:
   - Valid answer IDs for questions
   - Invalid answer IDs (from different questions)
   - Missing answers
7. **File Generator**: Generate mock files with:
   - Various mime types (application/pdf, video/mp4, image/jpeg, etc.)
   - Various sizes (within and exceeding 10MB/100MB limits)
   - Valid and invalid content

### Example Test Structure

```php
use Eris\Generator;

/**
 * @property Feature: api-restructure, Property 1: Branch Filtering Consistency
 */
test('branch filtering returns only resources from specified branch', function () {
    // Use Eris generators to create random books in different branches
    $this->forAll(
        Generator\int(1, 2), // target branch_id
        Generator\seq(Generator\associative([
            'title' => Generator\string(),
            'author' => Generator\string(),
            'category' => Generator\string(),
            'year' => Generator\string(),
            'branch_id' => Generator\int(1, 2),
        ]))
    )->then(function ($targetBranchId, $booksData) {
        // Seed database with generated books
        foreach ($booksData as $bookData) {
            Book::factory()->create($bookData);
        }
        
        // Query by branch
        $response = $this->getJson("/api/books?branch_id={$targetBranchId}");
        
        // Verify all returned books belong to target branch
        $response->assertOk();
        $returnedBooks = $response->json('data.data') ?? [];
        foreach ($returnedBooks as $book) {
            expect($book['branch_id'])->toBe($targetBranchId);
        }
    });
})->repeat(100);

/**
 * @property Feature: api-restructure, Property 7: Exercise Scoring Algorithm
 */
test('exercise scoring correctly sums points for correct answers', function () {
    $this->forAll(
        Generator\seq(Generator\associative([
            'text' => Generator\string(),
            'points' => Generator\int(1, 20),
            'correct_answer_index' => Generator\int(0, 3),
            'answers' => Generator\vector(4, Generator\string())
        ]))
    )->then(function ($questionsData) {
        // Create exercise with generated questions
        $exercise = Exercise::factory()->create(['branch_id' => 1]);
        $expectedScore = 0;
        $totalPoints = 0;
        $submission = [];
        
        foreach ($questionsData as $questionData) {
            $question = $exercise->questions()->create([
                'text' => $questionData['text'],
                'points' => $questionData['points']
            ]);
            
            $totalPoints += $questionData['points'];
            $answers = [];
            
            foreach ($questionData['answers'] as $index => $answerText) {
                $answer = $question->answers()->create([
                    'text' => $answerText,
                    'is_correct' => $index === $questionData['correct_answer_index']
                ]);
                $answers[] = $answer;
            }
            
            // Submit correct answer
            $correctAnswer = $answers[$questionData['correct_answer_index']];
            $submission[] = [
                'question_id' => $question->id,
                'answer_id' => $correctAnswer->id
            ];
            $expectedScore += $questionData['points'];
        }
        
        // Submit and verify scoring
        $user = User::factory()->create(['branch_id' => 1]);
        $response = $this->actingAs($user)
            ->postJson("/api/exercises/{$exercise->id}/submit", [
                'answers' => $submission
            ]);
        
        $response->assertOk();
        expect($response->json('data.score'))->toBe($expectedScore);
        expect($response->json('data.total_points'))->toBe($totalPoints);
        $expectedPercentage = round(($expectedScore / $totalPoints) * 100, 2);
        expect($response->json('data.percentage'))->toBe($expectedPercentage);
    });
})->repeat(100);

/**
 * @property Feature: api-restructure, Property 2: Role-Based Access Control
 */
test('admin role can create books while trainee role cannot', function () {
    $this->forAll(
        Generator\elements('متدرب', 'مدير'),
        Generator\associative([
            'title' => Generator\string(),
            'author' => Generator\string(),
            'category' => Generator\string(),
            'year' => Generator\string(),
            'branch_id' => Generator\int(1, 2)
        ])
    )->then(function ($role, $bookData) {
        $user = User::factory()->create(['role' => $role, 'branch_id' => 1]);
        
        // Mock PDF file
        $pdfFile = UploadedFile::fake()->create('book.pdf', 1000, 'application/pdf');
        $bookData['pdf'] = $pdfFile;
        
        $response = $this->actingAs($user)
            ->post('/api/books', $bookData);
        
        if ($role === 'مدير') {
            $response->assertStatus(201); // Admin can create
        } else {
            $response->assertStatus(403); // Trainee cannot create
            expect($response->json('message'))->toBe('غير مصرح');
        }
    });
})->repeat(100);
```

### Integration Test Coverage

1. **File Upload Tests**:
   - Upload valid PDF for book creation, verify storage
   - Upload valid video for lesson creation, verify storage
   - Verify files stored in correct directories (pdfs/ vs videos/)
   - Verify URLs returned are properly formatted
   - Test file size limits (10MB for PDF, 100MB for video)
   - Test mime type validation (reject non-PDF/non-video files)

2. **CORS Tests**:
   - Send OPTIONS preflight request, verify Access-Control-Allow-* headers
   - Send cross-origin GET/POST requests with Origin header
   - Verify Access-Control-Allow-Origin: * in responses
   - Verify Access-Control-Allow-Methods includes GET, POST, DELETE
   - Verify Access-Control-Allow-Headers includes Authorization, Content-Type

3. **Admin Middleware Tests**:
   - Verify trainee user gets 403 when POSTing to /api/books
   - Verify admin user gets 201 when POSTing to /api/books
   - Verify unauthenticated request to admin endpoint returns 401
   - Verify middleware chain: auth:sanctum runs before admin middleware
   - Verify all admin-protected routes have both middlewares

4. **Transaction Tests**:
   - Create exercise with questions, force error in answers creation
   - Verify exercise and questions are rolled back (not in database)
   - Upload file successfully, fail database save, verify file is deleted
   - Test rollback behavior for nested resource creation

5. **Authentication Flow Tests**:
   - Login → receive token → use token on /api/auth/me → verify user data
   - Use token on protected endpoint → logout → verify token invalid
   - Attempt to use invalid/expired token → verify 401 response

### Example-Based Test Coverage

1. **Specific Validation Rules**:
   - Email must be valid format (test with invalid formats)
   - Password minimum length (test with short passwords)
   - Branch_id must exist (test with non-existent branch_id)
   - PDF file required for book creation (test without file)
   - File size limits (test with 11MB PDF, 101MB video)

2. **Edge Cases**:
   - Submit exercise with empty answers array
   - Create exercise with zero questions
   - Create question with zero answers
   - Create question with all answers marked is_correct=false
   - Submit duplicate answers for same question

3. **Arabic Message Tests**:
   - Verify validation errors return Arabic field names and messages
   - Verify success messages in Arabic ("تم تسجيل الدخول بنجاح")
   - Verify error messages in Arabic ("غير مصرح", "خطأ في البيانات")

4. **Specific Error Scenarios**:
   - Login with correct email but wrong password
   - Create book without PDF file
   - Create lesson with type='pdf' but upload video file
   - Submit answer_id from different question_id
   - Delete non-existent resource (404)
   - Access endpoint with malformed token

### Smoke Tests

```php
test('branches table contains exactly IT and Gestion', function () {
    $branches = Branch::pluck('name')->toArray();
    expect($branches)->toHaveCount(2);
    expect($branches)->toContain('IT');
    expect($branches)->toContain('Gestion');
});

test('users table has role enum with correct values', function () {
    $schema = Schema::getColumnListing('users');
    expect($schema)->toContain('role');
    
    // Create users with both roles to verify enum works
    $trainee = User::factory()->create(['role' => 'متدرب']);
    $admin = User::factory()->create(['role' => 'مدير']);
    expect($trainee->role)->toBe('متدرب');
    expect($admin->role)->toBe('مدير');
});

test('storage directories exist and are writable', function () {
    expect(Storage::disk('public')->exists('pdfs'))->toBeTrue();
    expect(Storage::disk('public')->exists('videos'))->toBeTrue();
    
    // Test write permissions
    Storage::disk('public')->put('pdfs/test.txt', 'test');
    expect(Storage::disk('public')->exists('pdfs/test.txt'))->toBeTrue();
    Storage::disk('public')->delete('pdfs/test.txt');
});

test('admin middleware is registered', function () {
    $middleware = app('router')->getMiddleware();
    expect($middleware)->toHaveKey('admin');
    expect($middleware['admin'])->toBe(\App\Http\Middleware\AdminMiddleware::class);
});

test('all required database tables exist', function () {
    $tables = ['users', 'branches', 'books', 'lessons', 'exercises', 'questions', 'answers'];
    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue("Table {$table} should exist");
    }
});
```

### Test Data Management

1. **Database Transactions**: Each test runs in transaction and rolls back automatically
2. **Factory States**: Define factory states for:
   - Trainee users vs admin users (`User::factory()->trainee()`, `User::factory()->admin()`)
   - Books in different branches (`Book::factory()->it()`, `Book::factory()->gestion()`)
   - Lessons of different types (`Lesson::factory()->pdf()`, `Lesson::factory()->video()`)
   - Exercises with varying complexity (`Exercise::factory()->withQuestions(5)`)
3. **Seeder Integration**: Run branch seeder before tests (`$this->seed(BranchSeeder::class)`)
4. **File Cleanup**: Use fake storage for tests (`Storage::fake('public')`)
5. **Isolation**: Each test is fully isolated with fresh database state via RefreshDatabase trait

### Performance Testing

1. **N+1 Query Prevention**:
   - Test exercise loading with questions and answers uses eager loading
   - Test lesson/book listing doesn't query branches N times
   - Use debugbar or query logging to count queries

2. **Pagination Testing**:
   - Create 100 books, verify pagination works correctly
   - Test various page sizes (15, 25, 50)
   - Verify pagination metadata accuracy

3. **File Upload Performance**:
   - Test upload speed for maximum file sizes (10MB PDF, 100MB video)
   - Monitor memory usage during large video uploads
   - Verify chunked uploads work for large files

4. **Index Usage Verification**:
   - Test queries use indexes (EXPLAIN queries)
   - Verify branch_id filters use indexes
   - Check compound indexes used for category + branch queries

### Security Testing

1. **Authorization Tests**:
   - Attempt all admin POST/DELETE operations as trainee (expect 403)
   - Attempt operations without authentication (expect 401)
   - Verify all protected routes require auth:sanctum
   - Verify all admin routes also require admin middleware

2. **Input Validation Tests**:
   - SQL injection attempts in string fields ('OR 1=1--, DROP TABLE, etc.)
   - Script injection in text fields (<script>alert('xss')</script>)
   - Path traversal attempts in file uploads (../../etc/passwd)
   - Oversized file uploads (exceed 10MB/100MB limits)
   - Invalid file types (upload .exe as PDF)

3. **Token Security**:
   - Verify tokens are properly generated (random, sufficient length)
   - Verify expired tokens are rejected
   - Verify deleted tokens (after logout) are rejected
   - Test token reuse after logout fails

4. **Data Exposure**:
   - Verify passwords are hashed in database
   - Verify tokens are not logged
   - Verify sensitive user data not exposed in error messages
   - Verify file upload paths don't expose system structure