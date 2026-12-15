<?php

declare(strict_types=1);

use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Statamic\Console\NullConsole;
use Statamic\Console\Processes\Composer;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\error;
use function Laravel\Prompts\info;

final class StarterKitPostInstall
{
    public const string PHP_VERSION = '^8.4';

    /**
     * The Statamic skeleton ships these, and `export_paths` can only overwrite files,
     * never delete them. The kit's home page uses the default template, so no view
     * renders `home`. `CreatesApplication` is orphaned by the kit's own TestCase.
     * No kit controller extends the abstract `Controller`, and it fails the strict
     * arch preset, as do both example tests.
     *
     * @var list<string>
     */
    public const array SKELETON_FILES = [
        'app/Http/Controllers/Controller.php',
        'resources/views/home.antlers.html',
        'tests/CreatesApplication.php',
        'tests/Feature/ExampleTest.php',
        'tests/Unit/ExampleTest.php',
    ];

    public function handle(Command|NullConsole $console): void
    {
        $this->removeSkeletonFiles();

        $this->setPhpRequirement();

        $this->installDevDependencies($console);

        $this->addComposerScripts();

        $this->installBoost();

        $this->configureStatamicMcpServer();

        if ($this->installNodeDependencies()) {
            $this->copyIcons();

            $this->formatDefaultFiles();
        }

        info('Thanks for installing Bedrock starter kit!');

        $this->starRepo();
    }

    /**
     * Runs before the formatting step, so Pint and Rector never touch a file that
     * is about to be deleted.
     */
    private function removeSkeletonFiles(): void
    {
        $removed = collect(self::SKELETON_FILES)
            ->map(fn (string $path): string => base_path($path))
            ->filter(fn (string $path): bool => file_exists($path))
            ->each(fn (string $path): bool => File::delete($path));

        if ($removed->isEmpty()) {
            return;
        }

        info('Removed unused Statamic skeleton files.');
    }

    /**
     * Statamic installs `dependencies_dev` with a partial `composer require` that cannot
     * pass `--with-all-dependencies`, which Pest 5 and PHPUnit 13 need, so this hook
     * installs them instead.
     */
    private function installDevDependencies(Command|NullConsole $console): void
    {
        info('Installing dev dependencies…');

        $dependencies = $this->devDependencies();

        $arguments = array_merge(
            ['require', '--dev', '--with-all-dependencies', '--no-interaction'],
            $dependencies,
        );

        try {
            Composer::create(base_path())
                ->withoutQueue()
                ->throwOnFailure()
                ->runAndOperateOnOutput($arguments, function (string $output) use ($console): string {
                    $line = mb_trim($output);

                    if ($line !== '') {
                        $console->line($line);
                    }

                    return $output;
                });
        } catch (Throwable) {
            error('Failed to install dev dependencies. Please run this command manually:');
            error('composer require --dev -W '.implode(' ', array_map(escapeshellarg(...), $dependencies)));

            return;
        }

        info('Installed dev dependencies.');
    }

    /**
     * `php artisan bedrock:export-starter-kit` writes `dev-dependencies.json` from the
     * `require-dev` versions of the Bedrock demo project.
     *
     * @return list<string>
     */
    private function devDependencies(): array
    {
        /** @var array<string, string> $versions */
        $versions = File::json(__DIR__.'/dev-dependencies.json', JSON_THROW_ON_ERROR);

        return array_map(
            fn (string $package, string $version): string => "{$package}:{$version}",
            array_keys($versions),
            $versions,
        );
    }

    /**
     * `.mcp.json` holds machine specific paths, so the installers write it instead of
     * the starter kit shipping it. Both run in a subprocess, because their packages
     * were installed after this process booted.
     */
    private function installBoost(): void
    {
        info('Installing Laravel Boost…');

        passthru('php artisan boost:install', $exitCode);

        if ($exitCode !== 0) {
            error('Failed to install Laravel Boost. Please run `php artisan boost:install` manually.');
        }
    }

    private function configureStatamicMcpServer(): void
    {
        info('Configuring the Statamic MCP server…');

        passthru('php artisan mcp:statamic:install', $exitCode);

        if ($exitCode !== 0) {
            error('Failed to configure the Statamic MCP server. Please run `php artisan mcp:statamic:install` manually.');
        }
    }

    private function installNodeDependencies(): bool
    {
        info('Installing node dependencies…');

        passthru('bun install', $exitCode);

        if ($exitCode !== 0) {
            error('Failed to install node dependencies. Please run `bun install` manually, then `composer run lint`.');

            return false;
        }

        info('Installed node dependencies.');

        return true;
    }

    /**
     * The skeleton's `.npmrc` sets `ignore-scripts=true`, so a `postinstall` script
     * never runs and the icons must be copied explicitly.
     */
    private function copyIcons(): void
    {
        passthru('bun run icons', $exitCode);

        if ($exitCode !== 0) {
            error('Failed to copy the icons. Please run `bun run icons` manually.');

            return;
        }

        info('Copied the icons.');
    }

    private function formatDefaultFiles(): void
    {
        info('Formatting default Statamic/Laravel files…');

        exec('composer run lint 2>&1', $output, $exitCode);

        if ($exitCode !== 0) {
            error('Failed to format the default files. Please run `composer run lint` manually.');

            return;
        }

        info('Formatted the default files.');
    }

    /**
     * Runs before the dev dependencies, so that their `composer require` re-resolves
     * the lock file against the new PHP constraint.
     */
    private function setPhpRequirement(): void
    {
        $this->updateComposerJson(function (array $composer): array {
            Arr::set($composer, 'require.php', self::PHP_VERSION);

            return $composer;
        });

        info('Set the PHP requirement to '.self::PHP_VERSION.'.');
    }

    /**
     * Runs after the dev dependencies, because `post-update-cmd` calls `boost:update`,
     * which fails until Boost is installed.
     */
    private function addComposerScripts(): void
    {
        $this->updateComposerJson(function (array $composer): array {
            $composer['scripts'] = array_merge(Arr::array($composer, 'scripts', []), $this->customScripts());

            return $composer;
        });

        info('Added Bedrock composer scripts.');
    }

    /**
     * @param  callable(array<string, mixed>): array<string, mixed>  $callback
     */
    private function updateComposerJson(callable $callback): void
    {
        $path = base_path('composer.json');

        $composer = $callback(File::json($path, JSON_THROW_ON_ERROR));

        File::put($path, json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR).PHP_EOL);
    }

    /**
     * @return array<string, string|array<int, string>>
     */
    private function customScripts(): array
    {
        return [
            'setup' => [
                'composer install',
                "@php -r \"file_exists('.env') || copy('.env.example', '.env');\"",
                '@php artisan key:generate',
                '@php artisan migrate --force',
                'bun install',
                'bun run build',
            ],
            'dev' => [
                'Composer\\Config::disableProcessTimeout',
                'bunx concurrently -c "#c4b5fd,#fb7185,#fdba74" "php artisan horizon:listen" "php artisan pail --timeout=0" "bun run dev" --names=horizon,logs,vite --kill-others',
            ],
            'post-update-cmd' => [
                '@php artisan vendor:publish --tag=laravel-assets --ansi --force',
                '@update:requirements',
                '@php artisan boost:update --ansi',
            ],
            'update:requirements' => [
                'composer bump',
                'bunx npm-check-updates -u --reject playwright',
                'bun install',
                'bun run sync:skills',
            ],
            'lint' => [
                'rector',
                'pint --parallel',
                'bun run lint',
            ],
            'test:lint' => [
                'pint --parallel --test',
                'rector --dry-run',
                'bun run test:lint',
            ],
            'test:type-coverage' => 'pest --type-coverage --min=100',
            'test:types' => 'phpstan',
            'test:unit' => 'XDEBUG_MODE="coverage" pest --parallel --exclude-testsuite=Browser --coverage --exactly=100.0',
            'test:browser' => 'pest --testsuite=Browser',
            'test' => [
                '@test:lint',
                '@test:type-coverage',
                '@test:types',
                '@test:unit',
                '@test:browser',
            ],
        ];
    }

    private function starRepo(): void
    {
        if (! confirm('Would you like to star the Bedrock repo?')) {
            return;
        }

        if (PHP_OS_FAMILY === 'Darwin') {
            exec('open https://github.com/jasonbaciulis/bedrock');
        }

        if (PHP_OS_FAMILY === 'Windows') {
            exec('start https://github.com/jasonbaciulis/bedrock');
        }

        if (PHP_OS_FAMILY === 'Linux') {
            exec('xdg-open https://github.com/jasonbaciulis/bedrock');
        }

        info('Thank you!');
    }
}
