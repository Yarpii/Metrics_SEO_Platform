<?php
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\SeoController;
use App\Controllers\GeoController;
use App\Controllers\AiController;
use App\Controllers\ProjectsController;
use App\Controllers\PlansController;
use App\Controllers\Admin\AdminController;
use App\Controllers\Admin\UsersController;
use App\Controllers\Admin\RolesController;
use App\Controllers\Admin\PermissionsController;
use App\Controllers\Admin\PlansAdminController;
use App\Controllers\Admin\AnalyticsController;

use App\Middleware\AuthMiddleware;
use App\Middleware\PermissionMiddleware;
use App\Middleware\RoleMiddleware;
use App\Middleware\GuestMiddleware;

return function ($app) {

    // ============================================================
    // 🌐 PUBLIC ROUTES
    // ============================================================
    $app->group('', function ($public) {
        $public->get('/', [HomeController::class, 'index'])->setName('home');
        $public->get('/about', [HomeController::class, 'about'])->setName('about');
        $public->get('/contact', [HomeController::class, 'contact'])->setName('contact');
        $public->post('/contact', [HomeController::class, 'contactSubmit']);
        $public->get('/pricing', [HomeController::class, 'pricing'])->setName('pricing');
        $public->get('/features', [HomeController::class, 'features'])->setName('features');
    });

    // ============================================================
    // 🔒 AUTHENTICATION ROUTES (GUEST ONLY)
    // ============================================================
    $app->group('', function ($auth) {
        // Login
        $auth->get('/login', [AuthController::class, 'loginPage'])->setName('login');
        $auth->post('/login', [AuthController::class, 'loginAction']);
        
        // Register
        $auth->get('/register', [AuthController::class, 'registerPage'])->setName('register');
        $auth->post('/register', [AuthController::class, 'registerAction']);
        
        // Password Reset
        $auth->get('/forgot-password', [AuthController::class, 'forgotPage'])->setName('password.request');
        $auth->post('/forgot-password', [AuthController::class, 'forgotAction'])->setName('password.email');
        $auth->get('/reset-password/{token}', [AuthController::class, 'resetPage'])->setName('password.reset');
        $auth->post('/reset-password', [AuthController::class, 'resetAction'])->setName('password.update');
        
        // Email Verification
        $auth->get('/verify-email/{token}', [AuthController::class, 'verifyEmail'])->setName('verification.verify');
        
    })->add(new GuestMiddleware());

    // Logout (authenticated users only)
    $app->get('/logout', [AuthController::class, 'logout'])
        ->setName('logout')
        ->add(new AuthMiddleware());

    // ============================================================
    // 🔐 AUTHENTICATED ROUTES (LOGIN REQUIRED)
    // ============================================================
    $app->group('', function ($group) {

        // Email Verification Notice
        $group->get('/email/verify', [AuthController::class, 'verifyNotice'])->setName('verification.notice');
        $group->post('/email/resend', [AuthController::class, 'resendVerification'])->setName('verification.resend');

        // ============================================================
        // 🏠 DASHBOARD
        // ============================================================
        $group->group('/dashboard', function ($dashboard) {
            $dashboard->get('', [DashboardController::class, 'index'])->setName('dashboard');
            $dashboard->get('/profile', [DashboardController::class, 'profile'])->setName('dashboard.profile');
            $dashboard->post('/profile', [DashboardController::class, 'updateProfile']);
            $dashboard->get('/settings', [DashboardController::class, 'settings'])->setName('dashboard.settings');
            $dashboard->post('/settings', [DashboardController::class, 'updateSettings']);
            $dashboard->get('/security', [DashboardController::class, 'security'])->setName('dashboard.security');
            $dashboard->post('/security/password', [DashboardController::class, 'changePassword']);
            $dashboard->post('/security/2fa/enable', [DashboardController::class, 'enable2FA']);
            $dashboard->post('/security/2fa/disable', [DashboardController::class, 'disable2FA']);
            $dashboard->get('/notifications', [DashboardController::class, 'notifications'])->setName('dashboard.notifications');
            $dashboard->post('/notifications/read/{id}', [DashboardController::class, 'markAsRead']);
        });

        // ============================================================
        // 📈 SEO TOOLS
        // ============================================================
        $group->group('/seo', function ($seo) {
            $seo->get('', [SeoController::class, 'index'])->setName('seo.index');
            $seo->post('/analyze', [SeoController::class, 'analyze'])->setName('seo.analyze');
            
            // Reports & History (STATIC ROUTES FIRST!)
            $seo->get('/reports', [SeoController::class, 'reports'])->setName('seo.reports');
            $seo->get('/reports/{id}', [SeoController::class, 'viewReport'])->setName('seo.reports.view');
            $seo->delete('/reports/{id}', [SeoController::class, 'deleteReport']);
            
            // SEO Categories
            $seoCategories = [
                'on-page' => 'On-Page Optimization',
                'technical' => 'Technical SEO',
                'keywords' => 'Keyword Research',
                'links' => 'Link Building',
                'content' => 'Content Strategy',
                'local' => 'Local SEO',
                'international' => 'International SEO',
                'schema' => 'Schema Markup',
                'analytics' => 'Analytics & Tracking',
                'automation' => 'SEO Automation',
                'crawling' => 'Crawl Management',
                'security' => 'Security & HTTPS',
                'performance' => 'Performance',
                'social' => 'Social Media SEO',
                'audit' => 'SEO Audit',
                'ai' => 'AI-Powered SEO',
                'monitoring' => 'Monitoring & Alerts',
                'ecommerce' => 'E-commerce SEO',
                'experiments' => 'SEO Experiments',
                'logs' => 'Log Analysis',
                'ux' => 'UX & Core Web Vitals'
            ];

            foreach ($seoCategories as $slug => $name) {
                $seo->get("/{$slug}", [SeoController::class, 'section'])->setName("seo.{$slug}");
            }

            // Dynamic SEO Tools (LAST!)
            $seo->get('/{category}/{tool}', [SeoController::class, 'tool'])->setName('seo.tool');
            $seo->post('/{category}/{tool}', [SeoController::class, 'toolAction']);
        });

        // ============================================================
        // 🌍 GEO TOOLS
        // ============================================================
        $group->group('/geo', function ($geo) {
            $geo->get('', [GeoController::class, 'index'])->setName('geo.index');
            $geo->post('/lookup', [GeoController::class, 'lookup'])->setName('geo.lookup');
            $geo->post('/batch-lookup', [GeoController::class, 'batchLookup']);
            $geo->get('/history', [GeoController::class, 'history'])->setName('geo.history');
        });

        // ============================================================
        // 🤖 AI TOOLS
        // ============================================================
        $group->group('/ai', function ($ai) {
            $ai->get('', [AiController::class, 'index'])->setName('ai.index');
            $ai->post('/generate', [AiController::class, 'generate'])->setName('ai.generate');
            $ai->post('/chat', [AiController::class, 'chat']);
            $ai->get('/templates', [AiController::class, 'templates'])->setName('ai.templates');
            $ai->get('/history', [AiController::class, 'history'])->setName('ai.history');
            $ai->delete('/history/{id}', [AiController::class, 'deleteHistory']);
        });

        // ============================================================
        // 🧩 PROJECTS
        // ============================================================
        $group->group('/projects', function ($projects) {
            // List all projects
            $projects->get('', [ProjectsController::class, 'index'])->setName('projects.index');
            
            // Create project (POST only, form is on index page)
            $projects->post('/create', [ProjectsController::class, 'create'])->setName('projects.create');
            
            // Show project by slug
            $projects->get('/{slug}', [ProjectsController::class, 'show'])->setName('projects.show');
            
            // Edit project form
            $projects->get('/{slug}/edit', [ProjectsController::class, 'edit'])->setName('projects.edit');
            
            // Update project
            $projects->post('/{slug}/update', [ProjectsController::class, 'update'])->setName('projects.update');
            
            // Delete project
            $projects->get('/{slug}/delete', [ProjectsController::class, 'delete'])->setName('projects.delete');
            
            // Archive project (change status to archived)
            $projects->post('/{slug}/archive', [ProjectsController::class, 'archive'])->setName('projects.archive');
            
            // Restore archived project
            $projects->post('/{slug}/restore', [ProjectsController::class, 'restore'])->setName('projects.restore');
            
            // Pause/Resume project
            $projects->post('/{slug}/pause', [ProjectsController::class, 'pause'])->setName('projects.pause');
            $projects->post('/{slug}/resume', [ProjectsController::class, 'resume'])->setName('projects.resume');
            
            // Mark as completed
            $projects->post('/{slug}/complete', [ProjectsController::class, 'complete'])->setName('projects.complete');
        });

        // ============================================================
        // 💎 SUBSCRIPTION & PLANS
        // ============================================================
        $group->group('/plans', function ($plans) {
            $plans->get('', [PlansController::class, 'index'])->setName('plans.index');
            
            // STATIC ROUTES FIRST!
            $plans->get('/success/{id}', [PlansController::class, 'success'])->setName('plans.success');
            $plans->get('/cancel', [PlansController::class, 'cancel'])->setName('plans.cancel');
            
            // DYNAMIC ROUTES LAST!
            $plans->get('/{slug}', [PlansController::class, 'show'])->setName('plans.show');
            $plans->get('/{slug}/subscribe', [PlansController::class, 'subscribe'])->setName('plans.subscribe');
            $plans->post('/subscribe', [PlansController::class, 'processSubscription'])->setName('plans.process');
        });

        $group->group('/subscription', function ($subscription) {
            $subscription->get('', [PlansController::class, 'currentSubscription'])->setName('subscription.current');
            $subscription->post('/cancel', [PlansController::class, 'cancelSubscription'])->setName('subscription.cancel');
            $subscription->post('/resume', [PlansController::class, 'resumeSubscription'])->setName('subscription.resume');
            $subscription->post('/upgrade', [PlansController::class, 'upgrade'])->setName('subscription.upgrade');
            $subscription->post('/downgrade', [PlansController::class, 'downgrade'])->setName('subscription.downgrade');
        });

        // ============================================================
        // 💳 BILLING
        // ============================================================
        $group->group('/billing', function ($billing) {
            $billing->get('', [PlansController::class, 'billing'])->setName('billing.index');
            $billing->get('/invoices', [PlansController::class, 'invoices'])->setName('billing.invoices');
            $billing->get('/invoices/{id}', [PlansController::class, 'downloadInvoice'])->setName('billing.invoice.download');
            $billing->post('/payment-method', [PlansController::class, 'updatePaymentMethod'])->setName('billing.payment-method.update');
        });

    })->add(new AuthMiddleware());

    // ============================================================
    // 👨‍💼 ADMIN PANEL
    // ============================================================
    $app->group('/admin', function ($admin) {
        
        // Dashboard
        $admin->get('', [AdminController::class, 'index'])->setName('admin.dashboard');
        $admin->get('/dashboard', [AdminController::class, 'index']);

        // ============================================================
        // 👥 USER MANAGEMENT
        // ============================================================
        $admin->group('/users', function ($users) {
            $users->get('', [UsersController::class, 'index'])->setName('admin.users.index');
            $users->get('/create', [UsersController::class, 'create'])->setName('admin.users.create');
            $users->post('', [UsersController::class, 'store'])->setName('admin.users.store');
            
            // Bulk Actions (STATIC ROUTES FIRST!)
            $users->post('/bulk/activate', [UsersController::class, 'bulkActivate']);
            $users->post('/bulk/deactivate', [UsersController::class, 'bulkDeactivate']);
            $users->post('/bulk/delete', [UsersController::class, 'bulkDelete']);
            $users->post('/bulk/export', [UsersController::class, 'export']);
            
            // Individual User Routes (DYNAMIC ROUTES LAST!)
            $users->get('/{id}', [UsersController::class, 'show'])->setName('admin.users.show');
            $users->get('/{id}/edit', [UsersController::class, 'edit'])->setName('admin.users.edit');
            $users->put('/{id}', [UsersController::class, 'update'])->setName('admin.users.update');
            $users->delete('/{id}', [UsersController::class, 'destroy'])->setName('admin.users.destroy');
            
            // User Actions
            $users->post('/{id}/ban', [UsersController::class, 'ban'])->setName('admin.users.ban');
            $users->post('/{id}/unban', [UsersController::class, 'unban'])->setName('admin.users.unban');
            $users->post('/{id}/verify', [UsersController::class, 'verifyEmail']);
            $users->post('/{id}/resend-verification', [UsersController::class, 'resendVerification']);
            $users->post('/{id}/reset-password', [UsersController::class, 'resetPassword']);
            $users->get('/{id}/login-as', [UsersController::class, 'loginAs'])->setName('admin.users.login-as');
            
            // User Status & Permissions
            $users->post('/{id}/status', [UsersController::class, 'updateStatus']);
            $users->get('/{id}/permissions', [UsersController::class, 'permissions'])->setName('admin.users.permissions');
            $users->post('/{id}/permissions', [UsersController::class, 'updatePermissions']);
            $users->get('/{id}/activity', [UsersController::class, 'activity'])->setName('admin.users.activity');
        })->add(new PermissionMiddleware('manage_users'));

        // ============================================================
        // 🛡️ ROLES & PERMISSIONS
        // ============================================================
        $admin->group('/roles', function ($roles) {
            $roles->get('', [RolesController::class, 'index'])->setName('admin.roles.index');
            $roles->get('/create', [RolesController::class, 'create'])->setName('admin.roles.create');
            $roles->post('', [RolesController::class, 'store'])->setName('admin.roles.store');
            $roles->get('/{id}/edit', [RolesController::class, 'edit'])->setName('admin.roles.edit');
            $roles->put('/{id}', [RolesController::class, 'update'])->setName('admin.roles.update');
            $roles->delete('/{id}', [RolesController::class, 'destroy'])->setName('admin.roles.destroy');
        })->add(new PermissionMiddleware('manage_roles'));

        $admin->group('/permissions', function ($permissions) {
            $permissions->get('', [PermissionsController::class, 'index'])->setName('admin.permissions.index');
            $permissions->get('/create', [PermissionsController::class, 'create'])->setName('admin.permissions.create');
            $permissions->post('', [PermissionsController::class, 'store'])->setName('admin.permissions.store');
            $permissions->get('/{id}/edit', [PermissionsController::class, 'edit'])->setName('admin.permissions.edit');
            $permissions->put('/{id}', [PermissionsController::class, 'update'])->setName('admin.permissions.update');
            $permissions->delete('/{id}', [PermissionsController::class, 'destroy'])->setName('admin.permissions.destroy');
        })->add(new PermissionMiddleware('manage_roles'));

        // ============================================================
        // 💎 PLANS MANAGEMENT
        // ============================================================
        $admin->group('/plans', function ($plans) {
            $plans->get('', [PlansAdminController::class, 'index'])->setName('admin.plans.index');
            $plans->get('/create', [PlansAdminController::class, 'create'])->setName('admin.plans.create');
            $plans->post('', [PlansAdminController::class, 'store'])->setName('admin.plans.store');
            $plans->get('/{id}/edit', [PlansAdminController::class, 'edit'])->setName('admin.plans.edit');
            $plans->put('/{id}', [PlansAdminController::class, 'update'])->setName('admin.plans.update');
            $plans->delete('/{id}', [PlansAdminController::class, 'destroy'])->setName('admin.plans.destroy');
            $plans->post('/{id}/toggle', [PlansAdminController::class, 'toggleActive']);
        })->add(new PermissionMiddleware('manage_plans'));

        // ============================================================
        // 📊 SUBSCRIPTIONS MANAGEMENT
        // ============================================================
        $admin->group('/subscriptions', function ($subscriptions) {
            $subscriptions->get('', [PlansAdminController::class, 'subscriptions'])->setName('admin.subscriptions.index');
            $subscriptions->get('/export', [PlansAdminController::class, 'exportSubscriptions']); // STATIC FIRST!
            $subscriptions->get('/{id}', [PlansAdminController::class, 'showSubscription'])->setName('admin.subscriptions.show');
            $subscriptions->post('/{id}/cancel', [PlansAdminController::class, 'cancelSubscription']);
            $subscriptions->post('/{id}/extend', [PlansAdminController::class, 'extendSubscription']);
        })->add(new PermissionMiddleware('manage_subscriptions'));

        // ============================================================
        // 📈 ANALYTICS & REPORTS
        // ============================================================
        $admin->group('/analytics', function ($analytics) {
            $analytics->get('', [AnalyticsController::class, 'index'])->setName('admin.analytics.index');
            $analytics->get('/users', [AnalyticsController::class, 'users'])->setName('admin.analytics.users');
            $analytics->get('/revenue', [AnalyticsController::class, 'revenue'])->setName('admin.analytics.revenue');
            $analytics->get('/subscriptions', [AnalyticsController::class, 'subscriptions'])->setName('admin.analytics.subscriptions');
            $analytics->get('/export', [AnalyticsController::class, 'export']);
        })->add(new PermissionMiddleware('view_analytics'));

        // ============================================================
        // 📝 ACTIVITY LOGS
        // ============================================================
        $admin->group('/logs', function ($logs) {
            $logs->get('', [AdminController::class, 'logs'])->setName('admin.logs.index');
            $logs->get('/activity', [AdminController::class, 'activityLogs'])->setName('admin.logs.activity');
            $logs->get('/errors', [AdminController::class, 'errorLogs'])->setName('admin.logs.errors');
            $logs->delete('/{id}', [AdminController::class, 'deleteLog']);
            $logs->post('/clear', [AdminController::class, 'clearLogs']);
        })->add(new PermissionMiddleware('view_logs'));

        // ============================================================
        // ⚙️ SYSTEM SETTINGS
        // ============================================================
        $admin->group('/settings', function ($settings) {
            $settings->get('', [AdminController::class, 'settings'])->setName('admin.settings.index');
            $settings->post('', [AdminController::class, 'updateSettings']);
            $settings->get('/general', [AdminController::class, 'generalSettings'])->setName('admin.settings.general');
            $settings->get('/email', [AdminController::class, 'emailSettings'])->setName('admin.settings.email');
            $settings->get('/security', [AdminController::class, 'securitySettings'])->setName('admin.settings.security');
            $settings->get('/api', [AdminController::class, 'apiSettings'])->setName('admin.settings.api');
            $settings->post('/cache/clear', [AdminController::class, 'clearCache']);
        })->add(new PermissionMiddleware('manage_settings'));

        // ============================================================
        // 🔧 DEVELOPER TOOLS
        // ============================================================
        $admin->group('/dev', function ($dev) {
            $dev->get('', [AdminController::class, 'devTools'])->setName('admin.dev.index');
            $dev->get('/database', [AdminController::class, 'database'])->setName('admin.dev.database');
            $dev->get('/routes', [AdminController::class, 'routes'])->setName('admin.dev.routes');
            $dev->get('/migrations', [AdminController::class, 'migrations'])->setName('admin.dev.migrations');
            $dev->post('/migrations/run', [AdminController::class, 'runMigration']);
            $dev->get('/queue', [AdminController::class, 'queue'])->setName('admin.dev.queue');
            $dev->get('/phpinfo', [AdminController::class, 'phpinfo'])->setName('admin.dev.phpinfo');
        })->add(new PermissionMiddleware('view_dev_tools'));

    })->add(new AuthMiddleware())
      ->add(new RoleMiddleware(['admin', 'dev', 'support']));

    // ============================================================
    // 🔌 API ROUTES
    // ============================================================
    $app->group('/api/v1', function ($api) {
        $api->get('/plans', [PlansController::class, 'apiIndex']);
        $api->get('/user', [DashboardController::class, 'apiUser']);
        $api->post('/seo/analyze', [SeoController::class, 'apiAnalyze']);
    })->add(new AuthMiddleware());

    // ============================================================
    // 🚫 ERROR PAGES
    // ============================================================
    $app->get('/403', function ($request, $response) {
        return $response->withStatus(403);
    })->setName('error.403');

    $app->get('/404', function ($request, $response) {
        return $response->withStatus(404);
    })->setName('error.404');

    $app->get('/500', function ($request, $response) {
        return $response->withStatus(500);
    })->setName('error.500');
};