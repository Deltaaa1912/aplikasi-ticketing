<?php

namespace App\Http\Controllers;

use App\Models\PortalSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalSettingController extends Controller
{
    public function update(Request $request)
    {
        if (Auth::user()?->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses Ditolak! Hanya Admin yang dapat mengubah pengaturan Portal Publik.'
            ], 403);
        }

        $validated = $request->validate([
            'portal_enabled' => 'required|boolean',
            'work_hours_enabled' => 'nullable|boolean',
            'work_start_time' => 'nullable|regex:/^\d{2}:\d{2}$/',
            'work_end_time' => 'nullable|regex:/^\d{2}:\d{2}$/',
            'allow_weekend' => 'nullable|boolean',
            'closed_message' => 'nullable|string|max:500',
        ]);

        $setting = PortalSetting::current();
        $setting->update([
            'portal_enabled' => (bool)$validated['portal_enabled'],
            'work_hours_enabled' => $request->has('work_hours_enabled') ? (bool)$validated['work_hours_enabled'] : $setting->work_hours_enabled,
            'work_start_time' => $validated['work_start_time'] ?? $setting->work_start_time,
            'work_end_time' => $validated['work_end_time'] ?? $setting->work_end_time,
            'allow_weekend' => $request->has('allow_weekend') ? (bool)$validated['allow_weekend'] : $setting->allow_weekend,
            'closed_message' => array_key_exists('closed_message', $validated) ? $validated['closed_message'] : $setting->closed_message,
        ]);

        $availability = $setting->evaluateAvailability();

        return response()->json([
            'success' => true,
            'message' => $setting->portal_enabled
                ? 'Portal Publik berhasil diaktifkan (ON).'
                : 'Portal Publik berhasil dimatikan (OFF / Hari Libur).',
            'setting' => $setting,
            'availability' => $availability,
        ]);
    }
}
