<?php

namespace Tests\Feature;

use App\Models\NGO;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandingAndThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_display_official_branding_and_theme_toggle(): void
    {
        $routes = [
            '/',
            '/about',
            '/services',
            '/how-it-works',
            '/faq',
            '/contact',
            '/privacy',
            '/terms',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('Food Waste Rescue', false);
            $response->assertDontSee('FoodRescue', false);
            $response->assertDontSee('RescueShare', false);
            $response->assertSee('data-theme-toggle', false);
            $response->assertSee('fa-sun', false);
            $response->assertSee('fa-moon', false);
            $response->assertSee("localStorage.getItem('fwr_theme')", false);
            $response->assertSee('css/theme.css', false);
            $response->assertSee('js/theme.js', false);
        }
    }

    public function test_auth_pages_display_official_branding_and_theme_toggle(): void
    {
        foreach (['/login', '/register', '/forgot-password'] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('Food Waste Rescue', false);
            $response->assertDontSee('FoodRescue', false);
            $response->assertSee('data-theme-toggle', false);
            $response->assertSee('fa-sun', false);
            $response->assertSee('fa-moon', false);
            $response->assertSee("localStorage.getItem('fwr_theme')", false);
        }
    }

    public function test_admin_restaurant_and_ngo_dashboards_display_official_branding_and_theme_toggle(): void
    {
        $admin = User::create([
            'name' => 'Admin Tester',
            'email' => 'admin.brand@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
            'phone' => '9999999990',
            'address' => 'HQ',
            'city' => 'Metro',
            'state' => 'State',
            'pincode' => '100001',
        ]);

        $restUser = User::create([
            'name' => 'Rest Tester',
            'email' => 'rest.brand@example.com',
            'password' => bcrypt('password'),
            'role' => 'restaurant',
            'status' => 'active',
            'phone' => '9999999991',
            'address' => '123 Kitchen St',
            'city' => 'Metro',
            'state' => 'State',
            'pincode' => '100001',
        ]);
        Restaurant::create([
            'user_id' => $restUser->id,
            'restaurant_name' => 'Green Bistro',
            'owner_name' => 'Chef A',
            'phone' => '9999999991',
            'email' => 'rest.brand@example.com',
            'address' => '123 Kitchen St',
            'city' => 'Metro',
            'state' => 'State',
            'pincode' => '100001',
            'status' => 'active',
        ]);

        $ngoUser = User::create([
            'name' => 'NGO Tester',
            'email' => 'ngo.brand@example.com',
            'password' => bcrypt('password'),
            'role' => 'ngo',
            'status' => 'active',
            'phone' => '9999999992',
            'address' => '456 Care Rd',
            'city' => 'Metro',
            'state' => 'State',
            'pincode' => '100001',
        ]);
        NGO::create([
            'user_id' => $ngoUser->id,
            'ngo_name' => 'Care Foundation',
            'registration_number' => 'NGO-BRAND-1',
            'owner_name' => 'Leader B',
            'phone' => '9999999992',
            'email' => 'ngo.brand@example.com',
            'address' => '456 Care Rd',
            'city' => 'Metro',
            'state' => 'State',
            'pincode' => '100001',
            'status' => 'active',
        ]);

        $dashboards = [
            [$admin, '/admin/dashboard'],
            [$admin, '/admin/users'],
            [$admin, '/admin/restaurants'],
            [$admin, '/admin/ngos'],
            [$admin, '/admin/donations'],
            [$admin, '/admin/requests'],
            [$admin, '/admin/contacts'],
            [$admin, '/admin/reports'],
            [$admin, '/admin/reviews'],
            [$restUser, '/restaurant/dashboard'],
            [$restUser, '/restaurant/donations'],
            [$restUser, '/restaurant/donations/create'],
            [$restUser, '/restaurant/recurring'],
            [$restUser, '/restaurant/certificates'],
            [$restUser, '/restaurant/history'],
            [$restUser, '/restaurant/profile'],
            [$ngoUser, '/ngo/dashboard'],
            [$ngoUser, '/ngo/listings'],
            [$ngoUser, '/ngo/history'],
            [$ngoUser, '/ngo/profile'],
        ];

        foreach ($dashboards as [$user, $uri]) {
            $response = $this->actingAs($user)->get($uri);
            $response->assertStatus(200);
            $response->assertSee('Food Waste Rescue', false);
            $response->assertDontSee('FoodRescue', false);
            $response->assertDontSee('RescueShare', false);
            $response->assertSee('data-theme-toggle', false);
            $response->assertSee('fa-sun', false);
            $response->assertSee('fa-moon', false);
            $response->assertSee("localStorage.getItem('fwr_theme')", false);
            $response->assertSee('css/theme.css', false);
            $response->assertSee('js/theme.js', false);
        }
    }
}
