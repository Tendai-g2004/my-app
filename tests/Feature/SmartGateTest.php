<?php

namespace Tests\Feature;

use App\Models\AccessLog;
use App\Models\Gate;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\AccessControlService;
use App\Services\GateHardwareService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SmartGateTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::firstOrCreate(
            ['email' => 'admin@smartgate.test'],
            [
                'name' => 'Admin Tester',
                'password' => bcrypt('password123'),
                'must_change_password' => true,
                'terms_accepted_at' => now(),
                'terms_version' => config('terms.version', '1.0'),
            ]
        );
    }

    public function test_root_redirects_to_dashboard(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/dashboard');
    }

    public function test_unauthenticated_visitor_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');

        $responseVehicles = $this->get('/vehicles');
        $responseVehicles->assertRedirect('/login');

        $responseGates = $this->get('/gates');
        $responseGates->assertRedirect('/login');

        $responseLogs = $this->get('/access-logs');
        $responseLogs->assertRedirect('/login');

        $responseRecognition = $this->get('/recognition');
        $responseRecognition->assertRedirect('/login');

        $responseReports = $this->get('/reports');
        $responseReports->assertRedirect('/login');
    }

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('SmartGate Access Control');
        $response->assertSee('15-min idle timeout');
    }

    public function test_first_login_administrator_is_redirected_to_change_password(): void
    {
        $this->user->update([
            'password' => bcrypt('password123'),
            'must_change_password' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $this->user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('password.change'));
        $this->assertAuthenticatedAs($this->user);
    }

    public function test_user_with_must_change_password_cannot_access_dashboard(): void
    {
        $this->user->update(['must_change_password' => true]);

        $response = $this->actingAs($this->user)->get('/dashboard');
        $response->assertRedirect(route('password.change'));
    }

    public function test_user_can_view_change_password_page(): void
    {
        $this->user->update(['must_change_password' => true]);

        $response = $this->actingAs($this->user)->get('/change-password');
        $response->assertStatus(200);
        $response->assertSee('First-Login Security Requirement');
        $response->assertSee('New Password');
    }

    public function test_change_password_validation_fails_when_under_8_chars_or_mismatched(): void
    {
        $this->user->update(['must_change_password' => true]);

        // Too short (less than 8 chars)
        $shortResponse = $this->actingAs($this->user)->post('/change-password', [
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);
        $shortResponse->assertSessionHasErrors('password');

        // Mismatched confirmation
        $mismatchResponse = $this->actingAs($this->user)->post('/change-password', [
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'DifferentPassword123!',
        ]);
        $mismatchResponse->assertSessionHasErrors('password');
    }

    public function test_user_can_successfully_change_password_and_clears_requirement(): void
    {
        $this->user->update([
            'must_change_password' => true,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        $response = $this->actingAs($this->user)->post('/change-password', [
            'password' => 'BrandNewPassword2026!',
            'password_confirmation' => 'BrandNewPassword2026!',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->user->refresh();
        $this->assertFalse((bool) $this->user->must_change_password);
        $this->assertNotNull($this->user->password_changed_at);
        $this->assertTrue(Hash::check('BrandNewPassword2026!', $this->user->password));
    }

    public function test_user_cannot_access_change_password_page_after_requirement_is_cleared(): void
    {
        $this->user->update([
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        $response = $this->actingAs($this->user)->get('/change-password');
        $response->assertRedirect(route('dashboard'));
    }

    public function test_normal_login_redirects_to_dashboard_when_must_change_password_is_false(): void
    {
        $this->user->update([
            'password' => bcrypt('ClearedPassword2026!'),
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        $response = $this->post('/login', [
            'email' => $this->user->email,
            'password' => 'ClearedPassword2026!',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->user);
    }

    public function test_returning_user_does_not_repeat_password_reset_after_logout_and_revisit(): void
    {
        $this->user->update([
            'password' => bcrypt('PermanentPass2026!'),
            'must_change_password' => false,
            'password_changed_at' => now(),
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        // Visit login page as guest (previously triggered reset bug)
        $this->get('/login')->assertStatus(200);

        $this->user->refresh();
        $this->assertFalse((bool) $this->user->must_change_password);

        $response = $this->post('/login', [
            'email' => $this->user->email,
            'password' => 'PermanentPass2026!',
        ]);

        $response->assertRedirect(route('dashboard'));
    }

    public function test_first_time_user_must_accept_terms_before_dashboard(): void
    {
        $this->user->update([
            'must_change_password' => false,
            'terms_accepted_at' => null,
            'terms_version' => null,
        ]);

        $this->actingAs($this->user)->get('/dashboard')
            ->assertRedirect(route('terms.accept.show'));

        $this->actingAs($this->user)->get('/terms/accept')
            ->assertStatus(200)
            ->assertSee('Terms and Conditions');

        // Must fail validation if checkbox unchecked
        $this->actingAs($this->user)->post('/terms/accept', [])
            ->assertSessionHasErrors('accept_terms');

        // Accepting records date + version and grants dashboard access
        $this->actingAs($this->user)->post('/terms/accept', ['accept_terms' => '1'])
            ->assertRedirect(route('dashboard'));

        $this->user->refresh();
        $this->assertNotNull($this->user->terms_accepted_at);
        $this->assertEquals(config('terms.version', '1.0'), $this->user->terms_version);

        $this->actingAs($this->user)->get('/dashboard')->assertStatus(200);
    }

    public function test_new_terms_version_requires_fresh_acceptance_and_persists_across_logout(): void
    {
        $this->user->update([
            'password' => bcrypt('TermsPass2026!'),
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => '1.0',
        ]);

        // Simulate bumping version to 2.0
        config(['terms.version' => '2.0']);

        $this->actingAs($this->user)->get('/dashboard')
            ->assertRedirect(route('terms.accept.show'));

        $this->actingAs($this->user)->post('/terms/accept', ['accept_terms' => '1'])
            ->assertRedirect(route('dashboard'));

        // Log out and log back in; acceptance persists
        $this->post('/logout');
        $this->post('/login', [
            'email' => $this->user->email,
            'password' => 'TermsPass2026!',
        ])->assertRedirect(route('dashboard'));

        $this->user->refresh();
        $this->assertEquals('2.0', $this->user->terms_version);
    }

    public function test_dashboard_refresh_maintains_authenticated_session(): void
    {
        $this->user->update([
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        // First visit
        $response1 = $this->actingAs($this->user)->get('/dashboard');
        $response1->assertStatus(200);

        // Page refresh
        $response2 = $this->actingAs($this->user)->get('/dashboard');
        $response2->assertStatus(200);
        $this->assertAuthenticatedAs($this->user);
    }

    public function test_terms_navigation_section_displays_current_version(): void
    {
        $this->user->update([
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        $response = $this->actingAs($this->user)->get('/terms-and-conditions');
        $response->assertStatus(200);
        $response->assertSee('SmartGate Terms and Conditions');
        $response->assertSee('Current Version: ' . config('terms.version', '1.0'));
    }

    public function test_logout_invalidates_session_and_redirects_to_login(): void
    {
        $this->user->update(['must_change_password' => false]);

        $response = $this->actingAs($this->user)->post('/logout');
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('info');
        $this->assertGuest();
    }

    public function test_user_cannot_revisit_dashboard_after_logout(): void
    {
        $this->user->update(['must_change_password' => false]);

        // Log in then log out
        $this->actingAs($this->user)->post('/logout');

        // Attempting to visit dashboard after logout must redirect to login
        $revisitResponse = $this->get('/dashboard');
        $revisitResponse->assertRedirect('/login');
    }

    public function test_protected_pages_include_no_cache_headers_for_browser_back_security(): void
    {
        $this->user->update([
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        $response = $this->actingAs($this->user)->get('/dashboard');
        $response->assertStatus(200);

        // Verify HTTP no-cache headers preventing Back-Button display after logout
        $this->assertStringContainsString('no-cache', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_protected_api_endpoints_reject_unauthenticated_requests(): void
    {
        $response = $this->getJson('/api/vehicles');
        $response->assertStatus(401);

        $responseGates = $this->getJson('/api/gates');
        $responseGates->assertStatus(401);

        $responseLogs = $this->getJson('/api/access-logs');
        $responseLogs->assertStatus(401);

        // Public test route remains accessible
        $responseTest = $this->getJson('/api/test');
        $responseTest->assertStatus(200);
    }

    public function test_protected_api_endpoints_accept_authenticated_session(): void
    {
        $this->user->update(['must_change_password' => false]);

        $response = $this->actingAs($this->user)->getJson('/api/vehicles');
        $response->assertStatus(200);
    }

    public function test_vehicle_creation_and_unique_plate_validation(): void
    {
        $this->user->update([
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);
        $plate = 'TEST-' . rand(1000, 9999);

        $response = $this->actingAs($this->user)->post('/vehicles', [
            'plate_number' => $plate,
            'owner_name' => 'Unit Test Owner',
            'vehicle_type' => 'SUV',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('vehicles.index'));
        $this->assertDatabaseHas('vehicles', [
            'plate_number' => $plate,
            'owner_name' => 'Unit Test Owner',
        ]);

        // Duplicate plate must fail validation
        $dupResponse = $this->actingAs($this->user)->post('/vehicles', [
            'plate_number' => $plate,
            'owner_name' => 'Duplicate Owner',
            'status' => 'active',
        ]);

        $dupResponse->assertSessionHasErrors('plate_number');
    }

    public function test_vehicle_activation_toggle(): void
    {
        $this->user->update([
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        $vehicle = Vehicle::create([
            'plate_number' => 'TOGGLE-' . rand(100, 999),
            'owner_name' => 'Toggle User',
            'status' => 'active',
        ]);

        $this->actingAs($this->user)->post(route('vehicles.toggle-status', $vehicle));
        $vehicle->refresh();
        $this->assertEquals('inactive', $vehicle->status);

        $this->actingAs($this->user)->post(route('vehicles.toggle-status', $vehicle));
        $vehicle->refresh();
        $this->assertEquals('active', $vehicle->status);
    }

    public function test_access_decision_rules(): void
    {
        $gate = Gate::first() ?? Gate::create([
            'name' => 'Gate 1',
            'location' => 'North Gate',
            'status' => 'online',
        ]);

        $hardwareService = new GateHardwareService();
        $accessService = new AccessControlService($hardwareService);

        // 1. Registered & Active Vehicle => GRANTED
        $vActive = Vehicle::create([
            'plate_number' => 'GR-' . rand(1000, 9999),
            'owner_name' => 'Allowed Owner',
            'status' => 'active',
        ]);
        $decision1 = $accessService->evaluateAccess($vActive->plate_number, 95.0, $gate);
        $this->assertEquals('GRANTED', $decision1['result']);

        // 2. Registered & Inactive Vehicle => DENIED
        $vInactive = Vehicle::create([
            'plate_number' => 'DEN-' . rand(1000, 9999),
            'owner_name' => 'Blocked Owner',
            'status' => 'inactive',
        ]);
        $decision2 = $accessService->evaluateAccess($vInactive->plate_number, 95.0, $gate);
        $this->assertEquals('DENIED', $decision2['result']);

        // 3. Unregistered Vehicle => DENIED
        $decision3 = $accessService->evaluateAccess('UNREG-' . rand(1000, 9999), 92.0, $gate);
        $this->assertEquals('DENIED', $decision3['result']);

        // 4. Low confidence => REVIEW
        $decision4 = $accessService->evaluateAccess('ANY-1234', 40.0, $gate);
        $this->assertEquals('REVIEW', $decision4['result']);
    }

    public function test_gate_barrier_software_safety_when_no_hardware(): void
    {
        $this->user->update([
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        $gate = Gate::create([
            'name' => 'Virtual Gate Test',
            'location' => 'East Perimeter',
            'status' => 'online',
            'hardware_ip' => null, // No physical hardware
        ]);

        $response = $this->actingAs($this->user)->post(route('gates.open', $gate));
        $gate->refresh();

        $this->assertEquals('opened', $gate->state);
        // Ensure system did not falsely report hardware connected
        $this->assertFalse((bool) $gate->is_hardware_connected);
    }

    public function test_reports_page_and_csv_export(): void
    {
        $this->user->update([
            'must_change_password' => false,
            'terms_accepted_at' => now(),
            'terms_version' => config('terms.version', '1.0'),
        ]);

        $response = $this->actingAs($this->user)->get('/reports');
        $response->assertStatus(200);
        $response->assertSee('Security Access Control Reports');

        $csvResponse = $this->actingAs($this->user)->get(route('reports.export-csv'));
        $csvResponse->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $csvResponse->headers->get('content-type'));
    }
}
