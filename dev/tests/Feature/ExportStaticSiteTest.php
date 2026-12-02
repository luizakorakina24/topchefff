<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ExportStaticSiteTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'topchef-export-' . uniqid();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);

        parent::tearDown();
    }

    public function test_site_is_exported_to_standalone_html_files(): void
    {
        config(['leads.to' => 'manager@example.com']);

        $this->artisan('site:export', ['--to' => $this->dir])->assertSuccessful();

        foreach ([
            'index.html', 'menu.html', 'promo.html', 'services.html', 'jobs.html', 'privacy.html',
            'agreement.html', '404.html', 'en/index.html', 'en/menu.html', 'style.css', 'script.js', '.nojekyll',
        ] as $file) {
            $this->assertFileExists($this->dir . '/' . $file);
        }

        $home = file_get_contents($this->dir . '/index.html');
        $this->assertStringContainsString('href="menu.html"', $home);
        $this->assertStringNotContainsString('href="/menu"', $home);
        $this->assertStringContainsString('src="picture/', $home);
        $this->assertStringContainsString('window.LEAD_MODE = "formsubmit"', $home);

        $en = file_get_contents($this->dir . '/en/index.html');
        $this->assertStringContainsString('href="../style.css"', $en);
        $this->assertStringContainsString('Delicious lunch delivery', $en);

        $this->assertStringContainsString('<base href=', file_get_contents($this->dir . '/404.html'));
    }
}
