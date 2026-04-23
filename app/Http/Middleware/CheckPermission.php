<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $routeName = $request->route()->getName();
        $parts = explode('.', $routeName);
        $module = $parts[0];
        $action = $parts[1];
        $actionMap = [
            'index'   => 'index',
            'create'  => 'create',
            'store'   => 'create',
            'edit'    => 'edit',
            'update'  => 'edit',
            'destroy' => 'delete',
            'getImportFile'  => 'import',
            'import'  => 'import',
            'export'  => 'export',
            'profile' => 'profile',
            'profileUpdate' => 'profile',
            'updateStatus' => 'edit',
        ];
        $permission = $module . '.' . ($actionMap[$action] ?? $action);
        if (!$user->can($permission)) {
            return response()->json([
                'message' => 'Unauthorized',
                'required_permission' => $permission
            ], 403);
        }

        return $next($request);
    }
}
