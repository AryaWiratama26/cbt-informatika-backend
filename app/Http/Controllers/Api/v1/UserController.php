<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    public function userLists()
    {
        $user = User::orderBy('created_at')->get();
        return ['data' => $user];
    }
    /**
	 * Get all user list
	 *
	 * @return /Illuminate/Http/Response
	 **/
    public function getUserLogin()
    {
        $user = request()->user('api');
        $permissions = [];
        foreach (Permission::all() as $permission) {
            if ($user->hasPermissionTo($permission->name, 'web')) {
                $permissions[] = $permission->name;
            }
        }
        $userData = $user->toArray();
        $userData['permission'] = $permissions;
        return response()->json(['status' => 'success', 'data' => $userData]);
    }
}
