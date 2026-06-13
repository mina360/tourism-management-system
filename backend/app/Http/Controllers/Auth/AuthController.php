<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Mail\EmailVerificationMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Services\CodeGenerateServices;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function __construct(
        protected CodeGenerateServices $codeGenerateServices
    ) {}

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|min:8'
        ]);
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        if ($request->hasFile('image_path')) {
            try {
                if ($user->image_path && Storage::disk('public')->exists($user->image_path)) {
                    Storage::disk('public')->delete($user->image_path);
                }
                $img_path = $request->file('image_path')->store('users/profile_images', 'public');
                $user->image_path = $img_path;
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to store photo: ' . $e->getMessage()
                ], 500);
            }
        }

        $touristRole = Role::query()->where('name', 'tourist')->first();
        $user->assignRole($touristRole);

        $permissions = $touristRole->permissions()->pluck('name')->toArray();
        $user->givePermissionTo($permissions);

        $user->load('roles', 'permissions');

        $user = User::query()->find($user['id']);
        $user = $this->appendRolesAndPermissions($user);

        // * email verification
        $code = $this->codeGenerateServices->generateCode();
        $this->codeGenerateServices->storeCodeInCache($user->email, $code);

        // * send email with code
        Mail::to($user->email)->send(new EmailVerificationMail($code));

        return response()->json([
            'message' => 'Check you email for code.',
        ]);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required | string | email',
            'password' => 'required | min:8'
        ]);
        $user = User::where('email', $validated['email'])->first();
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid Credentials'
            ], 401);
        }
        $user = $this->appendRolesAndPermissions($user);
        $user['token'] = $user->createToken("token")->plainTextToken;
        return response()->json([
            'access_token' => $user['token'],
            'user' => $user,
        ]);
    }

    public function logout()
    {
        $user = Auth::user();
        if (!is_null($user)) {
            Auth::user()->currentAccessToken()->delete();
            $message = 'User logged out successfully';
            $code = 200;
        } else {
            $message = 'Invalid Token';
            $code = 404;
        }
        return response()->json([
            "message" => $message,
            'code' => $code
        ]);
    }

    private function appendRolesAndPermissions($user)
    {
        $roles = [];
        foreach ($user->roles as $role) {
            $roles[] = $role->name;
        }
        unset($user['roles']);
        $user['roles'] = $roles;
        $permissions = [];
        foreach ($user->permissions as $permission) {
            $permissions[] = $permission->name;
        }
        unset($user['permissions']);
        $user['permissions'] = $permissions;
        return $user;
    }

    public function refreshToken(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        if (!$user->hasRole('admin')) {
            return response()->json([
                'message' => 'Token refresh is only allowed for admins',
            ], 403);
        }

        $user->currentAccessToken()->delete();
        $newToken = $user->createToken("admin_refresh")->plainTextToken;

        return response()->json([
            'access_token' => $newToken,
            'user' => $this->appendRolesAndPermissions($user),
        ]);
    }
}
