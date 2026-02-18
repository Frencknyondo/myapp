<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    /**
     * Admin login
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        try {
            // Validate the request data
            $validated = $request->validate([
                'email' => 'required|string|email',
                'password' => 'required|string|min:8',
            ]);

            // Find user by email
            $user = User::where('email', $validated['email'])->first();

            // Check if user exists
            if (!$user) {
                throw ValidationException::withMessages([
                    'email' => ['User not found.'],
                ]);
            }

            // Check if user is admin
            if ($user->role !== 'admin') {
                throw ValidationException::withMessages([
                    'email' => ['Only admin users can access this panel.'],
                ]);
            }

            // Check password
            if (!Hash::check($validated['password'], $user->password)) {
                throw ValidationException::withMessages([
                    'password' => ['Password is incorrect.'],
                ]);
            }

            // Create token
            $token = $user->createToken('admin_token')->plainTextToken;

            // Return success response
            return response()->json([
                'message' => 'Admin login successful',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ]
            ], 200);

        } catch (ValidationException $e) {
            // Return validation errors
            return response()->json([
                'message' => 'Login failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Admin login failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'Login failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Admin dashboard data
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function dashboard(Request $request)
    {
        try {
            // Get authenticated user
            $user = $request->user();

            // Check if user is admin
            if (!$user || $user->role !== 'admin') {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 403);
            }

            // Get statistics
            $totalUsers = User::count();
            $students = User::where('role', 'student')->count();
            $admins = User::where('role', 'admin')->count();
            $inProviders = User::where('role', 'inprovider')->count();
            $exProviders = User::where('role', 'exprovider')->count();

            return response()->json([
                'message' => 'Dashboard',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'stats' => [
                    'total_users' => $totalUsers,
                    'students' => $students,
                    'admins' => $admins,
                    'inproviders' => $inProviders,
                    'exproviders' => $exProviders,
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Dashboard fetch failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Failed to fetch dashboard',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all users
     */
    public function users(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user || $user->role !== 'admin') {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 403);
            }

            $users = User::all();

            return response()->json([
                'data' => $users,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch users',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle preflight requests for CORS
     */
    public function preflight()
    {
        return response()->json([], 200);
    }
}
