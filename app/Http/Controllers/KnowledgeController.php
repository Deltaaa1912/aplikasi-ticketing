<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeArticle;
use App\Models\ManajemenApp;
use App\Models\TroubleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class KnowledgeController extends Controller
{
    /**
     * Tampilkan daftar Knowledge Base
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = KnowledgeArticle::with(['user', 'app', 'category', 'reviewer']);

        // HAK AKSES FILTER PROFILING
        if ($user && $user->role === 'pic') {
            // PIC melihat artikel published + artikel ciptaannya sendiri
            $query->where(function($q) use ($user) {
                $q->where('status', 'published')
                  ->orWhere('user_id', $user->id);
            });
        }

        // FILTER STATUS (Default: published jika tidak ditentukan)
        $statusFilter = $request->get('status', 'published');
        if ($statusFilter !== 'all' && $statusFilter !== 'Semua Status') {
            if ($user && $user->role === 'pic') {
                $query->where(function($q) use ($user, $statusFilter) {
                    $q->where('status', strtolower($statusFilter))
                      ->orWhere('user_id', $user->id);
                });
            } else {
                $query->where('status', strtolower($statusFilter));
            }
        }

        // FILTER JENIS BANK DATA TI (SDM, Infrastruktur, Software, Dokumentasi, Troubleshooting)
        if ($request->filled('jenis_bank_data') && $request->jenis_bank_data !== 'all') {
            $query->where('jenis_bank_data', $request->jenis_bank_data);
        }

        // FILTER KATEGORI MASALAH
        if ($request->filled('category_id') && $request->category_id !== 'all') {
            $query->where('trouble_category_id', $request->category_id);
        }

        // FILTER APLIKASI
        if ($request->filled('app_id') && $request->app_id !== 'all') {
            $query->where('apps_id', $request->app_id);
        }

        // PENCARIAN SERBAGUNA
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        // PENGURUTAN (SORTING)
        $sort = $request->get('sort', 'helpful');
        if ($sort === 'recent') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'views') {
            $query->orderBy('views_count', 'desc');
        } else {
            // Default: kelompokkan & urutkan berdasarkan jenis bank data lalu paling membantu
            $query->orderBy('jenis_bank_data', 'asc')->orderBy('helpful_count', 'desc')->orderBy('created_at', 'desc');
        }

        $articles = $query->paginate(12)->withQueryString();

        $categories = TroubleCategory::orderBy('nama', 'asc')->get();
        $apps = ManajemenApp::orderBy('nama', 'asc')->get();

        $totalPublished = KnowledgeArticle::where('status', 'published')->count();
        $pendingReviewCount = KnowledgeArticle::where('status', 'pending_review')->count();

        return view('knowledge.index', compact(
            'articles',
            'categories',
            'apps',
            'totalPublished',
            'pendingReviewCount'
        ));
    }

    /**
     * Simpan artikel baru
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'jenis_bank_data' => 'nullable|in:sdm,infrastruktur,software,dokumentasi,troubleshooting',
            'apps_id' => 'nullable|exists:manajemen_apps,id',
            'trouble_category_id' => 'nullable|exists:trouble_categories,id',
            'summary' => 'nullable|string|max:500',
            'content' => 'required|string',
            'tags' => 'nullable|string|max:255',
            'action' => 'required|in:draft,submit,publish',
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (KnowledgeArticle::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Tentukan status berdasarkan tombol yang diklik dan role pengguna
        $status = 'draft';
        if ($validated['action'] === 'publish' && in_array($user->role, ['admin', 'supervisi'])) {
            $status = 'published';
        } elseif ($validated['action'] === 'submit') {
            $status = 'pending_review';
        } elseif ($validated['action'] === 'draft') {
            $status = 'draft';
        }

        $article = KnowledgeArticle::create([
            'user_id' => $user->id,
            'apps_id' => $validated['apps_id'] ?? null,
            'trouble_category_id' => $validated['trouble_category_id'] ?? null,
            'jenis_bank_data' => $validated['jenis_bank_data'] ?? 'troubleshooting',
            'title' => $validated['title'],
            'slug' => $slug,
            'summary' => $validated['summary'] ?? Str::limit(strip_tags($validated['content']), 150),
            'content' => $validated['content'],
            'tags' => $validated['tags'] ?? null,
            'status' => $status,
            'created_by' => $user->id,
        ]);

        $message = match($status) {
            'published' => 'Artikel berhasil dipublikasikan!',
            'pending_review' => 'Artikel berhasil dikirim untuk direview oleh Supervisi/Admin!',
            default => 'Draft artikel berhasil disimpan!',
        };

        return redirect()->route('knowledge.index')->with('success', $message);
    }

    /**
     * Tampilkan detail artikel (dan tambah hitungan view)
     */
    public function show($id)
    {
        $article = KnowledgeArticle::with(['user', 'app', 'category', 'reviewer'])->findOrFail($id);

        // Tambahkan hitungan view
        $article->increment('views_count');

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'article' => [
                    'id' => $article->id,
                    'user_id' => $article->user_id,
                    'title' => $article->title,
                    'summary' => $article->summary,
                    'content' => $article->content,
                    'jenis_bank_data' => $article->jenis_bank_data,
                    'jenis_bank_data_label' => $article->jenis_bank_data_label,
                    'jenis_bank_data_icon' => $article->jenis_bank_data_icon,
                    'jenis_bank_data_svg' => $article->jenis_bank_data_svg,
                    'jenis_bank_data_badge_class' => $article->jenis_bank_data_badge_class,
                    'status' => $article->status,
                    'tags' => $article->tags_array,
                    'views_count' => $article->views_count,
                    'helpful_count' => $article->helpful_count,
                    'author_name' => $article->user->nama ?? 'Penulis',
                    'app_name' => $article->app->nama ?? null,
                    'category_name' => $article->category->nama ?? null,
                    'created_at_formatted' => $article->created_at ? $article->created_at->isoFormat('D MMMM YYYY, HH:mm') : '-',
                    'created_at_human' => $article->created_at ? $article->created_at->diffForHumans() : '-',
                ]
            ]);
        }

        return view('knowledge.show', compact('article'));
    }

    /**
     * Perbarui artikel
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        $article = KnowledgeArticle::findOrFail($id);

        // Otorisasi sederhana: PIC hanya bisa edit artikel sendiri, Supervisi & Admin bisa edit semua
        if ($user->role === 'pic' && $article->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses untuk mengedit artikel ini.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'jenis_bank_data' => 'nullable|in:sdm,infrastruktur,software,dokumentasi,troubleshooting',
            'apps_id' => 'nullable|exists:manajemen_apps,id',
            'trouble_category_id' => 'nullable|exists:trouble_categories,id',
            'summary' => 'nullable|string|max:500',
            'content' => 'required|string',
            'tags' => 'nullable|string|max:255',
            'action' => 'required|in:draft,submit,publish',
        ]);

        $status = $article->status;
        if ($validated['action'] === 'publish' && in_array($user->role, ['admin', 'supervisi'])) {
            $status = 'published';
            $article->reviewed_by = $user->id;
            $article->reviewed_at = Carbon::now();
        } elseif ($validated['action'] === 'submit') {
            $status = 'pending_review';
        } elseif ($validated['action'] === 'draft') {
            $status = 'draft';
        }

        $article->update([
            'title' => $validated['title'],
            'jenis_bank_data' => $validated['jenis_bank_data'] ?? $article->jenis_bank_data,
            'apps_id' => $validated['apps_id'] ?? null,
            'trouble_category_id' => $validated['trouble_category_id'] ?? null,
            'summary' => $validated['summary'] ?? Str::limit(strip_tags($validated['content']), 150),
            'content' => $validated['content'],
            'tags' => $validated['tags'] ?? null,
            'status' => $status,
            'update_by' => $user->id,
        ]);

        return redirect()->route('knowledge.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Hapus artikel
     */
    public function destroy($id)
    {
        $user = auth()->user();
        $article = KnowledgeArticle::findOrFail($id);

        if ((string)$article->user_id !== (string)$user->id) {
            return redirect()->back()->with('error', 'Akses ditolak! Hanya penulis pembuat artikel yang diizinkan untuk menghapus artikel ini.');
        }

        $article->delete();
        return redirect()->route('knowledge.index')->with('success', 'Artikel berhasil dihapus!');
    }

    /**
     * Antrean Review untuk Supervisi dan Admin
     */
    public function reviewIndex()
    {
        $user = auth()->user();
        if (!in_array($user->role, ['admin', 'supervisi'])) {
            return redirect()->route('knowledge.index')->with('error', 'Akses ditolak! Halaman ini khusus Supervisi dan Admin.');
        }

        $pendingArticles = KnowledgeArticle::with(['user', 'app', 'category'])
            ->where('status', 'pending_review')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('knowledge.review', compact('pendingArticles'));
    }

    /**
     * Disetujui (Approve) & dipublikasikan oleh Supervisi/Admin
     */
    public function approve($id)
    {
        $user = auth()->user();
        if (!in_array($user->role, ['admin', 'supervisi'])) {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $article = KnowledgeArticle::findOrFail($id);
        $article->update([
            'status' => 'published',
            'reviewed_by' => $user->id,
            'reviewed_at' => Carbon::now(),
            'rejection_note' => null,
        ]);

        return redirect()->back()->with('success', "Artikel '{$article->title}' berhasil disetujui & dipublikasikan!");
    }

    /**
     * Ditolak (Reject) oleh Supervisi/Admin dengan catatan
     */
    public function reject(Request $request, $id)
    {
        $user = auth()->user();
        if (!in_array($user->role, ['admin', 'supervisi'])) {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $request->validate([
            'rejection_note' => 'required|string|max:500'
        ]);

        $article = KnowledgeArticle::findOrFail($id);
        $article->update([
            'status' => 'rejected',
            'reviewed_by' => $user->id,
            'reviewed_at' => Carbon::now(),
            'rejection_note' => $request->rejection_note,
        ]);

        return redirect()->back()->with('success', "Artikel '{$article->title}' ditolak dengan catatan perbaikan.");
    }

    /**
     * Tandai artikel "Sangat Membantu" (+1 helpful count)
     */
    public function markHelpful($id)
    {
        $article = KnowledgeArticle::findOrFail($id);
        $article->increment('helpful_count');

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'helpful_count' => $article->helpful_count,
                'message' => 'Terima kasih atas penilaian Anda!'
            ]);
        }

        return redirect()->back()->with('success', 'Penilaian berhasil ditambahkan.');
    }
}
