<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManajemenApp extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'manajemen_apps';

    protected $fillable = [
        'nama',
        'kode_tiket',
        'deskripsi',
        'url',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    /**
     * Generate kode prefix tiket otomatis dari nama aplikasi jika tidak diisi manual.
     * Contoh: "Website DJKI" -> "TCK-WDJKI", "Siviki" -> "TCK-SIVIKI"
     */
    public static function generateAutoCode(string $nama): string
    {
        $clean = preg_replace('/[^a-zA-Z0-9\s]/', '', $nama);
        $words = array_values(array_filter(explode(' ', strtoupper(trim($clean)))));

        // Abaikan kata umum seperti "APLIKASI", "SISTEM", "DAN", "DI" jika ada kata lain
        $filtered = array_values(array_filter($words, fn($w) => !in_array($w, ['APLIKASI', 'SISTEM', 'DAN', 'DI', 'PADA'])));
        if (empty($filtered)) {
            $filtered = $words;
        }

        if (count($filtered) === 1) {
            $code = substr($filtered[0], 0, 6);
        } else {
            $initials = '';
            foreach ($filtered as $w) {
                $initials .= substr($w, 0, 1);
            }
            // Jika hanya 2 kata dan pendek (misal "WEBSITE DJKI"), gabungkan inisial kata pertama + kata kedua
            if (count($filtered) === 2 && strlen($filtered[1]) <= 4) {
                $code = substr($filtered[0], 0, 1) . $filtered[1];
            } else {
                $code = substr($initials, 0, 6);
            }
        }

        $code = $code ?: 'APP';
        return 'TCK-' . $code;
    }

    /**
     * Generate kode prefix tiket otomatis yang dijamin unik di tabel manajemen_apps.
     */
    public static function generateUniqueAutoCode(string $nama, ?string $ignoreId = null): string
    {
        $base = self::generateAutoCode($nama);
        $candidate = $base;
        $counter = 2;

        while (
            self::whereRaw('UPPER(kode_tiket) = ?', [strtoupper($candidate)])
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base . $counter;
            $counter++;
        }

        return $candidate;
    }

    /**
     * Generate nomor tiket unik sesuai kode_tiket aplikasi: {PREFIX}-{XXXX}
     */
    public static function generateTicketNumber($appId = null): string
    {
        $app = $appId ? self::find($appId) : null;
        $rawPrefix = $app ? trim($app->kode_tiket ?? '') : '';

        if (empty($rawPrefix)) {
            $rawPrefix = $app ? self::generateAutoCode($app->nama) : 'TCK';
        }

        // Bersihkan akhiran strip atau format tahun/XXXX jika user mengetik "TCK-APP-2026-XXXX"
        $prefix = strtoupper(preg_replace('/-(20\d{2}|XXXX|\d{4})+$/i', '', rtrim($rawPrefix, '-')));
        if (empty($prefix)) {
            $prefix = 'TCK';
        }

        $likePattern = "{$prefix}-%";

        $latestTicket = Ticket::withTrashed()
            ->where('ticket_number', 'like', $likePattern)
            ->orderByRaw("CAST(SUBSTRING_INDEX(ticket_number, '-', -1) AS UNSIGNED) DESC")
            ->first();

        $nextNumber = 1;
        if ($latestTicket) {
            $lastNumber = (int) substr($latestTicket->ticket_number, strrpos($latestTicket->ticket_number, '-') + 1);
            $nextNumber = $lastNumber + 1;
        }

        do {
            $ticketNumber = $prefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = Ticket::withTrashed()->where('ticket_number', $ticketNumber)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $ticketNumber;
    }

    public function features()
    {
        return $this->hasMany(Feature::class, 'apps_id');
    }

    public function pics()
    {
        return $this->hasMany(Pic::class, 'apps_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'apps_id');
    }
}
