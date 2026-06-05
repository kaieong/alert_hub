<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait LoadsIncludes
{
    protected function loadIncludes(
        Builder $query,
        Request $request,
        array $allowed
    ): Builder {
        $includes = explode(
            ',',
            $request->query('includes', '')
        );

        $includes = array_intersect(
            $includes,
            $allowed
        );

        if (!empty($includes)) {
            $query->with($includes);
        }

        return $query;
    }
}