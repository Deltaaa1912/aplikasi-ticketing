<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KnowledgeArticle extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'user_id',
        'apps_id',
        'trouble_category_id',
        'jenis_bank_data',
        'title',
        'slug',
        'summary',
        'content',
        'tags',
        'status',
        'views_count',
        'helpful_count',
        'reviewed_by',
        'reviewed_at',
        'rejection_note',
        'created_by',
        'update_by',
        'deleted_by',
    ];

    protected $casts = [
        'views_count' => 'integer',
        'helpful_count' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function app()
    {
        return $this->belongsTo(ManajemenApp::class, 'apps_id');
    }

    public function category()
    {
        return $this->belongsTo(TroubleCategory::class, 'trouble_category_id');
    }

    public function getTagsArrayAttribute(): array
    {
        if (empty($this->tags)) {
            return [];
        }
        return array_map('trim', explode(',', $this->tags));
    }

    public function getJenisBankDataLabelAttribute(): string
    {
        return match($this->jenis_bank_data) {
            'sdm' => 'SDM TI',
            'infrastruktur' => 'Infrastruktur TI',
            'software' => 'Software TI',
            'dokumentasi' => 'Dokumentasi TI',
            'troubleshooting' => 'Solusi & Troubleshooting',
            default => 'Bank Data TI',
        };
    }

    public function getJenisBankDataIconAttribute(): string
    {
        return $this->jenis_bank_data_label;
    }

    public function getJenisBankDataSvgAttribute(): string
    {
        return match($this->jenis_bank_data) {
            'sdm' => '<svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M378-522q-42-42-42-102t42-102q42-42 102-42t102 42q42 42 42 102t-42 102q-42 42-102 42t-102-42ZM192-192v-96q0-23 12.5-43.5T239-366q55-32 116.29-49 61.29-17 124.5-17t124.71 17Q666-398 721-366q22 13 34.5 34t12.5 44v96H192Zm72-72h432v-24q0-5.18-3.03-9.41-3.02-4.24-7.97-6.59-46-28-98-42t-107-14q-55 0-107 14t-98 42q-5 4-8 7.72-3 3.73-3 8.28v24Zm267-309.21q21-21.21 21-51T530.79-675q-21.21-21-51-21T429-674.79q-21 21.21-21 51T429.21-573q21.21 21 51 21T531-573.21ZM480-624Zm0 360Z"/></svg>',
            'infrastruktur' => '<svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M48-144v-72h864v72H48Zm120-120q-29.7 0-50.85-21.15Q96-306.3 96-336v-408q0-29.7 21.15-50.85Q138.3-816 168-816h624q29.7 0 50.85 21.15Q864-773.7 864-744v408q0 29.7-21.15 50.85Q821.7-264 792-264H168Zm0-72h624v-408H168v408Zm0 0v-408 408Z"/></svg>',
            'software' => '<svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M336-240 96-480l240-240 51 51-189 189 189 189-51 51Zm288 0-51-51 189-189-189-189 51-51 240 240-240 240Z"/></svg>',
            'dokumentasi' => '<svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M288-96q-33 0-52.5-19.5T216-168v-624q0-33 19.5-52.5T288-864h210.37q13.63 0 26.63 5 13 5 24 16l174 174q11 11 16 23.89t5 27.11v450q0 33-19.5 52.5T672-96H288Zm144-696H288v624h384v-408H540q-45 0-76.5-31.5T432-684v-108Zm72 6v102.48q0 14.52 10.35 25.02T540-648h102L504-786ZM396-240q-15.3 0-25.65-10.29Q360-260.58 360-275.79t10.35-25.71Q380.7-312 396-312h96q15.3 0 25.65 10.29Q528-291.42 528-276.21t-10.35 25.71Q507.3-240 492-240h-96Zm0-144q-15.3 0-25.65-10.29Q360-404.58 360-419.79t10.35-25.71Q380.7-456 396-456h168q15.3 0 25.65 10.29Q600-435.42 600-420.21t-10.35 25.71Q579.3-384 564-384H396Z"/></svg>',
            'troubleshooting' => '<svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M748-144 531-361l68-68 217 217-68 68Zm-536 0-68-68 268-268-64-64-38 38-52-52v70l-26 26-112-112 26-26h70l-36-37 144-144q17-17 38.5-26t45.5-9q24 0 45.5 9t38.5 26l-87 86 47 47-36 36 64 64 83-83q-5-13-8-26t-3-27q0-55 38.5-93.5T684-816q14 0 27 3t26 8l-87 87 68 68 87-87q6 12 8.5 25.5T816-684q0 55-38.5 93T684-553q-14 0-27-2.5t-26-8.5L212-144Z"/></svg>',
            default => '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20M2 12h20"/></svg>',
        };
    }

    public function getJenisBankDataBadgeClassAttribute(): string
    {
        return match($this->jenis_bank_data) {
            'sdm' => 'bg-blue-50 text-blue-700 border-blue-200',
            'infrastruktur' => 'bg-amber-50 text-amber-800 border-amber-200',
            'software' => 'bg-purple-50 text-purple-700 border-purple-200',
            'dokumentasi' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'troubleshooting' => 'bg-brandsoft text-brand border-brand/20',
            default => 'bg-base text-inksub border-line',
        };
    }
}
