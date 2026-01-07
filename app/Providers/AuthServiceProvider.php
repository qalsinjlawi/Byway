<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Mentor;
use App\Models\Category;
use App\Models\Review;
use App\Models\Enrollment;
use App\Models\Order;
use App\Policies\CoursePolicy;
use App\Policies\MentorPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\EnrollmentPolicy;
use App\Policies\OrderPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Course::class => CoursePolicy::class,
        Mentor::class => MentorPolicy::class,
        Category::class => CategoryPolicy::class,
        Review::class => ReviewPolicy::class,
        Enrollment::class => EnrollmentPolicy::class,
        Order::class => OrderPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}