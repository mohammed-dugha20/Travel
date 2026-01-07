<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Office;
use App\Models\OfficeContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle office registration.
     */
    public function register(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            // User Information
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],

            // Office Information
            'office_name' => ['required', 'string', 'max:255'],
            'office_address' => ['nullable', 'string', 'max:500'],
            'office_description' => ['nullable', 'string', 'max:2000'],
            'established_at' => ['nullable', 'date', 'before_or_equal:today'],

            // Contact Information
            'phone' => ['required', 'string', 'max:20'],
            'office_email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
        ]);

        try {
            DB::beginTransaction();

            // Create the user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'status' => true,
            ]);

            // Ensure the office_manager role exists
            $officeManagerRole = Role::firstOrCreate([
                'name' => 'office_manager',
                'guard_name' => 'web'
            ]);

            // Assign office_manager role to the user
            $user->assignRole($officeManagerRole);

            // Create the office
            $office = Office::create([
                'user_id' => $user->id,
                'name' => $validated['office_name'],
                'address' => $validated['office_address'] ?? null,
                'description' => $validated['office_description'] ?? null,
                'established_at' => $validated['established_at'] ?? null,
                'status' => 'pending', // Default to pending approval
            ]);

            // Create office contacts
            // Phone contact (required)
            OfficeContact::create([
                'office_id' => $office->id,
                'type' => 'phone',
                'label' => 'Primary Phone',
                'value' => $validated['phone'],
                'is_primary' => true,
            ]);

            // Email contact (if provided and different from user email)
            if (!empty($validated['office_email']) && $validated['office_email'] !== $validated['email']) {
                OfficeContact::create([
                    'office_id' => $office->id,
                    'type' => 'email',
                    'label' => 'Office Email',
                    'value' => $validated['office_email'],
                    'is_primary' => false,
                ]);
            }

            // Website contact (if provided)
            if (!empty($validated['website'])) {
                OfficeContact::create([
                    'office_id' => $office->id,
                    'type' => 'website',
                    'label' => 'Official Website',
                    'value' => $validated['website'],
                    'is_primary' => false,
                ]);
            }

            DB::commit();

            // Log the user in
            Auth::login($user);

            // Redirect to office dashboard with success message
            return redirect('/office')->with('success', 'Registration successful! Your office is pending approval.');

        } catch (\Exception $e) {
            DB::rollBack();

            // Log the error for debugging
            \Log::error('Registration failed: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['error' => 'Registration failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }
}
