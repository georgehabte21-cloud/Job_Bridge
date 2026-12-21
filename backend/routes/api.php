
<?php
use App\Http\Controllers\Api\Admin\CompanyApprovalController;
use App\Http\Controllers\Api\Admin\UserManagementController;
use App\Http\Controllers\Api\AdminJobModerationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyApplicationController;
use App\Http\Controllers\Api\CompanyProfileController;
use App\Http\Controllers\Api\JobApplicationController;
use App\Http\Controllers\Api\JobCategoryController;
use App\Http\Controllers\Api\JobListingController;
use App\Http\Controllers\Api\JobSeekerDashboardController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PublicCompanyController;
use App\Http\Controllers\Api\RecruiterDashboardController;
use App\Http\Controllers\Api\RecruiterRegistrationController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\RolePermissionController;
use App\Http\Controllers\Api\UserRoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Administrator job moderation
Route::middleware(['auth:sanctum', 'permission:jobs-moderate'])->prefix('admin')->group(function () {
    Route::get('/job-listings', [AdminJobModerationController::class, 'index']);
    Route::post('/job-listings/{jobListing}/close', [AdminJobModerationController::class, 'close']);
});

Route::get('/companies', [PublicCompanyController::class, 'index']);
Route::get('/companies/{slug}', [PublicCompanyController::class, 'show']);
Route::middleware('auth:sanctum')->get(
    '/company/application-status',
    [CompanyApplicationController::class, 'status']
);

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register/recruiter', [RecruiterRegistrationController::class, 'store']);
    Route::post('/forgot-password', [PasswordResetController::class, 'forgotPassword']);
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword']);

});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/change-password', [PasswordResetController::class, 'changePassword']);
    Route::get('/my-applications', [JobApplicationController::class, 'index']);
    Route::post('/job-applications', [JobApplicationController::class, 'store']);
    Route::get('/jobseeker/dashboard/analytics', [JobSeekerDashboardController::class, 'index']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    // Job Seeker CV management
    Route::post('/jobseeker/profile/cv', [
        ProfileController::class,
        'uploadCv',
    ]);

    Route::get('/jobseeker/profile/cv', [
        ProfileController::class,
        'downloadCv',
    ]);

    Route::delete('/jobseeker/profile/cv', [
        ProfileController::class,
        'deleteCv',
    ]);
    // Job Seeker profile
    Route::put('/jobseeker/profile', [ProfileController::class, 'updateJobSeeker']);

    // Recruiter profile
    Route::put('/recruiter/profile', [ProfileController::class, 'updateRecruiter']);

    // Shared notifications
    Route::prefix('notifications')->controller(NotificationController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/unread-count', 'unreadCount');
        Route::patch('/read-all', 'markAllAsRead');
        Route::patch('/{id}/read', 'markAsRead');
        Route::delete('/{id}', 'destroy');
    });

});
Route::middleware(['auth:sanctum', 'permission:jobs.view'])
    ->get('/test-job-permission', function (Request $request) {
        return response()->json([
            'message' => 'Permission granted.',
            'user' => $request->user()->name,
        ]);
    });

Route::middleware(['auth:sanctum', 'permission:roles.manage'])
    ->prefix('roles')
    ->group(function () {
        Route::get('/', [RoleController::class, 'index']);
        Route::post('/', [RoleController::class, 'store']);
        Route::get('/{role}', [RoleController::class, 'show']);
        Route::put('/{role}', [RoleController::class, 'update']);
        Route::patch('/{role}', [RoleController::class, 'update']);
        Route::delete('/{role}', [RoleController::class, 'destroy']);
    });

Route::middleware(['auth:sanctum', 'permission:permissions.manage'])
    ->prefix('permissions')
    ->group(function () {
        Route::get('/', [PermissionController::class, 'index']);
        Route::post('/', [PermissionController::class, 'store']);
        Route::get('/{permission}', [PermissionController::class, 'show']);
        Route::put('/{permission}', [PermissionController::class, 'update']);
        Route::patch('/{permission}', [PermissionController::class, 'update']);
        Route::delete('/{permission}', [PermissionController::class, 'destroy']);
    });

Route::middleware(['auth:sanctum', 'permission:roles.manage'])
    ->prefix('roles/{role}/permissions')
    ->group(function () {
        Route::get('/', [RolePermissionController::class, 'index']);
        Route::post('/', [RolePermissionController::class, 'store']);
        Route::delete('/{permission}', [RolePermissionController::class, 'destroy']);
    });

Route::middleware(['auth:sanctum', 'permission:users.manage'])->prefix('users/{user}/roles')->group(function () {
    Route::get('/', [UserRoleController::class, 'index']);
    Route::post('/', [UserRoleController::class, 'store']);
    Route::delete('/{role}', [UserRoleController::class, 'destroy']);
});
Route::middleware(['auth:sanctum', 'permission:companies.approve'])->prefix('admin/company-applications')->group(function () {
    Route::get('/pending', [CompanyApprovalController::class, 'index']);
    Route::post('/{company}/approve', [CompanyApprovalController::class, 'approve']);
    Route::post('/{company}/reject', [CompanyApprovalController::class, 'reject']);
});

Route::get('/job-categories', [JobCategoryController::class, 'index']);

Route::middleware(['auth:sanctum', 'permission:categories.manage'])
    ->prefix('admin')
    ->group(function () {
        // Display all categories for the admin table.
        Route::get('/job-categories', [JobCategoryController::class, 'adminIndex']);

        // Create a category.
        Route::post('/job-categories', [JobCategoryController::class, 'store']);

        // Specific route must come before the dynamic ID route.
        Route::get(
            '/job-categories/statistics',
            [JobCategoryController::class, 'statistics']
        );

        // Get one category by numeric ID.
        Route::get(
            '/job-categories/{job_category}',
            [JobCategoryController::class, 'show']
        )->whereNumber('job_category');

        // Update a category.
        Route::put(
            '/job-categories/{job_category}',
            [JobCategoryController::class, 'update']
        )->whereNumber('job_category');

        Route::patch(
            '/job-categories/{job_category}',
            [JobCategoryController::class, 'update']
        )->whereNumber('job_category');

        // Delete a category.
        Route::delete(
            '/job-categories/{job_category}',
            [JobCategoryController::class, 'destroy']
        )->whereNumber('job_category');
    });

Route::get('/job-listings', [JobListingController::class, 'index']);
Route::get('/job-listings/{job_listing:slug}', [JobListingController::class, 'show']);

Route::middleware('auth:sanctum')->prefix('recruiter')->group(function () {
    Route::get('/job-listings', [JobListingController::class, 'managedIndex'])
        ->middleware('permission:jobs.view');
    Route::get('/job-listings/{job_listing}/applications', [JobApplicationController::class, 'applicants'])->middleware('permission:jobs.view');
    Route::patch('/applications/{job_application}/status', [JobApplicationController::class, 'updateStatus'])->middleware('permission:jobs.update');
    Route::get('/applications/{job_application}/cv', [JobApplicationController::class, 'downloadCv'])->middleware('permission:jobs.view');
    Route::post('/job-listings', [JobListingController::class, 'store'])
        ->middleware('permission:jobs.create');

    Route::patch('/job-listings/{job_listing}', [JobListingController::class, 'update'])
        ->middleware('permission:jobs.update');

    Route::put('/job-listings/{job_listing}', [JobListingController::class, 'update'])
        ->middleware('permission:jobs.update');

    Route::post('/job-listings/{job_listing}/publish', [JobListingController::class, 'publish'])
        ->middleware('permission:jobs.update');

    Route::post('/job-listings/{job_listing}/close', [JobListingController::class, 'close'])
        ->middleware('permission:jobs.update');
    Route::get('/companies/{company}', [CompanyProfileController::class, 'show'])->middleware('permission:companies.manage');
    Route::patch('/companies/{company}', [CompanyProfileController::class, 'update'])->middleware('permission:companies.manage');
    Route::put('/companies/{company}', [CompanyProfileController::class, 'update'])->middleware('permission:companies.manage');
    Route::get('/dashboard/analytics', [RecruiterDashboardController::class, 'index'])->middleware('permission:jobs.view');

    Route::post('/companies/{company}/resubmit', [CompanyProfileController::class,    'resubmit'])->middleware('permission:companies.manage');

});
Route::middleware([
    'auth:sanctum',
    'permission:users.manage',
])->prefix('admin/users')->group(function () {

    Route::get('/', [UserManagementController::class, 'index']);

    Route::post(
        '/{user}/suspend',
        [UserManagementController::class, 'suspend']
    );

    Route::post(
        '/{user}/reactivate',
        [UserManagementController::class, 'reactivate']
    );

});
