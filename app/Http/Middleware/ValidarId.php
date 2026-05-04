<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidarId
{
    
    public function handle(Request $request, Closure $next)
    {
        $id = $request->route('id');

        if (!is_numeric($id) || intval($id) != $id || $id <= 0) {
            return response()->json([
                'error' => 'El ID debe ser numérico, entero y positivo'
            ], 400);
        }

        return $next($request);
    }
}
