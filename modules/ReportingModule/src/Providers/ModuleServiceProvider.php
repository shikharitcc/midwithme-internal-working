<?php

namespace Appetiser\Reporting\Providers;

use App\Support\Models;
use Appetiser\Reporting\Http\Resources\ReportCategoriesResource;
use Appetiser\Reporting\Http\Resources\ReportResource;
use Appetiser\Reporting\Models\Report;
use Appetiser\Reporting\Models\ReportCategories;
use Konekt\Concord\BaseBoxServiceProvider;

class ModuleServiceProvider extends BaseBoxServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->registerResources();
    }

    public function boot(): void
    {
        parent::boot();
    }

    protected function registerResources(): void
    {
        Models::registerModel(Report::class, ReportResource::class, 'reports');
        Models::registerModel(ReportCategories::class, ReportCategoriesResource::class, 'report_categories');
    }
}
