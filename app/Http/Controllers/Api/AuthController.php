<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // POST /api/register
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role'     => ['required', Rule::in(['admin', 'petugas', 'user'])],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
        ]);

        return response()->json([
            'message' => 'Registered successfully',
            'user'    => $user,
        ], 201);
    }

    // POST /api/login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Create token
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'message' => 'Logged in successfully',
            'token'   => $token,
            'token_type' => 'Bearer',
            'user'    => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }

    // POST /api/logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([   
            'message' => 'Logged out successfully'
        ]);
    }

    // GET /api/user
    public function me(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);
    }

    // GET /api/dashboard-data (role-based dashboard data)
   // Di AuthController.php, pastikan ada method ini:
public function dashboardData(Request $request)
{
    $user = $request->user();
    
    $data = [
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]
    ];

    switch ($user->role) {
        case 'admin':
            $data['stats'] = [
                'total_users' => User::count(),
                'total_petugas' => User::where('role', 'petugas')->count(),
                'total_end_users' => User::where('role', 'user')->count(),
            ];
            break;

        case 'petugas':
            $data['stats'] = [
                'pending_tasks' => rand(5, 15),
                'completed_tasks' => rand(20, 50),
                'today_tasks' => rand(3, 8),
            ];
            break;

        case 'user':
            $data['stats'] = [
                'my_requests' => rand(1, 5),
                'completed_requests' => rand(2, 10),
                'pending_requests' => rand(0, 3),
            ];
            break;
    }

    return response()->json($data);
}
}