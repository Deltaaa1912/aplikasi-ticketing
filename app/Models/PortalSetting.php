<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PortalSetting extends Model
{
    protected $fillable = [
        'portal_enabled',
        'work_hours_enabled',
        'work_start_time',
        'work_end_time',
        'allow_weekend',
        'closed_message',
    ];

    protected $casts = [
        'portal_enabled' => 'boolean',
        'work_hours_enabled' => 'boolean',
        'allow_weekend' => 'boolean',
    ];

    public static function current(): self
    {
        return static::first() ?? static::create([
            'portal_enabled' => true,
            'work_hours_enabled' => true,
            'work_start_time' => '08:00',
            'work_end_time' => '17:00',
            'allow_weekend' => false,
        ]);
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
            if ($now->isWeekend()) {
                return [
                    'is_open' => false,
                    'reason' => 'weekend',
                    'title' => 'Layanan Tidak Beroperasi di Akhir Pekan (Weekend)',
                    'message' => 'Pembuatan tiket tidak tersedia pada hari Sabtu dan Minggu. Layanan dibuka kembali pada hari Senin pukul ' . $this->work_start_time . ' WIB.',
                ];
            }

            $currentTime = $now->format('H:i');
            $start = $this->work_start_time ?: '08:00';
            $end = $this->work_end_time ?: '17:00';

            if ($currentTime < $start || $currentTime >= $end) {
                return [
                    'is_open' => false,
                    'reason' => 'outside_hours',
                    'title' => 'Di Luar Jam Kerja Operasional',
                    'message' => "Layanan pembuatan tiket hanya beroperasi pada jam kerja ({$start} - {$end} WIB). Silakan ajukan tiket kembali pada jam kerja.",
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
