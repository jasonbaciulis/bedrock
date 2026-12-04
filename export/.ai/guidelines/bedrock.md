# Bedrock Statamic Starter Kit Rules

## CLI Commands

- Use `php please make:bedrock-block` for new blocks, never create manually
- Use `php please make:bedrock-set` for new sets, never create manually
- Use `php please delete:bedrock-block` and `php please delete:bedrock-set` for removal
- Use `php please rename:bedrock-block` and `php please rename:bedrock-set` for renaming
- These commands create fieldsets, Antlers templates, and update parent YAML definitions automatically
- Always pass the positional arguments so the command never prompts (a prompt hangs a non-interactive shell):
  - `php please make:bedrock-block <group> "<Display Name>" --instructions="..."`
  - `php please delete:bedrock-block <group> <fieldset_handle> --force`
  - `php please rename:bedrock-block <group> <current_handle> "<New Display Name>" --force`
  - `<group>` must be an existing group handle from `blocks.yaml` / `article.yaml`
- The block stubs are in `stubs/bedrock-commands/`. To change the markup or fields of all new blocks, change the stubs, not the vendor package.

## Blueprints
- Import `image` and `text` fields from common fields, instead of creating from scratch. E.g. `field: common.text_plain`
- Import `buttons` fieldset when design requires buttons, instead of creating from scratch.
- Use `group` field when it makes sense. E.g. instead of creating fields like: `input_placeholder`, `input_label`, `input_prefix`, create `group` field named `input` and place `placeholder`, `label`, `prefix` fields inside.

## File Naming Conventions

- Blade templates: `kebab-case.blade.php`
- Antlers templates: `kebab-case.antlers.html`
- CSS/JS: `kebab-case.css`, `kebab-case.js`

## Component Architecture

- Blocks go in `resources/views/blocks/` (page building)
- Sets go in `resources/views/sets/` (content composition)
- UI components (highly reusable, for any project) go in `resources/views/components/ui/`
- Project specific reusable components go in `resources/views/components/`
- Partials go in `resources/views/partials/` (template partials and fragments, things that aren't really reusable go here)

## Bard Content

- `App\MutatorPlugins\AnnounceNewTabLinks` adds the icon and the "opens in a new tab" hint to each Bard link that has `target="_blank"`. Do not add a second hint in templates.

## Tests

- `composer test` is the gate. It fails when line coverage is not exactly 100% or type coverage is below 100%. Add the tests for a new PHP class in the same change.
- `tests/Unit/ArchTest.php` enforces the strict preset (`final` classes, `declare(strict_types=1)`) and forbids `@phpstan-ignore` in `app/`. Fix the type, do not ignore the error.

## Queues and Redis

- `APP_NAME` sets the Redis and Horizon key prefixes. Herd runs one Redis for all local sites, so two projects with the same `APP_NAME` run each other's jobs.
- `config/horizon.php` starts workers only for the `APP_ENV` values that it lists. When you add an environment, add it there, or Horizon processes no jobs.
- Keep the job `timeout` less than the supervisor `timeout` (60s), and the supervisor `timeout` less than `REDIS_QUEUE_RETRY_AFTER` (90s). If not, Redis gives a running job to a second worker.
- Prefixes do not isolate sites that share one Redis: `cache:clear` calls `flushdb()`. Give each site its own `REDIS_DB` and `REDIS_CACHE_DB`. Never make a Redis prefix from `base_path()`, because zero-downtime releases change the path on each deploy.

## Newsletter

- `SubscribeNewsletterController` validates the email address and returns `503` until a provider (for example Mailchimp or Kit) is connected. Put the credentials in `.env` and `config/services.php`, and fake the provider with `Http::fake()` in `tests/Feature/NewsletterTest.php`.
