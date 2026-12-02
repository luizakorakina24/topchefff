<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Выгружает сайт в готовые HTML-файлы для GitHub Pages (ветка main).
 *
 *   php artisan site:export                       -> папка dist/
 *   php artisan site:export --to="C:\path\main"   -> прямо в папку ветки main
 */
class ExportStaticSite extends Command
{
    protected $signature = 'site:export {--to= : Папка для результата (по умолчанию dist/ в проекте)}';

    protected $description = 'Выгрузить сайт в готовые HTML-файлы для GitHub Pages (ветка main)';

    /** Адрес в Laravel => файл в выгрузке. */
    private const PAGES = [
        '/'          => 'index.html',
        '/menu'      => 'menu.html',
        '/promo'     => 'promo.html',
        '/services'  => 'services.html',
        '/jobs'      => 'jobs.html',
        '/privacy'   => 'privacy.html',
        '/agreement' => 'agreement.html',
        '/en'           => 'en/index.html',
        '/en/menu'      => 'en/menu.html',
        '/en/promo'     => 'en/promo.html',
        '/en/services'  => 'en/services.html',
        '/en/jobs'      => 'en/jobs.html',
        '/en/privacy'   => 'en/privacy.html',
        '/en/agreement' => 'en/agreement.html',
    ];

    private const NOT_FOUND_URI = '/__page-not-found__';

    public function handle(Kernel $kernel): int
    {
        $to = $this->option('to') ?: base_path('dist');
        File::ensureDirectoryExists($to);

        if (realpath($to) === realpath(base_path())) {
            $this->error('Нельзя выгружать в корень проекта Laravel. Укажите другую папку.');

            return self::FAILURE;
        }

        // Сессии для выгрузки не нужны
        config(['session.driver' => 'array']);

        foreach (self::PAGES as $uri => $file) {
            $html = $this->rewrite($this->render($kernel, $uri, 200), $file, false);
            $this->write($to, $file, $html);
            $this->line("  $uri -> $file");
        }

        $html = $this->rewrite($this->render($kernel, self::NOT_FOUND_URI, 404), '404.html', true);
        $this->write($to, '404.html', $html);
        $this->line('  404 -> 404.html');

        $this->copyAssets($to);

        $this->info('Готово: ' . realpath($to));

        return self::SUCCESS;
    }

    private function render(Kernel $kernel, string $uri, int $expectedStatus): string
    {
        app()->setLocale(config('app.locale'));

        $request = Request::create($uri, 'GET');
        $response = $kernel->handle($request);
        $status = $response->getStatusCode();
        $html = (string) $response->getContent();
        $kernel->terminate($request, $response);

        if ($status !== $expectedStatus) {
            throw new \RuntimeException("$uri: ожидался код $expectedStatus, получен $status");
        }

        return $html;
    }

    /** Делает из страницы Laravel самостоятельный HTML-файл (ссылки относительные, формы через formsubmit.co). */
    private function rewrite(string $html, string $file, bool $isNotFound): string
    {
        // 404.html открывается по любому адресу, поэтому его пути считаются от <base> (см. ниже)
        $up = str_repeat('../', $isNotFound ? 0 : substr_count($file, '/'));

        // 1) ссылки на страницы: href="/menu" -> href="menu.html", href="/en#x" -> href="en/index.html#x"
        $html = preg_replace_callback(
            '/\b(href|action)="(\/[^"#?]*)([#?][^"]*)?"/',
            function (array $m) use ($up) {
                $path = rtrim($m[2], '/');
                $path = $path === '' ? '/' : $path;

                if (! isset(self::PAGES[$path])) {
                    return $m[0];
                }

                return $m[1] . '="' . $up . self::PAGES[$path] . ($m[3] ?? '') . '"';
            },
            $html
        );

        // 2) файлы: /picture/..., /fonts/..., /style.css ... -> относительные пути
        $html = preg_replace('/(["\'(=])\/(picture|fonts)\//', '$1' . $up . '$2/', $html);
        $html = preg_replace(
            '/(["\'])\/(style\.css|script\.js|menu-filter\.js|robots\.txt|sitemap\.xml|rss\.xml)(["\'?#])/',
            '$1' . $up . '$2$3',
            $html
        );

        // 3) форма заявок: вместо /lead (Laravel) - formsubmit.co, потому что на GitHub Pages нет PHP
        $email = json_encode((string) config('leads.to'));
        $html = preg_replace_callback(
            '/window\.LEAD_URL = "[^"]*";/',
            fn () => 'window.LEAD_MODE = "formsubmit"; window.LEAD_EMAIL = ' . $email . ';',
            $html
        );

        // 4) страница 404: на GitHub Pages проектный сайт лежит в /имя-репозитория/, а своя страница 404 открывается
        //    по любому адресу, поэтому базовый адрес задаём скриптом (как в старой версии сайта)
        if ($isNotFound) {
            $basePath = json_encode((string) config('static.github_base'), JSON_UNESCAPED_SLASHES);
            $script = "<script>document.write('<base href=\"' + (/\\.github\\.io$/.test(location.hostname) ? {$basePath} : '/') + '\">');</script>";
            $html = Str::replaceFirst('<head>', "<head>\n    " . $script, $html);
        }

        return $html;
    }

    private function write(string $to, string $file, string $html): void
    {
        $target = $to . '/' . $file;
        File::ensureDirectoryExists(dirname($target));
        File::put($target, $html);
    }

    private function copyAssets(string $to): void
    {
        foreach (['style.css', 'script.js', 'menu-filter.js', 'robots.txt', 'sitemap.xml', 'rss.xml'] as $file) {
            if (File::exists(public_path($file))) {
                File::copy(public_path($file), $to . '/' . $file);
            }
        }

        foreach (['picture', 'fonts'] as $dir) {
            File::copyDirectory(public_path($dir), $to . '/' . $dir);
        }

        File::put($to . '/.nojekyll', '');

        if ($cname = config('static.cname')) {
            File::put($to . '/CNAME', $cname . "\n");
        }
    }
}
