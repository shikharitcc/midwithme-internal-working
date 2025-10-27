<?php

namespace Appetiser\Reporting\Models;

use Appetiser\Reporting\Factories\ReportCategoriesFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportCategories extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['label', 'type'];

    protected static function newFactory(): ReportCategoriesFactory
    {
        return ReportCategoriesFactory::new();
    }
}
