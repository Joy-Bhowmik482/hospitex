<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    protected function perPage(Request $request): int
    {
        $requested = $request->query('per_page', '20');
        if (! is_string($requested) && ! is_int($requested)) {
            return 20;
        }

        $perPage = filter_var($requested, FILTER_VALIDATE_INT);

        return in_array($perPage, [20, 30, 50], true) ? $perPage : 20;
    }
}
