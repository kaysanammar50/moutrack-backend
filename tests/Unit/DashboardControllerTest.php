<?php

namespace Tests\Unit;

use App\Http\Controllers\DashboardController;
use App\Models\User;
use ReflectionMethod;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    public function test_resolve_analytics_scope_forces_assigned_gunung_for_non_admin(): void
    {
        $controller = new DashboardController();
        $method = new ReflectionMethod(DashboardController::class, 'resolveAnalyticsScope');
        $method->setAccessible(true);

        $officer = new User();
        $officer->role = 'officer';
        $officer->gunung_id = 7;

        // Officer cannot override their assigned mountain scope
        $this->assertSame(7, $method->invoke($controller, $officer, '99'));
        $this->assertSame(7, $method->invoke($controller, $officer, null));
    }

    public function test_resolve_analytics_scope_allows_admin_to_choose_or_view_all(): void
    {
        $controller = new DashboardController();
        $method = new ReflectionMethod(DashboardController::class, 'resolveAnalyticsScope');
        $method->setAccessible(true);

        $admin = new User();
        $admin->role = 'admin';
        $admin->gunung_id = null;

        $this->assertNull($method->invoke($controller, $admin, null));
        $this->assertSame(12, $method->invoke($controller, $admin, '12'));
    }
}
