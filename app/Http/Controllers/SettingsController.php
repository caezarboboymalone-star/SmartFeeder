<?php

namespace App\Http\Controllers;

use App\Models\UserPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    // Display Settings page
    public function index()
    {
        return view('settings.index');
    }

    // Display Profile Settings page
    public function profile()
    {
        return view('settings.profile');
    }

    // Update Profile
    public function updateProfile(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
                'max:45',
                'unique:users,email,'.Auth::id().',user_id',
            ],
        ]);

        $user = Auth::user();
        $user->email = $request->email;
        $user->save();

        return redirect()
            ->route('settings.profile')
            ->with('success', 'Your email address has been updated successfully.');
    }

    // Display Change Password page
    public function password()
    {
        return view('settings.password');
    }

    // Update Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ], [
            'current_password.current_password' => 'Your current password is incorrect.',
            'password.confirmed' => 'The new password confirmation does not match.',
            'password.different' => 'Your new password must be different from your current password.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()
            ->route('settings.password')
            ->with('success', 'Your password has been changed successfully.');
    }

    // Display Device Settings page
    public function device()
    {
        $devices = DB::table('iot_devices')
            ->where('owner_id', Auth::id())
            ->orderBy('device_id')
            ->get();

        return view('settings.device', compact('devices'));
    }

    // Update Device Name
    public function updateDevice(Request $request, $device_id)
    {
        $request->validate([
            'device_name' => ['required', 'string', 'max:100'],
        ]);

        $device = DB::table('iot_devices')
            ->where('device_id', $device_id)
            ->where('owner_id', Auth::id())
            ->first();

        if (! $device) {
            abort(404);
        }

        DB::table('iot_devices')
            ->where('device_id', $device_id)
            ->where('owner_id', Auth::id())
            ->update([
                'device_name' => $request->device_name,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('settings.device')
            ->with('success', 'Device name updated successfully.');
    }

    // Display System Preferences page
    public function preferences()
    {
        $preferences = UserPreference::firstOrCreate([
            'owner_id' => Auth::id(),
        ]);

        return view('settings.preferences', compact('preferences'));
    }

    // Update System Preferences
    public function updatePreferences(Request $request)
    {
        $request->validate([
            'display_mode' => ['required', 'in:Light,Dark'],
            'feeding_notifications' => ['nullable', 'boolean'],
            'device_notifications' => ['nullable', 'boolean'],
        ]);

        UserPreference::updateOrCreate(
            ['owner_id' => Auth::id()],
            [
                'display_mode' => $request->input('display_mode'),
                'feeding_notifications' => $request->boolean('feeding_notifications'),
                'device_notifications' => $request->boolean('device_notifications'),
            ]
        );

        return redirect()
            ->route('settings.preferences')
            ->with('success', 'System preferences updated successfully.');
    }
}
