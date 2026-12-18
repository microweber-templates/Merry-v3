<?php

namespace Templates\Merry\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class MerryTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Merry';

    protected string $moduleNameLower = 'merry';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
