<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class SearchService
{
   
    public function apply(Builder $query, array $filters)
    {
        if (isset($filters['search']) && !empty($filters['search'])) {
            $this->applySearch($query, $filters['search'], $filters['search_columns'] ?? []);
        }

        if (isset($filters['filters']) && is_array($filters['filters'])) {
            $this->applyFilters($query, $filters['filters']);
        }

        $this->applySorting($query, $filters['sort_by'] ?? 'created_at', $filters['sort_order'] ?? 'desc');

        return $query;
    }

    protected function applySearch(Builder $query, $term, array $columns)
    {
        $query->where(function ($q) use ($term, $columns) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'LIKE', "%{$term}%");
            }
        });
    }

    protected function applyFilters(Builder $query, array $filters)
    {
        foreach ($filters as $column => $value) {
            if ($value !== null && $value !== '') {
                $query->where($column, $value);
            }
        }
    }

    protected function applySorting(Builder $query, $column, $order)
    {
        $query->orderBy($column, $order);
    }
}