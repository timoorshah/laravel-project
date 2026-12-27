<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_reports(): void
    {
        $response = $this->get('/reports');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_reports(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/reports');

        $response->assertOk();
    }

    public function test_authenticated_user_can_access_pdf_report(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/reports/pdf');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_authenticated_user_can_download_excel_report(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/reports/excel');

        $response->assertOk();
        $response->assertHeader(
            'content-disposition',
            'attachment; filename=agriculture-report.xlsx'
        );
    }
}
