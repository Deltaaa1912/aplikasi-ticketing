<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\User;
use App\Models\ManajemenApp;
use App\Models\Feature;
use App\Models\TroubleCategory;
use App\Models\SlaPolicy;
use App\Models\Pic;
use App\Models\Ticket;
use App\Models\TicketStatusHistory;

class MasterDataController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->role !== 'admin') {
                return redirect()->route('dashboard')->with('error', 'Akses Ditolak! Hanya Admin yang memiliki akses ke Master Data.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'departments');

        $departments = Department::withCount('users')->latest()->get();
        $users = User::with('department')->latest()->get();
        $apps = ManajemenApp::withCount(['features', 'pics'])->latest()->get();
        $features = Feature::with('app')->latest()->get();
        $categories = TroubleCategory::latest()->get();
        $slaPolicies = SlaPolicy::latest()->get();
        $pics = Pic::with(['user', 'app'])->latest()->get();

        $presetSkills = [
            'Backend / API',
            'Frontend / UI',
            'Database / SQL',
            'Jaringan & VPN',
            'Server & DevOps',
            'Keamanan Siber',
            'Helpdesk & Troubleshooting',
            'Integrasi Sistem',
            'Mobile App',
            'Cloud & Storage',
        ];
        $savedSkills = $pics->pluck('skills')->flatten()->filter()->unique()->values()->all();
        $availableSkills = collect(array_merge($presetSkills, $savedSkills))
            ->map(fn ($s) => trim((string)$s))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return view('master-data.index', compact(
            'activeTab',
            'departments',
            'users',
            'apps',
            'features',
            'categories',
            'slaPolicies',
            'pics',
            'availableSkills'
        ));
    }

    // Department CRUD
    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        Department::create($validated);
        return redirect()->route('master-data.index', ['tab' => 'departments'])->with('success', 'Departemen berhasil ditambahkan!');
    }

    public function updateDepartment(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        $dept = Department::findOrFail($id);
        $dept->update($validated);
        return redirect()->route('master-data.index', ['tab' => 'departments'])->with('success', 'Departemen berhasil diperbarui!');
    }

    public function destroyDepartment($id)
    {
        $dept = Department::findOrFail($id);
        $dept->delete();
        return redirect()->route('master-data.index', ['tab' => 'departments'])->with('success', 'Departemen berhasil dihapus!');
    }

    // User CRUD
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,pic,supervisi,user',
            'department_id' => 'nullable|exists:departments,id',
            'status_aktif' => 'nullable|boolean',
        ]);

        // Otomatis generate password default 12345678
        $validated['password'] = bcrypt('12345678');
        $validated['status_aktif'] = $request->has('status_aktif') ? ((int) $request->status_aktif === 1) : true;

        User::create($validated);

        return redirect()->route('master-data.index', ['tab' => 'users'])->with('success', 'User berhasil ditambahkan dengan password default 12345678!');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,pic,supervisi,user',
            'department_id' => 'nullable|exists:departments,id',
            'status_aktif' => 'nullable',
            'password' => 'nullable|string|min:8',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['status_aktif'] = $request->has('status_aktif') ? ((int) $request->status_aktif === 1) : $user->status_aktif;

        $user->update($validated);
        return redirect()->route('master-data.index', ['tab' => 'users'])->with('success', 'User berhasil diperbarui!');
    }

    public function resetUserPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'password' => bcrypt('12345678')
        ]);

        $message = "Password user {$user->nama} berhasil di-reset menjadi '12345678'!";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()->route('master-data.index', ['tab' => 'users'])->with('success', $message);
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        
        // Jika user ini adalah PIC, alihkan tiket yang MASIH AKTIF ke PIC pengganti
        $userPics = Pic::where('user_id', $user->id)->get();
        foreach ($userPics as $pic) {
            $appId = $pic->apps_id;

            $activeTickets = Ticket::where('pic_id', $pic->id)
                ->whereNotIn('status', ['resolved', 'closed'])
                ->get();

            if ($activeTickets->count() > 0) {
                $replacementPics = Pic::where('status_aktif', true)
                    ->where('id', '!=', $pic->id)
                    ->where('user_id', '!=', $user->id)
                    ->where(function($q) use ($appId) {
                        if ($appId) {
                            $q->where('apps_id', $appId)->orWhereNull('apps_id');
                        }
                    })
                    ->withCount(['tickets as active_tickets_count' => function ($q) {
                        $q->whereNotIn('status', ['closed', 'resolved']);
                    }])
                    ->orderBy('active_tickets_count', 'asc')
                    ->get();

                $replacementPicId = $replacementPics->first()?->id;

                foreach ($activeTickets as $t) {
                    $t->update(['pic_id' => $replacementPicId]);
                }
            }

            $pic->delete();
        }

        $user->forceDelete();
        return redirect()->route('master-data.index', ['tab' => 'users'])->with('success', 'User berhasil dihapus secara permanen dari database!');
    }

    // App CRUD
    public function storeApp(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode_tiket' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'url' => 'nullable|url',
            'status_aktif' => 'nullable',
        ]);

        $rawKode = trim($validated['kode_tiket'] ?? '');
        if (!empty($rawKode)) {
            $normalizedKode = strtoupper(preg_replace('/-(20\d{2}|XXXX|\d{4})+$/i', '', rtrim($rawKode, '-')));
            $duplicate = ManajemenApp::whereRaw('UPPER(kode_tiket) = ?', [$normalizedKode])->first();
            if ($duplicate) {
                return redirect()->route('master-data.index', ['tab' => 'apps'])
                    ->withInput()
                    ->with('error', "Gagal! Kode nomor tiket '{$normalizedKode}' sudah digunakan oleh aplikasi '{$duplicate->nama}'. Silakan gunakan kode tiket yang berbeda.");
            }
            $validated['kode_tiket'] = $normalizedKode;
        } else {
            $validated['kode_tiket'] = ManajemenApp::generateUniqueAutoCode($validated['nama']);
        }

        $validated['status_aktif'] = $request->has('status_aktif') ? ((int) $request->status_aktif === 1) : true;
        ManajemenApp::create($validated);
        return redirect()->route('master-data.index', ['tab' => 'apps'])->with('success', 'Aplikasi berhasil ditambahkan!');
    }

    public function updateApp(Request $request, $id)
    {
        $app = ManajemenApp::findOrFail($id);
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode_tiket' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'url' => 'nullable|url',
            'status_aktif' => 'nullable',
        ]);

        $rawKode = trim($validated['kode_tiket'] ?? '');
        if (!empty($rawKode)) {
            $normalizedKode = strtoupper(preg_replace('/-(20\d{2}|XXXX|\d{4})+$/i', '', rtrim($rawKode, '-')));
            $duplicate = ManajemenApp::whereRaw('UPPER(kode_tiket) = ?', [$normalizedKode])
                ->where('id', '!=', $app->id)
                ->first();
            if ($duplicate) {
                return redirect()->route('master-data.index', ['tab' => 'apps'])
                    ->withInput()
                    ->with('error', "Gagal memperbarui! Kode nomor tiket '{$normalizedKode}' sudah digunakan oleh aplikasi '{$duplicate->nama}'. Silakan gunakan kode tiket yang berbeda.");
            }
            $validated['kode_tiket'] = $normalizedKode;
        } else {
            $validated['kode_tiket'] = ManajemenApp::generateUniqueAutoCode($validated['nama'], $app->id);
        }

        $validated['status_aktif'] = $request->has('status_aktif') ? ((int) $request->status_aktif === 1) : $app->status_aktif;
        $app->update($validated);
        return redirect()->route('master-data.index', ['tab' => 'apps'])->with('success', 'Aplikasi berhasil diperbarui!');
    }

    public function destroyApp($id)
    {
        $app = ManajemenApp::findOrFail($id);

        // 1. Hapus semua fitur terkait aplikasi ini
        Feature::where('apps_id', $app->id)->delete();

        // 2. Lepaskan penugasan aplikasi pada PIC (ubah jadi null agar PIC tetap aktif)
        Pic::where('apps_id', $app->id)->update(['apps_id' => null]);

        // 3. Lepaskan rujukan aplikasi pada Knowledge Articles (ubah jadi null)
        \App\Models\KnowledgeArticle::where('apps_id', $app->id)->update(['apps_id' => null]);

        // 4. Jika ada tiket yang menggunakan aplikasi ini, nonaktifkan status_aktif agar disembunyikan dari formulir publik tanpa merusak riwayat tiket
        if (Ticket::where('apps_id', $app->id)->exists()) {
            $app->update(['status_aktif' => false]);
            return redirect()->route('master-data.index', ['tab' => 'apps'])->with('success', "Aplikasi '{$app->nama}' telah dinonaktifkan dan disembunyikan dari formulir publik karena memiliki riwayat tiket.");
        }

        // 5. Jika tidak ada riwayat tiket, hapus secara permanen dari database
        $app->delete();

        return redirect()->route('master-data.index', ['tab' => 'apps'])->with('success', "Aplikasi '{$app->nama}' berhasil dihapus dari Master Data!");
    }

    // Feature CRUD
    public function storeFeature(Request $request)
    {
        $validated = $request->validate([
            'apps_id' => 'required|exists:manajemen_apps,id',
            'feature' => 'required|string|max:255',
            'deskripsi_fitur' => 'nullable|string',
            'status_aktif' => 'nullable',
        ]);
        $validated['status_aktif'] = $request->has('status_aktif') ? ((int) $request->status_aktif === 1) : true;
        Feature::create($validated);
        return redirect()->route('master-data.index', ['tab' => 'features'])->with('success', 'Fitur berhasil ditambahkan!');
    }

    public function updateFeature(Request $request, $id)
    {
        $feat = Feature::findOrFail($id);
        $validated = $request->validate([
            'apps_id' => 'required|exists:manajemen_apps,id',
            'feature' => 'required|string|max:255',
            'deskripsi_fitur' => 'nullable|string',
            'status_aktif' => 'nullable',
        ]);
        $validated['status_aktif'] = $request->has('status_aktif') ? ((int) $request->status_aktif === 1) : $feat->status_aktif;
        $feat->update($validated);
        return redirect()->route('master-data.index', ['tab' => 'features'])->with('success', 'Fitur berhasil diperbarui!');
    }

    public function destroyFeature($id)
    {
        $feat = Feature::findOrFail($id);
        $feat->delete();
        return redirect()->route('master-data.index', ['tab' => 'features'])->with('success', 'Fitur berhasil dihapus!');
    }

    // TroubleCategory CRUD
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'target_sla_minutes' => 'nullable|integer|min:1',
            'default_priority' => 'nullable|in:low,medium,high,urgent',
        ]);
        if (empty($validated['default_priority'])) {
            $validated['default_priority'] = 'medium';
        }
        if (empty($validated['target_sla_minutes'])) {
            $slaPol = SlaPolicy::where('priority', $validated['default_priority'])->first();
            $validated['target_sla_minutes'] = $slaPol ? $slaPol->response_time_minutes : match($validated['default_priority']) {
                'urgent' => 60,
                'high' => 240,
                'medium' => 480,
                'low' => 1440,
                default => 480,
            };
        }
        TroubleCategory::create($validated);
        return redirect()->route('master-data.index', ['tab' => 'categories'])->with('success', 'Kategori trouble berhasil ditambahkan!');
    }

    public function updateCategory(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'target_sla_minutes' => 'nullable|integer|min:1',
            'default_priority' => 'nullable|in:low,medium,high,urgent',
        ]);
        if (empty($validated['default_priority'])) {
            $validated['default_priority'] = 'medium';
        }
        if (empty($validated['target_sla_minutes'])) {
            $slaPol = SlaPolicy::where('priority', $validated['default_priority'])->first();
            $validated['target_sla_minutes'] = $slaPol ? $slaPol->response_time_minutes : match($validated['default_priority']) {
                'urgent' => 60,
                'high' => 240,
                'medium' => 480,
                'low' => 1440,
                default => 480,
            };
        }
        $cat = TroubleCategory::findOrFail($id);
        $cat->update($validated);
        return redirect()->route('master-data.index', ['tab' => 'categories'])->with('success', 'Kategori trouble berhasil diperbarui!');
    }

    public function destroyCategory($id)
    {
        $cat = TroubleCategory::findOrFail($id);
        $cat->delete();
        return redirect()->route('master-data.index', ['tab' => 'categories'])->with('success', 'Kategori trouble berhasil dihapus!');
    }

    // SlaPolicy CRUD
    public function storeSla(Request $request)
    {
        $validated = $request->validate([
            'priority' => 'required|in:low,medium,high,urgent',
            'response_time_minutes' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'status_aktif' => 'nullable',
        ]);
        $validated['status_aktif'] = $request->has('status_aktif') ? ((int) $request->status_aktif === 1) : true;
        $validated['resolution_time_minutes'] = $validated['response_time_minutes'];

        SlaPolicy::updateOrCreate(
            ['priority' => $validated['priority']],
            $validated
        );

        return redirect()->route('master-data.index', ['tab' => 'sla'])->with('success', 'Kebijakan SLA berhasil disimpan!');
    }

    public function updateSla(Request $request, $id)
    {
        $sla = SlaPolicy::findOrFail($id);
        $validated = $request->validate([
            'priority' => 'required|in:low,medium,high,urgent',
            'response_time_minutes' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'status_aktif' => 'nullable',
        ]);
        $validated['status_aktif'] = $request->has('status_aktif') ? ((int) $request->status_aktif === 1) : $sla->status_aktif;
        $validated['resolution_time_minutes'] = $validated['response_time_minutes'];

        $sla->update($validated);
        return redirect()->route('master-data.index', ['tab' => 'sla'])->with('success', 'Kebijakan SLA berhasil diperbarui!');
    }

    public function destroySla($id)
    {
        $sla = SlaPolicy::findOrFail($id);
        $sla->delete();
        return redirect()->route('master-data.index', ['tab' => 'sla'])->with('success', 'Kebijakan SLA berhasil dihapus!');
    }

    // PIC CRUD
    private function extractSkills(Request $request): array
    {
        $raw = $request->input('skills', []);
        if (is_string($raw)) {
            $raw = explode(',', $raw);
        }
        if (!is_array($raw)) {
            return [];
        }
        return collect($raw)
            ->map(fn ($s) => trim((string)$s))
            ->filter(fn ($s) => $s !== '')
            ->unique(fn ($s) => mb_strtolower($s))
            ->values()
            ->all();
    }

    private function syncPicContact(User $user, ?string $nip, ?string $noWa): void
    {
        $updates = [];
        if ($nip !== null) {
            $updates['nip'] = $nip !== '' ? $nip : null;
        }
        if ($noWa !== null) {
            $updates['no_wa'] = $noWa !== '' ? $noWa : null;
        }
        if (!empty($updates)) {
            $user->update($updates);
        }
    }

    public function storePic(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|string',
            'nama_pic' => 'nullable|string|max:255',
            'email_pic' => 'nullable|email|max:255',
            'nip_pic' => 'nullable|string|max:50',
            'no_wa_pic' => 'nullable|string|max:30',
            'apps_id' => 'nullable|exists:manajemen_apps,id',
            'skills' => 'nullable|array',
            'skills.*' => 'nullable|string|max:80',
            'status_aktif' => 'required|boolean',
        ]);

        $userId = $validated['user_id'] ?? null;
        $namaPic = trim($request->input('nama_pic') ?? '');
        $emailPic = trim($request->input('email_pic') ?? '');
        $nipPic = $request->has('nip_pic') ? trim((string)$request->input('nip_pic', '')) : null;
        $waPic = $request->has('no_wa_pic') ? trim((string)$request->input('no_wa_pic', '')) : null;

        // Jika user_id sudah dipilih dan email_pic/nip/wa diisi, perbarui data user tersebut
        if ($userId) {
            $selectedUser = User::find($userId);
            if ($selectedUser) {
                if (!empty($emailPic) && $selectedUser->email !== $emailPic) {
                    $emailTaken = User::withTrashed()->where('email', $emailPic)->where('id', '!=', $userId)->exists();
                    if ($emailTaken) {
                        return redirect()->back()->withInput()->with('error', "Email {$emailPic} sudah digunakan oleh akun pengguna lain.");
                    }
                    $selectedUser->update(['email' => $emailPic]);
                }
                $this->syncPicContact($selectedUser, $nipPic, $waPic);
            }
        }

        // Jika user_id kosong tapi nama_pic diisi manual (misal "Budi Santoso")
        if (!$userId && !empty($namaPic)) {
            // Bersihkan format nama jika membawa kurung role seperti "fahmi (admin)"
            $cleanName = trim(preg_replace('/\s*\([^)]*\)/', '', $namaPic));

            // Cek apakah user dengan email atau nama ini sudah ada
            $existingUser = null;
            if (!empty($emailPic)) {
                $existingUser = User::where('email', $emailPic)->first();
            }
            if (!$existingUser) {
                $existingUser = User::where('nama', $cleanName)->first();
            }

            if ($existingUser) {
                $userId = $existingUser->id;
                if (!empty($emailPic) && $existingUser->email !== $emailPic) {
                    $emailTaken = User::withTrashed()->where('email', $emailPic)->where('id', '!=', $existingUser->id)->exists();
                    if (!$emailTaken) {
                        $existingUser->update(['email' => $emailPic]);
                    }
                }
                $this->syncPicContact($existingUser, $nipPic, $waPic);
            } else {
                // Buat User baru otomatis dengan role 'pic'
                if (!empty($emailPic) && !User::withTrashed()->where('email', $emailPic)->exists()) {
                    $email = $emailPic;
                } else {
                    $slug = \Illuminate\Support\Str::slug($cleanName, '.');
                    if (empty($slug)) $slug = 'pic.' . time();
                    $email = $slug . '@dgip.go.id';
                    
                    $counter = 1;
                    while (User::withTrashed()->where('email', $email)->exists()) {
                        $email = $slug . $counter . '@dgip.go.id';
                        $counter++;
                    }
                }

                $newUser = User::create([
                    'nama' => $cleanName,
                    'email' => $email,
                    'nip' => ($nipPic !== null && $nipPic !== '') ? $nipPic : null,
                    'no_wa' => ($waPic !== null && $waPic !== '') ? $waPic : null,
                    'role' => 'pic',
                    'password' => bcrypt('12345678'),
                    'status_aktif' => true,
                ]);
                $userId = $newUser->id;
            }
        }

        if (!$userId) {
            return redirect()->back()->withInput()->with('error', 'Silakan pilih teknisi atau ketik nama PIC baru.');
        }

        $statusAktif = (bool) $validated['status_aktif'];

        // HANDLER: User tidak bisa didaftarkan sebagai PIC aktif jika sudah terdaftar sebagai PIC aktif di aplikasi yang sama
        if ($statusAktif) {
            $query = Pic::with('app', 'user')
                ->where('user_id', $userId)
                ->where('status_aktif', true);

            if (!empty($validated['apps_id'])) {
                $query->where('apps_id', $validated['apps_id']);
            } else {
                $query->whereNull('apps_id');
            }

            $existingActivePic = $query->first();

            if ($existingActivePic) {
                $userNama = $existingActivePic->user->nama ?? 'User tersebut';
                $appName = $existingActivePic->app->nama ?? 'Semua Aplikasi';
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Gagal! {$userNama} sudah terdaftar sebagai PIC AKTIF di aplikasi {$appName}.");
            }
        }

        $appsId = !empty($validated['apps_id']) ? $validated['apps_id'] : null;

        Pic::create([
            'user_id' => $userId,
            'apps_id' => $appsId,
            'skills' => $this->extractSkills($request),
            'status_aktif' => $statusAktif,
        ]);

        return redirect()->route('master-data.index', ['tab' => 'pics'])->with('success', 'PIC berhasil ditambahkan!');
    }

    public function updatePic(Request $request, $id)
    {
        $pic = Pic::findOrFail($id);
        $validated = $request->validate([
            'user_id' => 'nullable|string',
            'nama_pic' => 'nullable|string|max:255',
            'email_pic' => 'nullable|email|max:255',
            'nip_pic' => 'nullable|string|max:50',
            'no_wa_pic' => 'nullable|string|max:30',
            'apps_id' => 'nullable',
            'skills' => 'nullable|array',
            'skills.*' => 'nullable|string|max:80',
            'status_aktif' => 'required|boolean',
        ]);

        $userId = $validated['user_id'] ?? null;
        $namaPic = trim($request->input('nama_pic') ?? '');
        $emailPic = trim($request->input('email_pic') ?? '');
        $nipPic = $request->has('nip_pic') ? trim((string)$request->input('nip_pic', '')) : null;
        $waPic = $request->has('no_wa_pic') ? trim((string)$request->input('no_wa_pic', '')) : null;

        if (!$userId && !empty($namaPic)) {
            $cleanName = trim(preg_replace('/\s*\([^)]*\)/', '', $namaPic));

            $existingUser = null;
            if (!empty($emailPic)) {
                $existingUser = User::where('email', $emailPic)->first();
            }
            if (!$existingUser) {
                $existingUser = User::where('nama', $cleanName)->first();
            }

            if ($existingUser) {
                $userId = $existingUser->id;
            } else {
                if (!empty($emailPic) && !User::withTrashed()->where('email', $emailPic)->exists()) {
                    $email = $emailPic;
                } else {
                    $slug = \Illuminate\Support\Str::slug($cleanName, '.');
                    if (empty($slug)) $slug = 'pic.' . time();
                    $email = $slug . '@dgip.go.id';
                    $counter = 1;
                    while (User::withTrashed()->where('email', $email)->exists()) {
                        $email = $slug . $counter . '@dgip.go.id';
                        $counter++;
                    }
                }

                $newUser = User::create([
                    'nama' => $cleanName,
                    'email' => $email,
                    'nip' => ($nipPic !== null && $nipPic !== '') ? $nipPic : null,
                    'no_wa' => ($waPic !== null && $waPic !== '') ? $waPic : null,
                    'role' => 'pic',
                    'password' => bcrypt('12345678'),
                    'status_aktif' => true,
                ]);
                $userId = $newUser->id;
            }
        }

        if (!$userId) {
            $userId = $pic->user_id;
        }

        // Update email, NIP, dan No. WA user PIC
        if ($userId) {
            $targetUser = User::find($userId);
            if ($targetUser) {
                if (!empty($emailPic) && $targetUser->email !== $emailPic) {
                    $emailTaken = User::withTrashed()->where('email', $emailPic)->where('id', '!=', $userId)->exists();
                    if ($emailTaken) {
                        return redirect()->back()->withInput()->with('error', "Gagal memperbarui! Email {$emailPic} sudah digunakan oleh akun lain.");
                    }
                    $targetUser->update(['email' => $emailPic]);
                }
                $this->syncPicContact($targetUser, $nipPic, $waPic);
            }
        }

        $statusAktif = (bool) $validated['status_aktif'];
        $appsId = !empty($validated['apps_id']) ? $validated['apps_id'] : null;

        // HANDLER: User tidak bisa diubah ke PIC aktif jika sudah terdaftar sebagai PIC aktif di aplikasi yang sama (selain record ini)
        if ($statusAktif) {
            $query = Pic::with('app', 'user')
                ->where('user_id', $userId)
                ->where('status_aktif', true)
                ->where('id', '!=', $id);

            if ($appsId) {
                $query->where('apps_id', $appsId);
            } else {
                $query->whereNull('apps_id');
            }

            $existingActivePic = $query->first();

            if ($existingActivePic) {
                $userNama = $existingActivePic->user->nama ?? 'User tersebut';
                $appName = $existingActivePic->app->nama ?? 'Semua Aplikasi';
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Gagal memperbarui! {$userNama} sudah terdaftar sebagai PIC AKTIF di aplikasi {$appName}.");
            }
        }

        $pic->update([
            'user_id' => $userId,
            'apps_id' => $appsId,
            'skills' => $this->extractSkills($request),
            'status_aktif' => $statusAktif,
        ]);

        return redirect()->route('master-data.index', ['tab' => 'pics'])->with('success', 'PIC berhasil diperbarui!');
    }

    public function destroyPic($id)
    {
        $pic = Pic::with('user')->findOrFail($id);
        $userId = $pic->user_id;
        $appId = $pic->apps_id;

        // 1. CARI TIKET MASIH AKTIF (open, pending, escalated, reopen) milik PIC yang akan dihapus
        $activeTickets = Ticket::where('pic_id', $pic->id)
            ->whereNotIn('status', ['resolved', 'closed'])
            ->get();

        if ($activeTickets->count() > 0) {
            // Cari PIC pengganti aktif di aplikasi yang sama dengan beban tiket aktif paling sedikit
            $replacementPics = Pic::where('status_aktif', true)
                ->where('id', '!=', $pic->id)
                ->where(function($q) use ($appId) {
                    if ($appId) {
                        $q->where('apps_id', $appId)->orWhereNull('apps_id');
                    }
                })
                ->withCount(['tickets as active_tickets_count' => function ($q) {
                    $q->whereNotIn('status', ['closed', 'resolved']);
                }])
                ->orderBy('active_tickets_count', 'asc')
                ->get();

            $replacementPicId = $replacementPics->first()?->id;

            // Alihkan tiket aktif ke PIC pengganti (atau null jika tidak ada PIC lain)
            foreach ($activeTickets as $t) {
                $t->update(['pic_id' => $replacementPicId]);
                
                TicketStatusHistory::create([
                    'ticket_id' => $t->id,
                    'old_status' => $t->status,
                    'new_status' => $t->status,
                    'changed_by' => auth()->id() ?? $t->user_id,
                    'note' => $replacementPicId 
                        ? "Sistem: Penugasan dialihkan otomatis ke PIC lain karena pencopotan petugas sebelumnya." 
                        : "Sistem: Penugasan dikosongkan (Belum ditugaskan) karena pencopotan petugas sebelumnya.",
                    'created_at' => Carbon::now(),
                ]);
            }
        }

        // CATATAN: Tiket yang SUDAH SELESAI ('resolved', 'closed') TIDAK diubah pic_id nya
        // agar riwayat penanganan & pengukuran kinerja tim IT tetap tersimpan secara akurat.

        // 2. Hapus data PIC dari tabel 'pics'
        $pic->delete();

        // 3. Hapus akun User dari database jika role-nya 'pic' dan tidak lagi memegang PIC aplikasi mana pun (mencegah duplikasi)
        if ($userId) {
            $hasOtherPic = Pic::where('user_id', $userId)->exists();
            if (!$hasOtherPic) {
                $user = User::withTrashed()->find($userId);
                if ($user && $user->role === 'pic') {
                    $user->forceDelete();
                }
            }
        }

        return redirect()->route('master-data.index', ['tab' => 'pics'])
            ->with('success', 'PIC dan akun user-nya berhasil dihapus secara permanen dari database!');
    }
}
