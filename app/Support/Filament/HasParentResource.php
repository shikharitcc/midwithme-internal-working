<?php

namespace App\Support\Filament;

use App\Filament\Resources\ChecklistResource;
use App\Filament\Resources\TrimesterResource;
use App\Filament\Resources\WeekResource;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * @property string|null $relationshipKey Define custom relationship key (if it does not match the table name pattern).
 * @property string|null $pageNamePrefix Define custom child page name prefix (if it does not match the resource's slug).
 */
trait HasParentResource
{
    public Model|int|string|null $trimester = null;

    public Model|int|string|null $week = null;

    public function bootHasParentResource(): void
    {
        // Retrieve the trimester resource's model.
        if ($trimester = (request()->route('trimester') ?? request()->input('trimester'))) {
            $parentResource = $this->getParentResource();

            $this->trimester = $parentResource::resolveRecordRouteBinding($trimester);

            if (! $this->trimester) {
                throw new ModelNotFoundException;
            }
        }

        // Retrieve the week resource's model.
        if ($week = (request()->route('week') ?? request()->input('week'))) {
            $parentResource = $this->getParentResource();

            $this->week = $parentResource::resolveRecordRouteBinding($week);

            if (! $this->week) {
                throw new ModelNotFoundException;
            }
        }
    }

    public static function getParentResource(): string
    {
        $parentResource = static::getResource()::$parentResource;

        if (! isset($parentResource)) {
            throw new Exception('Parent resource is not set for '.static::class);
        }

        return $parentResource;
    }

    protected function applyFiltersToTableQuery(Builder $query): Builder
    {
        // Apply any filters before the parent relationship key is applied.
        $query = parent::applyFiltersToTableQuery($query);

        if ($this->week) {
            return $query->where($this->getParentRelationshipKey(), $this->week->getKey());
        } elseif ($this->trimester) {
            return $query->where($this->getParentRelationshipKey(), $this->trimester->getKey());
        }

        return $query;
    }

    public function getParentRelationshipKey(): string
    {
        // You can set Custom relationship key (if it does not match the table name pattern) via $relationshipKey property.
        // Otherwise, it will be auto-resolved.

        if ($this->trimester) {
            return $this->relationshipKey ?? $this->trimester?->getForeignKey();
        }
        if ($this->week) {
            return $this->relationshipKey ?? $this->week?->getForeignKey();
        }
    }

    public function getChildPageNamePrefix(): string
    {
        return $this->pageNamePrefix ?? (string) str(static::getResource()::getSlug())
            ->replace('/', '.')
            ->afterLast('.');
    }

    public function getBreadcrumbs(): array
    {
        $resource = static::getResource();
        $parentResource = static::getParentResource();

        if ($this->week) {
            $title = $parentResource::getRecordTitle($this->week);
        } else {
            $title = $parentResource::getRecordTitle($this->trimester);
        }

        if ($resource::getBreadcrumb() == ChecklistResource::getBreadcrumb()) {
            $breadcrumbs = [
                TrimesterResource::getUrl() => TrimesterResource::getBreadCrumb(),
                $this->week->trimester->name,
                TrimesterResource::getUrl('weeks.index', ['trimester' => $this->trimester]) => WeekResource::getBreadCrumb(),
                $title,
                TrimesterResource::getUrl(name: 'weeks.checklists.index', parameters: ['trimester' => $this->trimester, 'week' => $this->week]) => $resource::getBreadCrumb(),
            ];
        } else {
            $breadcrumbs = [
                $parentResource::getUrl() => $parentResource::getBreadCrumb(),
                $title,
                $parentResource::getUrl(name: $this->getChildPageNamePrefix().'.index', parameters: ['trimester' => $this->trimester, 'week' => $this->week]) => $resource::getBreadCrumb(),
            ];
        }

        if (isset($this->record)) {
            $breadcrumbs[] = $resource::getRecordTitle($this->record);
        }

        $breadcrumbs[] = $this->getBreadCrumb();

        return $breadcrumbs;
    }
}
