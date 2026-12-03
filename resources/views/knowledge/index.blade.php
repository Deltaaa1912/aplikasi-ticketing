@extends('layouts.app')

@section('title', 'Knowledge Base & Bank Data TI — Aplikasi Ticketing')

@section('content')
<div class="space-y-6" x-data="{
    openModal: false,
    openDetailModal: false,
    openRejectModal: false,
    isEdit: false,
    modalTitle: 'Tulis Artikel / Bank Data TI',
    formUrl: '{{ route('knowledge.store') }}',
    formMethod: 'POST',
    articleData: {
        id: '',
        title: '',
        jenis_bank_data: 'troubleshooting',
        apps_id: '',
        trouble_category_id: '',
        tags: '',
        summary: '',
        content: ''
    },
    selectedArticle: null,
    
    resetForm() {
        this.isEdit = false;
        this.modalTitle = 'Tulis Artikel / Bank Data TI';
        this.formUrl = '{{ route('knowledge.store') }}';
        this.formMethod = 'POST';
        this.articleData = { id: '', title: '', jenis_bank_data: 'troubleshooting', apps_id: '', trouble_category_id: '', tags: '', summary: '', content: '' };
    },

    editArticle(article) {
        this.isEdit = true;
        this.modalTitle = 'Edit Bank Data TI / Artikel';
        this.formUrl = '/knowledge/' + article.id;
        this.formMethod = 'PUT';
        this.articleData = {
            id: article.id,
            title: article.title,
            jenis_bank_data: article.jenis_bank_data || 'troubleshooting',
            apps_id: article.apps_id || '',
            trouble_category_id: article.trouble_category_id || '',
            tags: article.tags || '',
            summary: article.summary || '',
            content: article.content || ''
        };
        this.openModal = true;
    },

    async viewDetail(id) {
        try {
            const res = await fetch('/knowledge/' + id, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            if (data.success) {
                this.selectedArticle = data.article;
                this.openDetailModal = true;
            }
        } catch(e) { console.error(e); }
    },

    async markHelpful(id) {
        try {
            const res = await fetch('/knowledge/' + id + '/helpful', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            const data = await res.json();
            if (data.success && this.selectedArticle) {
                this.selectedArticle.helpful_count = data.helpful_count;
            }
        } catch(e) { console.error(e); }
    }
}">

  <!-- HEADER TITLE & ACTION BUTTON -->
  <div class="flex items-center justify-between">
    <div>
      <h1 class="font-display text-[22px] font-semibold text-ink">Knowledge Base & Bank Data TI</h1>
      <p class="text-[13px] text-inksub mt-0.5">{{ $totalPublished }} artikel & dokumentasi — Bank data SDM, Infrastruktur, Software, Dokumentasi, dan Solusi TI</p>
    </div>

    <div class="flex items-center gap-3">
      @if(in_array(auth()->user()?->role, ['admin', 'supervisi']))
      <a href="{{ route('knowledge.review') }}" class="relative flex items-center gap-2 text-[13px] font-medium bg-surface border border-line rounded-xl px-4 py-2.5 hover:border-brand/40 transition shadow-sm text-ink">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        <span>Perlu Direview</span>
        @if($pendingReviewCount > 0)
          <span class="px-2 py-0.5 text-[11px] font-bold bg-warnsoft text-warn rounded-full font-mono">{{ $pendingReviewCount }}</span>
        @endif
      </a>
      @endif

      <button @click="resetForm(); openModal = true" class="flex items-center gap-2 bg-brand text-white text-[13px] font-medium px-4 py-2.5 rounded-xl hover:bg-brand/90 transition shadow-sm">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
        <span>Tulis Artikel / Bank Data</span>
      </button>
    </div>
  </div>

  <!-- QUICK BANK DATA TI CATEGORY TABS -->
  <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none text-[13px]">
    @php
      $currentBankData = request('jenis_bank_data', 'all');
    @endphp
    <a href="{{ request()->fullUrlWithQuery(['jenis_bank_data' => 'all', 'page' => null]) }}" class="px-3.5 py-2 rounded-xl font-medium border transition flex items-center gap-1.5 shrink-0 {{ $currentBankData === 'all' ? 'bg-navy text-white border-navy shadow-sm' : 'bg-surface text-inksub border-line hover:text-ink hover:border-brand/40' }}">
      <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M331-126q-70-30-122.5-82.5T126-331q-30-70-30-149.5t30-149q30-69.5 82.5-122T331-834q70-30 149.5-30t149 30q69.5 30 122 82.5t82.5 122q30 69.5 30 149T834-331q-30 70-82.5 122.5t-122 82.5q-69.5 30-149 30T331-126Zm149-45q17-17 34-63.5T540-336H420q9 55 26 101.5t34 63.5Zm-91-10q-14-30-24.5-69T347-336H204q29 57 77 97.5T389-181Zm182 0q60-17 108-57.5t77-97.5H613q-7 47-17.5 86T571-181ZM177-408h161q-2-19-2.5-37.5T335-482q0-18 .5-35.5T338-552H177q-5 19-7 36.5t-2 35.5q0 18 2 35.5t7 36.5Zm234 0h138q2-20 2.5-37.5t.5-34.5q0-17-.5-35t-2.5-37H411q-2 19-2.5 37t-.5 35q0 17 .5 35t2.5 37Zm211 0h161q5-19 7-36.5t2-35.5q0-18-2-36t-7-36H622q2 19 2.5 37.5t.5 36.5q0 18-.5 35.5T622-408Zm-9-216h143q-29-57-77-97.5T571-779q14 30 24.5 69t17.5 86Zm-193 0h120q-9-55-26-101.5T480-789q-17 17-34 63.5T420-624Zm-216 0h143q7-47 17.5-86t24.5-69q-60 17-108 57.5T204-624Z"/></svg>
      <span>Semua Bank Data TI</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['jenis_bank_data' => 'sdm', 'page' => null]) }}" class="px-3.5 py-2 rounded-xl font-medium border transition flex items-center gap-1.5 shrink-0 {{ $currentBankData === 'sdm' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-surface text-inksub border-line hover:text-blue-600 hover:border-blue-300' }}">
      <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M378-522q-42-42-42-102t42-102q42-42 102-42t102 42q42 42 42 102t-42 102q-42 42-102 42t-102-42ZM192-192v-96q0-23 12.5-43.5T239-366q55-32 116.29-49 61.29-17 124.5-17t124.71 17Q666-398 721-366q22 13 34.5 34t12.5 44v96H192Zm72-72h432v-24q0-5.18-3.03-9.41-3.02-4.24-7.97-6.59-46-28-98-42t-107-14q-55 0-107 14t-98 42q-5 4-8 7.72-3 3.73-3 8.28v24Zm267-309.21q21-21.21 21-51T530.79-675q-21.21-21-51-21T429-674.79q-21 21.21-21 51T429.21-573q21.21 21 51 21T531-573.21ZM480-624Zm0 360Z"/></svg>
      <span>SDM TI</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['jenis_bank_data' => 'infrastruktur', 'page' => null]) }}" class="px-3.5 py-2 rounded-xl font-medium border transition flex items-center gap-1.5 shrink-0 {{ $currentBankData === 'infrastruktur' ? 'bg-amber-600 text-white border-amber-600 shadow-sm' : 'bg-surface text-inksub border-line hover:text-amber-600 hover:border-amber-300' }}">
      <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M48-144v-72h864v72H48Zm120-120q-29.7 0-50.85-21.15Q96-306.3 96-336v-408q0-29.7 21.15-50.85Q138.3-816 168-816h624q29.7 0 50.85 21.15Q864-773.7 864-744v408q0 29.7-21.15 50.85Q821.7-264 792-264H168Zm0-72h624v-408H168v408Zm0 0v-408 408Z"/></svg>
      <span>Infrastruktur TI</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['jenis_bank_data' => 'software', 'page' => null]) }}" class="px-3.5 py-2 rounded-xl font-medium border transition flex items-center gap-1.5 shrink-0 {{ $currentBankData === 'software' ? 'bg-purple-600 text-white border-purple-600 shadow-sm' : 'bg-surface text-inksub border-line hover:text-purple-600 hover:border-purple-300' }}">
      <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M336-240 96-480l240-240 51 51-189 189 189 189-51 51Zm288 0-51-51 189-189-189-189 51-51 240 240-240 240Z"/></svg>
      <span>Software & Sistem</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['jenis_bank_data' => 'dokumentasi', 'page' => null]) }}" class="px-3.5 py-2 rounded-xl font-medium border transition flex items-center gap-1.5 shrink-0 {{ $currentBankData === 'dokumentasi' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-surface text-inksub border-line hover:text-emerald-600 hover:border-emerald-300' }}">
      <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M288-96q-33 0-52.5-19.5T216-168v-624q0-33 19.5-52.5T288-864h210.37q13.63 0 26.63 5 13 5 24 16l174 174q11 11 16 23.89t5 27.11v450q0 33-19.5 52.5T672-96H288Zm144-696H288v624h384v-408H540q-45 0-76.5-31.5T432-684v-108Zm72 6v102.48q0 14.52 10.35 25.02T540-648h102L504-786ZM396-240q-15.3 0-25.65-10.29Q360-260.58 360-275.79t10.35-25.71Q380.7-312 396-312h96q15.3 0 25.65 10.29Q528-291.42 528-276.21t-10.35 25.71Q507.3-240 492-240h-96Zm0-144q-15.3 0-25.65-10.29Q360-404.58 360-419.79t10.35-25.71Q380.7-456 396-456h168q15.3 0 25.65 10.29Q600-435.42 600-420.21t-10.35 25.71Q579.3-384 564-384H396Z"/></svg>
      <span>Dokumentasi TI</span>
    </a>
    <a href="{{ request()->fullUrlWithQuery(['jenis_bank_data' => 'troubleshooting', 'page' => null]) }}" class="px-3.5 py-2 rounded-xl font-medium border transition flex items-center gap-1.5 shrink-0 {{ $currentBankData === 'troubleshooting' ? 'bg-brand text-white border-brand shadow-sm' : 'bg-surface text-inksub border-line hover:text-brand hover:border-brand/40' }}">
      <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M748-144 531-361l68-68 217 217-68 68Zm-536 0-68-68 268-268-64-64-38 38-52-52v70l-26 26-112-112 26-26h70l-36-37 144-144q17-17 38.5-26t45.5-9q24 0 45.5 9t38.5 26l-87 86 47 47-36 36 64 64 83-83q-5-13-8-26t-3-27q0-55 38.5-93.5T684-816q14 0 27 3t26 8l-87 87 68 68 87-87q6 12 8.5 25.5T816-684q0 55-38.5 93T684-553q-14 0-27-2.5t-26-8.5L212-144Z"/></svg>
      <span>Solusi & Troubleshooting</span>
    </a>
  </div>

  <!-- FILTER & SEARCH BAR -->
  <div class="bg-surface border border-line rounded-2xl p-3.5 shadow-sm">
    <form action="{{ route('knowledge.index') }}" method="GET" class="flex flex-wrap xl:flex-nowrap items-center gap-2.5">
      
      <!-- SEARCH INPUT (FLEXIBLE WIDTH) -->
      <div class="relative flex-1 min-w-[200px]">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari solusi atau kata kunci..." class="w-full pl-9 pr-3 py-2 text-[13px] bg-base rounded-xl border border-line focus:outline-none focus:ring-2 focus:ring-brand/30">
      </div>

      <!-- BANK DATA TYPE FILTER -->
      <div class="relative">
        <select name="jenis_bank_data" onchange="this.form.submit()" class="appearance-none w-full sm:w-[165px] shrink-0 text-[13px] bg-base border border-line rounded-xl px-2.5 py-2 pr-8 text-ink focus:outline-none focus:ring-2 focus:ring-brand/30 font-medium truncate">
          <option value="all" {{ request('jenis_bank_data') == 'all' ? 'selected' : '' }}>Semua Tipe Bank Data</option>
          <option value="sdm" {{ request('jenis_bank_data') == 'sdm' ? 'selected' : '' }}>SDM TI</option>
          <option value="infrastruktur" {{ request('jenis_bank_data') == 'infrastruktur' ? 'selected' : '' }}>Infrastruktur TI</option>
          <option value="software" {{ request('jenis_bank_data') == 'software' ? 'selected' : '' }}>Software TI</option>
          <option value="dokumentasi" {{ request('jenis_bank_data') == 'dokumentasi' ? 'selected' : '' }}>Dokumentasi TI</option>
          <option value="troubleshooting" {{ request('jenis_bank_data') == 'troubleshooting' ? 'selected' : '' }}>Solusi & Troubleshooting</option>
        </select>
        <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
      </div>

      <!-- CATEGORY FILTER -->
      <div class="relative">
        <select name="category_id" onchange="this.form.submit()" class="appearance-none w-full sm:w-[150px] shrink-0 text-[13px] bg-base border border-line rounded-xl px-2.5 py-2 pr-8 text-ink focus:outline-none focus:ring-2 focus:ring-brand/30 truncate">
          <option value="all">Semua kategori</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" title="{{ $cat->nama }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ \Illuminate\Support\Str::limit($cat->nama, 40) }}</option>
          @endforeach
        </select>
        <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
      </div>

      <!-- APP FILTER -->
      <div class="relative">
        <select name="app_id" onchange="this.form.submit()" class="appearance-none w-full sm:w-[150px] shrink-0 text-[13px] bg-base border border-line rounded-xl px-2.5 py-2 pr-8 text-ink focus:outline-none focus:ring-2 focus:ring-brand/30 truncate">
          <option value="all">Semua apps</option>
          @foreach($apps as $app)
            <option value="{{ $app->id }}" title="{{ $app->nama }}" {{ request('app_id') == $app->id ? 'selected' : '' }}>{{ \Illuminate\Support\Str::limit($app->nama, 40) }}</option>
          @endforeach
        </select>
        <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
      </div>

      <!-- STATUS FILTER (Hanya untuk Admin/Supervisi/PIC) -->
      <div class="relative">
        <select name="status" onchange="this.form.submit()" class="appearance-none w-full sm:w-[120px] shrink-0 text-[13px] bg-base border border-line rounded-xl px-2.5 py-2 pr-8 text-ink focus:outline-none focus:ring-2 focus:ring-brand/30 truncate">
          <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
          <option value="published" {{ request('status', 'published') == 'published' ? 'selected' : '' }}>Published</option>
          <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
          <option value="pending_review" {{ request('status') == 'pending_review' ? 'selected' : '' }}>Perlu Direview</option>
          <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
        </select>
        <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
      </div>

      <!-- RESET FILTER BUTTON -->
      @if(request()->filled('search') || (request()->filled('jenis_bank_data') && request('jenis_bank_data') !== 'all') || (request()->filled('category_id') && request('category_id') !== 'all') || (request()->filled('app_id') && request('app_id') !== 'all') || (request()->filled('status') && request('status') !== 'all' && request('status') !== 'published') || (request()->filled('sort') && request('sort') !== 'helpful'))
        <a href="{{ route('knowledge.index') }}" title="Bersihkan semua filter" class="shrink-0 whitespace-nowrap flex items-center gap-1.5 text-[12.5px] text-crit font-medium px-2.5 py-2 bg-critsoft/70 hover:bg-critsoft rounded-xl transition border border-critsoft">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
          <span>Reset</span>
        </a>
      @else
        <a href="{{ route('knowledge.index') }}" title="Reset filter ke kondisi awal" class="shrink-0 whitespace-nowrap flex items-center gap-1.5 text-[12.5px] text-inksub hover:text-ink font-medium px-2.5 py-2 rounded-xl hover:bg-base border border-transparent transition">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
          <span>Reset</span>
        </a>
      @endif

      <!-- SORT DROPDOWN RIGHT -->
      <div class="flex items-center gap-1.5 text-[13px] text-inksub shrink-0 whitespace-nowrap pl-1 border-l border-line">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 16 4 4 4-4"/><path d="M7 20V4"/><path d="M11 4h10"/><path d="M11 8h7"/><path d="M11 12h4"/></svg>
        <span>Urutkan:</span>
        <select name="sort" onchange="this.form.submit()" class="text-[13px] font-medium bg-transparent border-0 text-ink focus:outline-none cursor-pointer pr-1">
          <option value="helpful" {{ request('sort') == 'helpful' ? 'selected' : '' }}>Paling membantu</option>
          <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Terbaru</option>
          <option value="views" {{ request('sort') == 'views' ? 'selected' : '' }}>Paling banyak dilihat</option>
        </select>
      </div>

    </form>
  </div>

  <!-- ARTICLE CARDS GRID (2 COLUMNS) -->
  <div class="grid grid-cols-2 gap-5">
    @forelse($articles as $article)
    <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm hover:border-brand/40 transition flex flex-col justify-between group cursor-pointer" @click="viewDetail('{{ $article->id }}')">
      <div>
        <!-- TOP ROW: BANK DATA BADGE & STATUS BADGE & VIEWS COUNT -->
        <div class="flex items-center justify-between mb-3 gap-2">
          <div class="flex items-center gap-2 flex-wrap">
            <!-- BANK DATA TYPE BADGE -->
            <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium border flex items-center gap-1.5 shrink-0 {{ $article->jenis_bank_data_badge_class }}">
              {!! $article->jenis_bank_data_svg !!}
              <span>{{ $article->jenis_bank_data_label }}</span>
            </span>

            @php
              $statusBadge = match($article->status) {
                'published' => 'bg-successsoft text-success',
                'draft' => 'bg-base text-inksub border border-line',
                'pending_review' => 'bg-warnsoft text-warn font-semibold',
                'rejected' => 'bg-critsoft text-crit font-semibold',
                default => 'bg-base text-inksub',
              };
              $statusText = match($article->status) {
                'published' => 'Published',
                'draft' => 'Draft',
                'pending_review' => 'Perlu Direview',
                'rejected' => 'Ditolak',
                default => $article->status,
              };
            @endphp
            <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium capitalize shrink-0 {{ $statusBadge }}">
              {{ $statusText }}
            </span>
          </div>

          <span class="text-[12px] text-inksub flex items-center gap-1 shrink-0">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            {{ $article->views_count }} dilihat
          </span>
        </div>

        <!-- TITLE -->
        <h3 class="font-display font-semibold text-[15px] text-ink group-hover:text-brand transition leading-snug mb-1.5 break-words [overflow-wrap:anywhere]">
          {{ $article->title }}
        </h3>

        <!-- SUMMARY PREVIEW -->
        <p class="text-[13px] text-inksub line-clamp-2 leading-relaxed mb-4 break-words [overflow-wrap:anywhere]">
          {{ $article->summary ?? Str::limit(strip_tags($article->content), 120) }}
        </p>
      </div>

      <div>
        <!-- TAG PILLS (APP & CATEGORY & TAGS) -->
        <div class="flex items-center gap-1.5 flex-wrap mb-4">
          @if($article->app)
            <span class="px-2.5 py-1 bg-base text-inksub rounded-lg text-[11.5px] font-medium border border-line/60 max-w-[200px] truncate" title="{{ $article->app->nama }}">
              {{ $article->app->nama }}
            </span>
          @endif

          @if($article->category)
            <span class="px-2.5 py-1 bg-brandsoft text-brand rounded-lg text-[11.5px] font-medium">
              {{ $article->category->nama }}
            </span>
          @endif

          @foreach($article->tags_array as $tag)
            <span class="px-2.5 py-1 bg-base text-inksub rounded-lg text-[11.5px] font-medium">
              {{ $tag }}
            </span>
          @endforeach
        </div>

        <!-- BOTTOM ROW: AUTHOR & RELATIVE TIME & EDIT ACTION -->
        <div class="flex items-center justify-between pt-3 border-t border-line/60 text-[12px] text-inksub">
          <div class="flex items-center gap-1.5">
            <span class="font-medium text-ink">{{ $article->user->nama ?? 'Petugas' }}</span>
            <span>•</span>
            <span>{{ $article->created_at ? $article->created_at->diffForHumans() : '-' }}</span>
          </div>

          <!-- ACTION BUTTONS: EDIT & DELETE -->
          <div class="flex items-center gap-3 text-[12.5px]" @click.stop>
            @if(auth()->user()?->role === 'admin' || auth()->id() === $article->user_id || auth()->user()?->role === 'supervisi')
              <button type="button" @click="editArticle({{ json_encode($article) }})" class="text-brand hover:underline font-medium flex items-center gap-1">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                <span>Edit</span>
              </button>
            @endif

            @if(auth()->user()?->role === 'admin' || auth()->id() === $article->user_id)
              <form action="{{ route('knowledge.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel \'{{ addslashes($article->title) }}\'?');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-crit hover:underline font-medium flex items-center gap-1">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                  <span>Hapus</span>
                </button>
              </form>
            @endif
          </div>
        </div>
      </div>
    </div>
    @empty
    <div class="col-span-2 bg-surface border border-line rounded-2xl p-12 text-center text-inksub">
      <svg class="mx-auto text-inksub/40 mb-3" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
      <div class="font-medium text-[15px] text-ink">Tidak ada data artikel atau bank data TI</div>
      <p class="text-[13px] mt-1">Coba sesuaikan filter atau klik "Tulis Artikel / Bank Data" untuk menambahkan entry baru.</p>
    </div>
    @endforelse
  </div>

  <!-- PAGINATION FOOTER -->
  <div class="pt-2">
    {{ $articles->links() }}
  </div>

  <!-- MODAL: FORM TULIS / EDIT ARTIKEL -->
  <div x-show="openModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-navy/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div @click.outside="openModal = false" class="bg-surface border border-line rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden">
      
      <!-- MODAL HEADER -->
      <div class="px-6 py-4 border-b border-line flex items-center justify-between bg-base/50">
        <h3 class="font-display font-semibold text-[16px] text-ink" x-text="modalTitle"></h3>
        <button type="button" @click="openModal = false" class="text-inksub hover:text-ink transition">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
      </div>

      <!-- FORM BODY -->
      <form :action="formUrl" method="POST" class="p-6 space-y-4">
        @csrf
        <template x-if="isEdit">
          <input type="hidden" name="_method" value="PUT">
        </template>

        <!-- JUDUL ARTIKEL -->
        <div>
          <label class="block text-[12.5px] font-medium text-ink mb-1">Judul Artikel / Bank Data TI <span class="text-crit">*</span></label>
          <input type="text" name="title" x-model="articleData.title" required placeholder="Contoh: Dokumentasi Topologi Server & Network Core 2026" class="w-full text-[13px] bg-base rounded-xl border border-line px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand/30">
        </div>

        <!-- ROW: JENIS BANK DATA TI & APLIKASI -->
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-[12.5px] font-medium text-ink mb-1">Jenis Bank Data TI <span class="text-crit">*</span></label>
            <div class="relative">
              <select name="jenis_bank_data" x-model="articleData.jenis_bank_data" required class="appearance-none w-full text-[13px] bg-base rounded-xl border border-line px-3 py-2.5 pr-8 focus:outline-none focus:ring-2 focus:ring-brand/30 font-medium">
                <option value="troubleshooting">Solusi & Troubleshooting</option>
                <option value="sdm">SDM TI (Tim, Skill & Contact Officer)</option>
                <option value="infrastruktur">Infrastruktur TI (Server, Network & Hardware)</option>
                <option value="software">Software TI (Lisensi, App & Schema DB)</option>
                <option value="dokumentasi">Dokumentasi TI (SOP, Manual & Audit)</option>
              </select>
              <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
            </div>  
          </div>

          <div>
            <label class="block text-[12.5px] font-medium text-ink mb-1">Terkait Aplikasi</label>
            <div class="relative">
              <select name="apps_id" x-model="articleData.apps_id" class="appearance-none w-full text-[13px] bg-base rounded-xl border border-line px-3 py-2.5 pr-8 focus:outline-none focus:ring-2 focus:ring-brand/30">
                <option value="">-- Pilih Aplikasi (Opsional) --</option>
                @foreach($apps as $app)
                  <option value="{{ $app->id }}" title="{{ $app->nama }}">{{ \Illuminate\Support\Str::limit($app->nama, 45) }}</option>
                @endforeach
              </select>
              <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
            </div>  
          </div>
        </div>

        <!-- ROW: KATEGORI MASALAH & TAGS -->
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-[12.5px] font-medium text-ink mb-1">Kategori Masalah / Topik</label>
            <div class="relative">
              <select name="trouble_category_id" x-model="articleData.trouble_category_id" class="appearance-none w-full text-[13px] bg-base rounded-xl border border-line px-3 py-2.5 pr-8 focus:outline-none focus:ring-2 focus:ring-brand/30">
                <option value="">-- Pilih Kategori (Opsional) --</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" title="{{ $cat->nama }}">{{ \Illuminate\Support\Str::limit($cat->nama, 45) }}</option>
                @endforeach
              </select>
              <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
            </div>
          </div>

          <div>
            <label class="block text-[12.5px] font-medium text-ink mb-1">Tags / Kata Kunci <span class="text-inksub font-normal">(Pisahkan koma)</span></label>
            <input type="text" name="tags" x-model="articleData.tags" placeholder="Network, Cisco, IP, Core" class="w-full text-[13px] bg-base rounded-xl border border-line px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand/30">
          </div>
        </div>

        <!-- RINGKASAN SINGKAT -->
        <div>
          <label class="block text-[12.5px] font-medium text-ink mb-1">Ringkasan / Abstrak</label>
          <textarea name="summary" x-model="articleData.summary" rows="2" placeholder="Garis besar isi bank data atau solusi..." class="w-full text-[13px] bg-base rounded-xl border border-line p-3 focus:outline-none focus:ring-2 focus:ring-brand/30"></textarea>
        </div>

        <!-- LANGKAH-LANGKAH PENYELESAIAN / KONTEN LENGKAP -->
        <div>
          <label class="block text-[12.5px] font-medium text-ink mb-1">Rincian / Konten Dokumentasi Lengkap <span class="text-crit">*</span></label>
          <textarea name="content" x-model="articleData.content" rows="6" required placeholder="Tuliskan dokumentasi teknis, langkah penanganan, spesifikasi, atau daftar data lengkap..." class="w-full text-[13px] bg-base rounded-xl border border-line p-3 focus:outline-none focus:ring-2 focus:ring-brand/30"></textarea>
        </div>

        <!-- MODAL FOOTER BUTTONS -->
        <div class="pt-3 border-t border-line flex items-center justify-between">
          <button type="button" @click="openModal = false" class="px-4 py-2 text-[13px] border border-line rounded-xl text-inksub hover:bg-base transition">
            Batal
          </button>

          <div class="flex items-center gap-2">
            <button type="submit" name="action" value="draft" class="px-4 py-2 text-[13px] font-medium border border-line rounded-xl text-ink bg-base hover:bg-line transition">
              Simpan Draft
            </button>

            @if(in_array(auth()->user()?->role, ['admin', 'supervisi']))
              <button type="submit" name="action" value="publish" class="px-4 py-2 text-[13px] font-medium bg-brand text-white rounded-xl hover:bg-brand/90 transition shadow-sm">
                Publikasikan Langsung
              </button>
            @else
              <button type="submit" name="action" value="submit" class="px-4 py-2 text-[13px] font-medium bg-brand text-white rounded-xl hover:bg-brand/90 transition shadow-sm">
                Kirim untuk Direview
              </button>
            @endif
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: DETAIL READING ARTIKEL / BANK DATA TI -->
  <div x-show="openDetailModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-navy/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div @click.outside="openDetailModal = false" class="bg-surface border border-line rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
      
      <template x-if="selectedArticle">
        <div class="flex flex-col h-full overflow-hidden">
          <!-- DETAIL HEADER -->
          <div class="p-6 border-b border-line bg-base/40 shrink-0">
            <div class="flex items-center justify-between mb-2">
              <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium border flex items-center gap-1.5" :class="selectedArticle.jenis_bank_data_badge_class">
                  <span x-html="selectedArticle.jenis_bank_data_svg"></span>
                  <span x-text="selectedArticle.jenis_bank_data_label"></span>
                </span>

                <span class="px-2.5 py-0.5 rounded-full text-[11.5px] font-medium bg-brandsoft text-brand" x-text="selectedArticle.category_name || selectedArticle.app_name || 'Pengetahuan Umum'"></span>
              </div>
              <button type="button" @click="openDetailModal = false" class="text-inksub hover:text-ink transition">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
              </button>
            </div>
            <h2 class="font-display font-bold text-[18px] text-ink leading-snug break-words [overflow-wrap:anywhere]" x-text="selectedArticle.title"></h2>
            <div class="flex items-center gap-3 text-[12px] text-inksub mt-2">
              <span>Penulis: <strong class="text-ink" x-text="selectedArticle.author_name"></strong></span>
              <span>•</span>
              <span x-text="selectedArticle.created_at_human"></span>
              <span>•</span>
              <span x-text="selectedArticle.views_count + ' dilihat'"></span>
            </div>
          </div>

          <!-- DETAIL CONTENT BODY -->
          <div class="p-6 overflow-y-auto overflow-x-hidden space-y-4 flex-1 [scrollbar-width:thin] [scrollbar-color:#e2e8f0_transparent] [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-200 [&::-webkit-scrollbar-thumb]:rounded-full">
            <template x-if="selectedArticle.summary">
              <div class="p-3.5 bg-brandsoft/40 border border-brand/20 rounded-xl text-[13px] text-ink italic leading-relaxed break-words [overflow-wrap:anywhere]">
                "<span x-text="selectedArticle.summary"></span>"
              </div>
            </template>

            <div class="text-[13.5px] text-ink leading-relaxed whitespace-pre-line font-body break-words [overflow-wrap:anywhere]" x-text="selectedArticle.content"></div>

            <template x-if="selectedArticle.tags && selectedArticle.tags.length > 0">
              <div class="pt-3 flex items-center gap-1.5 flex-wrap">
                <span class="text-[12px] text-inksub font-medium">Tags:</span>
                <template x-for="t in selectedArticle.tags" :key="t">
                  <span class="px-2.5 py-1 bg-base text-inksub rounded-lg text-[11.5px] font-medium" x-text="t"></span>
                </template>
              </div>
            </template>
          </div>

          <!-- DETAIL FOOTER (HELPFUL RATING) -->
          <div class="p-4 border-t border-line bg-base/50 flex items-center justify-between shrink-0">
            <div class="text-[12.5px] text-inksub flex items-center gap-2">
              <span>Apakah artikel ini membantu?</span>
              <button type="button" @click="markHelpful(selectedArticle.id)" class="flex items-center gap-1.5 bg-surface border border-line px-3 py-1.5 rounded-xl hover:border-brand/40 text-brand font-medium text-[12px] transition shadow-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>
                <span>Ya (<span x-text="selectedArticle.helpful_count"></span>)</span>
              </button>
            </div>

            <div class="flex items-center gap-2">
              <template x-if="String(selectedArticle.user_id) === '{{ auth()->id() }}'">
                <form :action="'/knowledge/' + selectedArticle.id" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');" class="inline">
                  @csrf
                  <input type="hidden" name="_method" value="DELETE">
                  <button type="submit" class="px-3.5 py-2 text-[12.5px] bg-critsoft text-crit border border-crit/20 hover:bg-critsoft/80 rounded-xl font-medium transition flex items-center gap-1.5">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    <span>Hapus Artikel</span>
                  </button>
                </form>
              </template>
              <button type="button" @click="openDetailModal = false" class="px-4 py-2 text-[13px] border border-line rounded-xl text-ink bg-surface hover:bg-base font-medium transition">
                Tutup
              </button>
            </div>
          </div>
        </div>
      </template>

    </div>
  </div>

</div>
@endsection
