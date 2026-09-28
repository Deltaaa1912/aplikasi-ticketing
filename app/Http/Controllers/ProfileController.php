<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ticket;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        // Get user (fallback to first user if auth not configured)
        $user = auth()->user() ?? User::with('department')->first();

        // Calculate stats
        $stats = [
            'total' => Ticket::count(),
            'resolved' => Ticket::whereIn('status', ['resolved', 'closed'])->count(),
            'open' => Ticket::where('status', 'open')->count(),
            'escalated' => Ticket::where('status', 'escalated')->count(),
        ];

        return view('profile.index', compact('user', 'stats'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user() ?? User::first();
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $user->update($validated);

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user() ?? User::first();

        $validated = $request->validate([
            'old_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['old_password'], $user->password)) {
            return redirect()->route('profile.index')->withErrors(['old_password' => 'Password lama tidak sesuai']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.index')->with('success', 'Password berhasil diperbarui!');
    }

    public function toggleOnline(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            $isOnline = $request->has('is_online')
                ? filter_var($request->input('is_online'), FILTER_VALIDATE_BOOLEAN)
                : !$user->is_online;

            $user->is_online = $isOnline;
            $user->save();

            if ($request->expectsJson() || $request->wantsJson() || $request->ajax() || $request->header('Accept') === 'application/json' || $request->isJson()) {
                return response()->json([
                    'success' => true,
                    'is_online' => (bool) $user->is_online,
                    'message' => $user->is_online ? 'Status kamu sekarang Online' : 'Status kamu sekarang Offline'
                ]);
            }
        }
        return redirect()->back()->with('success', 'Status keaktifan berhasil diperbarui.');
    }
}
