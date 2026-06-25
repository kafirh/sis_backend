<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private string $privateKey;

    public function __construct()
    {
        $this->privateKey = file_get_contents(storage_path('jwt/private.pem'));
        if (!$this->privateKey) {
            throw new \Exception('Private key not found or not readable');
        }
    }

    // Register new user
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:100|unique:users,username',
            'name' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);
    
        $user = User::create([
            'username' => $data['username'],
            'name' => $data['name'] ?? null,
            'password' => $data['password'], // otomatis di-hash oleh cast
        ]);
    
        return response()->json([
            'message' => 'User registered successfully.',
            'user' => $user,
        ], 201);
    }

    // Login user - expects RSA-encrypted password base64 encoded
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
    
        $encryptedPassword = base64_decode($request->password, true);
    
        if ($encryptedPassword === false) {
            return response()->json([
                'message' => 'Invalid password encoding.'
            ], 400);
        }
    
        if (!openssl_private_decrypt(
            $encryptedPassword,
            $decryptedPassword,
            $this->privateKey
        )) {
            return response()->json([
                'message' => 'Password decryption failed.'
            ], 400);
        }
    
        if (!$token = auth('api')->attempt([
            'username' => $request->username,
            'password' => $decryptedPassword,
        ])) {
            return response()->json([
                'message' => 'Invalid username or password.'
            ], 401);
        }
    
        return response()->json([
            'user' => auth('api')->user(),
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ]);
    }

    // Return authenticated user profile
    public function profile()
    {
        return response()->json(auth('api')->user());
    }

    // Logout user (invalidate JWT token)
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
