<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SharedSidebarTest extends TestCase
{
    public function test_all_authenticated_application_pages_use_the_shared_sidebar(): void
    {
        $pages = [
            'resources/views/dashboard.blade.php',
            'resources/views/feeding-schedules/index.blade.php',
            'resources/views/iot_monitoring/index.blade.php',
            'resources/views/feeding_history/index.blade.php',
            'resources/views/ai-feed-prediction.blade.php',
            'resources/views/ai-feed-prediction/index.blade.php',
            'resources/views/reports/index.blade.php',
            'resources/views/settings/index.blade.php',
            'resources/views/settings/profile.blade.php',
            'resources/views/settings/password.blade.php',
            'resources/views/settings/device.blade.php',
            'resources/views/settings/preferences.blade.php',
            'resources/views/notifications/index.blade.php',
        ];

        foreach ($pages as $page) {
            $this->assertStringContainsString(
                '<x-smartfeeder-sidebar',
                file_get_contents(base_path($page)),
                "{$page} should render the shared sidebar component.",
            );
        }
    }

    public function test_sidebar_renders_exact_order_and_post_csrf_logout(): void
    {
        $html = view('components.smartfeeder-sidebar', [
            'active' => 'reports',
        ])->render();

        preg_match('/<nav class="smartfeeder-sidebar__nav"[^>]*>([\s\S]*?)<\/nav>/', $html, $navMatch);
        $this->assertNotEmpty($navMatch[1] ?? null);

        preg_match_all('/<a href="([^"]+)"[^>]*>[\s\S]*?<span>([^<]+)<\/span>[\s\S]*?<\/a>/', $navMatch[1], $links);

        $this->assertSame([
            'Dashboard',
            'Feeding Management',
            'Monitoring',
            'Feeding Records',
            'AI Prediction',
            'Reports',
            'Settings',
        ], $links[2]);

        $this->assertSame([
            route('dashboard'),
            route('manual-feeding.index'),
            route('iot-monitoring.index'),
            route('feeding-history.index'),
            route('ai-feed-prediction.index'),
            route('reports.index'),
            route('settings.index'),
        ], $links[1]);

        $this->assertSame(1, substr_count($html, 'aria-current="page"'));
        preg_match('/<a href="([^"]+)"[^>]*aria-current="page"/', $html, $activeLink);
        $this->assertSame(route('reports.index'), $activeLink[1] ?? null);
        $this->assertStringContainsString('>Log Out</span>', $html);
        $this->assertStringContainsString('method="POST"', $html);
        $this->assertStringContainsString('action="'.route('logout').'"', $html);
        $this->assertStringContainsString('name="_token"', $html);
        $this->assertStringContainsString('smartfeeder-sidebar__logout-form', $html);
    }

    public function test_each_main_page_can_set_its_correct_active_link(): void
    {
        $pages = [
            'dashboard' => route('dashboard'),
            'feeding' => route('manual-feeding.index'),
            'monitoring' => route('iot-monitoring.index'),
            'feeding-records' => route('feeding-history.index'),
            'ai-prediction' => route('ai-feed-prediction.index'),
            'reports' => route('reports.index'),
            'settings' => route('settings.index'),
        ];

        foreach ($pages as $active => $url) {
            $html = view('components.smartfeeder-sidebar', compact('active'))->render();

            $this->assertSame(1, substr_count($html, 'aria-current="page"'));
            preg_match('/<a href="([^"]+)"[^>]*aria-current="page"/', $html, $activeLink);
            $this->assertSame($url, $activeLink[1] ?? null, "The {$active} sidebar link should be active.");
        }
    }

    public function test_existing_logout_route_remains_post_only(): void
    {
        $logout = Route::getRoutes()->getByName('logout');

        $this->assertNotNull($logout);
        $this->assertSame('/logout', '/'.$logout->uri());
        $this->assertContains('POST', $logout->methods());
        $this->assertNotContains('GET', $logout->methods());
    }
}
