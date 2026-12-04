<?php

declare(strict_types=1);

namespace App\Providers;

use App\MutatorPlugins\AnnounceNewTabLinks;
use Illuminate\Support\ServiceProvider;
use JackSleight\StatamicBardMutator\Facades\Mutator;
use Statamic\Facades\Icon;
use Statamic\Fields\Fieldtype;
use Statamic\Fieldtypes\Text;
use Statamic\Fieldtypes\Textarea;
use Statamic\Forms\Fieldtypes\LongAnswer;
use Statamic\Forms\Fieldtypes\ShortAnswer;

final class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerStatamicIcons();
        $this->registerFormFieldConfig();

        Mutator::plugin(AnnounceNewTabLinks::class);
    }

    private function registerStatamicIcons(): void
    {
        Icon::register('heroicons', base_path('resources/svg/heroicons/outline'));
    }

    private function registerFormFieldConfig(): void
    {
        LongAnswer::appendConfigField('character_limit', $this->coreConfigField(Textarea::class, 'character_limit'));
        ShortAnswer::appendConfigField('autocomplete', $this->coreConfigField(Text::class, 'autocomplete'));
    }

    /**
     * @param  class-string<Fieldtype>  $fieldtype
     * @return array<string, mixed>
     */
    private function coreConfigField(string $fieldtype, string $handle): array
    {
        return resolve($fieldtype)->configFields()->get($handle)->config();
    }
}
