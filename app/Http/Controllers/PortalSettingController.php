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
            'operational_days' => 'nullable|array',
            'operational_days.*.enabled' => 'nullable|boolean',
            'operational_days.*.start' => 'nullable|regex:/^\d{2}:\d{2}$/',
            'operational_days.*.end' => 'nullable|regex:/^\d{2}:\d{2}$/',
            'closed_message' => 'nullable|string|max:500',
        ]);

        $setting = PortalSetting::current();
        $schedule = $setting->getResolvedSchedule();

        if (!empty($validated['operational_days']) && is_array($validated['operational_days'])) {
            foreach (PortalSetting::DAY_LABELS as $iso => $label) {
                if (isset($validated['operational_days'][$iso])) {
                    $day = $validated['operational_days'][$iso];
                    $start = $day['start'] ?? $schedule[$iso]['start'];
                    $end = $day['end'] ?? $schedule[$iso]['end'];
                    if (!empty($day['enabled']) && $start >= $end) {
                        return response()->json([
                            'success' => false,
                            'message' => "Jam selesai hari {$label} harus lebih besar dari jam mulai."
                        ], 422);
                    }
                    $schedule[$iso] = [
                        'label' => $label,
                        'enabled' => (bool)($day['enabled'] ?? false),
                        'start' => $start,
                        'end' => $end,
                    ];
                }
            }
        }

        $allowWeekend = !empty($schedule['6']['enabled']) || !empty($schedule['7']['enabled']);

        $setting->update([
            'portal_enabled' => (bool)$validated['portal_enabled'],
            'work_hours_enabled' => $request->has('work_hours_enabled') ? (bool)$validated['work_hours_enabled'] : $setting->work_hours_enabled,
            'work_start_time' => $validated['work_start_time'] ?? $schedule['1']['start'] ?? $setting->work_start_time,
            'work_end_time' => $validated['work_end_time'] ?? $schedule['1']['end'] ?? $setting->work_end_time,
            'allow_weekend' => $allowWeekend,
            'operational_days' => $schedule,
            'closed_message' => array_key_exists('closed_message', $validated) ? $validated['closed_message'] : $setting->closed_message,
        ]);

        $availability = $setting->evaluateAvailability();

        return response()->json([
            'success' => true,
            'message' => $setting->portal_enabled
                ? 'Pengaturan operasional Portal Publik berhasil disimpan.'
                : 'Portal Publik berhasil dimatikan (OFF / Hari Libur).',
            'setting' => $setting,
            'availability' => $availability,
            'summary' => $setting->operationalSummary(),
        ]);
    }
}
