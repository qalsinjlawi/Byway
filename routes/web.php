<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseChapterController;
use App\Http\Controllers\CourseLessonController;
use App\Http\Controllers\LessonProgressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\Mentor\DashboardController as MentorDashboardController;
use App\Http\Controllers\Mentor\CourseController as MentorCourseController;
use App\Http\Controllers\Mentor\CategoryController as MentorCategoryController;
use App\Http\Controllers\Mentor\ChapterController as MentorChapterController;
use App\Http\Controllers\Mentor\LessonController as MentorLessonController;
use App\Http\Controllers\Mentor\StudentController as MentorStudentController;
use App\Http\Controllers\Mentor\RevenueController as MentorRevenueController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Student Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Mentor Dashboard Routes
Route::middleware(['auth', 'verified', 'mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/dashboard', [MentorDashboardController::class, 'index'])->name('dashboard');
    
    // Categories Management
    Route::resource('categories', MentorCategoryController::class);
    
    // Courses Management
    Route::resource('courses', MentorCourseController::class);
    Route::get('/courses/{course}/students', [MentorStudentController::class, 'courseStudents'])->name('courses.students');
    
    // Chapters Management
    Route::resource('courses.chapters', MentorChapterController::class);
    Route::resource('chapters', MentorChapterController::class)->only(['show', 'edit', 'update', 'destroy']);
    
    // Lessons Management
    Route::resource('chapters.lessons', MentorLessonController::class);
    Route::resource('lessons', MentorLessonController::class)->only(['show', 'edit', 'update', 'destroy']);
    
    // Students Management
    Route::get('/students', [MentorStudentController::class, 'index'])->name('students.index');
    Route::get('/students/{student}', [MentorStudentController::class, 'show'])->name('students.show');
    
    // Revenue Management
    Route::get('/revenue', [MentorRevenueController::class, 'index'])->name('revenue.index');
    Route::get('/revenue/course/{course}', [MentorRevenueController::class, 'courseRevenue'])->name('revenue.course');
});

// Public Routes (للجميع)
Route::resource('mentors', MentorController::class)->only(['index', 'show']);
Route::resource('categories', CategoryController::class)->only(['index', 'show']);
Route::resource('courses', CourseController::class)->only(['index', 'show']);
Route::get('chapters/{chapter}', [CourseChapterController::class, 'show'])->name('chapters.show');
Route::get('lessons/{lesson}', [CourseLessonController::class, 'show'])->name('lessons.show');

// Authenticated Routes (Students)
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Progress
    Route::resource('progress', LessonProgressController::class)->only(['index', 'show', 'store', 'update', 'destroy']);

    // Orders
    Route::resource('orders', OrderController::class)->except(['edit', 'update']);
    Route::resource('orders.items', OrderItemController::class)->only(['index', 'show', 'destroy']);

    // Cart
    Route::resource('cart', CartController::class)->only(['index', 'store', 'destroy']);
    Route::delete('cart-clear', [CartController::class, 'clear'])->name('cart.clear');

    // Reviews
    Route::resource('courses.reviews', ReviewController::class);
    Route::resource('reviews', ReviewController::class)->only(['show', 'edit', 'update', 'destroy']);

    // Enrollments
    Route::resource('enrollments', EnrollmentController::class)->except(['create', 'edit']);
});

require __DIR__.'/auth.php';