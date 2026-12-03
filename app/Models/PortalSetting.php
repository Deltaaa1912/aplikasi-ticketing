<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PortalSetting extends Model
{
    public const DAY_LABELS = [
        '1' => 'Senin',
        '2' => 'Selasa',
        '3' => 'Rabu',
        '4' => 'Kamis',
        '5' => 'Jumat',
        '6' => 'Sabtu',
        '7' => 'Minggu',
    ];

    protected $fillable = [
        'portal_enabled',
        'work_hours_enabled',
        'work_start_time',
        'work_end_time',
        'allow_weekend',
        'operational_days',
        'closed_message',
    ];

    protected $casts = [
        'portal_enabled' => 'boolean',
        'work_hours_enabled' => 'boolean',
        'allow_weekend' => 'boolean',
        'operational_days' => 'array',
    ];

    public static function defaultSchedule(string $start = '08:00', string $end = '17:00', bool $allowWeekend = false): array
    {
        $schedule = [];
        foreach (self::DAY_LABELS as $iso => $label) {
            $isWeekend = in_array($iso, ['6', '7'], true);
            $schedule[$iso] = [
                'label' => $label,
                'enabled' => $isWeekend ? $allowWeekend : true,
                'start' => $start,
                'end' => $end,
            ];
        }
        return $schedule;
    }

    public function getResolvedSchedule(): array
    {
        $fallbackStart = $this->work_start_time ?: '08:00';
        $fallbackEnd = $this->work_end_time ?: '17:00';
        $defaults = self::defaultSchedule($fallbackStart, $fallbackEnd, (bool)$this->allow_weekend);
        $saved = is_array($this->operational_days) ? $this->operational_days : [];

        $resolved = [];
        foreach (self::DAY_LABELS as $iso => $label) {
            $row = $saved[$iso] ?? [];
            $resolved[$iso] = [
                'label' => $label,
                'enabled' => array_key_exists('enabled', $row) ? (bool)$row['enabled'] : $defaults[$iso]['enabled'],
                'start' => !empty($row['start']) ? (string)$row['start'] : $defaults[$iso]['start'],
                'end' => !empty($row['end']) ? (string)$row['end'] : $defaults[$iso]['end'],
            ];
        }
        return $resolved;
    }

    public function operationalSummary(): string
    {
        if (!$this->work_hours_enabled) {
            return 'Setiap Hari (24 Jam)';
        }

        $schedule = $this->getResolvedSchedule();
        $activeDays = array_filter($schedule, fn ($d) => !empty($d['enabled']));

        if (empty($activeDays)) {
            return 'Tidak ada hari operasional aktif';
        }

        $dayKeys = array_keys($activeDays);
        $isContiguous = count($dayKeys) > 1 && ((int)end($dayKeys) - (int)$dayKeys[0] + 1 === count($dayKeys));
        $dayText = $isContiguous
            ? $activeDays[$dayKeys[0]]['label'] . '–' . $activeDays[end($dayKeys)]['label']
            : implode(', ', array_map(fn ($d) => $d['label'], $activeDays));

        $hours = array_values(array_unique(array_map(fn ($d) => $d['start'] . '–' . $d['end'], $activeDays)));
        $hourText = count($hours) === 1 ? $hours[0] . ' WIB' : 'Jam bervariasi per hari (WIB)';

        return "{$dayText} ({$hourText})";
    }

    public static function current(): self
    {
        $setting = static::first();
        if (!$setting) {
            $setting = static::create([
                'portal_enabled' => true,
                'work_hours_enabled' => true,
                'work_start_time' => '08:00',
                'work_end_time' => '17:00',
                'allow_weekend' => false,
                'operational_days' => self::defaultSchedule('08:00', '17:00', false),
            ]);
        }
        return $setting;
    }

    public function evaluateAvailability(?Carbon $now = null): array
    {
        $now = ($now ?? Carbon::now('Asia/Jakarta'))->copy()->setTimezone('Asia/Jakarta');

        if (!$this->portal_enabled) {
            return [
                'is_open' => false,
                'reason' => 'holiday',
                'title' => 'Portal Pelaporan Dinonaktifkan (Hari Libur)',
                'message' => $this->closed_message ?: 'Portal pembuatan tiket sedang dimatikan sementara oleh Admin karena hari libur. Silakan coba kembali pada hari kerja.',
            ];
        }

        if ($this->work_hours_enabled) {
            $schedule = $this->getResolvedSchedule();
            $isoDay = (string)$now->dayOfWeekIso;
            $todayConfig = $schedule[$isoDay] ?? ['label' => $now->translatedFormat('l'), 'enabled' => false, 'start' => '08:00', 'end' => '17:00'];

            if (empty($todayConfig['enabled'])) {
                return [
                    'is_open' => false,
                    'reason' => $now->isWeekend() ? 'weekend' : 'closed_day',
                    'title' => 'Layanan Tidak Beroperasi pada Hari ' . $todayConfig['label'],
                    'message' => 'Pembuatan tiket tidak tersedia pada hari ' . $todayConfig['label'] . '. Jadwal operasional aktif: ' . $this->operationalSummary() . '.',
                ];
            }

            $currentTime = $now->format('H:i');
            $start = $todayConfig['start'] ?: ($this->work_start_time ?: '08:00');
            $end = $todayConfig['end'] ?: ($this->work_end_time ?: '17:00');

            if ($currentTime < $start || $currentTime >= $end) {
                return [
                    'is_open' => false,
                    'reason' => 'outside_hours',
                    'title' => 'Di Luar Jam Kerja Operasional',
                    'message' => "Layanan pembuatan tiket pada hari {$todayConfig['label']} hanya beroperasi pukul {$start} - {$end} WIB. Silakan ajukan tiket kembali pada jam kerja.",
                ];
            }
        }

        return [
            'is_open' => true,
            'reason' => 'open',
            'title' => 'Portal Pelaporan Aktif',
            'message' => null,
        ];
    }
}
