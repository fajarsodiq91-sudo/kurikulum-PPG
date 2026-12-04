<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Pencarian & filter standar untuk halaman daftar yang memakai <x-filter-bar>.
 */
class ListFilter
{
    /**
     * Pencarian teks bebas dari parameter `q` pada kolom milik model atau relasinya
     * (`'title'`, `'generus.full_name'`).
     *
     * @param  Builder<*>  $query
     * @param  list<string>  $columns
     * @return Builder<*>
     */
    public static function search(Builder $query, Request $request, array $columns): Builder
    {
        $term = trim((string) $request->query('q', ''));

        if ($term === '') {
            return $query;
        }

        $like = '%'.addcslashes($term, '%_\\').'%';

        return $query->where(function (Builder $scoped) use ($columns, $like): void {
            foreach ($columns as $column) {
                if (str_contains($column, '.')) {
                    [$relation, $field] = explode('.', $column, 2);
                    $scoped->orWhereHas($relation, fn (Builder $related) => $related->where($field, 'like', $like));
                } else {
                    $scoped->orWhere($column, 'like', $like);
                }
            }
        });
    }

    /**
     * Filter nilai persis: setiap parameter query yang terisi dicocokkan ke kolomnya.
     *
     * @param  Builder<*>  $query
     * @param  array<string, string>  $parameterColumns  nama parameter => kolom
     * @return Builder<*>
     */
    public static function equals(Builder $query, Request $request, array $parameterColumns): Builder
    {
        foreach ($parameterColumns as $parameter => $column) {
            $value = $request->query($parameter);

            if (is_string($value) && $value !== '') {
                $query->where($column, $value);
            }
        }

        return $query;
    }
}
