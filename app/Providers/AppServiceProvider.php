<?php

namespace App\Providers;

use App\Http\Resources\ChecklistResource;
use App\Http\Resources\MumChecklistResource;
use App\Http\Resources\MumPairRequestResource;
use App\Http\Resources\MumResource;
use App\Http\Resources\StudentMidwifeResource;
use App\Http\Resources\TrimesterResource;
use App\Http\Resources\WeekResource;
use App\Models\Checklist;
use App\Models\Mum;
use App\Models\MumChecklist;
use App\Models\MumPairRequest;
use App\Models\StudentMidwife;
use App\Models\Trimester;
use App\Models\Week;
use App\Policies\MumPairRequestPolicy;
use App\Services\FreeTierLimiterService;
use App\Support\Models;
use Appetiser\Auth\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Cashier\Cashier;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(FreeTierLimiterService::class, function ($app) {
            return new FreeTierLimiterService;
        });
    }

    public function boot(): void
    {
        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }

        Cashier::useCustomerModel(User::class);

        $this->mergeStrMacro();
        $this->mergeArrMacro();
        $this->mergeRequestMacro();
        $this->registerEnforceMorphMap();
        $this->registerPolicies();
        $this->registerResources();

        $this->registerModuleLanguageFiles();
    }

    private function mergeStrMacro(): void
    {
        Str::macro('cleanPhoneNumber', function (?string $value) {
            return str_replace('+', '', $value);
        });
    }

    private function mergeArrMacro(): void
    {
        Arr::macro('snakeKeys', function ($array, $delimiter = '_') {
            $result = [];
            foreach ($array as $key => $value) {
                if (is_array($value)) {
                    $value = Arr::snakeKeys($value, $delimiter);
                }
                $result[Str::snake($key, $delimiter)] = $value;
            }

            return $result;
        });
    }

    private function mergeRequestMacro(): void
    {
        Request::macro('perPage', function ($perPage = 10) {
            return (int) request()->input('per_page', request()->input('limit', $perPage));
        });
    }

    private function registerModuleLanguageFiles(): void
    {
        $concordModules = concord()->getModules();

        /** @var \Konekt\Concord\BaseBoxServiceProvider $provider */
        foreach ($concordModules as $moduleName => $provider) {
            $langDirectory = $provider->getBasePath().'/resources/lang';

            $moduleName = str_replace('appetiser.', '', $moduleName);
            if (is_dir($langDirectory)) {
                $this->loadTranslationsFrom($langDirectory, $moduleName);
            }
        }
    }

    private function registerEnforceMorphMap(): void
    {
        Relation::enforceMorphMap([
            'user' => \Appetiser\Auth\Models\User::class,
            'admin' => \Appetiser\Admin\Models\Admin::class,
            'mum' => \App\Models\Mum::class,
            'student_midwife' => \App\Models\StudentMidwife::class,
            'checklist' => \App\Models\Checklist::class,
            'mum_checklist' => \App\Models\MumChecklist::class,
            'week' => \App\Models\Week::class,
            'trimester' => \App\Models\Trimester::class,
            'article' => \App\Models\Article::class,

            'report' => \Appetiser\Reporting\Models\Report::class,
            'issue' => \Appetiser\Reporting\Models\Issue::class,

            'channel' => \Appetiser\Chat\Models\Channel::class,
            'member' => \Appetiser\Chat\Models\Member::class,
            'message' => \Appetiser\Chat\Models\Message::class,

            'mum_pair_request' => \App\Models\MumPairRequest::class,

            'help_centre' => \App\Models\HelpCentre::class,
        ]);
    }

    private function registerPolicies()
    {
        Gate::policy(MumPairRequest::class, MumPairRequestPolicy::class);
    }

    private function registerResources(): void
    {
        Models::registerModel(Mum::class, MumResource::class, 'mum');
        Models::registerModel(StudentMidwife::class, StudentMidwifeResource::class, 'student_midwife');
        Models::registerModel(Checklist::class, ChecklistResource::class, 'checklist');
        Models::registerModel(MumChecklist::class, MumChecklistResource::class, 'mum_checklist');
        Models::registerModel(Week::class, WeekResource::class, 'week');
        Models::registerModel(Trimester::class, TrimesterResource::class, 'trimester');
        Models::registerModel(MumPairRequest::class, MumPairRequestResource::class, 'mum_pair_request');
    }
}
