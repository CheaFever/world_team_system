<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WT World Team Dom - Student Management</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- SheetJS (XLSX) សម្រាប់ Export និង Import Excel -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!-- Google Fonts: Plus Jakarta Sans & Kantumruy Pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', '"Kantumruy Pro"', 'sans-serif'],
          },
          colors: {
            sidebarBg: '#0f172a',
            sidebarHover: '#1e293b',
            sidebarActive: '#3b82f6',
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', 'Kantumruy Pro', sans-serif;
      -webkit-tap-highlight-color: transparent;
      background-color: #f1f5f9;
    }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
  </style>
</head>
<body class="text-slate-800 antialiased min-h-screen flex overflow-x-hidden">

  @php
    $currentAdmin = Auth::guard('admin')->user();
    $unreadCount = \App\Models\AdminNotification::where('is_read', false)->count();
    $recentNotifications = \App\Models\AdminNotification::latest()->take(5)->get();

    $totalStudentsCount = $students->count();
    $maleCount = $students->where('gender', 'male')->count();
    $femaleCount = $students->where('gender', 'female')->count();
  @endphp

  <!-- MOBILE SIDEBAR BACKDROP OVERLAY -->
  <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/60 z-30 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden backdrop-blur-sm"></div>

  <!-- SIDEBAR -->
  <aside id="mainSidebar" class="fixed lg:static top-0 bottom-0 left-0 w-68 bg-gradient-to-b from-[#0f172a] via-[#101c42] to-[#0f172a] text-white flex flex-col justify-between z-40 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-xl flex-shrink-0 min-h-screen border-r border-slate-800/80">
    <div class="p-5 flex flex-col gap-6 overflow-y-auto">
      <div class="flex items-center justify-between px-1 pt-1">
        <div class="flex items-center gap-3.5">
          <div class="w-11 h-11 rounded-2xl bg-white flex items-center justify-center p-0.5 shadow-md overflow-hidden ring-2 ring-blue-400/50">
            <img id="schoolLogoImg" src="{{ asset('images/Logo WT.png') }}" alt="WT Logo" class="w-full h-full object-cover rounded-xl" onerror="this.onerror=null; this.src='https://placehold.co/100x100/101c42/ffffff?text=WT';" />
          </div>
          <div>
            <div class="flex items-center gap-1.5">
              <h1 class="text-sm font-extrabold tracking-wider text-white">WT</h1>
              <span class="text-[10px] bg-blue-500/20 text-blue-300 border border-blue-400/30 px-1.5 py-0.2 rounded font-semibold">DOM</span>
            </div>
            <p class="text-[13px] font-bold text-slate-100 leading-tight">World Team Dom</p>
            <p class="text-[10px] text-slate-400 font-normal">Build Your Future</p>
          </div>
        </div>
        <button id="closeSidebarBtn" class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/10 focus:outline-none">
          <i class="fa-solid fa-xmark text-lg"></i>
        </button>
      </div>

      <nav class="flex flex-col gap-1.5">
        <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-400/80 mb-1">Main Menu</p>
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-medium transition-all duration-200">
          <i class="fa-solid fa-house w-4 text-center text-slate-400"></i>
          <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.profile') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-medium transition-all duration-200">
          <i class="fa-regular fa-user w-4 text-center text-slate-400"></i>
          <span>Profile</span>
        </a>
        <a href="{{ route('admin.dorm-groups.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-medium transition-all duration-200">
          <i class="fa-solid fa-bed w-4 text-center text-slate-400"></i>
          <span>Dorm Groups</span>
        </a>
        <a href="{{ route('admin.students.index') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-semibold shadow-lg shadow-blue-600/30 transition-all">
          <i class="fa-solid fa-users w-4 text-center"></i>
          <span>Student Information</span>
        </a>

        <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-400/80 mt-3 mb-1">Meetings & Events</p>
        <a href="{{ route('meeting-sunday.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-medium transition-all duration-200">
          <i class="fa-regular fa-calendar w-4 text-center text-slate-400"></i>
          <span>Meeting of Sunday</span>
        </a>
        <a href="{{ route('meeting-mw.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-medium transition-all duration-200">
          <i class="fa-regular fa-calendar-days w-4 text-center text-slate-400"></i>
          <span>Meeting of Mon - Wed</span>
        </a>
        <a href="{{ route('meeting-sat-sunday.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-medium transition-all duration-200">
          <i class="fa-regular fa-calendar-check w-4 text-center text-slate-400"></i>
          <span>Meeting of Sat & Sun</span>
        </a>
           <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-medium transition-all duration-200">
          <i class="fa-regular fa-calendar-plus w-4 text-center text-slate-400"></i>
          <span>Events</span>
        </a>
      </nav>
    </div>

    <div class="relative overflow-hidden w-full h-36 flex flex-col justify-end p-4 border-t border-slate-800 flex-shrink-0">
      <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=600&q=80" alt="Campus Building" class="absolute inset-0 w-full h-full object-cover opacity-25" onerror="this.onerror=null; this.src='https://placehold.co/600x300/101c42/ffffff?text=Western+Campus';" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] via-[#0f172a]/80 to-transparent"></div>
      <div class="relative z-10 text-center bg-white/5 backdrop-blur-xs border border-white/10 rounded-xl p-2.5">
        <p class="text-[11px] font-semibold text-slate-100 leading-snug">"Education is the key to a brighter future"</p>
      </div>
    </div>
  </aside>

  <!-- MAIN CONTENT CONTAINER -->
  <main class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto w-full">
    
    <!-- TOP NAVIGATION BAR -->
    <header class="w-full bg-white/85 backdrop-blur-md border-b border-slate-200/80 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-20">
      <div class="flex items-center gap-3 flex-1">
        <button id="mobileMenuBtn" class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-xl hover:bg-slate-100 focus:outline-none transition active:scale-95">
          <i class="fa-solid fa-bars text-lg"></i>
        </button>
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100">
            <i class="fa-solid fa-users text-sm"></i>
          </div>
          <div>
            <span class="text-sm sm:text-base font-bold text-slate-800 block leading-none">Student Management System</span>
            <span class="text-[11px] text-slate-400 hidden sm:inline">ប្រព័ន្ធគ្រប់គ្រងព័ត៌មាននិស្សិត និងក្រុមស្នាក់នៅ</span>
          </div>
        </div>
      </div>

      <div class="flex items-center gap-3 sm:gap-4">
        <!-- NOTIFICATION SECTION -->
        <div class="relative">
          <button id="notifBtn" class="relative text-slate-600 hover:text-blue-600 transition p-2.5 rounded-xl hover:bg-slate-100 focus:outline-none">
            <i class="fa-regular fa-bell text-base sm:text-lg"></i>
            <span id="notifBadge" class="{{ $unreadCount > 0 ? '' : 'hidden' }} absolute top-1.5 right-1.5 bg-rose-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-white">
              {{ $unreadCount }}
            </span>
          </button>

          <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border border-slate-200 rounded-2xl shadow-2xl py-2 z-50 transition-all">
            <div class="px-4 py-2.5 border-b border-slate-100 flex items-center justify-between">
              <span class="text-xs font-bold text-slate-800">Notifications</span>
              <span class="text-[10px] bg-blue-50 text-blue-600 font-semibold px-2.5 py-0.5 rounded-full">ថ្មីៗ</span>
            </div>
            <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
              @forelse($recentNotifications as $notif)
                <div class="p-3.5 hover:bg-slate-50 transition text-left">
                  <div class="flex items-center gap-2">
                    @if($notif->type === 'created')
                      <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    @elseif($notif->type === 'updated')
                      <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    @else
                      <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    @endif
                    <p class="text-xs font-semibold text-slate-800">{{ $notif->title }}</p>
                  </div>
                  <p class="text-[11px] text-slate-600 mt-1 pl-4">{{ $notif->message }}</p>
                  <span class="text-[10px] text-slate-400 mt-1 pl-4 block">{{ $notif->created_at->diffForHumans() }}</span>
                </div>
              @empty
                <div class="p-6 text-center text-xs text-slate-400">មិនមានដំណឹងថ្មីទេ</div>
              @endforelse
            </div>
          </div>
        </div>

        <!-- Admin Profile Dropdown -->
        <div class="relative">
          <div id="adminDropdownTrigger" class="flex items-center gap-2.5 cursor-pointer group p-1.5 pr-3 rounded-full border border-slate-200/80 hover:border-blue-300 bg-white hover:bg-slate-50 transition select-none shadow-2xs">
            <div class="w-8 h-8 rounded-full overflow-hidden bg-slate-200 flex items-center justify-center ring-2 ring-blue-500/20">
              @if($currentAdmin && $currentAdmin->image && file_exists(public_path('uploads/admins/' . $currentAdmin->image)))
                <img src="{{ asset('uploads/admins/' . $currentAdmin->image) }}" alt="Admin Photo" class="w-full h-full object-cover"/>
              @else
                <div class="w-full h-full bg-gradient-to-tr from-blue-600 to-indigo-500 text-white flex items-center justify-center text-xs font-bold">
                  {{ strtoupper(substr($currentAdmin->username ?? 'A', 0, 1)) }}
                </div>
              @endif
            </div>
            <div class="hidden sm:flex flex-col text-left">
              <span class="text-xs font-bold text-slate-800 leading-tight">{{ $currentAdmin->full_name ?? $currentAdmin->username ?? 'Administrator' }}</span>
              <span class="text-[10px] text-slate-400 font-medium">Administrator</span>
            </div>
            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-0.5"></i>
          </div>

          <div id="adminDropdownMenu" class="hidden absolute right-0 mt-2 w-52 bg-white border border-slate-200 rounded-2xl shadow-2xl py-2 z-50 transition-all duration-200">
            <div class="px-4 py-2.5 border-b border-slate-100">
              <p class="text-xs font-bold text-slate-800 truncate">{{ $currentAdmin->full_name ?? $currentAdmin->username ?? 'Administrator' }}</p>
              <p class="text-[11px] text-slate-400 truncate">#ADM-{{ str_pad($currentAdmin->id ?? 1, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
            <a href="{{ route('admin.profile') }}" class="px-4 py-2.5 text-xs text-slate-700 hover:bg-slate-50 flex items-center gap-2.5 transition font-medium">
              <i class="fa-regular fa-user text-slate-400"></i>
              <span>My Profile</span>
            </a>
            <div class="border-t border-slate-100 my-1"></div>
            <form action="{{ route('admin.logout') }}" method="POST" class="m-0 p-0">
              @csrf
              <button type="submit" class="w-full text-left px-4 py-2.5 text-xs text-rose-600 hover:bg-rose-50 flex items-center gap-2.5 font-semibold transition">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Log Out</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <!-- STUDENT MANAGEMENT MAIN BODY CONTENT -->
    <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full space-y-6">

      <!-- Header: Title & Action Buttons -->
      <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
          <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
            <span class="w-2 h-7 rounded-full bg-blue-600 inline-block"></span>
            Student Registrations
          </h2>
          <p class="text-xs sm:text-sm text-slate-500 mt-1 pl-4.5">គ្រប់គ្រងព័ត៌មាននិស្សិត ក្រុមស្នាក់នៅ និងប្រវត្តិគ្រួសារ</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
          <!-- ប៊ូតុង IMPORT (EXCEL & PHOTO) -->
          <button 
            type="button" 
            onclick="openImportModal()" 
            class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white text-xs sm:text-sm font-semibold shadow-md shadow-violet-600/20 transition flex items-center gap-2 active:scale-95"
          >
            <i class="fa-solid fa-file-import text-sm"></i>
            <span>Import (Excel / Photo)</span>
          </button>

          <!-- ប៊ូតុង EXPORT EXCEL -->
          <button 
            type="button" 
            onclick="exportStudentsToExcel()" 
            class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs sm:text-sm font-semibold shadow-md shadow-emerald-600/20 transition flex items-center gap-2 active:scale-95"
          >
            <i class="fa-solid fa-file-excel text-sm"></i>
            <span>Export Excel (.xlsx)</span>
          </button>

          <!-- ប៊ូតុង NEW STUDENT -->
          <button 
            type="button" 
            onclick="openCreateModal()" 
            class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs sm:text-sm font-semibold shadow-md shadow-blue-600/20 transition flex items-center gap-2 active:scale-95"
          >
            <i class="fa-solid fa-plus text-xs"></i>
            <span>New Student</span>
          </button>
        </div>
      </div>

      <!-- STAT CARDS សង្ខេបនិស្សិត -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">និស្សិតសរុប (Total Students)</p>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-800 mt-1">{{ $totalStudentsCount }} <span class="text-xs font-normal text-slate-400">នាក់</span></h3>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
            <i class="fa-solid fa-users"></i>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">និស្សិតប្រុស (Male Students)</p>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-indigo-600 mt-1">{{ $maleCount }} <span class="text-xs font-normal text-slate-400">នាក់</span></h3>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
            <i class="fa-solid fa-mars"></i>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">និស្សិតស្រី (Female Students)</p>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-pink-600 mt-1">{{ $femaleCount }} <span class="text-xs font-normal text-slate-400">នាក់</span></h3>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center text-xl">
            <i class="fa-solid fa-venus"></i>
          </div>
        </div>
      </div>

      <!-- Flash Alerts -->
      @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-2xl text-sm flex items-center justify-between shadow-sm">
          <div class="flex items-center gap-3">
            <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
              <i class="fa-solid fa-check text-xs"></i>
            </div>
            <span class="font-semibold">{{ session('success') }}</span>
          </div>
          <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold text-lg">&times;</button>
        </div>
      @endif

      @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl text-sm shadow-sm">
          <ul class="list-disc list-inside space-y-1 font-medium">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Search & Filter Form -->
      <form method="GET" action="{{ route('admin.students.index') }}" class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-sm flex flex-col md:flex-row gap-3">
        <div class="relative flex-1">
          <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
          <input type="text" name="search" value="{{ request('search') }}" placeholder="ស្វែងរក Student ID, ឈ្មោះខ្មែរ/អង់គ្លេស, លេខទូរស័ព្ទ, អ៊ីមែល..." class="w-full rounded-xl border-slate-300 border pl-9 pr-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>

        <select name="gender" class="rounded-xl border-slate-300 border px-3.5 py-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
          <option value="">All Genders (គ្រប់ភេទ)</option>
          <option value="male" {{ request('gender') === 'male' ? 'selected' : '' }}>Male</option>
          <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>Female</option>
          <option value="other" {{ request('gender') === 'other' ? 'selected' : '' }}>Other</option>
        </select>

        <select name="dorm_group_id" class="rounded-xl border-slate-300 border px-3.5 py-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
          <option value="">All Dorm Groups (គ្រប់ក្រុម)</option>
          @foreach($groups as $group)
            <option value="{{ $group->id }}" {{ request('dorm_group_id') == $group->id ? 'selected' : '' }}>
              {{ $group->group_name }}
            </option>
          @endforeach
        </select>

        <div class="flex gap-2">
          <button type="submit" class="flex-1 md:flex-none px-5 py-2.5 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-700 transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-filter text-xs"></i> Filter
          </button>
          <a href="{{ route('admin.students.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-medium text-center hover:bg-slate-50 transition flex items-center justify-center">
            Reset
          </a>
        </div>
      </form>

      <!-- Students Table -->
      <div class="bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table id="studentsTable" class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50/90 text-slate-600 uppercase text-[11px] font-bold tracking-wider">
              <tr>
                <th class="px-4 py-4 text-left">Photo</th>
                <th class="px-4 py-4 text-left">Student ID</th>
                <th class="px-4 py-4 text-left">Khmer Name</th>
                <th class="px-4 py-4 text-left">English Name</th>
                <th class="px-4 py-4 text-left">Gender</th>
                <th class="px-4 py-4 text-left">Phone</th>
                <th class="px-4 py-4 text-left">Dorm Group</th>
                <th class="px-4 py-4 text-center">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @forelse($students as $student)
                <tr class="student-row hover:bg-blue-50/30 transition-colors"
                    data-id="{{ $student->student_ID }}"
                    data-khmer="{{ $student->name_khmer }}"
                    data-english="{{ $student->name_english }}"
                    data-gender="{{ ucfirst($student->gender ?? '') }}"
                    data-dob="{{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '' }}"
                    data-pob="{{ $student->place_of_birth ?? '' }}"
                    data-phone="{{ $student->phone_number }}"
                    data-email="{{ $student->email }}"
                    data-group="{{ $student->dormGroup?->group_name ?? '—' }}"
                    data-family="{{ $student->family ?? '' }}"
                    data-sibling="{{ $student->have_sibling ? 'Yes' : 'No' }}"
                    data-fulltime="{{ $student->full_time ?? 0 }}"
                    data-absent="{{ $student->absent ?? 0 }}"
                    data-permission="{{ $student->permission ?? 0 }}"
                    data-mother-name="{{ $student->mother_name ?? '' }}"
                    data-mother-phone="{{ $student->mother_phone ?? '' }}"
                    data-mother-job="{{ $student->mother_job ?? '' }}"
                    data-father-name="{{ $student->father_name ?? '' }}"
                    data-father-phone="{{ $student->father_phone ?? '' }}"
                    data-father-job="{{ $student->father_job ?? '' }}"
                >
                  <td class="px-4 py-3.5 whitespace-nowrap">
                    @if($student->profile_image)
                      <img src="{{ asset('storage/' . $student->profile_image) }}" class="w-10 h-10 rounded-full object-cover ring-2 ring-slate-200 shadow-2xs" alt="">
                    @else
                      <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 text-blue-700 flex items-center justify-center text-xs font-extrabold">
                        {{ mb_substr($student->name_english ?? $student->name_khmer ?? 'S', 0, 1) }}
                      </div>
                    @endif
                  </td>
                  <td class="px-4 py-3.5 whitespace-nowrap font-mono text-xs font-bold text-slate-900">{{ $student->student_ID ?? '—' }}</td>
                  <td class="px-4 py-3.5 whitespace-nowrap font-medium text-slate-800">{{ $student->name_khmer ?? '—' }}</td>
                  <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-slate-700">{{ $student->name_english ?? '—' }}</td>
                  <td class="px-4 py-3.5 whitespace-nowrap">
                    @if(strtolower($student->gender ?? '') === 'male')
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                        <i class="fa-solid fa-mars text-[10px]"></i> Male
                      </span>
                    @elseif(strtolower($student->gender ?? '') === 'female')
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-pink-50 text-pink-700">
                        <i class="fa-solid fa-venus text-[10px]"></i> Female
                      </span>
                    @else
                      <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 capitalize">{{ $student->gender ?? '—' }}</span>
                    @endif
                  </td>
                  <td class="px-4 py-3.5 whitespace-nowrap text-slate-600 text-xs font-mono">{{ $student->phone_number ?? '—' }}</td>
                  <td class="px-4 py-3.5 whitespace-nowrap">
                    <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">
                      {{ $student->dormGroup?->group_name ?? '—' }}
                    </span>
                  </td>
                  <td class="px-4 py-3.5 whitespace-nowrap text-center">
                    <div class="flex items-center justify-center gap-1.5">
                      <button type="button" onclick="openShowModal({{ json_encode($student) }}, '{{ $student->dormGroup?->group_name ?? '—' }}')" class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white text-xs font-semibold transition" title="View">
                        <i class="fa-regular fa-eye"></i>
                      </button>
                      <button type="button" onclick="openEditModal({{ json_encode($student) }})" class="px-2.5 py-1.5 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white text-xs font-semibold transition" title="Edit">
                        <i class="fa-regular fa-pen-to-square"></i>
                      </button>
                      <form action="{{ route('admin.students.destroy', $student) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុបនិស្សិតនេះមែនទេ?');" class="inline">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-semibold transition" title="Delete">
                          <i class="fa-regular fa-trash-can"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                    <i class="fa-regular fa-folder-open text-3xl mb-2 block text-slate-300"></i>
                    មិនមានទិន្នន័យនិស្សិតទេ។
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </main>

  {{-- ========================================================= --}}
  {{-- 0. IMPORT MODAL (EXCEL & BULK PHOTOS - NULLABLE SUPPORT)  --}}
  {{-- ========================================================= --}}
  <div id="importModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto border border-slate-100">
      <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center sticky top-0 bg-white z-10">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-violet-100 text-violet-600 flex items-center justify-center">
            <i class="fa-solid fa-file-import"></i>
          </div>
          <div>
            <h3 class="text-lg font-extrabold text-slate-900">Import Student Data</h3>
            <p class="text-[11px] text-slate-400">នាំចូលទិន្នន័យពី Excel (អាចទទេ/Null បាន) ឬ រូបថតច្រើនសន្លឹក</p>
          </div>
        </div>
        <button onclick="closeModal('importModal')" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center text-xl font-bold">&times;</button>
      </div>

      <!-- Tabs Navigation -->
      <div class="px-6 pt-4 border-b border-slate-100 flex gap-2 bg-slate-50/50">
        <button type="button" id="tabExcelBtn" onclick="switchImportTab('excel')" class="px-4 py-2.5 text-xs font-bold rounded-t-xl border-b-2 border-violet-600 text-violet-700 bg-white transition">
          <i class="fa-solid fa-file-excel mr-1.5"></i> 1. Import by Excel (.xlsx / .csv)
        </button>
        <button type="button" id="tabPhotoBtn" onclick="switchImportTab('photo')" class="px-4 py-2.5 text-xs font-bold rounded-t-xl border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition">
          <i class="fa-solid fa-images mr-1.5"></i> 2. Import by Photos (Bulk Upload)
        </button>
      </div>

      <!-- TAB 1: EXCEL IMPORT -->
      <div id="importExcelSection" class="p-6 space-y-5">
        <div class="bg-violet-50/70 border border-violet-100 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="text-xs text-slate-700 space-y-1">
            <p class="font-bold text-violet-900"><i class="fa-solid fa-circle-info mr-1"></i> ការណែនាំសម្រាប់ Excel Import:</p>
            <p>• គ្រប់ Column ទាំងអស់អាចទុកទទេ (Null) បាន ប្រសិនបើមិនទាន់មានទិន្នន័យ។</p>
            <p>• ប្រសិនបើ <span class="font-mono font-bold">Student ID</span> មានរួចហើយ ប្រព័ន្ធនឹងធ្វើបច្ចុប្បន្នភាព (Update) ជំនួសការបង្កើតថ្មី។</p>
          </div>
          <button type="button" onclick="downloadSampleExcelTemplate()" class="shrink-0 px-3.5 py-2 rounded-xl bg-white border border-violet-200 text-violet-700 hover:bg-violet-600 hover:text-white text-xs font-bold shadow-2xs transition flex items-center gap-1.5">
            <i class="fa-solid fa-download"></i> Download Template
          </button>
        </div>

        <!-- File Input -->
        <div class="border-2 border-dashed border-slate-300 hover:border-violet-400 rounded-2xl p-6 text-center transition bg-slate-50/50">
          <input type="file" id="excelImportInput" accept=".xlsx, .xls, .csv" class="hidden" onchange="handleExcelFileSelect(event)">
          <label for="excelImportInput" class="cursor-pointer flex flex-col items-center">
            <div class="w-12 h-12 rounded-2xl bg-violet-100 text-violet-600 flex items-center justify-center text-xl mb-2">
              <i class="fa-solid fa-cloud-arrow-up"></i>
            </div>
            <span class="text-sm font-bold text-slate-700">ចុចទីនេះដើម្បីជ្រើសរើស File Excel (.xlsx, .xls, .csv)</span>
            <span id="selectedExcelName" class="text-xs text-slate-400 mt-1">មិនទាន់បានជ្រើសរើស File ទេ</span>
          </label>
        </div>

        <!-- Preview Table -->
        <div id="excelPreviewContainer" class="hidden space-y-2">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-slate-700">ទិន្នន័យដែលបានអាន (<span id="excelRowCount" class="text-violet-600">0</span> ជួរ):</span>
            <span class="text-[11px] text-slate-400">បង្ហាញ 5 ជួរដំបូងជាគំរូ</span>
          </div>
          <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="min-w-full text-xs divide-y divide-slate-200">
              <thead class="bg-slate-50 text-slate-600 font-bold">
                <tr>
                  <th class="px-3 py-2 text-left">Student ID</th>
                  <th class="px-3 py-2 text-left">Khmer Name</th>
                  <th class="px-3 py-2 text-left">English Name</th>
                  <th class="px-3 py-2 text-left">Gender</th>
                  <th class="px-3 py-2 text-left">Phone</th>
                  <th class="px-3 py-2 text-left">Dorm Group</th>
                </tr>
              </thead>
              <tbody id="excelPreviewBody" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
          <button type="button" onclick="closeModal('importModal')" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">Cancel</button>
          <button type="button" id="submitExcelImportBtn" onclick="submitExcelImport()" disabled class="px-6 py-2.5 rounded-xl bg-violet-600 disabled:bg-slate-300 hover:bg-violet-700 text-white text-xs font-semibold transition shadow-md flex items-center gap-2">
            <i class="fa-solid fa-check"></i> Start Import Excel
          </button>
        </div>
      </div>

      <!-- TAB 2: PHOTO BULK IMPORT -->
      <div id="importPhotoSection" class="p-6 space-y-5 hidden">
        <div class="bg-blue-50/70 border border-blue-100 rounded-2xl p-4 text-xs text-slate-700 space-y-1.5">
          <p class="font-bold text-blue-900"><i class="fa-solid fa-camera mr-1"></i> របៀប Import រូបថតនិស្សិតជាច្រើនសន្លឹកក្នុងពេលតែមួយ:</p>
          <p>1. ដាក់ឈ្មោះ File រូបថតតាម <span class="font-mono font-bold bg-white px-1.5 py-0.5 rounded border">Student_ID.jpg</span> (ឧទាហរណ៍៖ <span class="font-mono text-blue-700">WT-001.jpg</span> ឬ <span class="font-mono text-blue-700">WT-002.png</span>)។</p>
          <p>2. ប្រសិនបើមាន <span class="font-mono font-bold">Student ID</span> ក្នុងប្រព័ន្ធ វានឹងភ្ជាប់រូបថតឱ្យនិស្សិតនោះដោយស្វ័យប្រវត្តិ។</p>
          <p>3. ប្រសិនបើ <span class="font-mono font-bold">Student ID</span> មិនទាន់មានក្នុងប្រព័ន្ធ អ្នកអាចធីកជម្រើសខាងក្រោម ដើម្បីបង្កើតនិស្សិតថ្មីដោយទុកទិន្នន័យផ្សេងទៀតជា <span class="font-bold">Null</span>។</p>
        </div>

        <form action="{{ route('admin.students.import-photos') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
          @csrf
          <div class="border-2 border-dashed border-slate-300 hover:border-blue-400 rounded-2xl p-6 text-center transition bg-slate-50/50">
            <input type="file" name="photos[]" id="photoImportInput" accept="image/*" multiple required class="hidden" onchange="handlePhotoFilesSelect(event)">
            <label for="photoImportInput" class="cursor-pointer flex flex-col items-center">
              <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl mb-2">
                <i class="fa-solid fa-images"></i>
              </div>
              <span class="text-sm font-bold text-slate-700">ជ្រើសរើសរូបថតនិស្សិត (អាចជ្រើសរើសម្តងច្រើនសន្លឹក)</span>
              <span id="selectedPhotosCount" class="text-xs text-slate-400 mt-1">គាំទ្រ JPG, PNG, WEBP (អតិបរមា 2MB/សន្លឹក)</span>
            </label>
          </div>

          <!-- Preview Thumbnails -->
          <div id="photoPreviewGrid" class="grid grid-cols-3 sm:grid-cols-5 gap-2.5 max-h-48 overflow-y-auto"></div>

          <div class="flex items-center gap-2 bg-slate-50 p-3 rounded-xl border border-slate-200/80">
            <input type="checkbox" name="create_if_missing" value="1" id="createIfMissing" checked class="rounded border-slate-300 w-4 h-4 text-blue-600">
            <label for="createIfMissing" class="text-xs font-semibold text-slate-700">
              បង្កើត Record និស្សិតថ្មីស្វ័យប្រវត្តិ (ទិន្នន័យផ្សេងទៀតទុក Null) ប្រសិនបើរកមិនឃើញ Student ID
            </label>
          </div>

          <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
            <button type="button" onclick="closeModal('importModal')" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50">Cancel</button>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition shadow-md flex items-center gap-2">
              <i class="fa-solid fa-upload"></i> Upload & Match Photos
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- ========================================================= --}}
  {{-- 1. CREATE MODAL (ALLOW NULLABLE FIELDS)                   --}}
  {{-- ========================================================= --}}
  <div id="createModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto border border-slate-100">
      <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center sticky top-0 bg-white z-10">
        <h3 class="text-lg font-extrabold text-slate-900">Add New Student</h3>
        <button onclick="closeModal('createModal')" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center text-xl font-bold">&times;</button>
      </div>
      
      <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf

        <!-- Personal Info -->
        <div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-blue-600 mb-3 pb-1.5 border-b border-slate-100">Personal Information (អាចទុកទទេ/Null បាន)</h4>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Student ID</label>
              <input type="text" name="student_ID" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Dorm Group</label>
              <select name="dorm_group_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">-- None / Null --</option>
                @foreach($groups as $group)
                  <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Name (Khmer)</label>
              <input type="text" name="name_khmer" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Name (English)</label>
              <input type="text" name="name_english" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Gender</label>
              <select name="gender" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">-- None / Null --</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Date of Birth</label>
              <input type="date" name="date_of_birth" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Place of Birth</label>
              <input type="text" name="place_of_birth" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Phone Number</label>
              <input type="text" name="phone_number" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Email</label>
              <input type="email" name="email" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Family</label>
              <input type="text" name="family" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>
          </div>

          <div class="mt-4 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
            <div class="flex items-center gap-2">
              <input type="checkbox" name="have_sibling" value="1" id="create_sibling" class="rounded border-slate-300 w-4 h-4 text-blue-600">
              <label for="create_sibling" class="text-xs font-bold text-slate-700">Have Sibling</label>
            </div>
            <div class="flex-1 max-w-md">
              <label class="block text-xs font-bold text-slate-600 mb-1">Profile Image (jpg, png, webp, gif, max 2MB)</label>
              <input type="file" name="profile_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-100 file:text-blue-700 file:font-semibold">
            </div>
          </div>
        </div>

        <!-- Attendance -->
        <div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-emerald-600 mb-3 pb-1.5 border-b border-slate-100">Attendance</h4>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Full Time</label>
              <input type="number" name="full_time" value="0" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Absent</label>
              <input type="number" name="absent" value="0" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Permission</label>
              <input type="number" name="permission" value="0" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
          </div>
        </div>

        <!-- Mother Information -->
        <div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-indigo-600 mb-3 pb-1.5 border-b border-slate-100">Mother Information</h4>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Mother Name</label>
              <input type="text" name="mother_name" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Mother Phone</label>
              <input type="text" name="mother_phone" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Mother Job</label>
              <input type="text" name="mother_job" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
          </div>
        </div>

        <!-- Father Information -->
        <div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-indigo-600 mb-3 pb-1.5 border-b border-slate-100">Father Information</h4>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Father Name</label>
              <input type="text" name="father_name" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Father Phone</label>
              <input type="text" name="father_phone" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Father Job</label>
              <input type="text" name="father_job" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-2.5 pt-4 border-t border-slate-100 sticky bottom-0 bg-white">
          <button type="button" onclick="closeModal('createModal')" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50 transition">Cancel</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-semibold transition shadow-md">Save Student</button>
        </div>
      </form>
    </div>
  </div>

  {{-- ========================================================= --}}
  {{-- 2. EDIT MODAL (ALLOW NULLABLE FIELDS)                     --}}
  {{-- ========================================================= --}}
  <div id="editModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto border border-slate-100">
      <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center sticky top-0 bg-white z-10">
        <h3 class="text-lg font-extrabold text-slate-900">Edit Student</h3>
        <button onclick="closeModal('editModal')" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center text-xl font-bold">&times;</button>
      </div>
      
      <form id="editForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Personal Info -->
        <div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-amber-600 mb-3 pb-1.5 border-b border-slate-100">Personal Information</h4>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Student ID</label>
              <input type="text" id="edit_student_ID" name="student_ID" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Dorm Group</label>
              <select id="edit_dorm_group_id" name="dorm_group_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-amber-500">
                <option value="">-- None / Null --</option>
                @foreach($groups as $group)
                  <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Name (Khmer)</label>
              <input type="text" id="edit_name_khmer" name="name_khmer" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Name (English)</label>
              <input type="text" id="edit_name_english" name="name_english" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Gender</label>
              <select id="edit_gender" name="gender" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-amber-500">
                <option value="">-- None / Null --</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Date of Birth</label>
              <input type="date" id="edit_dob" name="date_of_birth" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Place of Birth</label>
              <input type="text" id="edit_pob" name="place_of_birth" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Phone Number</label>
              <input type="text" id="edit_phone" name="phone_number" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Email</label>
              <input type="email" id="edit_email" name="email" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Family</label>
              <input type="text" id="edit_family" name="family" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
          </div>

          <div class="mt-4 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
            <div class="flex items-center gap-2">
              <input type="checkbox" name="have_sibling" value="1" id="edit_sibling" class="rounded border-slate-300 w-4 h-4 text-amber-600">
              <label for="edit_sibling" class="text-xs font-bold text-slate-700">Have Sibling</label>
            </div>
            <div class="flex-1 max-w-md">
              <label class="block text-xs font-bold text-slate-600 mb-1">Change Profile Photo</label>
              <input type="file" name="profile_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-amber-100 file:text-amber-800 file:font-semibold">
            </div>
          </div>
        </div>

        <!-- Attendance -->
        <div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-emerald-600 mb-3 pb-1.5 border-b border-slate-100">Attendance</h4>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Full Time</label>
              <input type="number" id="edit_full_time" name="full_time" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Absent</label>
              <input type="number" id="edit_absent" name="absent" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Permission</label>
              <input type="number" id="edit_permission" name="permission" min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
          </div>
        </div>

        <!-- Mother Information -->
        <div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-indigo-600 mb-3 pb-1.5 border-b border-slate-100">Mother Information</h4>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Mother Name</label>
              <input type="text" id="edit_mother_name" name="mother_name" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Mother Phone</label>
              <input type="text" id="edit_mother_phone" name="mother_phone" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Mother Job</label>
              <input type="text" id="edit_mother_job" name="mother_job" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
          </div>
        </div>

        <!-- Father Information -->
        <div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-indigo-600 mb-3 pb-1.5 border-b border-slate-100">Father Information</h4>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Father Name</label>
              <input type="text" id="edit_father_name" name="father_name" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Father Phone</label>
              <input type="text" id="edit_father_phone" name="father_phone" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1">Father Job</label>
              <input type="text" id="edit_father_job" name="father_job" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-2.5 pt-4 border-t border-slate-100 sticky bottom-0 bg-white">
          <button type="button" onclick="closeModal('editModal')" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-50 transition">Cancel</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-xs font-semibold transition shadow-md">Update Student</button>
        </div>
      </form>
    </div>
  </div>

  {{-- ========================================================= --}}
  {{-- 3. SHOW / VIEW MODAL                                      --}}
  {{-- ========================================================= --}}
  <div id="showModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 border border-slate-100">
      <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
        <h3 class="text-lg font-extrabold text-slate-900">Student Complete Details</h3>
        <button onclick="closeModal('showModal')" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center text-xl font-bold">&times;</button>
      </div>
      
      <div class="space-y-4 text-sm">
        <div class="flex justify-center mb-3">
          <img id="show_img" class="w-24 h-24 rounded-full object-cover ring-4 ring-blue-100 hidden shadow-md" src="" alt="Profile">
          <div id="show_img_placeholder" class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center text-blue-700 font-extrabold text-xl">N/A</div>
        </div>

        <div class="bg-slate-50 p-4 rounded-2xl space-y-2 border border-slate-100">
          <h5 class="font-extrabold text-slate-800 text-xs uppercase tracking-wider mb-2">Personal Information</h5>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
            <div><span class="text-slate-500">Student ID:</span> <span id="show_id" class="font-bold text-slate-900"></span></div>
            <div><span class="text-slate-500">Dorm Group:</span> <span id="show_dorm" class="font-bold text-blue-600"></span></div>
            <div><span class="text-slate-500">Khmer Name:</span> <span id="show_khmer" class="font-semibold"></span></div>
            <div><span class="text-slate-500">English Name:</span> <span id="show_english" class="font-semibold"></span></div>
            <div><span class="text-slate-500">Gender:</span> <span id="show_gender" class="capitalize font-medium"></span></div>
            <div><span class="text-slate-500">DOB:</span> <span id="show_dob" class="font-medium"></span></div>
            <div><span class="text-slate-500">Place of Birth:</span> <span id="show_pob" class="font-medium"></span></div>
            <div><span class="text-slate-500">Phone:</span> <span id="show_phone" class="font-mono font-medium"></span></div>
            <div><span class="text-slate-500">Email:</span> <span id="show_email" class="font-medium"></span></div>
            <div><span class="text-slate-500">Family:</span> <span id="show_family" class="font-medium"></span></div>
            <div><span class="text-slate-500">Has Sibling:</span> <span id="show_sibling" class="font-semibold"></span></div>
          </div>
        </div>

        <div class="bg-slate-50 p-4 rounded-2xl space-y-2 border border-slate-100">
          <h5 class="font-extrabold text-slate-800 text-xs uppercase tracking-wider mb-2">Attendance</h5>
          <div class="grid grid-cols-3 gap-2 text-xs">
            <div><span class="text-slate-500">Full Time:</span> <span id="show_full_time" class="font-bold text-emerald-600"></span></div>
            <div><span class="text-slate-500">Absent:</span> <span id="show_absent" class="font-bold text-rose-600"></span></div>
            <div><span class="text-slate-500">Permission:</span> <span id="show_permission" class="font-bold text-amber-600"></span></div>
          </div>
        </div>

        <div class="bg-slate-50 p-4 rounded-2xl space-y-2 border border-slate-100">
          <h5 class="font-extrabold text-slate-800 text-xs uppercase tracking-wider mb-2">Parent Information</h5>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="space-y-1">
              <div><span class="text-slate-500">Mother:</span> <span id="show_mother_name" class="font-semibold"></span></div>
              <div><span class="text-slate-500">Mother Phone:</span> <span id="show_mother_phone" class="font-mono"></span></div>
              <div><span class="text-slate-500">Mother Job:</span> <span id="show_mother_job"></span></div>
            </div>
            <div class="space-y-1">
              <div><span class="text-slate-500">Father:</span> <span id="show_father_name" class="font-semibold"></span></div>
              <div><span class="text-slate-500">Father Phone:</span> <span id="show_father_phone" class="font-mono"></span></div>
              <div><span class="text-slate-500">Father Job:</span> <span id="show_father_job"></span></div>
            </div>
          </div>
        </div>
      </div>

      <div class="flex justify-end mt-6">
        <button type="button" onclick="closeModal('showModal')" class="px-6 py-2.5 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-semibold transition">Close</button>
      </div>
    </div>
  </div>

  <!-- JAVASCRIPT LOGIC -->
  <script>
    // =========================================================
    // 1. IMPORT MODAL & TAB SWITCHING
    // =========================================================
    let parsedExcelStudents = [];

    function openImportModal() {
      document.getElementById('importModal').classList.remove('hidden');
    }

    function switchImportTab(tab) {
      const excelSec = document.getElementById('importExcelSection');
      const photoSec = document.getElementById('importPhotoSection');
      const excelBtn = document.getElementById('tabExcelBtn');
      const photoBtn = document.getElementById('tabPhotoBtn');

      if (tab === 'excel') {
        excelSec.classList.remove('hidden');
        photoSec.classList.add('hidden');
        excelBtn.classList.add('border-violet-600', 'text-violet-700', 'bg-white');
        excelBtn.classList.remove('border-transparent', 'text-slate-500');
        photoBtn.classList.remove('border-violet-600', 'text-violet-700', 'bg-white');
        photoBtn.classList.add('border-transparent', 'text-slate-500');
      } else {
        photoSec.classList.remove('hidden');
        excelSec.classList.add('hidden');
        photoBtn.classList.add('border-violet-600', 'text-violet-700', 'bg-white');
        photoBtn.classList.remove('border-transparent', 'text-slate-500');
        excelBtn.classList.remove('border-violet-600', 'text-violet-700', 'bg-white');
        excelBtn.classList.add('border-transparent', 'text-slate-500');
      }
    }

    // ទាញយកគំរូ Excel Template
    function downloadSampleExcelTemplate() {
      const sampleData = [
        [
          'Student ID', 'Khmer Name', 'English Name', 'Gender', 'Date of Birth',
          'Place of Birth', 'Phone Number', 'Email', 'Dorm Group', 'Family',
          'Has Sibling', 'Full Time', 'Absent', 'Permission',
          'Mother Name', 'Mother Phone', 'Mother Job',
          'Father Name', 'Father Phone', 'Father Job'
        ],
        [
          'WT-001', 'សុខ ដារ៉ា', 'Sok Dara', 'male', '2004-05-15',
          'Phnom Penh', '012345678', 'dara@example.com', 'Group A', 'Medium',
          'Yes', 0, 0, 0,
          'ចាន់ សុភា', '012999888', 'Teacher',
          'សុខ វិបុល', '012777666', 'Farmer'
        ],
        [
          'WT-002', 'កែវ បុប្ផា', '', 'female', '',
          '', '', '', '', '',
          '', '', '', '',
          '', '', '',
          '', '', ''
        ]
      ];
      const ws = XLSX.utils.aoa_to_sheet(sampleData);
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, 'Template');
      XLSX.writeFile(wb, 'Student_Import_Template.xlsx');
    }

    // អាន File Excel ពេលអ្នកប្រើប្រាស់ជ្រើសរើស
    function handleExcelFileSelect(event) {
      const file = event.target.files[0];
      if (!file) return;

      document.getElementById('selectedExcelName').innerText = `File បានជ្រើសរើស៖ ${file.name}`;

      const reader = new FileReader();
      reader.onload = function(e) {
        const data = new Uint8Array(e.target.result);
        const workbook = XLSX.read(data, { type: 'array' });
        const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
        
        // defval: null ធ្វើឱ្យ Cell ទទេទាំងអស់ក្លាយជា null
        const rawRows = XLSX.utils.sheet_to_json(firstSheet, { defval: null });

        parsedExcelStudents = rawRows.map(row => {
          const cleanVal = (val) => (val === undefined || val === null || String(val).trim() === '') ? null : String(val).trim();
          const cleanInt = (val) => (val === undefined || val === null || String(val).trim() === '') ? 0 : parseInt(val, 10) || 0;

          let genderRaw = cleanVal(row['Gender'] ?? row['gender']);
          if (genderRaw) {
            genderRaw = genderRaw.toLowerCase();
            if (!['male', 'female', 'other'].includes(genderRaw)) genderRaw = null;
          }

          let siblingRaw = cleanVal(row['Has Sibling'] ?? row['have_sibling']);
          let hasSibling = (siblingRaw && ['yes', '1', 'true'].includes(siblingRaw.toLowerCase())) ? 1 : 0;

          return {
            student_ID: cleanVal(row['Student ID'] ?? row['student_ID']),
            name_khmer: cleanVal(row['Khmer Name'] ?? row['name_khmer']),
            name_english: cleanVal(row['English Name'] ?? row['name_english']),
            gender: genderRaw,
            date_of_birth: cleanVal(row['Date of Birth'] ?? row['date_of_birth']),
            place_of_birth: cleanVal(row['Place of Birth'] ?? row['place_of_birth']),
            phone_number: cleanVal(row['Phone Number'] ?? row['phone_number']),
            email: cleanVal(row['Email'] ?? row['email']),
            dorm_group_name: cleanVal(row['Dorm Group'] ?? row['dorm_group']),
            family: cleanVal(row['Family'] ?? row['family']),
            have_sibling: hasSibling,
            full_time: cleanInt(row['Full Time'] ?? row['full_time']),
            absent: cleanInt(row['Absent'] ?? row['absent']),
            permission: cleanInt(row['Permission'] ?? row['permission']),
            mother_name: cleanVal(row['Mother Name'] ?? row['mother_name']),
            mother_phone: cleanVal(row['Mother Phone'] ?? row['mother_phone']),
            mother_job: cleanVal(row['Mother Job'] ?? row['mother_job']),
            father_name: cleanVal(row['Father Name'] ?? row['father_name']),
            father_phone: cleanVal(row['Father Phone'] ?? row['father_phone']),
            father_job: cleanVal(row['Father Job'] ?? row['father_job']),
          };
        });

        renderExcelPreview();
      };
      reader.readAsArrayBuffer(file);
    }

    function renderExcelPreview() {
      const container = document.getElementById('excelPreviewContainer');
      const tbody = document.getElementById('excelPreviewBody');
      const countEl = document.getElementById('excelRowCount');
      const submitBtn = document.getElementById('submitExcelImportBtn');

      tbody.innerHTML = '';
      countEl.innerText = parsedExcelStudents.length;

      if (parsedExcelStudents.length > 0) {
        container.classList.remove('hidden');
        submitBtn.disabled = false;

        parsedExcelStudents.slice(0, 5).forEach(st => {
          tbody.innerHTML += `
            <tr>
              <td class="px-3 py-2 font-mono font-bold">${st.student_ID ?? '<span class="text-slate-300 italic">null</span>'}</td>
              <td class="px-3 py-2">${st.name_khmer ?? '<span class="text-slate-300 italic">null</span>'}</td>
              <td class="px-3 py-2">${st.name_english ?? '<span class="text-slate-300 italic">null</span>'}</td>
              <td class="px-3 py-2">${st.gender ?? '<span class="text-slate-300 italic">null</span>'}</td>
              <td class="px-3 py-2">${st.phone_number ?? '<span class="text-slate-300 italic">null</span>'}</td>
              <td class="px-3 py-2">${st.dorm_group_name ?? '<span class="text-slate-300 italic">null</span>'}</td>
            </tr>
          `;
        });
      } else {
        container.classList.add('hidden');
        submitBtn.disabled = true;
      }
    }

    // ផ្ញើទិន្នន័យ JSON ទៅ Backend Laravel
    function submitExcelImport() {
      if (parsedExcelStudents.length === 0) return;

      const btn = document.getElementById('submitExcelImportBtn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> កំពុងនាំចូល...';

      fetch("{{ route('admin.students.import-excel') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json",
          "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ students: parsedExcelStudents })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          window.location.reload();
        } else {
          alert(data.message || 'មានបញ្ហាក្នុងការ Import Excel!');
          btn.disabled = false;
          btn.innerHTML = '<i class="fa-solid fa-check"></i> Start Import Excel';
        }
      })
      .catch(err => {
        console.error(err);
        alert('មានបញ្ហាការតភ្ជាប់ទៅ Server!');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-check"></i> Start Import Excel';
      });
    }

    // បង្ហាញ Preview រូបថតដែលបានជ្រើសរើស
    function handlePhotoFilesSelect(event) {
      const files = event.target.files;
      const grid = document.getElementById('photoPreviewGrid');
      const countText = document.getElementById('selectedPhotosCount');

      grid.innerHTML = '';
      countText.innerText = `បានជ្រើសរើសរូបថតចំនួន ${files.length} សន្លឹក`;

      Array.from(files).slice(0, 15).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
          const fileNameWithoutExt = file.name.replace(/\.[^/.]+$/, "");
          grid.innerHTML += `
            <div class="border border-slate-200 rounded-xl p-1.5 bg-white text-center shadow-2xs">
              <img src="${e.target.result}" class="w-full h-16 object-cover rounded-lg mb-1">
              <p class="text-[10px] font-mono font-bold text-slate-700 truncate">${fileNameWithoutExt}</p>
            </div>
          `;
        };
        reader.readAsDataURL(file);
      });
    }

    // =========================================================
    // 2. EXPORT EXCEL LOGIC
    // =========================================================
    function exportStudentsToExcel() {
      const rows = document.querySelectorAll('#studentsTable tbody tr.student-row');
      if (rows.length === 0) {
        alert('មិនមានទិន្នន័យនិស្សិតសម្រាប់ Export ទេ!');
        return;
      }

      const data = [[
        'No.', 'Student ID', 'Khmer Name', 'English Name', 'Gender',
        'Date of Birth', 'Place of Birth', 'Phone Number', 'Email', 'Dorm Group',
        'Family', 'Has Sibling', 'Full Time', 'Absent', 'Permission',
        'Mother Name', 'Mother Phone', 'Mother Job',
        'Father Name', 'Father Phone', 'Father Job'
      ]];

      rows.forEach((row, index) => {
        data.push([
          index + 1,
          row.dataset.id || '', row.dataset.khmer || '', row.dataset.english || '',
          row.dataset.gender || '', row.dataset.dob || '', row.dataset.pob || '',
          row.dataset.phone || '', row.dataset.email || '', row.dataset.group || '',
          row.dataset.family || '', row.dataset.sibling || 'No',
          parseInt(row.dataset.fulltime || 0, 10),
          parseInt(row.dataset.absent || 0, 10),
          parseInt(row.dataset.permission || 0, 10),
          row.dataset.motherName || '', row.dataset.motherPhone || '', row.dataset.motherJob || '',
          row.dataset.fatherName || '', row.dataset.fatherPhone || '', row.dataset.fatherJob || ''
        ]);
      });

      const worksheet = XLSX.utils.aoa_to_sheet(data);
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, 'Students_List');
      XLSX.writeFile(workbook, `Student_Information_${new Date().toISOString().slice(0, 10)}.xlsx`);
    }

    // =========================================================
    // 3. SIDEBAR, DROPDOWNS & MODALS
    // =========================================================
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');
    const mainSidebar = document.getElementById('mainSidebar');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    function openSidebar() {
      mainSidebar.classList.remove('-translate-x-full');
      sidebarBackdrop.classList.remove('opacity-0', 'pointer-events-none');
      sidebarBackdrop.classList.add('opacity-100');
      document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
      mainSidebar.classList.add('-translate-x-full');
      sidebarBackdrop.classList.remove('opacity-100');
      sidebarBackdrop.classList.add('opacity-0', 'pointer-events-none');
      document.body.style.overflow = '';
    }

    if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', openSidebar);
    if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', closeSidebar);
    if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeSidebar);
    window.addEventListener('resize', () => { if (window.innerWidth >= 1024) closeSidebar(); });

    const adminDropdownTrigger = document.getElementById('adminDropdownTrigger');
    const adminDropdownMenu = document.getElementById('adminDropdownMenu');
    if (adminDropdownTrigger && adminDropdownMenu) {
      adminDropdownTrigger.addEventListener('click', (e) => {
        e.stopPropagation();
        adminDropdownMenu.classList.toggle('hidden');
      });
      document.addEventListener('click', (e) => {
        if (!adminDropdownMenu.contains(e.target) && !adminDropdownTrigger.contains(e.target)) {
          adminDropdownMenu.classList.add('hidden');
        }
      });
    }

    const notifBtn = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifBadge = document.getElementById('notifBadge');
    if (notifBtn && notifDropdown) {
      notifBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = notifDropdown.classList.contains('hidden');
        notifDropdown.classList.toggle('hidden');
        if (isHidden && notifBadge && !notifBadge.classList.contains('hidden')) {
          fetch("{{ route('admin.notifications.markAsRead') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" }
          }).then(() => {
            notifBadge.classList.add('hidden');
            notifBadge.innerText = '0';
          }).catch(console.error);
        }
      });
      document.addEventListener('click', (e) => {
        if (!notifDropdown.contains(e.target) && !notifBtn.contains(e.target)) {
          notifDropdown.classList.add('hidden');
        }
      });
    }

    function openCreateModal() { document.getElementById('createModal').classList.remove('hidden'); }

    function openShowModal(student, dormName) {
      document.getElementById('show_id').innerText = student.student_ID || '—';
      document.getElementById('show_dorm').innerText = dormName || '—';
      document.getElementById('show_khmer').innerText = student.name_khmer || '—';
      document.getElementById('show_english').innerText = student.name_english || '—';
      document.getElementById('show_gender').innerText = student.gender || '—';
      document.getElementById('show_dob').innerText = student.date_of_birth ? student.date_of_birth.split('T')[0] : '—';
      document.getElementById('show_pob').innerText = student.place_of_birth || '—';
      document.getElementById('show_phone').innerText = student.phone_number || '—';
      document.getElementById('show_email').innerText = student.email || '—';
      document.getElementById('show_family').innerText = student.family || '—';
      document.getElementById('show_sibling').innerText = student.have_sibling ? 'Yes' : 'No';
      document.getElementById('show_full_time').innerText = student.full_time ?? 0;
      document.getElementById('show_absent').innerText = student.absent ?? 0;
      document.getElementById('show_permission').innerText = student.permission ?? 0;
      document.getElementById('show_mother_name').innerText = student.mother_name || '—';
      document.getElementById('show_mother_phone').innerText = student.mother_phone || '—';
      document.getElementById('show_mother_job').innerText = student.mother_job || '—';
      document.getElementById('show_father_name').innerText = student.father_name || '—';
      document.getElementById('show_father_phone').innerText = student.father_phone || '—';
      document.getElementById('show_father_job').innerText = student.father_job || '—';

      const imgEl = document.getElementById('show_img');
      const placeholderEl = document.getElementById('show_img_placeholder');
      if (student.profile_image) {
        imgEl.src = '/storage/' + student.profile_image;
        imgEl.classList.remove('hidden');
        placeholderEl.classList.add('hidden');
      } else {
        imgEl.classList.add('hidden');
        placeholderEl.classList.remove('hidden');
      }
      document.getElementById('showModal').classList.remove('hidden');
    }

    function openEditModal(student) {
      document.getElementById('editForm').action = '/admin/students/' + student.id;
      document.getElementById('edit_student_ID').value = student.student_ID || '';
      document.getElementById('edit_dorm_group_id').value = student.dorm_group_id || '';
      document.getElementById('edit_name_khmer').value = student.name_khmer || '';
      document.getElementById('edit_name_english').value = student.name_english || '';
      document.getElementById('edit_gender').value = student.gender || '';
      document.getElementById('edit_dob').value = student.date_of_birth ? student.date_of_birth.split('T')[0] : '';
      document.getElementById('edit_pob').value = student.place_of_birth || '';
      document.getElementById('edit_phone').value = student.phone_number || '';
      document.getElementById('edit_email').value = student.email || '';
      document.getElementById('edit_family').value = student.family || '';
      document.getElementById('edit_sibling').checked = student.have_sibling == 1;
      document.getElementById('edit_full_time').value = student.full_time ?? 0;
      document.getElementById('edit_absent').value = student.absent ?? 0;
      document.getElementById('edit_permission').value = student.permission ?? 0;
      document.getElementById('edit_mother_name').value = student.mother_name || '';
      document.getElementById('edit_mother_phone').value = student.mother_phone || '';
      document.getElementById('edit_mother_job').value = student.mother_job || '';
      document.getElementById('edit_father_name').value = student.father_name || '';
      document.getElementById('edit_father_phone').value = student.father_phone || '';
      document.getElementById('edit_father_job').value = student.father_job || '';
      document.getElementById('editModal').classList.remove('hidden');
    }

    function closeModal(modalId) { document.getElementById(modalId).classList.add('hidden'); }

    window.onclick = function(e) {
      ['importModal', 'createModal', 'showModal', 'editModal'].forEach(id => {
        const modal = document.getElementById(id);
        if (e.target === modal) modal.classList.add('hidden');
      });
    };
  </script>
</body>
</html>