@extends('layouts.app')

@section('title', 'Master Data — Aplikasi Ticketing')

@section('content')
<div class="space-y-5" x-data="masterData('{{ $activeTab }}')">

    <!-- TAB NAVIGATION -->
    <div class="flex gap-1 bg-surface border border-line rounded-xl p-1.5 w-fit shadow-sm overflow-x-auto">
        <button @click="activeTab = 'departments'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-[13px] font-medium transition-all whitespace-nowrap"
            :class="activeTab === 'departments' ? 'bg-brand text-white shadow-sm' : 'text-inksub hover:text-ink hover:bg-base'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
            </svg> Departemen
            <span class="text-[11px] px-1.5 py-0.5 rounded-full" :class="activeTab === 'departments' ? 'bg-white/20' : 'bg-base text-inksub'">{{ $departments->count() }}</span>
        </button>
        <button @click="activeTab = 'users'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-[13px] font-medium transition-all whitespace-nowrap"
            :class="activeTab === 'users' ? 'bg-brand text-white shadow-sm' : 'text-inksub hover:text-ink hover:bg-base'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg> Pengguna
            <span class="text-[11px] px-1.5 py-0.5 rounded-full" :class="activeTab === 'users' ? 'bg-white/20' : 'bg-base text-inksub'">{{ $users->count() }}</span>
        </button>
        <button @click="activeTab = 'apps'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-[13px] font-medium transition-all whitespace-nowrap"
            :class="activeTab === 'apps' ? 'bg-brand text-white shadow-sm' : 'text-inksub hover:text-ink hover:bg-base'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
            </svg> Aplikasi
            <span class="text-[11px] px-1.5 py-0.5 rounded-full" :class="activeTab === 'apps' ? 'bg-white/20' : 'bg-base text-inksub'">{{ $apps->count() }}</span>
        </button>
        <button @click="activeTab = 'features'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-[13px] font-medium transition-all whitespace-nowrap"
            :class="activeTab === 'features' ? 'bg-brand text-white shadow-sm' : 'text-inksub hover:text-ink hover:bg-base'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
            </svg> Fitur
            <span class="text-[11px] px-1.5 py-0.5 rounded-full" :class="activeTab === 'features' ? 'bg-white/20' : 'bg-base text-inksub'">{{ $features->count() }}</span>
        </button>
        <button @click="activeTab = 'categories'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-[13px] font-medium transition-all whitespace-nowrap"
            :class="activeTab === 'categories' ? 'bg-brand text-white shadow-sm' : 'text-inksub hover:text-ink hover:bg-base'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg> Kategori
            <span class="text-[11px] px-1.5 py-0.5 rounded-full" :class="activeTab === 'categories' ? 'bg-white/20' : 'bg-base text-inksub'">{{ $categories->count() }}</span>
        </button>
        <button @click="activeTab = 'sla'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-[13px] font-medium transition-all whitespace-nowrap"
            :class="activeTab === 'sla' ? 'bg-brand text-white shadow-sm' : 'text-inksub hover:text-ink hover:bg-base'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg> SLA Policy
            <span class="text-[11px] px-1.5 py-0.5 rounded-full" :class="activeTab === 'sla' ? 'bg-white/20' : 'bg-base text-inksub'">{{ $slaPolicies->count() }}</span>
        </button>
        <button @click="activeTab = 'pics'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-[13px] font-medium transition-all whitespace-nowrap"
            :class="activeTab === 'pics' ? 'bg-brand text-white shadow-sm' : 'text-inksub hover:text-ink hover:bg-base'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 21H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2Z" />
            </svg>PIC
            <span class="text-[11px] px-1.5 py-0.5 rounded-full" :class="activeTab === 'pics' ? 'bg-white/20' : 'bg-base text-inksub'">{{ $pics->count() }}</span>
        </button>
    </div>

    <!-- TABS CONTENT PARTIALS -->
    @include('master-data.tabs.departments')
    @include('master-data.tabs.users')
    @include('master-data.tabs.apps')
    @include('master-data.tabs.features')
    @include('master-data.tabs.categories')
    @include('master-data.tabs.sla')
    @include('master-data.tabs.pics')

    <!-- MASTER DATA MODALS PARTIAL -->
    @include('master-data.tabs.modals')

    <!-- TOAST NOTIFICATION FOR AJAX ACTIONS -->
    <div x-show="showToast" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-6 right-6 bg-navy text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 text-[13px] z-50">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1E8A5F" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span x-text="toastMessage"></span>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/master-data.js') }}"></script>
@endpush
