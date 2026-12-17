<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Endpoints for the API Response demo. The errors are thrown by Laravel
 * and formatted by the package, with no extra code here.
 */
class DemoController extends Controller
{
    /**
     * Uses the response()->success() macro instead of the trait.
     */
    public function ping()
    {
        return response()->success(['time' => now()->toDateTimeString()], 'pong');
    }

    /**
     * Behind the auth middleware: without a login this is a 401.
     */
    public function me(Request $request)
    {
        return response()->success($request->user());
    }

    public function admin()
    {
        abort(403, 'Admins only.');
    }

    public function crash()
    {
        throw new RuntimeException('Something broke inside the server.');
    }
}
