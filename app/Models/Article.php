<?php

namespace App\Models;


use App\Models\Traits\HasArticleThumbnail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use Spatie\MediaLibrary\HasMedia;


class Article extends Model implements HasMedia
{
    use HasRoles;
    use HasFactory;
    use HasArticleThumbnail;
        protected $fillable = [
        'title',
        'description',
        'link',
        'user_type',
        'access_level',
        'article_category_id'
    ];
 public function setLinkAttribute($value)
    {
        $this->attributes['link'] = $value ?? '';
    }
    
    public function category()
{
    return $this->belongsTo(ArticleCategory::class, 'article_category_id');
}
}
