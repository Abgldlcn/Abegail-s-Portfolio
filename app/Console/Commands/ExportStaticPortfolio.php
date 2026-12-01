<?php

namespace App\Console\Commands;

use App\Http\Controllers\PortfolioController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ViewErrorBag;

class ExportStaticPortfolio extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'portfolio:export {output=dist : Target directory for the static site export}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export the portfolio as a static site for GitHub Pages or Cloudflare Pages';

    /**
     * Execute the console command.
     */
    public function handle(PortfolioController $controller): int
    {
        $outputArg = (string) $this->argument('output');
        $outputDir = str_starts_with($outputArg, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:[\\\\\/]/', $outputArg) === 1
            ? $outputArg
            : base_path($outputArg);

        if (File::isDirectory($outputDir)) {
            File::deleteDirectory($outputDir);
        }

        File::makeDirectory($outputDir, 0755, true);

        $html = $controller->index()->with([
            'isStatic' => true,
            'webhookUrl' => (string) env('PORTFOLIO_WEBHOOK_URL', ''),
            'errors' => new ViewErrorBag,
        ])->render();

        $appUrl = rtrim((string) config('app.url'), '/');
        if ($appUrl !== '') {
            $html = str_replace([$appUrl.'/images/', $appUrl.'/build/'], ['./images/', './build/'], $html);
        }
        $html = str_replace(['"/images/', '"/build/'], ['"./images/', '"./build/'], $html);

        File::put($outputDir.DIRECTORY_SEPARATOR.'index.html', $html);

        $resumeHtml = $controller->resume()->with([
            'isStatic' => true,
        ])->render();
        if ($appUrl !== '') {
            $resumeHtml = str_replace([$appUrl.'/images/', $appUrl.'/build/'], ['./images/', './build/'], $resumeHtml);
        }
        $resumeHtml = str_replace(['"/images/', '"/build/'], ['"./images/', '"./build/'], $resumeHtml);
        File::put($outputDir.DIRECTORY_SEPARATOR.'resume.html', $resumeHtml);

        File::put($outputDir.DIRECTORY_SEPARATOR.'CNAME', "abgldlcn.com\n");
        File::put($outputDir.DIRECTORY_SEPARATOR.'.nojekyll', '');

        if (File::isDirectory(public_path('images'))) {
            File::copyDirectory(public_path('images'), $outputDir.DIRECTORY_SEPARATOR.'images');
        }

        if (File::isDirectory(public_path('build'))) {
            File::copyDirectory(public_path('build'), $outputDir.DIRECTORY_SEPARATOR.'build');
        }

        if (File::exists(public_path('favicon.ico'))) {
            File::copy(public_path('favicon.ico'), $outputDir.DIRECTORY_SEPARATOR.'favicon.ico');
        }

        $this->info("Static portfolio exported to [{$outputDir}].");

        return self::SUCCESS;
    }
}
