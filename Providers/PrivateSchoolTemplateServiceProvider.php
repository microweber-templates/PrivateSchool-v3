<?php

namespace Templates\PrivateSchool\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class PrivateSchoolTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'PrivateSchool';

    protected string $moduleNameLower = 'privateschool';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
