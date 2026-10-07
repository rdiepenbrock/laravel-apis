<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Traits\ApiResponses;
use Gate;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ApiController extends Controller
{
    use ApiResponses, AuthorizesRequests;

    protected $policyClass;

    public function include(string $relationship): bool
    {
        $params = request()->get('include');

        if (!isset($params)) {
            return false;
        }

        $includeValues = explode(',', strtolower($params));

        return in_array(strtolower($relationship), $includeValues);
    }

    public function isAble(string $ability, $targetModel)
    {
        try {
            Gate::policy(Ticket::class, $this->policyClass)->authorize($ability, $targetModel);
            return true;
        } catch(AuthenticationException $ex) {
            return false;
        }
    }
}
