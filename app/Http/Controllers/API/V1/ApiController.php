<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;

class ApiController extends Controller
{
    use ApiResponses;

    public function include(string $relationship): bool
    {
        $params = request()->get('include');

        if (!isset($params)) {
            return false;
        }

        $includeValues = explode(',', strtolower($params));

        return in_array(strtolower($relationship), $includeValues);
    }
}
