<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal Pelaporan Tiket Kendala — Support & Helpdesk System</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          ink: '#1A2233',
          inksub: '#5B6472',
          surface: '#FFFFFF',
          base: '#F3F5F8',
          line: '#E4E7EC',
          navy: '#141B2B',
          navy2: '#212B41',
          brand: '#2D5DAA',
          brandsoft: '#EAF0FB',
          success: '#1E8A5F',
          successsoft: '#E8F5EF',
          warn: '#B8791C',
          warnsoft: '#FBF1E1',
          crit: '#C1382E',
          critsoft: '#FBEAE8',
        },
        fontFamily: {
          display: ['"Space Grotesk"', 'sans-serif'],
          body: ['"IBM Plex Sans"', 'sans-serif'],
          mono: ['"IBM Plex Mono"', 'monospace'],
        },
      }
    }
  }
</script>
</head>
<body class="bg-base text-ink font-body min-h-screen flex flex-col justify-between overflow-y-auto" x-data="publicTicketPortal()">

  <!-- FLOATING CUSTOM TOAST NOTIFICATION -->
  <div x-show="toast.show" 
       x-transition:enter="transition ease-out duration-300 transform"
       x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
       x-transition:enter-end="opacity-100 translate-y-0 scale-100"
       x-transition:leave="transition ease-in duration-200 transform"
       x-transition:leave-start="opacity-100 translate-y-0 scale-100"
       x-transition:leave-end="opacity-0 -translate-y-4 scale-95"
       x-cloak
       class="fixed top-6 right-6 z-50 max-w-md w-full px-4 py-3.5 rounded-2xl shadow-2xl border flex items-center justify-between gap-3 backdrop-blur-md transition-all"
       :class="{
         'bg-surface/95 border-emerald-500/30 text-emerald-950 shadow-emerald-500/10': toast.type === 'success',
         'bg-surface/95 border-rose-500/30 text-rose-950 shadow-rose-500/10': toast.type === 'error',
         'bg-surface/95 border-amber-500/30 text-amber-950 shadow-amber-500/10': toast.type === 'warning',
         'bg-surface/95 border-brand/30 text-ink shadow-brand/10': toast.type === 'info'
       }">
    <div class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 font-bold text-base shadow-sm"
           :class="{
             'bg-emerald-100 text-emerald-600': toast.type === 'success',
             'bg-rose-100 text-rose-600': toast.type === 'error',
             'bg-amber-100 text-amber-600': toast.type === 'warning',
             'bg-brandsoft text-brand': toast.type === 'info'
           }">
        <template x-if="toast.type === 'success'"><span>✓</span></template>
        <template x-if="toast.type === 'error'"><span>✕</span></template>
        <template x-if="toast.type === 'warning'"><span>⚠</span></template>
        <template x-if="toast.type === 'info'"><span>ℹ</span></template>
      </div>
      <div class="text-[13px] font-semibold leading-snug" x-text="toast.message"></div>
    </div>
    <button type="button" @click="toast.show = false" class="text-inksub hover:text-ink text-xs font-bold p-1 rounded-lg hover:bg-black/5 transition shrink-0">✕</button>
  </div>

  <!-- HEADER BRANDING & NAVIGATION TABS -->
  <header class="bg-navy text-white border-b border-white/10 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
      
      <!-- LOGO & BRAND -->
      <div class="flex items-center gap-3 cursor-pointer shrink-0" @click="activeTab = 'beranda'">
        <div class="w-9 h-9 rounded-xl bg-brand flex items-center justify-center font-display font-bold text-lg text-white shadow-sm shrink-0">T</div>
        <div class="flex flex-col justify-center">
          <span class="font-display font-bold tracking-tight text-[15px] sm:text-[16px] leading-snug block text-white whitespace-nowrap">Aplikasi Ticketing</span>
          <span class="text-[11px] text-white/60 leading-tight block whitespace-nowrap hidden sm:block">Portal Support & Helpdesk</span>
        </div>
      </div>

      <!-- CENTER TAB NAVIGATION -->
      <nav class="hidden md:flex items-center gap-1 bg-white/5 p-1 rounded-xl border border-white/10 text-[12.5px] font-medium shrink-0">
        <button @click="activeTab = 'beranda'" 
                :class="activeTab === 'beranda' ? 'bg-brand text-white font-semibold shadow-sm' : 'text-white/70 hover:text-white hover:bg-white/10'"
                class="px-3.5 py-1.5 rounded-lg transition duration-150 flex items-center gap-1.5 whitespace-nowrap shrink-0">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          <span>Beranda</span>
        </button>
        
        <button @click="activeTab = 'buat-tiket'" 
                :class="activeTab === 'buat-tiket' ? 'bg-brand text-white font-semibold shadow-sm' : 'text-white/70 hover:text-white hover:bg-white/10'"
                class="px-3.5 py-1.5 rounded-lg transition duration-150 flex items-center gap-1.5 whitespace-nowrap shrink-0">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          <span>Buat Tiket</span>
        </button>

        <button @click="activeTab = 'cek-status'" 
                :class="activeTab === 'cek-status' ? 'bg-brand text-white font-semibold shadow-sm' : 'text-white/70 hover:text-white hover:bg-white/10'"
                class="px-3.5 py-1.5 rounded-lg transition duration-150 flex items-center gap-1.5 whitespace-nowrap shrink-0">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <span>Cek Status</span>
        </button>

        <button @click="activeTab = 'riwayat'" 
                :class="activeTab === 'riwayat' ? 'bg-brand text-white font-semibold shadow-sm' : 'text-white/70 hover:text-white hover:bg-white/10'"
                class="px-3.5 py-1.5 rounded-lg transition duration-150 flex items-center gap-1.5 whitespace-nowrap shrink-0">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span>Riwayat Tiket</span>
        </button>

        <button @click="activeTab = 'chatbot'; if(chatbotState.messages.length === 0) initChatbot();" 
                :class="activeTab === 'chatbot' ? 'bg-amber-500 text-white font-bold shadow-sm' : 'text-amber-300 hover:text-white hover:bg-white/10 font-medium'"
                class="px-3.5 py-1.5 rounded-lg transition duration-150 flex items-center gap-1.5 whitespace-nowrap shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="24px" fill="CurrentColor"><path d="M160-360q-50 0-85-35t-35-85q0-50 35-85t85-35v-80q0-33 23.5-56.5T240-760h120q0-50 35-85t85-35q50 0 85 35t35 85h120q33 0 56.5 23.5T800-680v80q50 0 85 35t35 85q0 50-35 85t-85 35v160q0 33-23.5 56.5T720-120H240q-33 0-56.5-23.5T160-200v-160Zm242.5-97.5Q420-475 420-500t-17.5-42.5Q385-560 360-560t-42.5 17.5Q300-525 300-500t17.5 42.5Q335-440 360-440t42.5-17.5Zm240 0Q660-475 660-500t-17.5-42.5Q625-560 600-560t-42.5 17.5Q540-525 540-500t17.5 42.5Q575-440 600-440t42.5-17.5ZM320-280h320v-80H320v80Zm-80 80h480v-480H240v480Zm240-240Z"/></svg>
          <span>Chatbot AI Support</span>
        </button>
      </nav>

      <!-- RIGHT LOGIN BUTTON -->
      <div class="shrink-0">
        @auth
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white text-[12.5px] px-3.5 py-1.5 rounded-lg transition border border-white/15 font-medium whitespace-nowrap">
          <span>Ke Dashboard Admin</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        @else
        <a href="{{ route('login') }}" class="flex items-center gap-2 bg-brand hover:bg-brand/90 text-white text-[12.5px] px-4 py-1.5 rounded-lg transition font-medium shadow-sm whitespace-nowrap">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <span>Login Staff / Admin</span>
        </a>
        @endauth
      </div>
    </div>

    <!-- MOBILE TABS -->
    <div class="md:hidden flex border-t border-white/10 bg-navy2 px-4 py-2 gap-1.5 overflow-x-auto text-[12px] no-scrollbar">
      <button @click="activeTab = 'beranda'" :class="activeTab === 'beranda' ? 'bg-brand text-white font-semibold' : 'text-white/70'" class="px-3 py-1 rounded-md shrink-0 whitespace-nowrap">Beranda</button>
      <button @click="activeTab = 'buat-tiket'" :class="activeTab === 'buat-tiket' ? 'bg-brand text-white font-semibold' : 'text-white/70'" class="px-3 py-1 rounded-md shrink-0 whitespace-nowrap">Buat Tiket</button>
      <button @click="activeTab = 'cek-status'" :class="activeTab === 'cek-status' ? 'bg-brand text-white font-semibold' : 'text-white/70'" class="px-3 py-1 rounded-md shrink-0 whitespace-nowrap">Cek Status</button>
      <button @click="activeTab = 'riwayat'" :class="activeTab === 'riwayat' ? 'bg-brand text-white font-semibold' : 'text-white/70'" class="px-3 py-1 rounded-md shrink-0 whitespace-nowrap">Riwayat Tiket</button>
      <button @click="activeTab = 'chatbot'; if(chatbotState.messages.length === 0) initChatbot();" :class="activeTab === 'chatbot' ? 'bg-amber-500 text-white font-bold' : 'text-amber-300 font-semibold'" class="px-3 py-1 rounded-md shrink-0 whitespace-nowrap border border-amber-500/30">🤖 Chatbot AI</button>
    </div>
  </header>

  <!-- MAIN CONTENT AREA -->
  <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8 flex-1 w-full space-y-8">

    <!-- ========================================== -->
    <!-- TAB 1: BERANDA / LANDING HERO SECTION      -->
    <!-- ========================================== -->
    <section x-show="activeTab === 'beranda'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" class="space-y-8">
      
      @if(!$portalAvailability['is_open'])
      <div class="bg-red-50 border border-red-200 rounded-2xl p-4 sm:p-5 flex items-start gap-3.5 text-red-900 shadow-sm">
        <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0 text-lg"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" height="20px" width="20px" fill="currentcolor">
          <path d="M5.49,18q-0.62,0-1.06-0.44T4,16.5v-8Q4,7.88 4.44,7.44T5.5,7H6V5Q6,3.34 7.17,2.17T10,1t2.83,1.17T14,5V7h0.5q0.62,0 1.06,0.44T16,8.5v8q0,0.62-0.44,1.06T14.5,18H5.49ZM5.5,16.5h9v-8h-9v8Zm5.56-2.94q0.44-0.44 0.44-1.06q0-0.62-0.44-1.06T10,11q-0.62,0-1.06,0.44T8.5,12.5t0.44,1.06T10,14t1.06-0.44ZM7.5,7h5V5q0-1.04-0.73-1.77T10,2.5T8.23,3.23T7.5,5V7Zm-2,9.5v-8v8Z"/></svg></div>
        <div class="space-y-1">
          <div class="font-display font-bold text-[14.5px]">{{ $portalAvailability['title'] }}</div>
          <p class="text-[13px] text-red-800 leading-relaxed">{{ $portalAvailability['message'] }}</p>
        </div>
      </div>
      @endif

      <!-- HERO BANNER WITH CUSTOM VISUAL ILLUSTRATION -->
      <div class="bg-gradient-to-r from-navy via-navy2 to-brand/90 rounded-2xl p-6 sm:p-10 text-white relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8 border border-white/10">
        
        <!-- DECORATIVE BACKDROP GLOWS -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand/30 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-brand/20 rounded-full blur-2xl pointer-events-none"></div>

        <!-- HERO LEFT CONTENT -->
        <div class="max-w-xl z-10 text-center md:text-left space-y-4">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white text-[12px] font-medium">
            <span class="w-2 h-2 rounded-full {{ $portalAvailability['is_open'] ? 'bg-success animate-pulse' : 'bg-red-400' }}"></span>
            @if($portalAvailability['is_open'])
              <span>Layanan Aktif • {{ $portalSetting->operationalSummary() }}</span>
            @else
              <span>{{ $portalAvailability['title'] }}</span>
            @endif
          </div>

          <h1 class="font-display text-3xl sm:text-4xl font-bold tracking-tight leading-tight">
            Ada Kendala Sistem?<br/>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 via-white to-blue-300">Buat Tiket di Sini!</span>
          </h1>

          <p class="text-white/80 text-[14px] leading-relaxed">
            Laporkan kendala aplikasi atau layanan IT dengan cepat dan efisien. Tidak perlu login, cukup isi formulir dan dapatkan nomor tiket serta penanganan otomatis.
          </p>

          <div class="pt-2 flex flex-wrap items-center justify-center md:justify-start gap-3">
            <button @click="activeTab = 'buat-tiket'" class="bg-brand hover:bg-brand/90 text-white font-semibold px-6 py-3 rounded-xl transition shadow-lg flex items-center gap-2 text-[14px]">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              <span>Buat Tiket Baru</span>
            </button>

            <button @click="activeTab = 'cek-status'" class="bg-white/10 hover:bg-white/20 text-white border border-white/20 font-semibold px-5 py-3 rounded-xl transition flex items-center gap-2 text-[14px]">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
              <span>Cek Status Tiket</span>
            </button>
          </div>
        </div>

        <!-- HERO RIGHT VISUAL SVG ILLUSTRATION -->
        <div class="relative z-10 w-full max-w-sm flex justify-center">
          <div class="relative w-72 h-64 sm:w-80 sm:h-72 bg-surface/10 backdrop-blur-md rounded-2xl border border-white/15 p-4 flex flex-col items-center justify-center shadow-2xl overflow-hidden">
            
            <!-- FLOATING BADGE 1 -->
            <div class="absolute top-4 left-3 bg-surface text-ink px-3 py-1.5 rounded-xl shadow-lg border border-line flex items-center gap-2 animate-bounce text-[11px] font-semibold">
              <div class="w-6 h-6 rounded-lg bg-successsoft text-success flex items-center justify-center">✓</div>
              <div>
                <div class="text-[10px] text-inksub">Status SLA</div>
                <div>Kendala Selesai Cepat</div>
              </div>
            </div>

            <!-- CENTRAL LAPTOP & TECHNICIAN VECTOR ILLUSTRATION -->
            <svg class="w-48 h-48 drop-shadow-xl" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="3" y="4" width="18" height="12" rx="2" fill="#2D5DAA" fill-opacity="0.3" stroke="#ffffff" stroke-width="1.5"/>
              <path d="M2 18H22L20 16H4L2 18Z" fill="#ffffff"/>
              <circle cx="12" cy="10" r="3" fill="#EAF0FB"/>
              <path d="M7 16C7 13.5 9.2 11.5 12 11.5C14.8 11.5 17 13.5 17 16" stroke="#ffffff" stroke-width="1.5"/>
              <path d="M16 6L20 2M20 2H16M20 2V6" stroke="#1E8A5F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

            <!-- FLOATING BADGE 2 -->
            <div class="absolute bottom-4 right-3 bg-navy text-white px-3 py-1.5 rounded-xl shadow-lg border border-white/20 flex items-center gap-2 text-[11px]">
              <span class="w-2.5 h-2.5 rounded-full bg-brand animate-ping"></span>
              <span class="font-mono text-brandsoft font-bold">TCK-APP-0001</span>
            </div>
          </div>
        </div>

      </div>

      <!-- 3-STEP WORKFLOW HIGHLIGHT CARDS -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- STEP 1 -->
        <div class="bg-surface border border-line rounded-2xl p-6 hover:shadow-md transition space-y-3 group">
          <div class="w-12 h-12 rounded-xl bg-brandsoft text-brand flex items-center justify-center text-xl font-bold group-hover:scale-110 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#0042bc"><path d="M560-80v-123l221-220q9-9 20-13t22-4q12 0 23 4.5t20 13.5l37 37q8 9 12.5 20t4.5 22q0 11-4 22.5T903-300L683-80H560Zm300-263-37-37 37 37ZM620-140h38l121-122-18-19-19-18-122 121v38ZM240-80q-33 0-56.5-23.5T160-160v-640q0-33 23.5-56.5T240-880h320l240 240v120h-80v-80H520v-200H240v640h240v80H240Zm280-400Zm241 199-19-18 37 37-18-19Z"/></svg>
          </div>
          <div>
            <h3 class="font-display font-bold text-[16px] text-ink">1. Isi Laporan</h3>
            <p class="text-[13px] text-inksub mt-1 leading-relaxed">
              Lengkapi nama pelapor, gedung, lantai, pilihan aplikasi, dan rincian kendala yang dialami.
            </p>
          </div>
        </div>

        <!-- STEP 2 -->
        <div class="bg-surface border border-line rounded-2xl p-6 hover:shadow-md transition space-y-3 group">
          <div class="w-12 h-12 rounded-xl bg-brandsoft text-brand flex items-center justify-center text-xl font-bold group-hover:scale-110 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#0042bc"><path d="M480-280q17 0 28.5-11.5T520-320q0-17-11.5-28.5T480-360q-17 0-28.5 11.5T440-320q0 17 11.5 28.5T480-280Zm0-160q17 0 28.5-11.5T520-480q0-17-11.5-28.5T480-520q-17 0-28.5 11.5T440-480q0 17 11.5 28.5T480-440Zm0-160q17 0 28.5-11.5T520-640q0-17-11.5-28.5T480-680q-17 0-28.5 11.5T440-640q0 17 11.5 28.5T480-600Zm320 440H160q-33 0-56.5-23.5T80-240v-160q33 0 56.5-23.5T160-480q0-33-23.5-56.5T80-560v-160q0-33 23.5-56.5T160-800h640q33 0 56.5 23.5T880-720v160q-33 0-56.5 23.5T800-480q0 33 23.5 56.5T880-400v160q0 33-23.5 56.5T800-160Zm0-80v-102q-37-22-58.5-58.5T720-480q0-43 21.5-79.5T800-618v-102H160v102q37 22 58.5 58.5T240-480q0 43-21.5 79.5T160-342v102h640ZM480-480Z"/></svg>
          </div>
          <div>
            <h3 class="font-display font-bold text-[16px] text-ink">2. Tiket Dibuat</h3>
            <p class="text-[13px] text-inksub mt-1 leading-relaxed">
              Sistem akan menerbitkan nomor tiket unik secara otomatis dan menetapkan prioritas serta target SLA.
            </p>
          </div>
        </div>

        <!-- STEP 3 -->
        <div class="bg-surface border border-line rounded-2xl p-6 hover:shadow-md transition space-y-3 group">
          <div class="w-12 h-12 rounded-xl bg-brandsoft text-brand flex items-center justify-center text-xl font-bold group-hover:scale-110 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#0042bc"><path d="m422-232 207-248H469l29-227-185 267h139l-30 208ZM320-80l40-280H160l360-520h80l-40 320h240L400-80h-80Zm151-390Z"/></svg>
          </div>
          <div>
            <h3 class="font-display font-bold text-[16px] text-ink">3. Diproses Admin & PIC</h3>
            <p class="text-[13px] text-inksub mt-1 leading-relaxed">
              Tiket langsung ditugaskan ke PIC aktif dengan beban kerja terkecil untuk penanganan segera.
            </p>
          </div>
        </div>

      </div>

      <!-- QUOTE BANNER -->
      <div class="p-4 bg-brandsoft/50 rounded-2xl border border-brand/20 text-center text-[13px] text-brand font-medium italic">
        "Bersama, kita wujudkan efisiensi dan kualitas penanganan layanan IT yang lebih responsif dan transparan."
      </div>
    </section>

    <!-- ========================================== -->
    <!-- TAB 2: FORM BUAT TIKET                     -->
    <!-- ========================================== -->
    <section x-show="activeTab === 'buat-tiket'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" class="max-w-3xl mx-auto space-y-6">
      
      <!-- HEADER -->
      <div class="flex items-center justify-between">
        <div>
          <h2 class="font-display text-2xl font-bold text-ink">Formulir Buat Tiket Baru</h2>
          <p class="text-[13px] text-inksub mt-0.5">Lengkapi formulir di bawah ini untuk melaporkan kendala yang Anda alami.</p>
        </div>
        <button @click="activeTab = 'beranda'" class="text-[12.5px] text-brand hover:underline font-medium flex items-center gap-1">
          ← Kembali ke Beranda
        </button>
      </div>

      <!-- MAIN FORM CARD -->
      @if(!$portalAvailability['is_open'])
      <div class="bg-surface border border-red-200 rounded-2xl p-8 text-center shadow-sm space-y-4">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-red-50 border border-red-200 text-red-600 flex items-center justify-center text-3xl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" height="28px" width="28px" fill="currentcolor">
          <path d="M5.49,18q-0.62,0-1.06-0.44T4,16.5v-8Q4,7.88 4.44,7.44T5.5,7H6V5Q6,3.34 7.17,2.17T10,1t2.83,1.17T14,5V7h0.5q0.62,0 1.06,0.44T16,8.5v8q0,0.62-0.44,1.06T14.5,18H5.49ZM5.5,16.5h9v-8h-9v8Zm5.56-2.94q0.44-0.44 0.44-1.06q0-0.62-0.44-1.06T10,11q-0.62,0-1.06,0.44T8.5,12.5t0.44,1.06T10,14t1.06-0.44ZM7.5,7h5V5q0-1.04-0.73-1.77T10,2.5T8.23,3.23T7.5,5V7Zm-2,9.5v-8v8Z"/></svg></div>
        <div class="space-y-1.5 max-w-md mx-auto">
          <h3 class="font-display text-lg font-bold text-ink">{{ $portalAvailability['title'] }}</h3>
          <p class="text-[13px] text-inksub leading-relaxed">{{ $portalAvailability['message'] }}</p>
        </div>
        @if($portalSetting->work_hours_enabled)
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-base border border-line text-[12px] text-inksub font-medium">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="1 1 18 18" height="18px" width="18px" fill="currentcolor">
            <path d="M12.79,13.54l1.06-1.06l-3.1-3.1V5H9.25v5l3.54,3.54ZM10,18q-1.65,0-3.11-0.63T4.34,15.66T2.63,13.11T2,9.99T2.63,6.88T4.34,4.33T6.89,2.63T10.01,2t3.12,0.63t2.54,1.71t1.71,2.54T18,10q0,1.65-0.63,3.11t-1.71,2.55t-2.54,1.72T10,18Zm0-8Zm0.01,6.5q2.7,0 4.59-1.91t1.9-4.6T14.6,5.4T10.01,3.5T5.41,5.4T3.5,9.99t1.91,4.6t4.6,1.91Z"/></svg>
          <span> Jam Operasional: {{ $portalSetting->operationalSummary() }}</span>
        </div>
        @endif
        <div class="pt-2 flex justify-center gap-2.5">
          <button type="button" @click="activeTab = 'cek-status'" class="px-4 py-2.5 bg-brand text-white text-[13px] font-semibold rounded-xl hover:bg-brand/90 transition">
            Cek Status Tiket Saya
          </button>
          <button type="button" @click="activeTab = 'beranda'" class="px-4 py-2.5 bg-base border border-line text-ink text-[13px] font-semibold rounded-xl hover:bg-line/50 transition">
            Kembali ke Beranda
          </button>
        </div>
      </div>
      @else
      <div class="bg-surface border border-line rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
        <form @submit.prevent="submitForm()" class="space-y-5 text-[13px]">

          <!-- NAMA PELAPOR & EMAIL PELAPOR -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="relative">
              <label class="block text-inksub font-medium mb-1">Nama Pelapor <span class="text-crit">*</span></label>
              <div class="relative">
                <input type="text" 
                       x-model="searchPelapor" 
                       @input="showPelaporDropdown = searchPelapor.trim().length > 0; selectedUserId = ''"
                       placeholder="Ketik nama Anda untuk mencari atau isi nama..." 
                       required
                       class="w-full pl-9 pr-8 py-2.5 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none transition font-medium">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-inksub" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <button type="button" x-show="selectedUserId || searchPelapor" @click="selectedUserId = ''; searchPelapor = ''; form.email_pelapor = ''" class="absolute right-3 top-1/2 -translate-y-1/2 text-inksub hover:text-ink">✕</button>
              </div>

              <!-- HIDDEN INPUT USER ID -->
              <input type="hidden" name="user_id" x-model="selectedUserId">

              <!-- DROPDOWN SEARCH RESULTS -->
              <div x-show="showPelaporDropdown && filteredUsers.length > 0" 
                   @click.outside="showPelaporDropdown = false" 
                   x-cloak
                   class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-surface border border-line rounded-xl shadow-xl z-30 divide-y divide-line">
                <template x-for="user in filteredUsers" :key="user.id">
                  <div @click="selectUser(user)" class="p-3 hover:bg-brandsoft/60 cursor-pointer transition flex items-center justify-between">
                    <div>
                      <div class="font-semibold text-ink" x-text="user.nama"></div>
                      <div class="text-[11.5px] text-inksub font-mono" x-text="user.email"></div>
                    </div>
                    <span class="px-2 py-0.5 text-[10.5px] font-medium rounded-md bg-base text-inksub" x-text="user.department?.nama || 'Tanpa Divisi'"></span>
                  </div>
                </template>
              </div>
              <p class="text-[11.5px] text-inksub mt-1" x-show="selectedUserId">
                ✓ Pelapor terverifikasi: <strong class="text-brand" x-text="searchPelapor"></strong>
              </p>
            </div>

            <div>
              <label class="block text-inksub font-medium mb-1">Email Pelapor <span class="text-[11px] font-normal text-inksub">(Opsional)</span></label>
              <input type="email"
                     name="email_pelapor"
                     x-model="form.email_pelapor"
                     placeholder="contoh: nama@dgip.go.id"
                     class="w-full px-3.5 py-2.5 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none transition font-medium">
              <p class="text-[11px] text-inksub mt-1">Diisi agar mendapat notifikasi email otomatis saat tiket selesai.</p>
            </div>
          </div>

          <!-- LOKASI: GEDUNG & LANTAI -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-inksub font-medium mb-1">Gedung / Lokasi <span class="text-crit">*</span></label>
              <div class="relative">
                <select x-model="form.gedung" required class="appearance-none w-full px-3 py-2.5 pr-8 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none font-medium">
                  <option value="">-- Pilih Gedung --</option>
                  <option value="Gedung Utama (Kantor Pusat)">Gedung Utama (Kantor Pusat)</option>
                  <option value="Gedung A (Operasional)">Gedung 2 (Tangerang)</option>
                </select>
                <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
              </div>
            </div>
            <div>
              <label class="block text-inksub font-medium mb-1">Lantai <span class="text-crit">*</span></label>
              <div class="relative">
                <select x-model="form.lantai" required class="appearance-none w-full px-3 py-2.5 pr-8 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none font-medium">
                  <option value="">-- Pilih Lantai --</option>
                  <option value="Lantai 1">Lantai 1</option>
                  <option value="Lantai 2">Lantai 2</option>
                  <option value="Lantai 3">Lantai 3</option>
                  <option value="Lantai 4">Lantai 4</option>
                  <option value="Lantai 5">Lantai 5</option>
                  <option value="Lantai 6">Lantai 6</option>
                  <option value="Lantai 7">Lantai 7</option>
                  <option value="Lantai 8">Lantai 8</option>
                  <option value="Lantai 9">Lantai 9</option>
                  <option value="Lantai 10">Lantai 10</option>
                </select>
                <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
              </div>
            </div>
          </div>

          <!-- APLIKASI & FITUR -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-inksub font-medium mb-1">Aplikasi Bermasalah <span class="text-crit">*</span></label>
              <div class="relative">
                <select x-model="form.apps_id" @change="form.feature_id = ''" required class="appearance-none w-full px-3 py-2.5 pr-8 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none font-medium">
                  <option value="">-- Pilih Aplikasi --</option>
                  @foreach($apps as $app)
                  <option value="{{ $app->id }}" title="{{ $app->nama }}">{{ \Illuminate\Support\Str::limit($app->nama, 45) }}</option>
                  @endforeach
                </select>
                <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
              </div>
            </div>
            <div>
              <label class="block text-inksub font-medium mb-1">Fitur Spesifik</label>
              <div class="relative">
                <select x-model="form.feature_id" :disabled="!form.apps_id" class="appearance-none w-full px-3 py-2.5 pr-8 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none disabled:opacity-50">
                  <option value="">-- Opsional --</option>
                  @foreach($features as $feat)
                  <option value="{{ $feat->id }}" title="{{ $feat->feature }}" x-show="!form.apps_id || '{{ $feat->apps_id }}' == form.apps_id">{{ \Illuminate\Support\Str::limit($feat->feature, 45) }}</option>
                  @endforeach
                </select>
                <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" :class="!form.apps_id ? 'opacity-50' : ''" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
              </div>
            </div>
          </div>

          <!-- DETAIL DESKRIPSI APLIKASI (MUNCUL SAAT APLIKASI DIKLIK SEBELUM KATEGORI KENDALA) -->
          <div x-show="selectedApp"
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="opacity-0 -translate-y-1"
               x-transition:enter-end="opacity-100 translate-y-0"
               x-cloak
               class="p-4 bg-brandsoft/50 border border-brand/20 rounded-lg space-y-1.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex items-center gap-2">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center text-brand">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      viewBox="0 0 24 24"
                      width="24"
                      height="24"
                      fill="currentColor">
                      <path d="M11 17h2v-6h-2v6Zm1-8q.42 0 .71-.29T13 8q0-.42-.29-.71T12 7q-.42 0-.71.29T11 8q0 .42.29.71T12 9Zm0 13a10 10 0 1 1 0-20 10 10 0 0 1 0 20Z"/>
                    </svg>
                  </span>
                <span class="font-display font-bold text-[13.5px] text-ink" x-text="`Deskripsi Aplikasi: ${selectedApp?.nama || ''}`"></span>
              </div>
            </div>
            <p class="text-[12.5px] text-inksub leading-relaxed pl-8"
               x-text="selectedApp?.deskripsi || 'Layanan sistem informasi resmi di lingkungan Direktorat Jenderal Kekayaan Intelektual (DJKI).'"></p>
            <template x-if="selectedApp?.url">
              <div class="pl-8 pt-0.5">
                <a :href="selectedApp.url" target="_blank" class="text-[11.5px] text-brand hover:underline font-mono inline-flex items-center gap-1">
                  <span x-text="selectedApp.url"></span> ↗
                </a>
              </div>
            </template>
          </div>

          <!-- KATEGORI TROUBLE -->
          <div>
            <label class="block text-inksub font-medium mb-1">Kategori Kendala <span class="text-crit">*</span></label>
            <div class="relative">
              <select x-model="form.trouble_category_id" required class="appearance-none w-full px-3 py-2.5 pr-8 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none font-medium">
                <option value="">-- Pilih Jenis Kategori Kendala --</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" title="{{ $cat->nama }}">{{ \Illuminate\Support\Str::limit($cat->nama, 50) }}</option>
                @endforeach
              </select>
              <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
            </div>
          </div>

          <!-- DESKRIPSI MASALAH -->
          <div>
            <label class="block text-inksub font-medium mb-1">Rincian Kendala / Masalah <span class="text-crit">*</span></label>
            <textarea x-model="form.description" rows="4" required placeholder="Jelaskan kendala yang Anda alami secara detail..." class="w-full px-3 py-2.5 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none"></textarea>
          </div>

          <!-- SUBMIT BUTTON -->
          <div class="pt-2">
            <button type="submit" :disabled="isSubmitting" class="w-full bg-brand text-white font-semibold py-3 rounded-xl hover:bg-brand/90 transition flex items-center justify-center gap-2 text-[14px]">
              <template x-if="!isSubmitting">
                <span class="flex items-center gap-2">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                  Kirim Laporan Tiket
                </span>
              </template>
              <template x-if="isSubmitting">
                <span>Mengirim tiket...</span>
              </template>
            </button>
          </div>
        </form>
      </div>
      @endif
    </section>

    <!-- ========================================== -->
    <!-- TAB 3: CEK STATUS TIKET                     -->
    <!-- ========================================== -->
    <section x-show="activeTab === 'cek-status'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" class="max-w-3xl mx-auto space-y-6">
      
      <!-- HEADER DENGAN CONTOH NOMOR TIKET DINAMIS SESUAI APLIKASI YANG DIPILIH -->
      <div class="text-center space-y-2">
        <h2 class="font-display text-2xl font-bold text-ink">Cek Status Perkembangan Tiket</h2>
        <p class="text-[13px] text-inksub">
          Pilih aplikasi dan masukkan nomor tiket Anda Sesuai Aplikasi (contoh:
          <code class="font-mono font-bold text-brand" x-text="`${selectedStatusApp?.kode_tiket || 'TCK-WDJKI'}-0001`"></code>
          atau cukup ketik urutan <code class="font-mono font-bold text-brand">0001</code>) untuk melacak perkembangan penanganan.
        </p>
      </div>

      <!-- SEARCH INPUT BAR (PILIH APLIKASI + KETIK NOMOR TIKET) -->
      <div class="bg-surface border border-line rounded-2xl p-5 space-y-4">
        <form @submit.prevent="searchTicketStatus()" class="space-y-3">
          <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <!-- PILIH APLIKASI (OPSIONAL / SEMUA APLIKASI) -->
            <div class="sm:col-span-5">
              <label class="block text-[11px] font-semibold text-inksub uppercase tracking-wider mb-1">1. Pilih Aplikasi</label>
              <div class="relative">
                <select x-model="searchStatusAppId"
                        @change="onStatusAppChange()"
                        class="appearance-none w-full px-3.5 py-3 pr-8 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none text-[12.5px] font-medium text-ink">
                  <option value="">-- Semua Aplikasi --</option>
                  @foreach($apps as $app)
                  <option value="{{ $app->id }}" title="{{ $app->nama }}">{{ \Illuminate\Support\Str::limit($app->nama, 40) }} ({{ $app->kode_tiket ?: \App\Models\ManajemenApp::generateAutoCode($app->nama) }})</option>
                  @endforeach
                </select>
                <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-inksub" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
              </div>
            </div>

            <!-- INPUT NOMOR TIKET -->
            <div class="sm:col-span-5">
              <label class="block text-[11px] font-semibold text-inksub uppercase tracking-wider mb-1">2. Nomor Tiket <span class="text-crit">*</span></label>
              <div class="relative">
                <input type="text" 
                       x-model="searchTicketNumber" 
                       @input="syncAppFromTicketInput()"
                       :placeholder="selectedStatusApp ? `Contoh: ${selectedStatusApp.kode_tiket || 'TCK'}-0001 atau 0001` : 'Ketik nomor tiket (contoh: TCK-IP-0001 atau 0001)...'" 
                       required 
                       class="w-full pl-10 pr-4 py-3 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none font-mono text-[11px] font-semibold">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 text-inksub" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
              </div>
            </div>

            <!-- TOMBOL CEK STATUS -->
            <div class="sm:col-span-2 flex items-end">
              <button type="submit" :disabled="isSearchingStatus" class="w-full bg-brand hover:bg-brand/90 text-white font-semibold px-4 py-3 rounded-xl transition flex items-center justify-center gap-2 text-[13.5px] h-[46px] disabled:opacity-50 disabled:cursor-not-allowed">
                <template x-if="!isSearchingStatus">
                  <span class="flex items-center gap-1.5 whitespace-nowrap">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <span>Cari</span>
                  </span>
                </template>
                <template x-if="isSearchingStatus">
                  <span>...</span>
                </template>
              </button>
            </div>
          </div>
        </form>
      </div>

      <!-- TICKET STATUS RESULT CONTAINER -->
      <div x-show="searchedTicket" x-cloak class="bg-surface border border-line rounded-2xl p-6 sm:p-8 space-y-6">
        
        <!-- TOP SUMMARY HEADER -->
        <div class="flex flex-wrap items-center justify-between border-b border-line pb-4 gap-3">
          <div>
            <span class="text-[11px] text-inksub font-semibold tracking-wider uppercase block">Nomor Tiket</span>
            <span class="font-mono text-2xl font-bold text-brand tracking-wide" x-text="searchedTicket?.ticket_number"></span>
            <div class="text-[12px] text-inksub mt-0.5" x-text="`Dibuat pada: ${searchedTicket?.created_at}`"></div>
          </div>
          <div class="flex items-center gap-2">
            <!-- STATUS BADGE -->
            <template x-if="searchedTicket?.status === 'open'">
              <span class="px-3.5 py-1.5 rounded-full bg-brandsoft text-brand font-semibold text-[12px] flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span> Open / Tiket Dibuat
              </span>
            </template>
            <template x-if="searchedTicket?.status === 'in_progress' || searchedTicket?.status === 'pending'">
              <span class="px-3.5 py-1.5 rounded-full bg-warnsoft text-warn font-semibold text-[12px] flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-warn animate-pulse"></span> Pending / Dalam Penanganan
              </span>
            </template>
            <template x-if="searchedTicket?.status === 'escalated'">
              <span class="px-3.5 py-1.5 rounded-full bg-critsoft text-crit font-semibold text-[12px] flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-crit animate-pulse"></span> Eskalasi Ditangani
              </span>
            </template>
            <template x-if="searchedTicket?.status === 'resolved' || searchedTicket?.status === 'closed'">
              <span class="px-3.5 py-1.5 rounded-full bg-successsoft text-success font-semibold text-[12px] flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-success"></span> Closed / Selesai
              </span>
            </template>
          </div>
        </div>

        <!-- PROGRESS TIMELINE STEP TRACKER (4 STEPS WITH HOLLOW DONUT RINGS) -->
        <div class="py-3">
          <div class="text-[12px] font-semibold text-inksub mb-5 uppercase tracking-wider">Perkembangan Penanganan</div>
          
          <div class="relative max-w-2xl mx-auto px-2">
            
            <!-- BACKGROUND CONNECTING LINE (Center of Step 1 to Center of Step 4) -->
            <div class="absolute top-3.5 left-[12.5%] right-[12.5%] h-1.5 bg-line z-0 rounded-full"></div>
            
            <!-- DYNAMIC ACTIVE PROGRESS LINE FILL FROM LEFT TO CURRENT ACTIVE STATUS CIRCLE -->
            <div class="absolute top-3.5 left-[12.5%] h-1.5 transition-all duration-500 z-0 rounded-full"
                 :style="`width: ${
                   ['resolved', 'closed'].includes(searchedTicket?.status) ? '75%' :
                   searchedTicket?.status === 'escalated' ? '50%' :
                   ['in_progress', 'pending'].includes(searchedTicket?.status) ? '25%' : '0%'
                 }`"
                 :class="
                   ['resolved', 'closed'].includes(searchedTicket?.status) ? 'bg-success shadow-sm shadow-success/40' :
                   searchedTicket?.status === 'escalated' ? 'bg-crit shadow-sm shadow-crit/40' :
                   ['in_progress', 'pending'].includes(searchedTicket?.status) ? 'bg-warn shadow-sm shadow-warn/40' : 'bg-brand shadow-sm shadow-brand/40'
                 "></div>

            <div class="grid grid-cols-4 gap-2 relative z-10 text-center">
              
              <!-- STEP 1: OPEN -->
              <div class="space-y-2">
                <div :class="searchedTicket?.status === 'open' ? 'scale-125 border-brand border-[6px] shadow-lg shadow-brand/30 ring-4 ring-brand/20' : 'border-brand border-[5px] shadow-sm'"
                     class="w-7 h-7 rounded-full bg-surface mx-auto transition-all duration-300"></div>
                <div>
                  <div class="font-bold text-[12.5px] text-ink">Open</div>
                  <div class="text-[11px] text-inksub mt-0.5" x-text="searchedTicket?.created_at"></div>
                </div>
              </div>

              <!-- STEP 2: PENDING -->
              <div class="space-y-2">
                <div :class="['in_progress', 'pending'].includes(searchedTicket?.status) ? 'scale-125 border-warn border-[6px] shadow-xl shadow-warn/40 ring-4 ring-warn/20' : (['escalated', 'resolved', 'closed'].includes(searchedTicket?.status) ? 'border-warn border-[5px] shadow-sm' : 'border-line border-[3px] opacity-60')"
                     class="w-7 h-7 rounded-full bg-surface mx-auto transition-all duration-300"></div>
                <div>
                  <div class="font-bold text-[12.5px] text-ink">Pending</div>
                  <div class="text-[11px] text-inksub mt-0.5" x-text="searchedTicket?.pic ? searchedTicket.pic.nama : 'Proses PIC'"></div>
                </div>
              </div>

              <!-- STEP 3: ESKALASI -->
              <div class="space-y-2">
                <div :class="searchedTicket?.status === 'escalated' ? 'scale-125 border-crit border-[6px] shadow-xl shadow-crit/40 ring-4 ring-crit/20' : (['resolved', 'closed'].includes(searchedTicket?.status) ? 'border-crit border-[5px] shadow-sm' : 'border-line border-[3px] opacity-60')"
                     class="w-7 h-7 rounded-full bg-surface mx-auto transition-all duration-300"></div>
                <div>
                  <div class="font-bold text-[12.5px] text-ink">Eskalasi</div>
                  <div class="text-[11px] text-inksub mt-0.5" x-text="searchedTicket?.status === 'escalated' ? 'Eskalasi Active' : (['resolved', 'closed'].includes(searchedTicket?.status) ? 'Selesai' : 'Opsional')"></div>
                </div>
              </div>

              <!-- STEP 4: CLOSED -->
              <div class="space-y-2">
                <div :class="['resolved', 'closed'].includes(searchedTicket?.status) ? 'scale-125 border-success border-[6px] shadow-lg shadow-success/30 ring-4 ring-success/20' : 'border-line border-[3px] opacity-60'"
                     class="w-7 h-7 rounded-full bg-surface mx-auto transition-all duration-300"></div>
                <div>
                  <div class="font-bold text-[12.5px] text-ink">Closed</div>
                  <div class="text-[11px] text-inksub mt-0.5" x-text="['resolved', 'closed'].includes(searchedTicket?.status) ? 'Selesai' : 'Belum'"></div>
                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- TICKET DETAILS GRID -->
        <div class="bg-base rounded-xl p-4 border border-line grid grid-cols-1 sm:grid-cols-2 gap-4 text-[12.5px]">
          <div>
            <span class="text-inksub block font-medium">Nama Pelapor:</span>
            <span class="font-semibold text-ink" x-text="searchedTicket?.user?.nama"></span>
            <span class="text-inksub text-[11px] block" x-text="`Divisi: ${searchedTicket?.user?.department}`"></span>
          </div>

          <div>
            <span class="text-inksub block font-medium">Lokasi:</span>
            <span class="font-semibold text-ink" x-text="`${searchedTicket?.gedung} — ${searchedTicket?.lantai}`"></span>
          </div>

          <div>
            <span class="text-inksub block font-medium">Aplikasi & Kategori:</span>
            <span class="font-semibold text-ink" x-text="`${searchedTicket?.app?.nama} (${searchedTicket?.category?.nama})`"></span>
          </div>

          <div>
            <span class="text-inksub block font-medium">PIC yang Menangani:</span>
            <span class="font-semibold text-brand" x-text="searchedTicket?.pic ? searchedTicket.pic.nama : 'Mencari PIC...'"></span>
          </div>

          <div class="sm:col-span-2 border-t border-line/60 pt-2">
            <span class="text-inksub block font-medium">Deskripsi Masalah:</span>
            <p class="text-ink mt-0.5 leading-relaxed bg-surface p-3 rounded-lg border border-line" x-text="searchedTicket?.description"></p>
          </div>
        </div>

        <!-- RATING & FEEDBACK SECTION (Visible when ticket is resolved or closed) -->
        <template x-if="['resolved', 'closed'].includes(searchedTicket?.status)">
          <div class="border-t border-line pt-5 space-y-4">
            
            <!-- CASE 1: FEEDBACK ALREADY SUBMITTED -->
            <template x-if="searchedTicket?.feedback">
              <div class="p-5 bg-warnsoft/40 border border-warn/20 rounded-2xl text-center space-y-2">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface rounded-full border border-warn/30 text-warn font-semibold text-[13px] shadow-sm">
                  <span>✓ Ulasan & Rating Telah Diterima</span>
                </div>
                <div class="flex items-center justify-center gap-1 text-2xl pt-1">
                  <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                    <span x-text="star <= searchedTicket.feedback.rating ? '★' : '☆'" :class="star <= searchedTicket.feedback.rating ? 'text-amber-500' : 'text-gray-300'"></span>
                  </template>
                  <span class="text-[14px] font-bold text-ink ml-2" x-text="`${searchedTicket.feedback.rating} / 5 Star`"></span>
                </div>
                <p x-show="searchedTicket.feedback.comment" class="text-[13px] text-inksub italic bg-surface p-3 rounded-xl border border-line max-w-md w-full mx-auto break-words [overflow-wrap:anywhere] max-h-[68px] overflow-y-auto leading-relaxed [scrollbar-width:thin] [scrollbar-color:#e2e8f0_transparent] [&::-webkit-scrollbar]:w-1 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-gray-200 [&::-webkit-scrollbar-thumb]:rounded-full" x-text="`&ldquo;${searchedTicket.feedback.comment}&rdquo;`"></p>
                <div class="text-[11px] text-inksub" x-text="`Dikirim pada: ${searchedTicket.feedback.created_at}`"></div>
              </div>
            </template>

            <!-- CASE 2: FEEDBACK NOT YET SUBMITTED -->
            <template x-if="!searchedTicket?.feedback">
              <div class="p-6 bg-gradient-to-br from-brandsoft/60 via-surface to-warnsoft/30 border border-brand/20 rounded-2xl space-y-4 shadow-sm">
                <div class="text-center space-y-1">
                  <div class="inline-flex items-center gap-1 text-[12px] font-semibold text-brand bg-brandsoft px-3 py-1 rounded-full border border-brand/20">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="48 -912 864 864" width="18px" fill="#f4c024"><path d="m243-144 63-266L96-589l276-24 108-251 108 252 276 23-210 179 63 266-237-141-237 141Z"/></svg>   
                    <span>Penilaian Kepuasan Layanan</span>
                  </div>
                  <h4 class="font-display font-bold text-lg text-ink">Bagaimana Layanan Penanganan Tiket Ini?</h4>
                  <p class="text-[12.5px] text-inksub">Tiket Anda telah diselesaikan. Berikan rating dan ulasan untuk membantu meningkatkan kualitas layanan kami.</p>
                </div>

                <form @submit.prevent="submitFeedback()" class="space-y-4 max-w-md mx-auto">
                  
                  <!-- STAR RATING SELECTOR -->
                  <div class="flex items-center justify-center gap-2">
                    <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                      <button type="button" 
                              @click="feedbackForm.rating = star"
                              @mouseenter="hoverRating = star"
                              @mouseleave="hoverRating = 0"
                              class="text-3xl transition duration-150 transform hover:scale-125 focus:outline-none"
                              :class="(hoverRating ? star <= hoverRating : star <= feedbackForm.rating) ? 'text-amber-400' : 'text-gray-300'">
                        ★
                      </button>
                    </template>
                  </div>
                  <div class="text-center text-[12px] font-semibold text-brand" x-text="ratingLabels[hoverRating || feedbackForm.rating] || 'Pilih Bintang Rating (1 - 5)'"></div>

                  <!-- COMMENT TEXTAREA -->
                  <div class="space-y-1.5 text-left">
                    <div class="flex items-center justify-between text-[12px]">
                      <label class="font-semibold text-ink">
                        <span x-text="feedbackForm.rating > 0 && feedbackForm.rating <= 3 ? 'Ulasan / Alasan Penilaian' : 'Ulasan atau Masukan'"></span>
                        <span x-show="feedbackForm.rating > 0 && feedbackForm.rating <= 3" class="text-crit font-bold">*</span>
                      </label>
                      <span x-show="feedbackForm.rating > 0 && feedbackForm.rating <= 3" class="text-[11px] font-semibold text-crit bg-critsoft px-2 py-0.5 rounded-full">
                        Wajib diisi
                      </span>
                      <span x-show="!feedbackForm.rating || feedbackForm.rating >= 4" class="text-[11px] text-inksub">
                        Opsional
                      </span>
                    </div>
                    <textarea x-model="feedbackForm.comment"
                              rows="3"
                              :required="feedbackForm.rating > 0 && feedbackForm.rating <= 3"
                              :placeholder="feedbackForm.rating > 0 && feedbackForm.rating <= 3 ? 'Mohon jelaskan kendala atau alasan penilaian bintang ' + feedbackForm.rating + ' Anda (Wajib diisi)...' : 'Tuliskan ulasan atau saran Anda...'"
                              class="w-full px-3.5 py-2.5 border rounded-xl bg-surface focus:ring-2 outline-none text-[13px] transition"
                              :class="feedbackForm.rating > 0 && feedbackForm.rating <= 3 && !feedbackForm.comment.trim() ? 'border-crit/50 focus:ring-crit/20' : 'border-line focus:ring-brand/30'"></textarea>
                  </div>

                  <!-- SUBMIT RATING BUTTON -->
                  <button type="submit"
                          :disabled="isSubmittingFeedback || !feedbackForm.rating || (feedbackForm.rating <= 3 && !feedbackForm.comment.trim())"
                          class="w-full bg-brand hover:bg-brand/90 text-white font-semibold py-2.5 rounded-xl transition shadow-md disabled:opacity-50 disabled:cursor-not-allowed text-[13.5px] flex items-center justify-center gap-2">
                    <template x-if="!isSubmittingFeedback">
                      <span>Kirim Rating & Ulasan</span>
                    </template>
                    <template x-if="isSubmittingFeedback">
                      <span>Menyimpan rating...</span>
                    </template>
                  </button>
                </form>
              </div>
            </template>
            
          </div>
        </template>

        <!-- LIVE CHAT WITH IT SUPPORT / PIC -->
        <div class="border-t border-line pt-6 space-y-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-success animate-pulse"></span>
              <h3 class="font-display font-semibold text-[15px] text-ink">Diskusi & Chat Live dengan IT Support / PIC</h3>
            </div>
            <span class="text-[11.5px] text-inksub font-mono bg-base px-2.5 py-1 rounded-lg border border-line">Realtime Sync (3s)</span>
          </div>

          <!-- MESSAGES BOX -->
          <div class="chat-scroll-container bg-base border border-line rounded-2xl p-4 space-y-3 max-h-64 overflow-y-auto text-[13px]">
            <template x-if="publicChatMessages.length === 0">
              <div class="text-center text-inksub py-6">
                Belum ada pesan. Tuliskan pesan di bawah ini jika Anda ingin menanyakan perkembangan kendala kepada tim IT Support.
              </div>
            </template>
            <template x-for="msg in publicChatMessages" :key="msg.id">
              <div @contextmenu.prevent="openPublicContextMenu($event, msg)"
                   class="p-3.5 rounded-2xl space-y-1 transition cursor-context-menu hover:shadow-sm"
                   :class="msg.sender_type === 'user' ? 'bg-blue-50/90 border border-blue-200/80 text-ink ml-10' : 'bg-surface border border-line text-ink mr-10 shadow-sm'">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <span class="font-bold text-[12.5px]" x-text="msg.sender_name"></span>
                    <span x-show="msg.sender_type === 'staff'" class="px-2 py-0.5 text-[10px] font-semibold uppercase rounded bg-brand text-white">IT Support / PIC</span>
                    <span x-show="msg.sender_type === 'user'" class="px-2 py-0.5 text-[10px] font-semibold uppercase rounded bg-brandsoft text-brand border border-brand/20">Anda (Pelapor)</span>
                  </div>
                  <span class="text-[11px] text-inksub font-mono">
                    <span x-text="msg.created_at"></span>
                    <span x-show="msg.is_edited" class="italic ml-1">(diedit)</span>
                  </span>
                </div>
                <template x-if="msg.reply_to && !msg.is_deleted_for_all">
                  <div class="p-2.5 bg-black/5 rounded-xl border-l-4 border-brand text-[12px] text-inksub mb-1 space-y-0.5">
                    <div class="font-bold text-ink flex items-center gap-1 text-[11.5px]">
                      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/></svg>
                      <span x-text="`Membalas ${msg.reply_to.sender_name}`"></span>
                    </div>
                    <div class="italic text-[12px] truncate" x-text="`&ldquo;${msg.reply_to.message}&rdquo;`"></div>
                  </div>
                </template>
                <div x-show="msg.is_deleted_for_all" class="text-[13px] italic text-inksub flex items-center gap-1.5">
                  <span class="text-inksub"><svg xmlns="http://www.w3.org/2000/svg" viewBox="1 1 18 18" height="18px" width="18px" fill="currentColor"><path d="M6.9,17.38q-1.46-0.63-2.55-1.72T2.63,13.1T2,10Q2,8.33 2.63,6.89T4.34,4.34T6.9,2.63T10.01,2t3.1,0.63t2.54,1.72t1.72,2.54T18,10q0,1.65-0.63,3.1t-1.72,2.55t-2.54,1.72T10.01,18T6.9,17.38ZM10,16.5q1.15,0 2.17-0.38t1.85-1.04l-9.1-9.1Q4.25,6.81 3.88,7.83T3.5,10q0,2.71 1.9,4.6T10,16.5Zm5.08-2.48q0.67-0.83 1.04-1.85T16.5,10q0-2.71-1.9-4.6T10,3.5q-1.15,0-2.17,0.38T5.98,4.92l9.1,9.1ZM10,10Z"/></svg></span>
                  <span>Pesan ini telah dihapus</span>
                </div>
                <div x-show="!msg.is_deleted_for_all && msg.message" class="text-[13px] whitespace-pre-wrap break-words [overflow-wrap:anywhere] leading-relaxed" x-text="msg.message"></div>
                <template x-if="msg.attachment_url">
                  <div class="pt-2">
                    <template x-if="msg.is_image">
                      <a :href="msg.attachment_url" target="_blank" class="inline-block group">
                        <img :src="msg.attachment_url" :alt="msg.attachment_name" class="max-h-48 rounded-xl border border-line shadow-sm object-cover group-hover:opacity-90 transition">
                      </a>
                    </template>
                    <template x-if="!msg.is_image">
                      <a :href="msg.attachment_url" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 bg-surface border border-line rounded-xl text-[12px] font-semibold text-brand hover:bg-brandsoft transition shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="shrink-0">
                          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                          <path d="M14 2v6h6M8 13h8M8 17h8"/>
                        </svg>
                        <span x-text="msg.attachment_name || 'Lampiran PDF'"></span>
                        <span class="text-[10.5px] uppercase px-1.5 py-0.5 rounded bg-brandsoft text-brand">Buka</span>
                      </a>
                    </template>
                  </div>
                </template>
              </div>
            </template>
          </div>

          <!-- SEND MESSAGE FORM -->
          <template x-if="searchedTicket?.status !== 'closed' && !searchedTicket?.feedback">
            <form @submit.prevent="sendPublicMessage()" class="space-y-2">
              <!-- REPLY PREVIEW BAR (WHATSAPP STYLE) -->
              <div x-show="publicReplyingTo" x-cloak class="flex items-center justify-between px-3 py-2 bg-base border border-line border-l-4 border-l-brand rounded-xl text-[12px]">
                <div class="min-w-0 pr-3">
                  <div class="font-bold text-brand text-[11.5px] truncate" x-text="publicReplyingTo?.sender_name"></div>
                  <div class="text-inksub text-[12px] truncate" x-text="publicReplyingTo?.message || '[Lampiran]'"></div>
                </div>
                <button type="button" @click="publicReplyingTo = null" class="w-6 h-6 rounded-full hover:bg-line/60 flex items-center justify-center text-inksub hover:text-ink transition shrink-0" title="Batal Balas">✕</button>
              </div>
              <div class="flex items-center gap-2">
                <!-- TOMBOL + POPUP UPLOAD FOTO & FILE -->
                <div class="relative shrink-0" x-data="{ showAttachMenu: false }" @click.outside="showAttachMenu = false">
                  <button type="button"
                          @click="showAttachMenu = !showAttachMenu"
                          class="w-10 h-10 rounded-full bg-surface hover:bg-base border border-line flex items-center justify-center text-ink hover:text-brand transition shadow-sm"
                          title="Tambahkan foto & file">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
                  </button>
                  <input type="file" x-ref="publicFileInput" id="public-chat-file-input" accept="image/*,.pdf" @change="handlePublicChatFileSelect($event); showAttachMenu = false" class="hidden">

                  <div x-show="showAttachMenu"
                       x-transition:enter="transition ease-out duration-150"
                       x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                       x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                       x-cloak
                       class="absolute bottom-full left-0 mb-2 w-[400px] bg-surface border border-line rounded-2xl shadow-sm p-1.5 z-40">
                    <button type="button"
                            @click="$refs.publicFileInput.click()"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-base transition text-left">
                      <svg class="text-inksub shrink-0" xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="20px" fill="currentColor">
                        <path d="M720-330q0 104-73 177T470-80q-104 0-177-73t-73-177v-370q0-75 52.5-127.5T400-880q75 0 127.5 52.5T580-700v350q0 46-32 78t-78 32q-46 0-78-32t-32-78v-370h80v370q0 13 8.5 21.5T470-320q13 0 21.5-8.5T500-350v-350q-1-42-29.5-71T400-800q-42 0-71 29t-29 71v370q-1 71 49 120.5T470-160q70 0 119-49.5T640-330v-390h80v390Z"/>
                      </svg>
                      <div class="leading-tight">
                        <span class="text-[13px] font-semibold text-ink">Tambahkan foto & file</span>
                        <span class="text-[11.5px] text-inksub ml-1">Unggah dari komputer</span>
                      </div>
                    </button>
                  </div>
                </div>

                <input type="text" x-ref="publicChatInput" x-model="newPublicMessage" placeholder="Ketik pesan atau lampirkan foto/PDF untuk tim IT Support..." class="flex-1 px-4 py-2.5 border border-line rounded-xl bg-surface text-[13px] focus:ring-2 focus:ring-brand/30 outline-none font-medium">
                <button type="submit" :disabled="isSendingPublicMessage || (!newPublicMessage.trim() && !publicChatAttachment)" class="px-5 py-2.5 bg-brand hover:bg-brand/90 text-white font-semibold text-[13px] rounded-xl transition disabled:opacity-50 flex items-center gap-1.5 whitespace-nowrap">
                  <span x-show="!isSendingPublicMessage">Kirim Pesan</span>
                  <span x-show="isSendingPublicMessage">Mengirim...</span>
                </button>
              </div>
              <template x-if="publicChatAttachmentName">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-brandsoft text-brand border border-brand/30 rounded-xl font-mono text-[11.5px]">
                  <!-- Ikon attachment -->
                  <svg class="shrink-0" xmlns="http://www.w3.org/2000/svg"
                      viewBox="0 0 24 24" height="16px" width="16px" fill="currentColor">
                      <path d="M18,15.75q0,2.6-1.82,4.43T11.75,22T7.33,20.18T5.5,15.75V6.5q0-1.88 1.31-3.19T10,2t3.19,1.31T14.5,6.5v8.75q0,1.15-0.8,1.95T11.75,18T9.8,17.2T9,15.25V6h2v9.25q0,0.32 0.21,0.54T11.75,16t0.54-0.21t0.21-0.54V6.5q-0.02-1.05-0.74-1.78T10,4T8.23,4.72T7.5,6.5v9.25q-0.02,1.77 1.22,3.01Q9.98,20 11.75,20q1.75 0 2.98-1.24T16,15.75V6h2v9.75Z"/>
                  </svg>
                  <!-- Nama file -->
                  <span x-text="publicChatAttachmentName"
                        class="truncate max-w-[260px]">
                  </span>
                  <!-- Tombol hapus -->
                  <button type="button"
                          @click="clearPublicChatAttachment()"
                          class="text-crit font-bold hover:underline shrink-0">
                      ✕
                  </button>

              </div>
              </template>
            </form>
          </template>
          <template x-if="searchedTicket?.status === 'closed' || searchedTicket?.feedback">
            <div class="p-3.5 bg-base border border-line rounded-xl text-center text-inksub text-[12.5px] font-medium italic">
              Tiket ini telah ditutup (Closed) / telah diberi ulasan. Percakapan telah selesai dan tidak dapat dikirimkan pesan baru.
            </div>
          </template>
        </div>

      </div>

      <!-- SEARCH ERROR MESSAGE -->
      <div x-show="searchError" x-cloak class="p-4 bg-critsoft text-crit rounded-2xl border border-crit/20 text-center font-medium text-[13px]" x-text="searchError"></div>

    </section>

    <!-- ========================================== -->
    <!-- TAB 4: RIWAYAT TIKET PELAPOR               -->
    <!-- ========================================== -->
    <section x-show="activeTab === 'riwayat'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" class="max-w-4xl mx-auto space-y-6">
      
      <!-- HEADER -->
      <div class="text-center space-y-2">
        <h2 class="font-display text-2xl font-bold text-ink">Riwayat Laporan Tiket</h2>
        <p class="text-[13px] text-inksub">Ketik Nama Pelapor di bawah ini untuk melihat seluruh riwayat tiket yang pernah dibuat.</p>
      </div>

      <!-- SEARCH INPUT PELAPOR FOR RIWAYAT -->
      <div class="bg-surface border border-line rounded-2xl p-6 shadow-sm space-y-3 max-w-xl mx-auto">
        <label class="block text-inksub font-medium text-[13px]">Nama Pelapor</label>
        <div class="flex items-center gap-2">
          <div class="relative flex-1">
            <input type="text" 
                   x-model="searchRiwayatPelapor" 
                   @input="showRiwayatDropdown = searchRiwayatPelapor.trim().length > 0"
                   @keydown.enter.prevent="fetchUserRiwayat()"
                   placeholder="Ketik nama Anda untuk mencari riwayat..." 
                   class="w-full pl-10 pr-3 py-2.5 border border-line rounded-xl bg-base focus:ring-2 focus:ring-brand/30 outline-none font-medium text-[13.5px]">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 text-inksub" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>

            <!-- DROPDOWN SEARCH RESULTS -->
            <div x-show="showRiwayatDropdown && filteredRiwayatUsers.length > 0" 
                 @click.outside="showRiwayatDropdown = false" 
                 x-cloak
                 class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-surface border border-line rounded-xl shadow-xl z-30 divide-y divide-line text-[13px]">
              <template x-for="user in filteredRiwayatUsers" :key="user.id">
                <div @click="selectRiwayatUser(user)" class="p-3 hover:bg-brandsoft/60 cursor-pointer transition flex items-center justify-between">
                  <div>
                    <div class="font-semibold text-ink text-[13px]" x-text="user.nama"></div>
                    <div class="text-[11.5px] text-inksub font-mono" x-text="user.email"></div>
                  </div>
                  <span class="px-2 py-0.5 text-[10.5px] font-medium rounded-md bg-base text-inksub" x-text="user.department?.nama || 'Tanpa Divisi'"></span>
                </div>
              </template>
            </div>
          </div>
          <button type="button" @click="fetchUserRiwayat()" class="bg-brand text-white px-5 py-2.5 rounded-xl font-medium text-[13px] hover:bg-brand/90 transition whitespace-nowrap flex items-center gap-1.5">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            Cari Riwayat
          </button>
        </div>
      </div>

      <!-- RIWAYAT DATA RESULT CONTAINER -->
      <div x-show="riwayatData" x-cloak class="space-y-6">
        
        <!-- USER SUMMARY CARD -->
        <div class="bg-surface border border-line rounded-2xl p-6 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-brandsoft text-brand flex items-center justify-center font-display font-bold text-xl shadow-inner">
              <span x-text="riwayatData?.user?.nama ? riwayatData.user.nama.charAt(0).toUpperCase() : 'U'"></span>
            </div>
            <div>
              <h3 class="font-display font-bold text-lg text-ink" x-text="riwayatData?.user?.nama"></h3>
              <div class="text-[12px] text-inksub" x-text="`Divisi: ${riwayatData?.user?.department || '-'} • ${riwayatData?.user?.email || ''}`"></div>
            </div>
          </div>

          <!-- SUMMARY STATS BADGES -->
          <div class="flex items-center gap-3">
            <div class="px-4 py-2 bg-base rounded-xl border border-line text-center">
              <div class="text-[11px] text-inksub font-medium uppercase">Total Tiket</div>
              <div class="font-bold text-lg text-ink" x-text="riwayatData?.total_tickets || 0"></div>
            </div>
            <div class="px-4 py-2 bg-brandsoft rounded-xl border border-brand/20 text-center">
              <div class="text-[11px] text-brand font-medium uppercase">Aktif / Diproses</div>
              <div class="font-bold text-lg text-brand" x-text="riwayatData?.active_tickets || 0"></div>
            </div>
            <div class="px-4 py-2 bg-successsoft rounded-xl border border-success/20 text-center">
              <div class="text-[11px] text-success font-medium uppercase">Tiket Selesai</div>
              <div class="font-bold text-lg text-success" x-text="riwayatData?.closed_tickets || 0"></div>
            </div>
          </div>
        </div>

        <!-- TICKETS LIST -->
        <div class="space-y-4">
          <template x-if="riwayatData?.tickets?.length === 0">
            <div class="p-8 bg-surface border border-line rounded-2xl text-center text-inksub text-[13px]">
              Belum ada riwayat tiket yang dibuat oleh pelapor ini.
            </div>
          </template>

          <template x-for="ticket in riwayatData?.tickets || []" :key="ticket.id">
            <div class="bg-surface border border-line rounded-2xl p-5 shadow-sm hover:shadow-md transition space-y-3">
              
              <!-- TOP ROW: NUMBER, STATUS & DATE -->
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                  <span class="font-mono text-navy font-bold text-brand" x-text="ticket.ticket_number"></span>
                  
                  <!-- STATUS BADGE -->
                  <template x-if="ticket.status === 'open'">
                    <span class="px-2.5 py-0.5 rounded-full bg-warnsoft text-warn font-semibold text-[11px]">Open / Belum Ditangani</span>
                  </template>
                  <template x-if="['in_progress', 'pending', 'escalated'].includes(ticket.status)">
                    <span class="px-2.5 py-0.5 rounded-full bg-brandsoft text-brand font-semibold text-[11px]">Dalam Penanganan</span>
                  </template>
                  <template x-if="['resolved', 'closed'].includes(ticket.status)">
                    <span class="px-2.5 py-0.5 rounded-full bg-successsoft text-success font-semibold text-[11px]">Tiket Selesai</span>
                  </template>
                </div>

                <div class="text-[12px] text-inksub" x-text="ticket.created_at"></div>
              </div>

              <!-- MIDDLE ROW: APP, LOCATION & DESCRIPTION -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-[12.5px] bg-base p-3 rounded-xl border border-line">
                <div>
                  <span class="text-inksub block text-[11px]">Aplikasi & Kategori:</span>
                  <span class="font-semibold text-ink" x-text="`${ticket.app?.nama} (${ticket.category?.nama})`"></span>
                </div>
                <div>
                  <span class="text-inksub block text-[11px]">Lokasi Gedung / Lantai:</span>
                  <span class="font-medium text-ink" x-text="`${ticket.gedung} — ${ticket.lantai}`"></span>
                </div>
                <div>
                  <span class="text-inksub block text-[11px]">PIC Menangani:</span>
                  <span class="font-medium text-brand" x-text="ticket.pic ? ticket.pic.nama : 'Otomatis Ditugaskan'"></span>
                </div>
                <div class="sm:col-span-3 border-t border-line/60 pt-2 min-w-0">
                  <span class="text-inksub block text-[11px]">Deskripsi Kendala:</span>
                  <span class="text-ink block break-words [overflow-wrap:anywhere]" x-text="ticket.description"></span>
                </div>
              </div>

              <!-- BOTTOM ROW: RATING BADGE & ACTION -->
              <div class="flex items-center justify-between pt-1">
                <div>
                  <template x-if="ticket.feedback">
                    <div class="flex items-center gap-1 text-[12px] font-semibold text-amber-600 bg-warnsoft px-2.5 py-1 rounded-lg border border-warn/20">
                      <span>Rating:</span>
                      <template x-for="star in [1,2,3,4,5]" :key="star">
                        <span x-text="star <= ticket.feedback.rating ? '★' : '☆'" :class="star <= ticket.feedback.rating ? 'text-amber-500' : 'text-gray-300'"></span>
                      </template>
                    </div>
                  </template>
                </div>

                <button type="button" @click="searchTicketStatus(ticket.ticket_number); activeTab = 'cek-status'" class="text-[12.5px] text-brand hover:underline font-medium flex items-center gap-1">
                  <span>Lihat Detail / Cek Status →</span>
                </button>
              </div>

            </div>
          </template>
        </div>

      </div>

    </section>

    <!-- ========================================== -->
    <!-- TAB 5: CHATBOT LAYANAN AI SIMULATOR       -->
    <!-- ========================================== -->
    <section x-show="activeTab === 'chatbot'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" class="max-w-3xl mx-auto space-y-6">
      
      <!-- HEADER -->
      <div class="flex items-center justify-between">
        <div>
          <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-500/10 text-amber-600 font-bold text-[12px] rounded-full border border-amber-500/20 mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="24px" fill="#df6100"><path d="M160-360q-50 0-85-35t-35-85q0-50 35-85t85-35v-80q0-33 23.5-56.5T240-760h120q0-50 35-85t85-35q50 0 85 35t35 85h120q33 0 56.5 23.5T800-680v80q50 0 85 35t35 85q0 50-35 85t-85 35v160q0 33-23.5 56.5T720-120H240q-33 0-56.5-23.5T160-200v-160Zm242.5-97.5Q420-475 420-500t-17.5-42.5Q385-560 360-560t-42.5 17.5Q300-525 300-500t17.5 42.5Q335-440 360-440t42.5-17.5Zm240 0Q660-475 660-500t-17.5-42.5Q625-560 600-560t-42.5 17.5Q540-525 540-500t17.5 42.5Q575-440 600-440t42.5-17.5ZM320-280h320v-80H320v80Zm-80 80h480v-480H240v480Zm240-240Z"/></svg>
            <span> Interactive Chatbot Layanan AI</span>
          </div>
          <h2 class="font-display text-2xl font-bold text-ink">Asisten Chatbot Layanan Support</h2>
          <p class="text-[13px] text-inksub">Interaksi percakapan otomatis pelaporan kendala & auto-routing tiket ke PIC aktif.</p>
        </div>
        <button @click="activeTab = 'beranda'" class="text-[12.5px] text-brand hover:underline font-medium">
          ← Kembali ke Beranda
        </button>
      </div>

      <!-- CHATBOT CONTAINER CARD -->
      <div class="bg-surface border border-line rounded-2xl overflow-hidden flex flex-col h-[600px]">
        
        <!-- BOT TOPBAR -->
        <div class="p-4 bg-navy text-white flex items-center justify-between gap-3 shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-lg shadow-sm shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M160-360q-50 0-85-35t-35-85q0-50 35-85t85-35v-80q0-33 23.5-56.5T240-760h120q0-50 35-85t85-35q50 0 85 35t35 85h120q33 0 56.5 23.5T800-680v80q50 0 85 35t35 85q0 50-35 85t-85 35v160q0 33-23.5 56.5T720-120H240q-33 0-56.5-23.5T160-200v-160Zm242.5-97.5Q420-475 420-500t-17.5-42.5Q385-560 360-560t-42.5 17.5Q300-525 300-500t17.5 42.5Q335-440 360-440t42.5-17.5Zm240 0Q660-475 660-500t-17.5-42.5Q625-560 600-560t-42.5 17.5Q540-525 540-500t17.5 42.5Q575-440 600-440t42.5-17.5ZM320-280h320v-80H320v80Zm-80 80h480v-480H240v480Zm240-240Z"/></svg>
            </div>
            <div>
              <div class="font-display font-bold text-[14px]">AI Chatbot Layanan IT</div>
              <div class="text-[11.5px] text-white/70 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span x-text="chatbotState.mode === 'wizard' ? 'Step Wizard Simulator (Aktif)' : 'Live AI Mode (Gemini / OpenAI)'"></span>
              </div>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <!-- MODE SWITCHER TOGGLE -->
            <div class="bg-white/10 p-1 rounded-xl flex items-center gap-1 border border-white/15 text-[11px] font-semibold">
              <button type="button" @click="chatbotState.mode = 'wizard'; resetChatbotConversation();" :class="chatbotState.mode === 'wizard' ? 'bg-brand text-white shadow-sm' : 'text-white/70 hover:text-white'" class="px-2.5 py-1 rounded-lg transition">Wizard</button>
              <button type="button" @click="chatbotState.mode = 'ai'; resetChatbotConversation();" :class="chatbotState.mode === 'ai' ? 'bg-amber-500 text-white shadow-sm' : 'text-white/70 hover:text-white'" class="px-2.5 py-1 rounded-lg transition">Live AI</button>
            </div>
            <button type="button" @click="resetChatbotConversation()" class="text-xs bg-white/10 hover:bg-white/20 text-white px-2.5 py-1.5 rounded-xl border border-white/20 transition" title="Reset Chat">
              <svg xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="48 -912 864 864" width="18px" fill="#e3e3e3"><path d="M216-192v-72h74q-45-40-71.5-95.5T192-480q0-101 61-177.5T408-758v75q-63 23-103.5 77.5T264-480q0 48 19.5 89t52.5 70v-63h72v192H216Zm336-10v-75q63-23 103.5-77.5T696-480q0-48-19.5-89T624-639v63h-72v-192h192v72h-74q45 40 71.5 95.5T768-480q0 101-61 177.5T552-202Z"/></svg>
            </button>
          </div>
        </div>

        <!-- CHAT MESSAGES STREAM -->
        <div id="chatbot-messages-container" class="flex-1 p-5 overflow-y-auto space-y-4 bg-base/40 text-[13px]">
          <template x-for="(msg, idx) in chatbotState.messages" :key="idx">
            <div class="flex" :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'">
              <div class="max-w-[85%] p-4 rounded-2xl space-y-2 shadow-sm"
                  :class="msg.sender === 'user' ? 'bg-brand text-white rounded-tr-none' : 'bg-surface text-ink border border-line rounded-tl-none'">
          
                <!-- Header Pesan -->
                <div class="flex items-center justify-between gap-2 text-[11px]" :class="msg.sender === 'user' ? 'text-white/80' : 'text-inksub'">
                  <!-- Grup Ikon & Nama Pengirim -->
                  <div class="flex items-center gap-1.5 font-bold">
                    <svg x-show="msg.sender !== 'user'" xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="48 -912 864 864" width="16px" fill="currentColor">
                      <path d="M192-384q-40 0-68-28t-28-68q0-40 28-68t68-28v-72q0-29.7 21.15-50.85Q234.3-720 264-720h120q0-40 28-68t68-28q40 0 68 28t28 68h120q29.7 0 50.85 21.15Q768-677.7 768-648v72q40 0 68 28t28 68q0 40-28 68t-68 28v168q0 29.7-21.16 50.85Q725.68-144 695.96-144H263.72Q234-144 213-165.15T192-216v-168Zm202-86q14-14 14-34t-14-34q-14-14-34-14t-34 14q-14 14-14 34t14 34q14 14 34 14t34-14Zm228 0q14-14 14-34t-14-34q-14-14-34-14t-34 14q-14 14-14 34t14 34q14 14 34 14t34-14ZM336-312h288v-72H336v72Zm-72 96h432v-432H264v432Zm216-216Z"/>
                    </svg>
                    <span x-text="msg.sender === 'user' ? 'Anda (Pelapor)' : 'Chatbot Layanan'"></span>
                  </div>
                  <!-- Timestamp -->
                  <span x-text="msg.time"></span>
                </div>

                <div x-show="msg.sender === 'user'" class="whitespace-pre-line leading-relaxed break-words [overflow-wrap:anywhere]" x-text="msg.text"></div>
                <div x-show="msg.sender !== 'user'" class="whitespace-pre-line leading-relaxed break-words [overflow-wrap:anywhere]" x-html="formatChatMessage(msg.text)"></div>

                <!-- DYNAMIC OPTIONS / BUTTONS IN BOT MESSAGES -->
                <template x-if="msg.options && msg.options.length > 0">
                  <div class="pt-2 flex flex-wrap gap-2 border-t border-line/20 mt-2">
                    <template x-for="opt in msg.options" :key="opt.label">
                      <button type="button" @click="handleChatbotOptionClick(opt)" class="px-3 py-1.5 text-[12px] font-semibold bg-brandsoft text-brand hover:bg-brand hover:text-white rounded-xl transition border border-brand/20 shadow-sm">
                        <span x-text="opt.label"></span>
                      </button>
                    </template>
                  </div>
                </template>
              </div>
            </div>
          </template>

          <template x-if="chatbotState.isTyping">
            <div class="flex justify-start">
              <div class="bg-surface border border-line rounded-2xl rounded-tl-none p-3.5 text-[12.5px] text-inksub flex items-center gap-2 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-brand animate-bounce"></span>
                <span class="w-2 h-2 rounded-full bg-brand animate-bounce [animation-delay:0.2s]"></span>
                <span class="w-2 h-2 rounded-full bg-brand animate-bounce [animation-delay:0.4s]"></span>
                <span>Chatbot sedang memproses...</span>
              </div>
            </div>
          </template>
        </div>

        <!-- BOT INPUT BAR -->
        <form @submit.prevent="sendChatbotUserMessage()" class="p-3 bg-surface border-t border-line flex items-center gap-2 shrink-0">
          <input type="text" x-model="chatbotState.userInput" :disabled="chatbotState.isTyping || chatbotState.isFinished" placeholder="Ketik balasan Anda..." class="flex-1 px-4 py-2.5 border border-line rounded-xl bg-base text-[13px] focus:ring-2 focus:ring-brand/30 outline-none font-medium disabled:opacity-50">
          <button type="submit" :disabled="chatbotState.isTyping || chatbotState.isFinished || !chatbotState.userInput.trim()" class="px-5 py-2.5 bg-brand hover:bg-brand/90 text-white font-semibold text-[13px] rounded-xl transition shadow-md disabled:opacity-50 flex items-center gap-1.5">
            <span>Kirim</span> ➔
          </button>
        </form>
      </div>

    </section>

  </main>

  <!-- FLOATING CHATBOT LAUNCHER BUTTON -->
  <div class="fixed bottom-6 right-6 z-40">
    <button type="button" @click="activeTab = 'chatbot'; if(chatbotState.messages.length === 0) initChatbot();" class="flex items-center gap-2 bg-navy hover:bg-navy2 text-white px-4 py-3 rounded-full shadow-2xl border border-white/20 transition-all transform hover:scale-105">
      <span class="relative flex h-3 w-3">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
      </span>
      <span class="text-lg">
        <svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="24px" fill="#ffffff"><path d="M160-360q-50 0-85-35t-35-85q0-50 35-85t85-35v-80q0-33 23.5-56.5T240-760h120q0-50 35-85t85-35q50 0 85 35t35 85h120q33 0 56.5 23.5T800-680v80q50 0 85 35t35 85q0 50-35 85t-85 35v160q0 33-23.5 56.5T720-120H240q-33 0-56.5-23.5T160-200v-160Zm242.5-97.5Q420-475 420-500t-17.5-42.5Q385-560 360-560t-42.5 17.5Q300-525 300-500t17.5 42.5Q335-440 360-440t42.5-17.5Zm240 0Q660-475 660-500t-17.5-42.5Q625-560 600-560t-42.5 17.5Q540-525 540-500t17.5 42.5Q575-440 600-440t42.5-17.5ZM320-280h320v-80H320v80Zm-80 80h480v-480H240v480Zm240-240Z"/></svg></span>
      <span class="text-[13px] font-bold">Chatbot AI Support</span>
    </button>
  </div>

  <!-- SUCCESS CONFIRMATION MODAL -->
  <div x-show="showSuccessModal" x-cloak class="fixed inset-0 bg-navy/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-surface rounded-2xl border border-line shadow-2xl w-full max-w-md p-6 text-center space-y-4" @click.outside="closeSuccessModal()">
      <div class="w-16 h-16 bg-successsoft rounded-full flex items-center justify-center mx-auto text-success">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      <div>
        <h3 class="font-display font-bold text-xl text-ink">Tiket Berhasil Dibuat!</h3>
        <p class="text-inksub text-[13px] mt-1">Laporan Anda telah diterima dan diteruskan ke tim teknisi/admin.</p>
      </div>

      <div class="p-4 bg-base rounded-xl border border-line text-center space-y-2">
        <span class="text-[11px] uppercase tracking-wider text-inksub font-semibold">Nomor Tiket Anda</span>
        <div class="flex items-center justify-center gap-2">
          <div class="font-mono text-2xl font-bold text-brand tracking-wider" x-text="createdTicket?.ticket_number"></div>
          <button type="button" @click="copyTicketNumber()" class="p-1.5 rounded-lg bg-surface border border-line text-inksub hover:text-brand hover:border-brand transition" title="Salin Nomor Tiket">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          </button>
        </div>
        <div class="text-[12px] text-inksub pt-1" x-text="`Pelapor: ${createdTicket?.user?.nama || ''}`"></div>
        <p class="text-inksub text-[13px] mt-1">Salin nomor tiket untuk referensi atau catatan Anda.</p>
      </div>

      <div class="pt-2 flex flex-col sm:flex-row gap-2">
        <button type="button" @click="viewCreatedTicketStatus()" class="w-full bg-brand text-white font-semibold py-2.5 rounded-xl hover:bg-brand/90 transition text-[13px]">
          Cek Status Tiket Ini
        </button>
        <button type="button" @click="closeSuccessModal()" class="w-full bg-base text-ink font-semibold py-2.5 rounded-xl hover:bg-line transition text-[13px]">
          + Buat Tiket Lain
        </button>
      </div>
    </div>
  </div>

  <!-- FLOATING CONTEXT MENU LIVE CHAT (KLIK KANAN) -->
  <div x-show="publicContextMenu.show"
       x-cloak
       @click.away="closePublicContextMenu()"
       @keydown.escape.window="closePublicContextMenu()"
       :style="`top: ${publicContextMenu.y}px; left: ${publicContextMenu.x}px;`"
       class="fixed z-[100] w-52 bg-surface border border-line rounded-xl shadow-lg py-1.5 text-[12px] text-ink select-none">
    <button type="button"
            x-show="!publicContextMenu.msg?.is_deleted_for_all"
            @click="startPublicReply(publicContextMenu.msg)"
            class="w-full text-left px-3.5 py-2 hover:bg-base flex items-center gap-2 transition">
      <span><svg xmlns="http://www.w3.org/2000/svg" viewBox="1 1 18 18" height="18px" width="18px" fill="currentcolor">
        <path d="M15.5,15.63v-3q0-1.04-0.73-1.77T13,10.13H5.88l2.56,2.56L7.38,13.75L3,9.38L7.38,5L8.44,6.06L5.88,8.63H13q1.67,0 2.83,1.17T17,12.63v3H15.5Z"/></svg></span>
      <span class="font-medium">Balas (Reply)</span>
    </button>
    <template x-if="publicContextMenu.msg?.can_modify && !publicContextMenu.msg?.is_deleted_for_all">
      <div>
        <button type="button"
                @click="startPublicEdit(publicContextMenu.msg)"
                class="w-full text-left px-3.5 py-2 hover:bg-base flex items-center gap-2 transition">
          <span><svg xmlns="http://www.w3.org/2000/svg" viewBox="1 1 18 18" height="18px" width="18px" fill="currentcolor">
            <path d="M4.5,15.5H5.56l7.81-7.81L12.31,6.63L4.5,14.44V15.5ZM3,17V13.81L13.38,3.44q0.23-0.23 0.5-0.33T14.43,3T15,3.1t0.5,0.33L16.56,4.5Q16.79,4.73 16.9,5T17,5.55q0,0.3-0.1,0.57t-0.33,0.5L6.19,17H3ZM15.5,5.56L14.44,4.5L15.5,5.56Zm-2.67,1.6L12.31,6.63l1.06,1.06L12.83,7.17Z"/></svg></span>
          <span class="font-medium">Edit Pesan</span>
        </button>
        <button type="button"
                :disabled="!canUnsendPublicMsg(publicContextMenu.msg)"
                @click="if(canUnsendPublicMsg(publicContextMenu.msg)) unsendPublicMessage(publicContextMenu.msg)"
                :class="canUnsendPublicMsg(publicContextMenu.msg) ? 'hover:bg-amber-50 text-amber-700 cursor-pointer' : 'opacity-45 text-inksub cursor-not-allowed'"
                class="w-full text-left px-3.5 py-2 flex items-center gap-2 transition">
          <span><svg xmlns="http://www.w3.org/2000/svg" viewBox="1 1 18 18" height="18px" width="18px" fill="currentcolor">
            <path d="M6.88,10.75l4.19,4.19L10,16L4,10l6-6l1.06,1.06L6.88,9.25H16v1.5H6.88Z"/></svg></span>
          <span class="font-medium">Tarik (Unsend)</span>
        </button>
      </div>
    </template>
    <div class="my-1 border-t border-line"></div>
    <button type="button"
            @click="openPublicDeleteModal(publicContextMenu.msg)"
            class="w-full text-left px-3.5 py-2 hover:bg-red-50 text-red-600 flex items-center gap-2 transition">
      <span><svg xmlns="http://www.w3.org/2000/svg" viewBox="1 1 18 18" height="18px" width="18px" fill="currentcolor">
        <path d="M6.5,17q-0.62,0-1.06-0.44T5,15.5V5.5H4V4H8V3h4V4h4V5.5H15v9.99q0,0.63-0.44,1.07T13.5,17h-7Zm7-11.5h-7v10h7V5.5ZM8,14H9.5V7H8v7Zm2.5,0H12V7H10.5v7Zm-4-8.5v10V5.5Z"/></svg></span>
      <span class="font-semibold">Hapus Pesan</span>
    </button>
  </div>

  <!-- MODAL PILIHAN HAPUS PESAN PORTAL PUBLIK (UNTUK SEMUA / UNTUK SAYA) -->
  <div x-show="publicDeleteModal.show"
       x-cloak
       @keydown.escape.window="closePublicDeleteModal()"
       class="fixed inset-0 z-[110] flex items-center justify-center bg-black/50 backdrop-blur-[1px] p-4">
    <div @click.away="closePublicDeleteModal()"
         class="w-full max-w-sm bg-surface border border-line rounded-2xl shadow-2xl p-5 space-y-4">
      <div class="space-y-1">
        <h3 class="text-[15px] font-bold text-ink">Hapus Pesan?</h3>
        <p class="text-[12.5px] text-inksub">Pilih cara penghapusan pesan ini dari percakapan.</p>
      </div>
      <div class="flex flex-col gap-2">
        <template x-if="publicDeleteModal.msg?.can_modify && !publicDeleteModal.msg?.is_deleted_for_all">
          <button type="button"
                  :disabled="!canDeleteForAllPublicMsg(publicDeleteModal.msg)"
                  @click="if(canDeleteForAllPublicMsg(publicDeleteModal.msg)) deletePublicMessage(publicDeleteModal.msg, 'for_all')"
                  :class="canDeleteForAllPublicMsg(publicDeleteModal.msg) ? 'bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border-red-200 cursor-pointer' : 'bg-base text-inksub border-line opacity-60 cursor-not-allowed'"
                  class="w-full px-4 py-2.5 rounded-xl border text-[13px] font-semibold transition text-left">
            Hapus untuk Semua
          </button>
        </template>
        <button type="button"
                @click="deletePublicMessage(publicDeleteModal.msg, 'for_me')"
                class="w-full px-4 py-2.5 rounded-xl border border-line bg-base hover:bg-line/50 text-ink text-[13px] font-semibold transition text-left">
          Hapus untuk Saya
        </button>
        <button type="button"
                @click="closePublicDeleteModal()"
                class="w-full px-4 py-2 rounded-xl text-[12.5px] font-medium text-inksub hover:text-ink transition mt-1">
          Batal
        </button>
      </div>
    </div>
  </div>

  <!-- MODAL EDIT PESAN PORTAL PUBLIK (POP-UP WHATSAPP STYLE) -->
  <div x-show="publicEditingMsg"
       x-cloak
       @keydown.escape.window="cancelPublicEdit()"
       class="fixed inset-0 z-[110] flex items-center justify-center bg-black/50 backdrop-blur-[1px] p-4">
    <div @click.outside="cancelPublicEdit()"
         class="w-full max-w-md bg-surface border border-line rounded-2xl shadow-2xl overflow-hidden">
      <div class="flex items-center gap-3 px-4 py-3 border-b border-line bg-surface">
        <button type="button" @click="cancelPublicEdit()" class="w-7 h-7 rounded-full hover:bg-base flex items-center justify-center text-inksub hover:text-ink transition">✕</button>
        <h3 class="text-[14.5px] font-bold text-ink">Edit Pesan</h3>
      </div>
      <div class="p-5 bg-base/80 border-b border-line flex justify-end">
        <div class="max-w-[85%] px-3.5 py-2 rounded-2xl rounded-tr-none bg-brandsoft border border-brand/25 text-ink shadow-sm">
          <div class="text-[13px] whitespace-pre-wrap break-words" x-text="publicEditingMsg?.message"></div>
          <div class="text-[10px] text-inksub text-right mt-1 font-mono" x-text="publicEditingMsg?.created_at"></div>
        </div>
      </div>
      <form @submit.prevent="savePublicEdit()" class="p-3 bg-surface flex items-center gap-2.5">
        <input type="text"
               x-ref="publicEditModalInput"
               x-model="publicEditModalText"
               @keydown.enter.prevent="savePublicEdit()"
               placeholder="Tulis perubahan pesan..."
               class="flex-1 bg-transparent border-b-2 border-brand px-2 py-2 text-[13.5px] text-ink focus:outline-none">
        <button type="submit"
                :disabled="isSavingPublicEdit || !publicEditModalText.trim()"
                class="w-10 h-10 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center shadow-md transition disabled:opacity-50 shrink-0"
                title="Simpan Perubahan">
          <svg x-show="!isSavingPublicEdit" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          <span x-show="isSavingPublicEdit" class="text-[11px] font-bold">...</span>
        </button>
      </form>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="py-5 text-center text-[12px] text-inksub border-t border-line bg-surface">
    &copy; {{ date('Y') }} Aplikasi Ticketing — Support & Helpdesk System.
  </footer>

  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.data('publicTicketPortal', () => ({
        activeTab: 'beranda',
        users: @json($users),
        apps: @json($apps),
        searchPelapor: '',
        selectedUserId: '',
        showPelaporDropdown: false,
        isSubmitting: false,
        showSuccessModal: false,
        createdTicket: null,

        get selectedApp() {
          if (!this.form.apps_id) return null;
          return (this.apps || []).find(a => String(a.id) === String(this.form.apps_id)) || null;
        },

        // Cek Status State
        searchStatusAppId: '',
        searchTicketNumber: '',
        isSearchingStatus: false,
        searchedTicket: null,
        searchError: null,

        get selectedStatusApp() {
          if (!this.searchStatusAppId) return null;
          return (this.apps || []).find(a => String(a.id) === String(this.searchStatusAppId)) || null;
        },

        // Live Chat State
        publicChatMessages: [],
        newPublicMessage: '',
        publicChatAttachment: null,
        publicChatAttachmentName: '',
        isSendingPublicMessage: false,
        publicChatPollTimer: null,
        publicContextMenu: { show: false, x: 0, y: 0, msg: null },
        publicDeleteModal: { show: false, msg: null },
        publicReplyingTo: null,
        publicEditingMsg: null,
        publicEditModalText: '',
        isSavingPublicEdit: false,

        openPublicContextMenu(event, msg) {
          if (this.searchedTicket?.status === 'closed' || this.searchedTicket?.feedback) return;
          const x = Math.min(event.clientX, window.innerWidth - 220);
          const y = Math.min(event.clientY, window.innerHeight - 230);
          this.publicContextMenu = { show: true, x: Math.max(10, x), y: Math.max(10, y), msg };
        },

        closePublicContextMenu() {
          this.publicContextMenu.show = false;
        },

        canUnsendPublicMsg(msg) {
          if (!msg?.can_modify || msg?.is_deleted_for_all) return false;
          if (!msg.created_at_ms) return !!msg.can_unsend;
          return (Date.now() - msg.created_at_ms) <= 120000;
        },

        canDeleteForAllPublicMsg(msg) {
          if (!msg?.can_modify || msg?.is_deleted_for_all) return false;
          if (!msg.created_at_ms) return !!msg.can_delete_for_all;
          return (Date.now() - msg.created_at_ms) <= 300000;
        },

        openPublicDeleteModal(msg) {
          this.closePublicContextMenu();
          if (!msg?.id) return;
          this.publicDeleteModal = { show: true, msg };
        },

        closePublicDeleteModal() {
          this.publicDeleteModal = { show: false, msg: null };
        },

        startPublicReply(msg) {
          if (msg?.is_deleted_for_all) return;
          this.closePublicContextMenu();
          this.publicEditingMsg = null;
          this.publicReplyingTo = msg;
          this.$nextTick(() => {
            if (this.$refs.publicChatInput) this.$refs.publicChatInput.focus();
          });
        },

        startPublicEdit(msg) {
          if (!msg?.can_modify || msg?.is_deleted_for_all) return;
          this.closePublicContextMenu();
          this.publicEditingMsg = msg;
          this.publicEditModalText = msg.message || '';
          this.$nextTick(() => {
            if (this.$refs.publicEditModalInput) this.$refs.publicEditModalInput.focus();
          });
        },

        cancelPublicEdit() {
          this.publicEditingMsg = null;
          this.publicEditModalText = '';
        },

        async savePublicEdit() {
          if (!this.publicEditingMsg?.id || !this.publicEditModalText.trim() || !this.searchedTicket?.id || this.isSavingPublicEdit) return;
          this.isSavingPublicEdit = true;
          try {
            const baseUrl = "{{ url('/public/tickets') }}";
            const res = await fetch(`${baseUrl}/${this.searchedTicket.id}/messages/${this.publicEditingMsg.id}`, {
              method: 'PUT',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              },
              body: JSON.stringify({ message: this.publicEditModalText.trim() })
            });
            const data = await res.json();
            if (data.success) {
              this.cancelPublicEdit();
              this.showToast('Pesan berhasil diperbarui!', 'success');
              await this.fetchPublicChatMessages();
            } else {
              this.showToast(data.message || 'Gagal mengedit pesan.', 'error');
            }
          } catch (err) {
            console.error(err);
            this.showToast('Terjadi kesalahan saat mengedit pesan.', 'error');
          } finally {
            this.isSavingPublicEdit = false;
          }
        },

        async unsendPublicMessage(msg) {
          await this.deletePublicMessage(msg, 'unsend');
        },

        async deletePublicMessage(msg, mode = 'unsend') {
          this.closePublicContextMenu();
          this.closePublicDeleteModal();
          if (!msg?.id || !this.searchedTicket?.id) return;
          try {
            const baseUrl = "{{ url('/public/tickets') }}";
            const res = await fetch(`${baseUrl}/${this.searchedTicket.id}/messages/${msg.id}?mode=${encodeURIComponent(mode)}`, {
              method: 'DELETE',
              headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              }
            });
            const data = await res.json();
            if (data.success) {
              this.showToast(data.message || 'Pesan berhasil dihapus!', 'success');
              await this.fetchPublicChatMessages();
            } else {
              this.showToast(data.message || 'Gagal memproses pesan.', 'error');
            }
          } catch (err) {
            console.error(err);
            this.showToast('Terjadi kesalahan saat memproses pesan.', 'error');
          }
        },

        handlePublicChatFileSelect(event) {
          const file = event.target.files[0];
          if (!file) return;
          if (file.size > 10 * 1024 * 1024) {
            this.showToast('Ukuran file maksimal 10 MB!', 'warning');
            event.target.value = '';
            return;
          }
          this.publicChatAttachment = file;
          this.publicChatAttachmentName = file.name;
        },

        clearPublicChatAttachment() {
          this.publicChatAttachment = null;
          this.publicChatAttachmentName = '';
          const input = document.getElementById('public-chat-file-input');
          if (input) input.value = '';
        },

        // Custom UI Toast State
        toast: {
          show: false,
          message: '',
          type: 'success'
        },
        showToast(msg, type = 'success') {
          this.toast.message = msg;
          this.toast.type = type;
          this.toast.show = true;
          setTimeout(() => {
            this.toast.show = false;
          }, 4000);
        },

        form: {
          user_id: '',
          nama_pelapor: '',
          email_pelapor: '',
          apps_id: '',
          feature_id: '',
          trouble_category_id: '',
          gedung: '',
          lantai: '',
          description: ''
        },

        get filteredUsers() {
          if (!this.searchPelapor || !this.searchPelapor.trim()) return [];
          const q = this.searchPelapor.toLowerCase().trim();
          return this.users.filter(u => 
            u.nama.toLowerCase().includes(q) || (u.email && u.email.toLowerCase().includes(q))
          ).slice(0, 10);
        },

        selectUser(user) {
          this.selectedUserId = user.id;
          this.form.user_id = user.id;
          this.form.nama_pelapor = user.nama;
          this.form.email_pelapor = user.email || '';
          this.searchPelapor = user.nama;
          this.showPelaporDropdown = false;
        },

        async submitForm() {
          if (!this.searchPelapor || !this.searchPelapor.trim()) {
            this.showToast('Silakan ketik Nama Pelapor terlebih dahulu!', 'warning');
            return;
          }
          this.form.user_id = this.selectedUserId || '';
          this.form.nama_pelapor = this.searchPelapor.trim();
          this.isSubmitting = true;

          try {
            const res = await fetch('{{ route('public.ticket.store') }}', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              },
              body: JSON.stringify(this.form)
            });

            const data = await res.json();
            if (data.success) {
              this.createdTicket = data.ticket;
              this.showSuccessModal = true;
              this.resetForm();
            } else {
              this.showToast(data.message || 'Gagal mengirim tiket.', 'error');
            }
          } catch (err) {
            console.error(err);
            this.showToast('Terjadi kesalahan saat mengirim tiket.', 'error');
          } finally {
            this.isSubmitting = false;
          }
        },

        onStatusAppChange() {
          this.searchError = null;
          this.searchedTicket = null;
          this.searchTicketNumber = '';
        },

        syncAppFromTicketInput() {
          if (!this.searchTicketNumber) return;
          const upper = this.searchTicketNumber.trim().toUpperCase();
          // Urutkan kode_tiket dari yang paling panjang agar tidak salah cocok sebagian
          const sortedApps = [...(this.apps || [])]
            .filter(a => a.kode_tiket)
            .sort((a, b) => b.kode_tiket.length - a.kode_tiket.length);
          const matchedApp = sortedApps.find(a => upper.startsWith(String(a.kode_tiket).toUpperCase() + '-'));
          if (matchedApp && String(this.searchStatusAppId) !== String(matchedApp.id)) {
            this.searchStatusAppId = matchedApp.id;
            this.searchError = null;
          }
        },

        async searchTicketStatus(ticketNum = null) {
          const query = (ticketNum || this.searchTicketNumber || '').trim();
          if (!query) return;

          // Sinkronkan aplikasi otomatis jika nomor tiket memiliki prefix kode aplikasi (misal TCK-IP-2026-0001)
          const upperQuery = query.toUpperCase();
          const sortedApps = [...(this.apps || [])]
            .filter(a => a.kode_tiket)
            .sort((a, b) => b.kode_tiket.length - a.kode_tiket.length);
          const matchedApp = sortedApps.find(a => upperQuery.startsWith(String(a.kode_tiket).toUpperCase() + '-'));
          if (matchedApp) {
            this.searchStatusAppId = matchedApp.id;
          }

          this.searchTicketNumber = query;
          this.isSearchingStatus = true;
          this.searchError = null;
          this.searchedTicket = null;
          this.stopPublicChatPolling();

          try {
            const baseUrl = "{{ route('public.ticket.check') }}";
            const appParam = this.searchStatusAppId ? `&app_id=${encodeURIComponent(this.searchStatusAppId)}` : '';
            const res = await fetch(`${baseUrl}?ticket_number=${encodeURIComponent(query)}${appParam}`, {
              headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
              this.searchedTicket = data.ticket;
              if (this.searchStatusAppId && data.ticket?.app?.id) {
                this.searchStatusAppId = data.ticket.app.id;
              }
              await this.fetchPublicChatMessages();
              this.startPublicChatPolling();
            } else {
              this.searchError = data.message || 'Nomor tiket tidak ditemukan.';
            }
          } catch (err) {
            console.error(err);
            this.searchError = 'Gagal terhubung ke server untuk mengecek status tiket.';
          } finally {
            this.isSearchingStatus = false;
          }
        },

        scrollToBottom() {
          setTimeout(() => {
            const containers = document.querySelectorAll('.chat-scroll-container');
            containers.forEach(c => {
              c.scrollTop = c.scrollHeight;
            });
          }, 100);
        },

        async fetchPublicChatMessages() {
          if (!this.searchedTicket?.id) return;
          try {
            const baseUrl = "{{ url('/public/tickets') }}";
            const res = await fetch(`${baseUrl}/${this.searchedTicket.id}/messages`, {
              headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
              const prevCount = this.publicChatMessages.length;
              this.publicChatMessages = data.messages;
              if (data.messages.length > prevCount) {
                this.scrollToBottom();
              }
            }
          } catch (err) {
            console.error(err);
          }
        },

        startPublicChatPolling() {
          this.stopPublicChatPolling();
          this.publicChatPollTimer = setInterval(() => {
            if (this.activeTab === 'cek-status' && this.searchedTicket?.id) {
              this.fetchPublicChatMessages();
            } else {
              this.stopPublicChatPolling();
            }
          }, 3000);
        },

        stopPublicChatPolling() {
          if (this.publicChatPollTimer) {
            clearInterval(this.publicChatPollTimer);
            this.publicChatPollTimer = null;
          }
        },

        async sendPublicMessage() {
          if ((!this.newPublicMessage.trim() && !this.publicChatAttachment) || !this.searchedTicket?.id) return;
          if (this.searchedTicket?.status === 'closed' || this.searchedTicket?.feedback) {
            this.showToast('Akses Ditolak! Tiket ini telah ditutup (Closed) atau telah diberi ulasan. Percakapan telah selesai dan tidak dapat menerima pesan baru.', 'warning');
            return;
          }
          this.isSendingPublicMessage = true;

          try {
            const baseUrl = "{{ url('/public/tickets') }}";
            const formData = new FormData();
            formData.append('message', this.newPublicMessage.trim());
            formData.append('sender_name', this.searchedTicket.user?.nama || 'Pelapor');
            if (this.publicReplyingTo?.id) {
              formData.append('reply_to_id', this.publicReplyingTo.id);
            }
            if (this.publicChatAttachment) {
              formData.append('attachment', this.publicChatAttachment);
            }

            const res = await fetch(`${baseUrl}/${this.searchedTicket.id}/messages`, {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
              },
              body: formData
            });
            if (res.status === 413) {
              this.showToast('Ukuran file terlalu besar dan melebihi batas upload server (PHP post_max_size).', 'error');
              return;
            }
            const rawText = await res.text();
            let data = {};
            try {
              data = rawText ? JSON.parse(rawText) : {};
            } catch (parseErr) {
              console.error('Non-JSON response:', res.status, rawText.slice(0, 300));
              this.showToast(`Server mengembalikan respons tidak valid (HTTP ${res.status}).`, 'error');
              return;
            }
            if (res.ok && data.success) {
              this.newPublicMessage = '';
              this.publicReplyingTo = null;
              this.clearPublicChatAttachment();
              await this.fetchPublicChatMessages();
              this.scrollToBottom();
            } else {
              const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : null;
              this.showToast(firstErr || data.message || `Gagal mengirim pesan (HTTP ${res.status}).`, 'error');
            }
          } catch (err) {
            console.error(err);
            this.showToast('Terjadi kesalahan jaringan saat mengirim pesan.', 'error');
          } finally {
            this.isSendingPublicMessage = false;
          }
        },

        viewCreatedTicketStatus() {
          if (this.createdTicket?.ticket_number) {
            const num = this.createdTicket.ticket_number;
            if (this.createdTicket.apps_id) {
              this.searchStatusAppId = this.createdTicket.apps_id;
            }
            this.closeSuccessModal();
            this.activeTab = 'cek-status';
            this.searchTicketStatus(num);
          }
        },

        copyTicketNumber() {
          if (this.createdTicket?.ticket_number) {
            navigator.clipboard.writeText(this.createdTicket.ticket_number);
            this.showToast('Nomor tiket berhasil disalin: ' + this.createdTicket.ticket_number, 'success');
          }
        },

        resetForm() {
          this.searchPelapor = '';
          this.selectedUserId = '';
          this.form = {
            user_id: '',
            nama_pelapor: '',
            email_pelapor: '',
            apps_id: '',
            feature_id: '',
            trouble_category_id: '',
            gedung: '',
            lantai: '',
            description: ''
          };
        },

        // Feedback State
        feedbackForm: {
          rating: 0,
          comment: ''
        },
        hoverRating: 0,
        isSubmittingFeedback: false,
        ratingLabels: {
          1: '⭐ Sangat Tidak Puas (1/5)',
          2: '⭐⭐ Kurang Puas (2/5)',
          3: '⭐⭐⭐ Cukup Puas (3/5)',
          4: '⭐⭐⭐⭐ Puas (4/5)',
          5: '⭐⭐⭐⭐⭐ Sangat Puas! (5/5)'
        },

        async submitFeedback() {
          if (!this.feedbackForm.rating) {
            this.showToast('Silakan pilih jumlah bintang rating (1 - 5)!', 'warning');
            return;
          }
          if (this.feedbackForm.rating <= 3 && !this.feedbackForm.comment.trim()) {
            this.showToast('Untuk rating bintang 3 ke bawah (1–3), Anda wajib mengisi ulasan/review terlebih dahulu!', 'warning');
            return;
          }
          this.isSubmittingFeedback = true;

          try {
            const res = await fetch('{{ route('public.ticket.feedback') }}', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              },
              body: JSON.stringify({
                ticket_id: this.searchedTicket.id,
                rating: this.feedbackForm.rating,
                comment: this.feedbackForm.comment
              })
            });

            const data = await res.json();
            if (data.success) {
              this.showToast('Terima kasih! Rating & ulasan Anda berhasil disimpan.', 'success');
              this.searchedTicket.feedback = data.feedback;
              this.feedbackForm = { rating: 0, comment: '' };
            } else {
              this.showToast(data.message || 'Gagal menyimpan rating.', 'error');
            }
          } catch (err) {
            console.error(err);
            this.showToast('Terjadi kesalahan saat mengirim rating.', 'error');
          } finally {
            this.isSubmittingFeedback = false;
          }
        },

        // Riwayat State
        searchRiwayatPelapor: '',
        selectedRiwayatUserId: '',
        showRiwayatDropdown: false,
        isLoadingRiwayat: false,
        riwayatData: null,

        get filteredRiwayatUsers() {
          if (!this.searchRiwayatPelapor || !this.searchRiwayatPelapor.trim()) return [];
          const q = this.searchRiwayatPelapor.toLowerCase().trim();
          return this.users.filter(u => 
            u.nama.toLowerCase().includes(q) || (u.email && u.email.toLowerCase().includes(q))
          ).slice(0, 10);
        },

        async selectRiwayatUser(user) {
          this.selectedRiwayatUserId = user.id;
          this.searchRiwayatPelapor = user.nama;
          this.showRiwayatDropdown = false;
          await this.fetchUserRiwayat(user.id);
        },

        async fetchUserRiwayat(userId = null) {
          const uId = userId || this.selectedRiwayatUserId;
          const nama = this.searchRiwayatPelapor ? this.searchRiwayatPelapor.trim() : '';
          if (!uId && !nama) {
            this.showToast('Silakan ketik atau pilih Nama Pelapor terlebih dahulu.', 'warning');
            return;
          }

          this.isLoadingRiwayat = true;
          this.riwayatData = null;

          try {
            const baseUrl = "{{ route('public.ticket.history') }}";
            const param = uId ? `user_id=${encodeURIComponent(uId)}` : `nama=${encodeURIComponent(nama)}`;
            const res = await fetch(`${baseUrl}?${param}`, {
              headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
              this.riwayatData = data;
            } else {
              this.showToast(data.message || 'Gagal memuat riwayat tiket.', 'error');
            }
          } catch (err) {
            console.error(err);
            this.showToast('Terjadi kesalahan saat memuat riwayat tiket.', 'error');
          } finally {
            this.isLoadingRiwayat = false;
          }
        },

        closeSuccessModal() {
          this.showSuccessModal = false;
          this.createdTicket = null;
        },

        // CHATBOT STATE & LOGIC (SUPPORT WIZARD SIMULATOR & LIVE AI)
        chatbotState: {
          mode: 'wizard', // 'wizard' (default) atau 'ai'
          step: 1,
          isTyping: false,
          isFinished: false,
          userInput: '',
          payload: {
            nama_pelapor: 'Saripudin',
            email_pelapor: 'saripudin@company.com',
            app_name: '',
            kategori_nama: '',
            gedung: 'Gedung 2 (Tangerang)',
            lantai: 'Lantai 7',
            description: ''
          },
          messages: []
        },

        initChatbot() {
          this.resetChatbotConversation();
        },

        resetChatbotConversation() {
          this.chatbotState.step = 1;
          this.chatbotState.isFinished = false;
          this.chatbotState.isTyping = false;
          this.chatbotState.userInput = '';
          this.chatbotState.payload = {
            nama_pelapor: 'Saripudin',
            email_pelapor: null,
            app_name: '',
            kategori_nama: '',
            gedung: 'Gedung 2 (Tangerang)',
            lantai: 'Lantai 7',
            description: ''
          };
          this.chatbotState.messages = [];

          if (this.chatbotState.mode === 'wizard') {
            this.pushBotMessage("Halo! Saya <strong>Asisten Step Wizard Helpdesk</strong>.\nSiapa nama lengkap Anda?", [
              { label: 'Saripudin', value: 'Saripudin' },
              { label: 'Budi Santoso', value: 'Budi Santoso' },
              { label: 'Citra Dewi', value: 'Citra Dewi' }
            ]);
          } else {
            this.pushBotMessage("Halo! Saya <strong>Bot Helpdesk IT (Live AI)</strong>.\nSilakan ceritakan kendala aplikasi yang Anda alami atau tanyakan seputar pemecahan masalah!");
          }
        },

        formatChatMessage(text) {
          if (!text) return '';
          return String(text)
            .replace(/<\s*(script|iframe|object|embed|style)[^>]*>[\s\S]*?<\/\s*\1\s*>/gi, '')
            .replace(/<\s*(script|iframe|object|embed)[^>]*\/?>/gi, '')
            .replace(/\son\w+\s*=\s*(['"]).*?\1/gi, '')
            .replace(/\son\w+\s*=\s*[^\s>]+/gi, '')
            .replace(/javascript\s*:/gi, '')
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/(?<!\*)\*(?!\s)([^*\n]+?)(?<!\s)\*(?!\*)/g, '<em>$1</em>')
            .replace(/^---+$/gm, '<hr class="my-2 border-line/40">');
        },

        pushBotMessage(text, options = null) {
          const now = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
          this.chatbotState.messages.push({
            sender: 'bot',
            text: this.formatChatMessage(text),
            options: options,
            time: now
          });
          this.scrollChatbotBottom();
        },

        pushUserMessage(text) {
          const now = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
          this.chatbotState.messages.push({
            sender: 'user',
            text: text,
            options: null,
            time: now
          });
          this.scrollChatbotBottom();
        },

        scrollChatbotBottom() {
          setTimeout(() => {
            const container = document.getElementById('chatbot-messages-container');
            if (container) container.scrollTop = container.scrollHeight;
          }, 100);
        },

        handleChatbotOptionClick(opt) {
          if (this.chatbotState.isTyping || (this.chatbotState.isFinished && opt.extraData?.action !== 'check_status' && opt.extraData?.action !== 'reset')) return;
          if (opt.extraData?.action === 'check_status') {
            this.searchTicketStatus(opt.value);
            this.activeTab = 'cek-status';
          } else if (opt.extraData?.action === 'reset') {
            this.resetChatbotConversation();
          } else {
            this.processChatbotStepInput(opt.label, opt.value, opt.extraData);
          }
        },

        async sendChatbotUserMessage() {
          if (!this.chatbotState.userInput.trim() || this.chatbotState.isTyping || this.chatbotState.isFinished) return;
          const val = this.chatbotState.userInput.trim();
          this.chatbotState.userInput = '';

          if (this.chatbotState.mode === 'ai') {
            await this.sendAiChatMessage(val);
          } else {
            this.processChatbotStepInput(val, val);
          }
        },

        async sendAiChatMessage(userMsgText) {
          this.pushUserMessage(userMsgText);
          this.chatbotState.isTyping = true;

          try {
            const res = await fetch('/api/v1/chatbot/chat', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              },
              body: JSON.stringify({
                message: userMsgText,
                history: this.chatbotState.messages.slice(-8)
              })
            });

            const data = await res.json();
            this.chatbotState.isTyping = false;

            if (data.reply) {
              this.pushBotMessage(data.reply);
            }

            if (data.create_ticket && data.ticket_data) {
              this.chatbotState.isTyping = true;
              this.pushBotMessage(`AI mendeteksi data pembuatan tiket telah lengkap. Mengirimkan data ke <strong>REST API Ticketing</strong>...`);

              const ticketRes = await fetch('/api/v1/tickets/external-create', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json'
                },
                body: JSON.stringify(data.ticket_data)
              });

              const ticketResult = await ticketRes.json();
              this.chatbotState.isTyping = false;

              if (ticketResult.success && ticketResult.data) {
                this.chatbotState.isFinished = true;
                const d = ticketResult.data;
                const successHtml = `<strong>TIKET BERHASIL DIBUAT OLEH AI VIA API!</strong>\n\n` +
                  `• <strong>Nomor Tiket</strong>: <span class="font-mono font-bold text-amber-600">${d.ticket_number}</span>\n` +
                  `• <strong>Pelapor</strong>: ${d.pelapor}\n` +
                  `• <strong>Aplikasi</strong>: ${d.app}\n` +
                  `• <strong>Kategori</strong>: ${d.category}\n` +
                  `• <strong>PIC Ditugaskan</strong>: <strong class="text-brand">${d.assigned_pic}</strong>\n` +
                  `• <strong>Status Awal</strong>: <span class="px-2 py-0.5 rounded bg-warnsoft text-warn font-bold text-[11px]">OPEN (Menunggu Konfirmasi PIC)</span>`;

                this.pushBotMessage(successHtml, [
                  { label: 'Cek Status Tiket Ini', value: d.ticket_number, extraData: { action: 'check_status' } },
                  { label: 'Mulai Percakapan Baru', value: 'reset', extraData: { action: 'reset' } }
                ]);

                this.showToast(`Tiket #${d.ticket_number} berhasil dibuat oleh AI!`, 'success');
              }
            }
          } catch (err) {
            console.error(err);
            this.chatbotState.isTyping = false;
            this.pushBotMessage(`❌ Terjadi kesalahan jaringan saat terhubung ke server AI.`);
          }
        },

        async processChatbotStepInput(displayLabel, actualValue, extraData = null) {
          this.pushUserMessage(displayLabel);
          this.chatbotState.isTyping = true;

          await new Promise(r => setTimeout(r, 600));

          const step = this.chatbotState.step;

          if (step === 1) {
            this.chatbotState.payload.nama_pelapor = actualValue;
            this.chatbotState.payload.email_pelapor = null;
            this.chatbotState.step = 2;
            this.chatbotState.isTyping = false;

            const appOptions = (this.apps || []).map(a => ({ label: a.nama, value: a.nama }));
            this.pushBotMessage(`Halo <strong>${actualValue}</strong>! 👋\nAplikasi apa yang sedang mengalami kendala?`, appOptions);

          } else if (step === 2) {
            this.chatbotState.payload.app_name = actualValue;
            this.chatbotState.step = 3;
            this.chatbotState.isTyping = false;

            const catOptions = (this.categories || []).map(c => ({ label: c.nama, value: c.nama }));
            this.pushBotMessage(`Baik, kendala pada aplikasi <strong>${actualValue}</strong>.\nApa jenis/kategori permasalahan yang Anda alami?`, catOptions);

          } else if (step === 3) {
            this.chatbotState.payload.kategori_nama = actualValue;
            this.chatbotState.step = 4;
            this.chatbotState.isTyping = false;

            const locOptions = [
              { label: 'Gedung 2 (Tangerang) — Lantai 7', value: 'Gedung 2 (Tangerang)', extraData: { gedung: 'Gedung 2 (Tangerang)', lantai: 'Lantai 7' } },
              { label: 'Gedung Utama (Kantor Pusat) — Lantai 3', value: 'Gedung Utama (Kantor Pusat)', extraData: { gedung: 'Gedung Utama (Kantor Pusat)', lantai: 'Lantai 3' } },
              { label: 'Gedung Utama (Kantor Pusat) — Lantai 1', value: 'Gedung Utama (Kantor Pusat)', extraData: { gedung: 'Gedung Utama (Kantor Pusat)', lantai: 'Lantai 1' } }
            ];
            this.pushBotMessage(`Kategori: <strong>${actualValue}</strong>.\nDi mana lokasi Gedung & Lantai Anda saat ini?`, locOptions);

          } else if (step === 4) {
            if (extraData && extraData.gedung) {
              this.chatbotState.payload.gedung = extraData.gedung;
              this.chatbotState.payload.lantai = extraData.lantai;
            } else {
              const floorMatch = actualValue.match(/(?:lantai|lt\.?)\s*(\d+)|^\s*(\d+)\s*$/i);
              let parsedLantai = 'Lantai 1';
              if (floorMatch) {
                const num = floorMatch[1] || floorMatch[2];
                parsedLantai = 'Lantai ' + num;
              } else if (actualValue) {
                parsedLantai = actualValue.toLowerCase().startsWith('lantai') ? actualValue : 'Lantai ' + actualValue;
              }
              this.chatbotState.payload.gedung = actualValue;
              this.chatbotState.payload.lantai = parsedLantai;
            }
            this.chatbotState.step = 5;
            this.chatbotState.isTyping = false;

            this.pushBotMessage(`Terima kasih. Terakhir, silakan jelaskan <strong>deskripsi kendala secara detail</strong> (contoh: User mengalami kendala gagal login pada aplikasi payroll):`);

          } else if (step === 5) {
            this.chatbotState.payload.description = actualValue;
            this.chatbotState.step = 6;

            this.pushBotMessage(`Sedang mengirimkan data ke dan melakukan auto-routing ke PIC aktif...`);

            try {
              const res = await fetch('/api/v1/tickets/external-create', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json'
                },
                body: JSON.stringify(this.chatbotState.payload)
              });

              const data = await res.json();
              this.chatbotState.isTyping = false;

              if (data.success && data.data) {
                this.chatbotState.isFinished = true;
                const d = data.data;
                const successHtml = `<strong>TIKET BERHASIL DIBUAT VIA API!</strong>\n\n` +
                  `• <strong>Nomor Tiket</strong>: <span class="font-mono font-bold text-amber-600">${d.ticket_number}</span>\n` +
                  `• <strong>Pelapor</strong>: ${d.pelapor}\n` +
                  `• <strong>Aplikasi</strong>: ${d.app}\n` +
                  `• <strong>Kategori</strong>: ${d.category}\n` +
                  `• <strong>PIC Ditugaskan</strong>: <strong class="text-brand">${d.assigned_pic}</strong>\n` +
                  `• <strong>Status Awal</strong>: <span class="px-2 py-0.5 rounded bg-warnsoft text-warn font-bold text-[11px]">OPEN (Menunggu Konfirmasi PIC)</span>\n\n` +
                  `Tiket telah dikirim ke Dashboard PIC <strong>${d.assigned_pic}</strong> dan tombol <em>Accept Task</em> telah diaktifkan.`;

                this.pushBotMessage(successHtml, [
                  { label: 'Cek Status Tiket Ini', value: d.ticket_number, extraData: { action: 'check_status' } },
                  { label: 'Buat Tiket Baru via Chatbot', value: 'reset', extraData: { action: 'reset' } }
                ]);
                

                this.showToast(`Tiket #${d.ticket_number} berhasil dibuat via API Chatbot Layanan!`, 'success');
              } else {
                this.pushBotMessage(`❌ Gagal membuat tiket: ${data.message || 'Terjadi kesalahan pada server.'}`);
              }

            } catch (err) {
              console.error(err);
              this.chatbotState.isTyping = false;
              this.pushBotMessage(`❌ Terjadi kesalahan jaringan saat mengirimkan tiket ke API.`);
            }
          } else if (this.chatbotState.isFinished) {
            this.chatbotState.isTyping = false;
            if (extraData?.action === 'check_status') {
              this.searchTicketStatus(actualValue);
              this.activeTab = 'cek-status';
            } else {
              this.resetChatbotConversation();
            }
          }
        }
      }));
    });
  </script>
</body>
</html>
