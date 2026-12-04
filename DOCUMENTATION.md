# [Bedrock](https://bedrock.remarkable.dev)

## Requirements

Before running Statamic, you should ensure that your local machine has PHP 8.4 or later and [Composer](https://getcomposer.org/) installed. If you are developing on macOS, PHP and Composer can be installed via [Homebrew](https://brew.sh/). In addition, I recommend [installing Bun](https://bun.sh/) for frontend dependencies.

The queue runs on [Laravel Horizon](https://laravel.com/docs/13.x/horizon), so you also need Redis. Use the Redis service in [Herd Pro](https://herd.laravel.com/docs/macos/herd-pro-services/services), or install it with `brew install redis && brew services start redis`.

## Installation

Using the [Statamic CLI](https://github.com/statamic/cli) tool run the following command:

```bash
statamic new project_name jasonbaciulis/bedrock
```

1. Navigate to the installed project folder: `cd project_name`
2. Create a Statamic user: `php please make:user`
3. Give the project a unique `APP_NAME` in `.env` (see [Queues and Horizon](#queues-and-horizon))
4. Start Horizon, log tailing and Vite: `composer run dev`

Recommended to use [Herd](https://laravel.com/docs/13.x/installation#installation-using-herd) for local dev.
Once you have started the development server with `composer run dev`, the website will be accessible in your web browser at `https://project_name.test`. Head to `https://project_name.test/cp` and use your email address and password to sign into the Statamic control panel.

### What the installer does

After `statamic new` copies the files, it runs `StarterKitPostInstall.php`. The hook:

1. Removes the Statamic skeleton files that the kit does not use: the `home` view, the example tests, `tests/CreatesApplication.php` and the abstract `Controller`.
2. Sets the PHP requirement in `composer.json` to `^8.4`.
3. Installs the dev dependencies (Pest, PHPStan, Rector and others) with `composer require --dev --with-all-dependencies`. Statamic installs dev dependencies without `--with-all-dependencies`, which Pest 5 and PHPUnit 13 need, so the hook does it.
4. Adds the Bedrock Composer scripts: `setup`, `dev`, `lint`, `test` and the `test:*` scripts.
5. Runs `php artisan boost:install` and `php artisan mcp:statamic:install`. Boost asks which agents you use, and writes the skills for each of them. Both commands write `.mcp.json` (see [AI setup](#ai-setup)).
6. Runs `bun install`, copies the Heroicons to `resources/svg/heroicons`, and formats the default files with `composer run lint`.

When a step fails, the installer shows the command to run manually.

## Tools, libraries and addons used in the project
- [Statamic](https://statamic.dev/) - Flat file Laravel CMS.
- [UI SDK](https://ui-sdk.dev/docs/web-components) - Web components such as Select, Dialog, and Tabs as custom elements, built on ui-sdk's behaviors. They handle interactions, focus, and ARIA attributes. You write the HTML and styles.
- [TailwindCSS](https://tailwindcss.com/docs/installation) - Utility-first CSS framework.
- [Alpine.js](https://alpinejs.dev/start-here) - Rugged, minimal tool for composing behavior directly in your markup.
- [Laravel Horizon](https://laravel.com/docs/13.x/horizon) - Redis queue workers with a dashboard at `/horizon`.
- [Laravel Boost](https://github.com/laravel/boost) - Accelerates AI-assisted development by providing the essential context that AI needs to generate high-quality, Laravel-specific code.
- [Statamic MCP](https://statamic.com/addons/cboxdk/statamic-mcp) - MCP (Model Context Protocol) server for Statamic that provides AI assistants with structured access to Statamic's capabilities through a modern router-based architecture.

## Page builder: blocks and sets

Pages are built from the **Blocks** field, a [Replicator](https://statamic.dev/fieldtypes/replicator). Each block is a fieldset in `resources/fieldsets/` and a template in `resources/views/blocks/`. Long text uses the **Article** block, a [Bard](https://statamic.dev/fieldtypes/bard) field with its own sets in `resources/views/sets/`.

### Block groups

The block picker groups the blocks by their purpose. The empty groups are places for your own blocks.

| Group | For | Included blocks |
| --- | --- | --- |
| Hero | Above-the-fold intro blocks | Hero Demo |
| Messaging | Features, benefits, how it works | — |
| Authority | Testimonials, logos, ratings, press | — |
| Content | Article, collections, FAQs, search | Article, Blog Excerpt, FAQs, Search Form, Search Results |
| Conversion | CTAs and forms that capture leads | Contact, Newsletter |
| Special | Interactive and special blocks | Style Guide |

### Included blocks
- **Article** - Rich text with sets (picture, pull quote, table, video, FAQs, buttons).
- **Blog Excerpt** - The latest, featured or selected posts in a grid.
- **FAQs** - Accordion with FAQ structured data.
- **Contact** - Renders any Statamic form, with sections and conditional fields.
- **Newsletter** - Email opt-in form. Connect an email service provider before you use it (see [Newsletter](#newsletter)).
- **Hero Demo** - A hero that shows the UI components: form fields, tabs, dialog, popover, menu, carousel and accordion.
- **Search Form** - A search field that sends the query to the page that you select in "Results page".
- **Search Results** - Results from the `blog` search index (`config/statamic/search.php`) in a grid, with pagination.
- **Style Guide** - Shows the site grid, colors, buttons, alerts, headings and typography in one place.

### Article sets

| Group | Included sets |
| --- | --- |
| Text & Layout | Pull Quote, Table |
| Media | Picture, Video |
| Interactive | FAQs |
| Conversion | Buttons |

### CLI commands

The [`jasonbaciulis/bedrock-commands`](https://github.com/jasonbaciulis/bedrock-commands) package adds commands that create, rename and delete blocks and sets. Each command changes the fieldset, the template and the parent YAML (`blocks.yaml` or `article.yaml`) together. Without arguments, a command asks for the values.

- `php please make:bedrock-block` and `php please make:bedrock-set` - Add a block or a set.
- `php please rename:bedrock-block` and `php please rename:bedrock-set` - Rename a block or a set, and optionally move it to another group.
- `php please delete:bedrock-block` and `php please delete:bedrock-set` - Remove a block or a set and its files.

For example: `php please make:bedrock-block conversion "Pricing" --instructions="Plans and prices"`.

### Block templates

A new block starts from the stubs in `stubs/bedrock-commands/`. Change the stubs when you want all new blocks to start with different markup or fields. The stubs follow these conventions:

- **Anchor IDs.** The section uses `id="{{ block_id }}"`. The `block_id` tag gives the block type as a slug, for example `faqs`. When a page has the same block two or more times, the next ones get `faqs-2`, `faqs-3`, so the IDs stay unique and `#faqs` links keep working.
- **One `<h1>` per page.** The page template outputs no heading, so the first block on a page outputs the `<h1>`, and the other blocks output `<h2>`: `:heading_level="first ? 'h1' : 'h2'"`.
- **Section header.** The title and the text go through `components.section-header`.

## UI components

`resources/views/components/ui/` holds the reusable components. The interactive components use [ui-sdk](https://ui-sdk.dev/docs/web-components) custom elements, which handle the keyboard, focus and ARIA. You write the markup and the Tailwind classes. Each component loads its script from `resources/js/components/` only on the pages that use it.

- **Layout and content:** alert, avatar, badge, button, picture, spinner, text, video.
- **Interactive:** accordion, carousel, dialog, menu, navigation menu, pagination, popover, tabs, toast, tooltip.
- **Forms:** input, input group, textarea, select, combobox, checkbox, checkbox group, radio group, radio chip, choice card, image choice, switch, number input, file input, rating, character counter, and the field parts (label, instructions, error, error summary).

To see all components in one place, add the **Style Guide** and **Hero Demo** blocks to a page, or open the [demo site](https://bedrock.remarkable.dev).

## Forms

The **Contact** block renders any Statamic form that you create in the Control Panel.

- **Field views.** `resources/views/vendor/statamic/forms/fields/` has a view for 27 Statamic form fieldtypes and a `default` view. A custom form fieldtype needs a view with its snake_case handle in this folder.
- **Submit without a page reload.** The form sends with `fetch` and shows the validation errors next to the fields. After a failed submit, focus moves to the error summary at the top of the form.
- **Spam protection.** Each form has a honeypot field.
- **Hidden Input fieldtype.** A form field whose value comes from an Antlers expression, for example `{{ segment_1 }}` or a value from the current entry.
- **More field settings.** Long Answer fields have a `character_limit` setting, which shows a character counter. Short Answer fields have an `autocomplete` setting.
- **Static caching.** Forms work on pages that use full static caching. The forms output the `_token` input themselves, and Statamic replaces the token in that input on each cached page.

## Accessibility

The kit targets [WCAG 2.2 AA](https://www.w3.org/TR/WCAG22/).

- Interactive components use ui-sdk for the keyboard, focus and ARIA.
- `tests/Browser/SmokeTest.php` opens each published page and the latest post. It fails on JavaScript errors and on the accessibility issues that an automated check can find. An automated check finds only some issues, so also test with a keyboard and a screen reader.
- Each page has one `<h1>`, from its first block (see [Block templates](#block-templates)).
- Bard links that open in a new tab get an icon and the visually hidden text "(opens in a new tab)" automatically (`app/MutatorPlugins/AnnounceNewTabLinks.php`).
- Each page starts with a skip link to the main content.

## Blog
The Posts collection is mounted on the Blog page. The Blog page uses the Index blueprint and the `posts/index` template, which shows the page title, the text and all posts in a grid with pagination. The Limit field sets the number of posts per page. Posts use the `posts/show` template at `/posts/{slug}`.

## Search and SEO

- `config/statamic/search.php` has two indexes: `default` (the titles of all content) and `blog` (the title and excerpt of posts). The Search Results block uses `blog`.
- [SEO Pro](https://statamic.com/addons/statamic/seo-pro) outputs the meta tags with `{{ seo_pro:meta }}` in `resources/views/layout.antlers.html`. Its settings are in `config/statamic/seo-pro.php`.

## Tailwind CSS config
- `resources/css/config.css` - The theme tokens (colors, fonts and other `@theme` values), the Tailwind CSS plugins and the `@config` that loads `tailwind.config.js`. Put the project's design tokens here.
- `tailwind.config.js` - The `prose` styles. The typography plugin is easier to configure in JS: it excludes `not-prose` content from these styles, which CSS overrides must do by hand.

## Fonts
Bedrock loads [Inter](https://fonts.bunny.net/family/inter) from [Bunny Fonts](https://fonts.bunny.net), a privacy-friendly Google Fonts alternative.

To change the font:
1. Change `fonts_url` in `resources/views/layout.antlers.html` to the stylesheet URL of the new font. Load only the weights that the site uses (400, 500, 600 and 700 by default).
2. Change `--font-sans` in `resources/css/config.css` to the new font family name.

To self-host a font, put the font files in `resources/fonts`, add an `@font-face` rule to a CSS file, and include the font's license file (for example `OFL.txt`) next to the font files.

## Branding

- **Site logo.** Upload an SVG logo in **Globals → Theme**. The same global holds the footer text and the copyright text.
- **Control Panel.** `STATAMIC_CUSTOM_CMS_NAME`, `STATAMIC_CUSTOM_NAV_LOGO_URL` and `STATAMIC_CUSTOM_OUTSIDE_LOGO_URL` in `.env` set the name and the logos of the Control Panel. Replace the logo files in `public/assets/logos/`. White labeling needs Statamic Pro.
- **Favicons.** Replace the files in `public/favicon/` (for example, generate them with [RealFaviconGenerator](https://realfavicongenerator.net)). Change the `theme-color` in `resources/views/partials/browser-appearance.antlers.html`.
- **Colors and fonts.** See [Tailwind CSS config](#tailwind-css-config) and [Fonts](#fonts).

## Newsletter
The Newsletter block posts the email address to `/newsletter`. Bedrock does not choose an email service provider for you, so `app/Http/Controllers/SubscribeNewsletterController.php` validates the email address and then returns `503 Service Unavailable` with a `message`. The form shows that message. When a response has no `message` (for example, on a network error), the form shows the error message from the Newsletter global.

Visitors see the `message` text. Until you connect a provider, they see the "not configured" message, so connect one before you put the Newsletter block on a live page.

To connect a provider (for example Mailchimp, Kit or Buttondown):
1. Add the API credentials to `.env` and read them in `config/services.php`. Do not commit credentials.
2. In `SubscribeNewsletterController`, send the email address to the provider's API. Return `['success' => true]` when the provider accepts it. When it fails, return `['success' => false, 'message' => '…']` with an error status.
3. Update `tests/Feature/NewsletterTest.php`, and fake the HTTP request with `Http::fake()`.

Edit the title, text, button label, success message and error message in **Globals → Newsletter**.

## AI setup

The kit is set up for [Claude Code](https://claude.com/claude-code). Other agents that read `AGENTS.md` get the same guidelines and rules.

| File or folder | What it holds | How to change it |
| --- | --- | --- |
| `AGENTS.md` | The instructions that agents read at the start of a session. Laravel Boost generates it from its own guidelines and from `.ai/guidelines/`. | Do not edit it. Change `.ai/guidelines/`, then run `php artisan boost:update`. |
| `.ai/guidelines/` | The Bedrock conventions: CLI commands, blueprints, file names, tests, queues. | Edit a file, then run `php artisan boost:update`. |
| `.ai/rules/` | Rules for some paths only, for example `antlers.md` for `resources/views/**`. The `paths:` frontmatter of each file sets its globs. `index.md` maps the globs to the files, and `AGENTS.md` tells agents to read it before they edit a file. | Add or edit a file, then run `php artisan boost:index-rules`. |
| `.ai/skills/` | The kit's own skills. You can also start each one as a slash command:<br>- `/ui-sdk` builds interfaces with ui-sdk.<br>- `/playwriter` controls your Chrome browser.<br>- `/format` fixes code style and type errors until the checks pass.<br>- `/test-cover` writes tests until the coverage is 100%.<br>- `/pr` commits, pushes and opens a pull request to `main`. Only you can start it.<br>- `/reprompt` asks the agent to do a deeper version of the task. | Add or edit a skill, then run `php artisan boost:update`. Boost links each skill here into the skills folder of each agent that you selected, for example `.claude/skills/` or `.cursor/skills/`. |
| Agent skills folders (`.claude/skills/` and others) | The skills that `boost.json` lists: Boost's skills for Laravel best practices, testing, Tailwind CSS, Horizon and Debugbar, and the links to `.ai/skills/`. | Do not edit them. Boost writes them on `boost:install` and `boost:update`. |
| `.mcp.json` | The MCP servers: Laravel Boost (documentation search, database, logs and errors) and Statamic MCP (entries, blueprints, globals, terms and assets). | The installer writes it, because it holds paths for your machine. |

Know these points:

- `composer update` runs `boost:update`, which generates `AGENTS.md` and the Boost skills again. Put your changes in `.ai/guidelines/` and `.ai/rules/`, or the next update removes them.
- The ui-sdk skill comes from the installed `@ui-sdk/core` package, so it always matches your ui-sdk version. `composer update` updates the npm packages (`npm-check-updates -u`, then `bun install`), then runs `bun run sync:skills`, which copies the skill to `.ai/skills/ui-sdk/`, and then `boost:update`. If you update `@ui-sdk/*` with `bun update` instead, run `bun run sync:skills` yourself.
- The local Statamic MCP server runs with full permissions, and entry changes that it makes have no author. For remote access, create a token with limited scopes in **Control Panel → Tools → MCP**.

## Checks and CI

- `composer lint` - Fixes code style with Rector, Pint, Prettier and ESLint.
- `composer test` - Runs all checks: lint, 100% type coverage, PHPStan at level 9, unit and feature tests with exactly 100% coverage, and browser tests. The coverage needs Xdebug or PCOV. The browser tests need Chromium for Playwright: `bunx playwright install chromium`.

`.github/workflows/ci.yml` runs on each pull request to `main`, in two jobs:

1. **Lint, Types & Tests** - Validates `composer.json`, audits the dependencies for security advisories, and runs the linters, PHPStan, the type coverage check and the unit tests.
2. **Browser Tests** - Builds the assets and runs the browser tests in Chromium. When a test fails, the job stores the screenshots as an artifact.

The rules are strict on purpose. To change them, edit `phpstan.neon`, `rector.php`, `pint.json`, `eslint.config.mjs`, `config/essentials.php`, or the `test:*` scripts in `composer.json`.

## Dependency updates
Dependabot opens pull requests each Monday for Composer, Bun and GitHub Actions updates. It groups the minor and patch updates of each ecosystem into one pull request.

When CI passes on a Dependabot pull request that has only minor and patch updates, `.github/workflows/dependabot-auto-merge.yml` approves it and squash merges it. Major updates stay open for your review.

To make this work:
1. In **Settings → Actions → General**, enable **Allow GitHub Actions to create and approve pull requests**.
2. Open `https://github.com/<owner>/<repo>/settings/security_analysis` (the gear **Settings** tab, then **Advanced Security** in the sidebar). Enable **Dependency graph**, **Dependabot alerts** and **Dependabot security updates**, in this order. Each one needs the one before it, and some can already be on.
3. A merge made with `GITHUB_TOKEN` does not start other workflows. If a workflow runs on push to `main` (for example, a deploy), add a `gh workflow run <file> --ref main` step after the merge step.

Security updates do not wait for Monday. When GitHub publishes an advisory for a locked Composer package or a GitHub Action, Dependabot opens a pull request immediately. The auto-merge workflow merges it when CI passes and it is a minor or patch update. Dependabot does not make security updates for Bun packages, so Bun packages get fixes only from the weekly version updates.

## Updating a project

A starter kit is copied into your project one time. Later Bedrock releases do not change projects that already exist. To get a change from a new release, compare your project with the [kit repository](https://github.com/jasonbaciulis/bedrock) and copy the change.

These parts update through Composer:

- `jasonbaciulis/bedrock-commands` - The block and set commands. Your stubs in `stubs/bedrock-commands/` stay as you changed them.
- Laravel Boost - Its guidelines and skills (see [AI setup](#ai-setup)).

## Queues and Horizon

Horizon runs the Redis queue. Statamic uses the queue for Git commits, static cache warming and search index updates.

- **Local:** `composer run dev` starts `php artisan horizon:listen`, which restarts the workers when code changes. It uses the `chokidar` package for the file watcher.
- **Unique `APP_NAME` per project:** Redis and Horizon key prefixes come from `APP_NAME`. Herd runs one Redis for all your local sites, so two projects with `APP_NAME=Bedrock` share one queue, and each project runs the other's jobs.
- **Dashboard access:** in `local` everyone can open `/horizon`. In other environments, only Statamic super users can open it, or a request with the `HORIZON_TOKEN` bearer token (see [Horizon statistics in Ploi](#horizon-statistics-in-ploi)).
- **Metrics:** `routes/console.php` schedules `horizon:snapshot` every five minutes. The metrics graphs stay empty if the server does not run the Laravel scheduler.
- **Environments:** `config/horizon.php` starts workers only for the `APP_ENV` values it lists (`production`, `staging`, `local`). If you add an environment, add it there too. If you do not, Horizon starts but processes no jobs.
- **Timeouts:** keep the job `timeout` less than the supervisor `timeout` (60s), and the supervisor `timeout` less than `REDIS_QUEUE_RETRY_AFTER` (90s). If you do not, Redis gives a job that is still running to a second worker.

## Staging and production on the same server

When staging and production use one Redis instance, each site must use its own Redis databases. If they share a database, staging Horizon can run production jobs with staging code and content (for example, a Statamic Git commit job), and `cache:clear` on one site deletes the cache of the other.

| Variable | Production | Staging |
| --- | --- | --- |
| `REDIS_DB` (queue, Horizon) | `0` | `2` |
| `REDIS_CACHE_DB` (cache, Stache) | `1` | `3` |
| `CACHE_PREFIX` | `project_production_cache_` | `project_staging_cache_` |
| `HORIZON_PREFIX` | `project_production_horizon:` | `project_staging_horizon:` |

Know these rules before you change this:

- **Prefixes are not isolation.** With the Redis cache store, `php artisan cache:clear` calls `flushdb()` and ignores every prefix. Only different database numbers keep the sites apart. The prefixes only make the keys easy to identify.
- **Each site uses two of the 16 Redis databases (0–15).** A server can hold eight sites with the default Redis config. Give each site its own numbers.
- **Never derive a Redis prefix from `base_path()`.** Ploi's zero-downtime releases live in timestamped folders, so the prefix changes on each deploy. The existing keys become orphans, and the web process and the queue workers stop sharing a cache.

## Production env
Start from `.env.example`. For a production site with full static caching, change these values. Give `APP_NAME` a value that is unique to the project.

```env
APP_NAME=Project
APP_ENV=production
APP_DEBUG=false
APP_URL=https://example.com
LOG_LEVEL=error

CACHE_STORE=redis
CACHE_PREFIX=project_production_cache_
REDIS_DB=0
REDIS_CACHE_DB=1
HORIZON_PREFIX=project_production_horizon:
HORIZON_TOKEN=

STATAMIC_LICENSE_KEY=
STATAMIC_PRO_ENABLED=true
STATAMIC_STACHE_WATCHER=false
STATAMIC_STATIC_CACHING_STRATEGY=full
STATAMIC_STATIC_WARM_INSECURE=true
STATAMIC_TWO_FACTOR_ENABLED=true
STATAMIC_REVISIONS_ENABLED=true
STATAMIC_GIT_ENABLED=true
STATAMIC_GIT_PUSH=true
STATAMIC_GIT_DISPATCH_DELAY=1
```

## NGINX config
When using full static caching strategy you will need to [configure server rewrite rules](https://statamic.dev/static-caching#nginx).

To enable resource caching add the following to your NGINX config __inside the server block__:
```
expires $expires;
```

And this __outside the server block__:
```
map $sent_http_content_type $expires {
    default    off;
    text/css    max;
    ~image/    max;
    font/woff2    max;
    application/javascript    max;
    application/octet-stream    max;
}
```

## Ploi deploy scripts (with zero-downtime enabled)

Ploi does not install Bun by default. [Install Bun on your server](https://ploi.io/documentation/server/how-to-install-bun-package-manager) before the first deploy.

### Horizon daemon

Add a daemon in Ploi for each site that runs `php artisan horizon`. With zero-downtime deploys, set the daemon directory to the site's `current` symlink, not to a release folder. If you do not, the daemon runs the old release after each deploy. The post deploy script below calls `horizon:terminate`, and the daemon then starts Horizon again with the new code.

### Scheduler

Enable the Laravel scheduler (`php artisan schedule:run` every minute) for each site. Horizon metrics need it.

### Horizon statistics in Ploi

Ploi can show Horizon statistics on the site page. [Ploi's guide](https://ploi.io/documentation/domains/how-do-i-configure-laravel-horizon-statistics-in-ploi):

1. Set `HORIZON_TOKEN` in the site's `.env` to a long random string.
2. In Ploi, open the site, go to **Laravel → Settings**, and enter the endpoint and the token.

`HorizonServiceProvider` already accepts this token as a bearer token.

### Pre deploy script

```bash
# Needed for Bun to work
export PATH="$HOME/.bun/bin:$PATH"
```

### Main deploy script

```bash
# Early Exit Check
if [[ {COMMIT_MESSAGE} =~ "[BOT]" ]]; then
    echo "Auto-committed on production. Nothing to deploy."
    {DO_NOT_NOTIFY}
    {CLEAR_NEW_RELEASE}
    exit 0
fi

cd {RELEASE}

# Git & Dependencies
git pull --rebase --autostash origin {BRANCH}

{SITE_COMPOSER} install --no-interaction --prefer-dist --optimize-autoloader --no-dev --classmap-authoritative

# Database (Safe Migration)
if [ -f artisan ]; then
    {SITE_PHP} artisan migrate --force
fi

# Frontend Build
bun install --frozen-lockfile
bun run build

# Laravel Optimization
# We group these to minimize the window where the app is "naked"
{SITE_PHP} artisan config:cache
{SITE_PHP} artisan route:cache
{SITE_PHP} artisan view:cache
{SITE_PHP} artisan event:cache

echo "⏳ Release prepared. Awaiting symlink switch…"
```

### Post deploy script

```bash
# Flush the PHP FPM worker
{RELOAD_PHP_FPM}

# Statamic Stache
{SITE_PHP} artisan statamic:stache:clear
{SITE_PHP} artisan statamic:stache:warm
{SITE_PHP} artisan statamic:stache:doctor

# Restart Horizon (the Ploi daemon starts it again with the new release)
{SITE_PHP} artisan horizon:terminate

# Update all search indexes
{SITE_PHP} artisan statamic:search:update --all

# Static Caching
{SITE_PHP} artisan statamic:static:clear
{SITE_PHP} artisan statamic:static:warm --queue

echo "🚀 Website deployed!"
```
