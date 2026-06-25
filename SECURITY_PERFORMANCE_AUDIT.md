# Laravel Edulib - Security & Performance Audit Report
**Date:** June 1, 2026  
**Scope:** Complete Laravel application audit for security vulnerabilities and performance issues

---

## EXECUTIVE SUMMARY

The application has **12 CRITICAL/HIGH security issues** and **14 MEDIUM/HIGH performance issues** that require immediate attention. The most critical issues are:

1. **UserAPIController has zero authentication/authorization** - allows unauthorized access to all user data
2. **Missing authorization checks on protected routes** - users can access others' data
3. **Multiple N+1 query problems** - will cause severe performance degradation with growth
4. **Race conditions in book borrowing** - can lead to negative inventory

---

## CRITICAL SECURITY ISSUES

### 1. **CRITICAL: UserAPIController - Complete Lack of Authentication & Authorization**
- **File:** [app/Http/Controllers/UserAPIController.php](app/Http/Controllers/UserAPIController.php)
- **Lines:** All methods (1-40)
- **Severity:** 🔴 CRITICAL
- **Issue:** All API endpoints (index, store, show, update, destroy) are completely unprotected with no authentication or authorization checks
- **Risk:** Attackers can read, create, modify, or delete any user account
- **Current Code:**
  ```php
  public function index()
  {
      return response()->json(User::all(), Response::HTTP_OK);  // ❌ No auth!
  }
  ```
- **Fix Required:** Add `auth:sanctum` middleware and authorization policies

---

### 2. **CRITICAL: Password Exposure in API Responses**
- **File:** [app/Http/Controllers/UserAPIController.php](app/Http/Controllers/UserAPIController.php#L24)
- **Line:** 24 (store method)
- **Severity:** 🔴 CRITICAL
- **Issue:** User objects returned in API responses may contain password hashes
- **Risk:** Although Laravel hides passwords by default, the explicit API response could leak hashes if not properly filtered
- **Current Code:**
  ```php
  $user = User::create($validated);
  return response()->json($user, Response::HTTP_CREATED);  // ❌ May expose password
  ```
- **Fix Required:** Explicitly use `->except(['password'])` or model transformation

---

### 3. **CRITICAL: Missing Authorization on Division Dashboard**
- **File:** [app/Http/Controllers/DivisionDashboardController.php](app/Http/Controllers/DivisionDashboardController.php)
- **Lines:** 20, 35, 50 (all dashboard methods)
- **Severity:** 🔴 CRITICAL
- **Issue:** Any authenticated user can access ANY division dashboard, regardless of their assigned division
- **Risk:** User assigned to IT division can view Business division content/resources
- **Current Code:**
  ```php
  public function businessDashboard()
  {
      $user = auth()->user();  // Gets current user but doesn't verify division!
      $courses = Course::where('division', 'Gestion d\'entreprise')->limit(6)->get();
      return view('dashboard.business', compact(...));  // ❌ No check that $user->division matches
  }
  ```
- **Fix Required:** Add authorization: `abort_if($user->division !== 'Gestion d\'entreprise', 403)`

---

### 4. **HIGH: Race Condition in Book Borrowing**
- **File:** [app/Http/Controllers/BookController.php](app/Http/Controllers/BookController.php#L28-L36)
- **Lines:** 28-36
- **Severity:** 🟠 HIGH
- **Issue:** No atomic operation or locking when checking and updating available_copies
- **Risk:** Multiple concurrent requests can borrow the same book, resulting in negative inventory
- **Current Code:**
  ```php
  public function borrow($id)
  {
      $book = Book::findOrFail($id);
      if ($book->available_copies > 0) {  // ❌ Check
          $book->available_copies -= 1;   // ❌ Update (race condition gap)
          $book->save();
      }
  }
  ```
- **Fix Required:** Use database transaction with row-level locking:
  ```php
  DB::transaction(function () use ($id) {
      $book = Book::lockForUpdate()->findOrFail($id);
      if ($book->available_copies > 0) {
          $book->decrement('available_copies');
      }
  });
  ```

---

### 5. **HIGH: Unvalidated Category Parameter (Potential SQL Injection via Enumeration)**
- **File:** [app/Http/Controllers/BookController.php](app/Http/Controllers/BookController.php#L18-L22)
- **Lines:** 18-22 (byCategory method)
- **Severity:** 🟠 HIGH
- **Issue:** Category parameter is not validated against a whitelist - could access unintended data or expose database structure
- **Risk:** Information disclosure; potential for revealing categories that shouldn't be visible
- **Current Code:**
  ```php
  public function byCategory($category)
  {
      $books = Book::byCategory($category)->get();  // ❌ No validation of $category
      return view('books.index', compact('books', 'categories', 'category'));
  }
  ```
- **Fix Required:** Validate category against allowed values:
  ```php
  $validCategories = ['Development', 'Management', 'Health'];
  abort_if(!in_array($category, $validCategories), 404);
  ```

---

### 6. **HIGH: Similar Unvalidated Category in CourseController**
- **File:** [app/Http/Controllers/CourseController.php](app/Http/Controllers/CourseController.php#L15-L19)
- **Lines:** 15-19
- **Severity:** 🟠 HIGH
- **Issue:** Same as Book controller - no category validation
- **Fix Required:** Add whitelist validation

---

### 7. **MEDIUM: Missing Rate Limiting on API Endpoints**
- **File:** [routes/api.php](routes/api.php#L1-60)
- **Lines:** All non-auth routes (20-60)
- **Severity:** 🟡 MEDIUM
- **Issue:** Only auth endpoints have rate limiting (6 per minute). All other API endpoints lack protection
- **Risk:** Brute force attacks, DoS attacks, enumeration attacks
- **Current Code:**
  ```php
  Route::prefix('books')->group(function () {
      Route::get('/', [BookController::class, 'index']);  // ❌ No throttle
      Route::get('/{id}', [BookController::class, 'show']);  // ❌ No throttle
  });
  ```
- **Fix Required:** Add throttling middleware to all public endpoints:
  ```php
  Route::middleware('throttle:100,1')->group(function () { ... });
  ```

---

### 8. **MEDIUM: No Authorization Check on Book Borrow Route**
- **File:** [routes/web.php](routes/web.php#L54)
- **Line:** 54
- **Severity:** 🟡 MEDIUM
- **Issue:** Route middleware only checks authentication but not authorization
- **Risk:** User can borrow books on behalf of other users if they modify the loan data
- **Current Code:**
  ```php
  Route::post('/{id}/borrow', [BookController::class, 'borrow'])->middleware('auth');
  // ❌ No check that the loan is for the authenticated user
  ```
- **Fix Required:** Controller should explicitly verify `Auth::id()` matches the loan user_id

---

### 9. **MEDIUM: No Authorization Check on Course Enrollment**
- **File:** [routes/web.php](routes/web.php#L60)
- **Line:** 60
- **Severity:** 🟡 MEDIUM
- **Issue:** No authorization to verify user can enroll in this division's course
- **Current Code:**
  ```php
  Route::post('/{id}/enroll', [CourseController::class, 'enroll'])->middleware('auth');
  // ❌ No check that user's division matches course division
  ```
- **Fix Required:** Add authorization in controller

---

### 10. **MEDIUM: Weak Password Requirements in Login Validation**
- **File:** [app/Http/Controllers/AuthController.php](app/Http/Controllers/AuthController.php#L32-L34)
- **Lines:** 32-34
- **Severity:** 🟡 MEDIUM
- **Issue:** Signup requires 8 characters minimum, but login validation only requires 6 characters minimum
- **Risk:** Inconsistent validation could allow weak passwords or cause validation errors
- **Current Code:**
  ```php
  public function login(Request $request)
  {
      $credentials = $request->validate([
          'email' => 'required|email',
          'password' => 'required|min:6',  // ❌ Should match signup requirement (min:8)
      ]);
  ```
- **Fix Required:** Ensure consistency: `'password' => 'required|min:8'`

---

### 11. **MEDIUM: No Sensitive Data Filtering in API Responses**
- **File:** [app/Http/Controllers/UserAPIController.php](app/Http/Controllers/UserAPIController.php)
- **Lines:** All methods
- **Severity:** 🟡 MEDIUM
- **Issue:** API responses may contain sensitive fields not explicitly hidden
- **Risk:** Exposure of internal fields that should not be public
- **Current Code:**
  ```php
  return response()->json($user, Response::HTTP_OK);
  // Returns all user fields without filtering
  ```
- **Fix Required:** Use API resources or explicit field filtering:
  ```php
  return response()->json($user->only(['id', 'name', 'email', 'division']));
  ```

---

### 12. **LOW: No API Documentation for Security Policies**
- **File:** [Edulib_API_Postman.json](Edulib_API_Postman.json)
- **Severity:** 🟢 LOW
- **Issue:** API documentation doesn't specify authentication requirements or rate limits
- **Fix Required:** Update Postman collection with security requirements

---

## HIGH PERFORMANCE ISSUES

### 1. **HIGH: N+1 Query Problem - Division Dashboard Enrollment Count**
- **File:** [app/Http/Controllers/DivisionDashboardController.php](app/Http/Controllers/DivisionDashboardController.php#L24)
- **Lines:** 24, 39, 51 (all dashboard methods)
- **Severity:** 🟠 HIGH
- **Issue:** `$user->enrollments()->count()` executes an additional database query for each page load
- **Impact:** With 1000 users, this creates 1000+ extra queries
- **Current Code:**
  ```php
  public function itDashboard()
  {
      $user = auth()->user();
      // ... queries ...
      $enrolledCourses = $user->enrollments()->count();  // ❌ N+1 issue
      return view('dashboard.it', compact(...));
  }
  ```
- **Fix Required:** Eager load and cache:
  ```php
  $user->load('enrollments');  // Eager load
  $enrolledCourses = $user->enrollments->count();  // Use in-memory count
  ```

---

### 2. **HIGH: Missing Database Indexes on Search Columns**
- **File:** Database migrations
- **Severity:** 🟠 HIGH
- **Issue:** Frequently queried columns lack indexes:
  - `books.category` - used in WHERE clause in byCategory scope
  - `books.division` - used for filtering
  - `courses.category` - used in WHERE clause
  - `courses.division` - used for filtering
  - `users.division` - used in Dashboard queries
- **Impact:** Full table scans on large datasets; O(n) instead of O(log n)
- **Current Migrations:** No indexes added for these columns
- **Fix Required:** Add migration:
  ```php
  Schema::table('books', function (Blueprint $table) {
      $table->index('category');
      $table->index('division');
  });
  Schema::table('courses', function (Blueprint $table) {
      $table->index('category');
      $table->index('division');
  });
  Schema::table('users', function (Blueprint $table) {
      $table->index('division');
  });
  ```

---

### 3. **HIGH: Inefficient Book Index Query - Loading All Records**
- **File:** [app/Http/Controllers/BookController.php](app/Http/Controllers/BookController.php#L12-L15)
- **Lines:** 12-15
- **Severity:** 🟠 HIGH
- **Issue:** `Book::all()` loads ALL books into memory regardless of count
- **Impact:** With 10,000 books, loads 10,000 objects; slow response time; high memory usage
- **Current Code:**
  ```php
  public function index()
  {
      $books = Book::all();  // ❌ No pagination
      $categories = Book::select('category')->distinct()->pluck('category');  // ❌ Full table scan
      return view('books.index', compact('books', 'categories'));
  }
  ```
- **Fix Required:** Implement pagination:
  ```php
  $books = Book::paginate(15);  // Limit to 15 per page
  $categories = Book::select('category')->distinct()->pluck('category');
  ```

---

### 4. **HIGH: Inefficient Course Index Query - Same Issue**
- **File:** [app/Http/Controllers/CourseController.php](app/Http/Controllers/CourseController.php#L12-L15)
- **Lines:** 12-15
- **Severity:** 🟠 HIGH
- **Issue:** `Course::all()` loads all courses into memory
- **Fix Required:** Implement pagination

---

### 5. **MEDIUM: Category Distinct Query Not Optimized**
- **File:** [app/Http/Controllers/BookController.php](app/Http/Controllers/BookController.php#L13)
- **Lines:** 13 (repeated in courses)
- **Severity:** 🟡 MEDIUM
- **Issue:** `select('category')->distinct()->pluck('category')` executes full table scan every page load
- **Impact:** Adds query time to every page; scales poorly with data growth
- **Current Code:**
  ```php
  $categories = Book::select('category')->distinct()->pluck('category');
  ```
- **Fix Required:** Cache the categories:
  ```php
  $categories = Cache::remember('book_categories', 3600, function () {
      return Book::select('category')->distinct()->pluck('category');
  });
  ```

---

### 6. **MEDIUM: API Book Endpoint Returns All Records Without Pagination**
- **File:** [routes/api.php](routes/api.php#L20-L22)
- **Lines:** 20-22
- **Severity:** 🟡 MEDIUM
- **Issue:** `GET /api/books` returns all books; no pagination support
- **Impact:** Large response sizes; slow API response times
- **Current Code:**
  ```php
  Route::prefix('books')->group(function () {
      Route::get('/', [BookController::class, 'index']);  // ❌ No pagination
  });
  ```
- **Fix Required:** Implement pagination in API response

---

### 7. **MEDIUM: API Course Endpoint Missing Pagination**
- **File:** [routes/api.php](routes/api.php#L27-L29)
- **Lines:** 27-29
- **Severity:** 🟡 MEDIUM
- **Issue:** Same as books endpoint
- **Fix Required:** Add pagination

---

### 8. **MEDIUM: No Eager Loading of Related Data in API**
- **File:** [app/Http/Controllers/UserAPIController.php](app/Http/Controllers/UserAPIController.php)
- **Lines:** All methods
- **Severity:** 🟡 MEDIUM
- **Issue:** If API is used to fetch users with related data, N+1 queries will occur
- **Risk:** When users are returned with enrollments/loans, each access triggers a query
- **Fix Required:** Use eager loading in the controller:
  ```php
  return response()->json(User::with(['enrollments', 'loans'])->get());
  ```

---

### 9. **MEDIUM: No Query Optimization in byCategory Methods**
- **File:** [app/Http/Controllers/BookController.php](app/Http/Controllers/BookController.php#L20-L21)
- **Lines:** 20-21
- **Severity:** 🟡 MEDIUM
- **Issue:** Queries retrieve all columns when only certain fields are needed
- **Impact:** Unnecessary data transfer; slower response
- **Current Code:**
  ```php
  public function byCategory($category)
  {
      $books = Book::byCategory($category)->get();  // ❌ Gets all columns
  ```
- **Fix Required:** Limit columns:
  ```php
  $books = Book::byCategory($category)->select(['id', 'title', 'author', 'category'])->get();
  ```

---

### 10. **MEDIUM: Missing Database Unique Constraint on ISBN**
- **File:** Database migration [2026_04_17_000001_create_books_table.php](database/migrations/2026_04_17_000001_create_books_table.php)
- **Line:** 8 (has unique constraint - actually OK)
- **Severity:** 🟢 NOT AN ISSUE
- **Note:** ISBN already has unique index - good!

---

### 11. **MEDIUM: N+1 Query in Profile Completion View**
- **File:** [app/Http/Controllers/ProfileCompletionController.php](app/Http/Controllers/ProfileCompletionController.php#L10-L17)
- **Lines:** 10-17
- **Severity:** 🟡 MEDIUM
- **Issue:** Line 13 checks multiple user attributes; if this triggers lazy loading
- **Note:** This is likely fine since it's only one user, but worth noting

---

### 12. **MEDIUM: Failed Login Attempts Stored Without Cleanup**
- **File:** [app/Services/AccountLockoutService.php](app/Services/AccountLockoutService.php#L37-L46)
- **Lines:** 37-46
- **Severity:** 🟡 MEDIUM
- **Issue:** `failed_login_attempts` table grows indefinitely with no cleanup/archival policy
- **Impact:** Database bloat over time
- **Fix Required:** Add scheduled cleanup:
  ```php
  // In app/Console/Kernel.php
  $schedule->table('failed_login_attempts')
      ->where('attempted_at', '<', now()->subDays(30))
      ->delete()
      ->daily();
  ```

---

### 13. **LOW: No Pagination on User List**
- **File:** [app/Http/Controllers/UserController.php](app/Http/Controllers/UserController.php#L11-L14)
- **Lines:** 11-14
- **Severity:** 🟢 LOW
- **Issue:** `User::all()` loads all users into memory
- **Fix Required:** Implement pagination for web views

---

### 14. **LOW: No Query Optimization in Enrollment Retrieval**
- **File:** [app/Http/Controllers/DivisionDashboardController.php](app/Http/Controllers/DivisionDashboardController.php#L24)
- **Lines:** 24, 39, 51
- **Severity:** 🟢 LOW
- **Issue:** While enrollments are counted, no limit on how many are fetched
- **Note:** Actually counted from relationship count, so minimal impact

---

## SUMMARY TABLE

### Security Issues by Severity

| # | Issue | File | Severity | Line(s) |
|---|-------|------|----------|---------|
| 1 | UserAPIController - No Auth/Auth | [UserAPIController.php](app/Http/Controllers/UserAPIController.php) | 🔴 CRITICAL | 1-40 |
| 2 | Password Exposure in Responses | [UserAPIController.php](app/Http/Controllers/UserAPIController.php) | 🔴 CRITICAL | 24 |
| 3 | Missing Division Authorization | [DivisionDashboardController.php](app/Http/Controllers/DivisionDashboardController.php) | 🔴 CRITICAL | 20, 35, 50 |
| 4 | Race Condition in Book Borrow | [BookController.php](app/Http/Controllers/BookController.php) | 🟠 HIGH | 28-36 |
| 5 | Unvalidated Category Parameter (Books) | [BookController.php](app/Http/Controllers/BookController.php) | 🟠 HIGH | 18-22 |
| 6 | Unvalidated Category Parameter (Courses) | [CourseController.php](app/Http/Controllers/CourseController.php) | 🟠 HIGH | 15-19 |
| 7 | Missing API Rate Limiting | [routes/api.php](routes/api.php) | 🟡 MEDIUM | 20-60 |
| 8 | No Auth on Book Borrow | [routes/web.php](routes/web.php) | 🟡 MEDIUM | 54 |
| 9 | No Auth on Course Enroll | [routes/web.php](routes/web.php) | 🟡 MEDIUM | 60 |
| 10 | Weak Password Requirements | [AuthController.php](app/Http/Controllers/AuthController.php) | 🟡 MEDIUM | 32-34 |
| 11 | No Sensitive Data Filtering | [UserAPIController.php](app/Http/Controllers/UserAPIController.php) | 🟡 MEDIUM | All |
| 12 | No API Security Docs | [Edulib_API_Postman.json](Edulib_API_Postman.json) | 🟢 LOW | N/A |

### Performance Issues by Severity

| # | Issue | File | Severity | Line(s) |
|---|-------|------|----------|---------|
| 1 | N+1 Enrollments Count | [DivisionDashboardController.php](app/Http/Controllers/DivisionDashboardController.php) | 🟠 HIGH | 24, 39, 51 |
| 2 | Missing Indexes | Database Migrations | 🟠 HIGH | Various |
| 3 | Book::all() Not Paginated | [BookController.php](app/Http/Controllers/BookController.php) | 🟠 HIGH | 12-15 |
| 4 | Course::all() Not Paginated | [CourseController.php](app/Http/Controllers/CourseController.php) | 🟠 HIGH | 12-15 |
| 5 | Category Distinct Not Cached | [BookController.php](app/Http/Controllers/BookController.php) | 🟡 MEDIUM | 13 |
| 6 | API Books No Pagination | [routes/api.php](routes/api.php) | 🟡 MEDIUM | 20-22 |
| 7 | API Courses No Pagination | [routes/api.php](routes/api.php) | 🟡 MEDIUM | 27-29 |
| 8 | No Eager Loading in API | [UserAPIController.php](app/Http/Controllers/UserAPIController.php) | 🟡 MEDIUM | All |
| 9 | No Column Optimization | [BookController.php](app/Http/Controllers/BookController.php) | 🟡 MEDIUM | 20-21 |
| 10 | Failed Attempts No Cleanup | [AccountLockoutService.php](app/Services/AccountLockoutService.php) | 🟡 MEDIUM | 37-46 |
| 11 | User List Not Paginated | [UserController.php](app/Http/Controllers/UserController.php) | 🟢 LOW | 11-14 |
| 12 | Query Optimization | [DivisionDashboardController.php](app/Http/Controllers/DivisionDashboardController.php) | 🟢 LOW | 24, 39, 51 |

---

## RECOMMENDATIONS - IMMEDIATE ACTION REQUIRED

### Phase 1: Critical Security (Do First - Within 24 hours)

1. **Add Authentication/Authorization to UserAPIController**
   - Add `Route::middleware('auth:sanctum')->group()` wrapper
   - Add authorization policies/gates
   - Test all endpoints

2. **Fix Division Dashboard Authorization**
   - Add division verification in each controller method
   - Redirect/abort if user division doesn't match

3. **Add Category Validation**
   - Create whitelist of allowed categories
   - Validate in both controllers

4. **Fix Book Borrow Race Condition**
   - Wrap in database transaction with lock

### Phase 2: High Security (24-48 hours)

5. Add rate limiting to all API endpoints
6. Add authorization checks to routes with `auth` middleware
7. Fix password validation inconsistency

### Phase 3: Performance (48-72 hours)

1. Add database indexes on category and division fields
2. Implement pagination in index methods
3. Cache category queries
4. Fix N+1 enrollments issue

### Phase 4: Polish (1-2 weeks)

1. Remove unprotected API test endpoints
2. Add comprehensive API security documentation
3. Implement soft deletes for audit trails
4. Add request validation classes
5. Implement API resources for response transformation

---

## RECOMMENDATIONS - BEST PRACTICES

### Authentication & Authorization
- Implement Laravel Policies for authorization checks
- Use gate middleware for route protection
- Add authorization middleware for all sensitive routes

### API Security  
- Enable CORS appropriately
- Implement request signing for sensitive operations
- Add API versioning

### Performance
- Implement caching strategy (Redis)
- Use database query optimization
- Implement pagination on all data-heavy endpoints
- Use eager loading throughout

### Database
- Add appropriate indexes
- Implement soft deletes
- Add audit logging
- Regular backup strategy

### Code Quality
- Add comprehensive tests
- Enable static analysis
- Implement CI/CD pipeline
- Regular security audits

---

## APPENDIX: Critical Vulnerabilities Reference

### OWASP Top 10 Mapping
- **A01:2021 – Broken Access Control:** Issues #3, #8, #9 (UserAPI endpoints, missing authorization)
- **A02:2021 – Cryptographic Failures:** Issue #2 (password exposure)
- **A04:2021 – Insecure Design:** Issue #1 (UserAPI design)
- **A05:2021 – Security Misconfiguration:** Issue #7 (missing rate limiting)
- **A09:2021 – Using Components with Known Vulnerabilities:** Check composer.json

### CWE Mapping
- **CWE-287: Improper Authentication** - Issue #1
- **CWE-276: Incorrect Default Permissions** - Issue #1, #3
- **CWE-420: Unprotected Alternate Channel** - Issue #7
- **CWE-362: Concurrent Execution using Shared Resource** - Issue #4

---

**Generated:** June 1, 2026  
**Status:** For Immediate Review and Action
