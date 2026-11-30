<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Account Dashboard
    public function index()
    {
        $user = auth()->user();

        // Get latest 5 orders belonging to logged-in user
        $orders = Order::where('user_id', $user->id)
            ->with('items.item')
            ->latest()
            ->take(5)
            ->get();

        // Count all orders belonging to logged-in user
        $totalOrders = Order::where('user_id', $user->id)
            ->count();

        return view('profile.index', compact(
            'user',
            'orders',
            'totalOrders'
        ));
    }

    // All Orders
    public function orders()
    {
        $user = auth()->user();

        $orders = Order::where('user_id', $user->id)
            ->with('items.item')
            ->latest()
            ->paginate(10);

        return view('profile.orders', compact('orders'));
    }

    // Edit Profile
    public function edit()
    {
        $user = auth()->user();

        return view('profile.edit', compact('user'));
    }

    // Update Profile
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'phone' => ['nullable', 'string', 'max:30'],

            'address' => ['nullable', 'string', 'max:1000'],

            'profile' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Upload new profile image
        if ($request->hasFile('profile')) {

            $uploadPath = public_path('images/profiles');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Delete old profile image
            if ($user->profile) {
                $oldImage = public_path(
                    ltrim($user->profile, '/')
                );

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            // Generate unique filename
            $fileName = time() . '_' . uniqid() . '.' .
                $request->file('profile')->extension();

            // Move uploaded image
            $request->file('profile')->move(
                $uploadPath,
                $fileName
            );

            $validated['profile'] =
                '/images/profiles/' . $fileName;
        } else {
            // Keep existing profile image
            unset($validated['profile']);
        }

        // Update user information
        $user->update($validated);

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profile updated successfully!');
    }

    // Change Password Page
    public function password()
    {
        return view('profile.password');
    }

    // Update Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'confirmed',
                'min:8',
            ],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('profile.index')
            ->with('success', 'Password changed successfully!');
    }
}