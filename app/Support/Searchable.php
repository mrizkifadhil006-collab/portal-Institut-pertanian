<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{
    /**
     * Search using the query builder's whereLike across several columns.
     *
     * @param  array<int, string>  $columns
     */
    public function scopeSearchLike(Builder $query, ?string $term, array $columns): Builder
    {
        $term = trim((string) $term);

        if ($term === '' || $columns === []) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term, $columns): void {
            foreach (array_values($columns) as $index => $column) {
                $builder = $query->getQuery();

                if ($index === 0) {
                    $builder->whereLike($column, '%'.$term.'%');
                } else {
                    $builder->orWhereLike($column, '%'.$term.'%');
                }
            }
        });
    }
}
