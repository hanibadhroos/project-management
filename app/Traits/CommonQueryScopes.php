<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait CommonQueryScopes
{
    public function scopeFilterByStatus(Builder $query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSearchByTitle(Builder $query, $title)
    {
        return $query->where('title', 'like', "%$title%");
    }
}
