<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_reports(): void
    {
        $this->get(route('admin.reports'))->assertRedirect(route('login'));
    }

    public function test_non_admin_user_is_forbidden_from_reports(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get(route('admin.reports'))->assertForbidden();
    }

    public function test_admin_can_view_reports_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.reports'))->assertOk();
    }

    public function test_admin_can_download_sales_by_month_pdf(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Order::factory()->create(['user_id' => $admin->id, 'total' => 120.00]);

        $response = $this->actingAs($admin)->get(route('admin.reports.sales-month.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_can_download_sales_by_client_pdf(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Order::factory()->create(['user_id' => $admin->id, 'total' => 120.00]);

        $response = $this->actingAs($admin)->get(route('admin.reports.sales-client.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}
