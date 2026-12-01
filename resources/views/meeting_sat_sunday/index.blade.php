<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WT World Team Dom - Sat-Sun Meeting Management</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Alpine.js -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <!-- SheetJS (XLSX) សម្រាប់ Export ជា Excel -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!-- Google Fonts: Plus Jakarta Sans & Kantumruy Pro (សម្រាប់អក្សរខ្មែរស្អាត) -->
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
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
    [x-cloak] { display: none !important; }
  </style>
</head>
<body 
  class="text-slate-800 antialiased min-h-screen flex overflow-x-hidden"
  x-data="{ 
    openCreateModal: false, 
    openEditModal: false, 
    editData: {},
    openAttendanceModal: false,
    attendData: { id: '', name: '', student_ID: '', sat_sun_full_time: 0, sat_sun_absent: 0, sat_sun_permission: 0 }
  }"
>

  @php
    $currentAdmin = Auth::guard('admin')->user();
    $unreadCount = \App\Models\AdminNotification::where('is_read', false)->count();
    $recentNotifications = \App\Models\AdminNotification::latest()->take(5)->get();

    // គណនាទិន្នន័យសង្ខេបសម្រាប់ Stat Cards
    $totalStudentsCount = $students->count();
    $alertStudentsCount = $students->filter(function($s) {
        return ((int)($s->sat_sun_absent ?? 0) >= 2) || ((int)($s->sat_sun_permission ?? 0) >= 4);
    })->count();
    $totalMeetingsCount = $meetings->count();
  @endphp

  <!-- MOBILE SIDEBAR BACKDROP OVERLAY -->
  <div 
    id="sidebarBackdrop" 
    class="fixed inset-0 bg-slate-900/60 z-30 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden backdrop-blur-sm"
  ></div>

  <!-- SIDEBAR -->
  <aside 
    id="mainSidebar" 
    class="fixed lg:static top-0 bottom-0 left-0 w-68 bg-gradient-to-b from-[#0f172a] via-[#101c42] to-[#0f172a] text-white flex flex-col justify-between z-40 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-xl flex-shrink-0 min-h-screen border-r border-slate-800/80"
  >
    <!-- Top Branding & Navigation -->
    <div class="p-5 flex flex-col gap-6 overflow-y-auto">
      
      <!-- Brand Logo & Name -->
      <div class="flex items-center justify-between px-1 pt-1">
        <div class="flex items-center gap-3.5">
          <div class="w-11 h-11 rounded-2xl bg-white flex items-center justify-center p-0.5 shadow-md overflow-hidden ring-2 ring-blue-400/50">
            <img 
              id="schoolLogoImg" 
              src="{{ asset('images/Logo WT.png') }}" 
              alt="WT Logo" 
              class="w-full h-full object-cover rounded-xl"
              onerror="this.onerror=null; this.src='https://placehold.co/100x100/101c42/ffffff?text=WT';"
            />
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

        <button 
          id="closeSidebarBtn" 
          class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/10 focus:outline-none"
          aria-label="Close Sidebar"
        >
          <i class="fa-solid fa-xmark text-lg"></i>
        </button>
      </div>

      <!-- Navigation Menu -->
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

        <a href="{{ route('admin.students.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-medium transition-all duration-200">
          <i class="fa-solid fa-users w-4 text-center text-slate-400"></i>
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

        <!-- ACTIVE ITEM -->
        <a href="{{ route('meeting-sat-sunday.index') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-semibold shadow-lg shadow-blue-600/30 transition-all">
          <i class="fa-regular fa-calendar-check w-4 text-center"></i>
          <span>Meeting of Sat & Sun</span>
        </a>

        <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 text-sm font-medium transition-all duration-200">
          <i class="fa-regular fa-calendar-plus w-4 text-center text-slate-400"></i>
          <span>Events</span>
        </a>
      </nav>
    </div>

    <!-- Bottom Sidebar Quote Card -->
    <div class="relative overflow-hidden w-full h-36 flex flex-col justify-end p-4 border-t border-slate-800 flex-shrink-0">
      <img 
        src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=600&q=80" 
        alt="Campus Building" 
        class="absolute inset-0 w-full h-full object-cover opacity-25"
        onerror="this.onerror=null; this.src='https://placehold.co/600x300/101c42/ffffff?text=Western+Campus';"
      />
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
        <button 
          id="mobileMenuBtn" 
          class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-xl hover:bg-slate-100 focus:outline-none transition active:scale-95"
          aria-label="Open Navigation Menu"
        >
          <i class="fa-solid fa-bars text-lg"></i>
        </button>

        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100">
            <i class="fa-regular fa-calendar-check text-sm"></i>
          </div>
          <div>
            <span class="text-sm sm:text-base font-bold text-slate-800 block leading-none">Sat-Sun Meeting Management</span>
            <span class="text-[11px] text-slate-400 hidden sm:inline">ប្រព័ន្ធគ្រប់គ្រងកាលវិភាគ និងវត្តមានសិស្ស</span>
          </div>
        </div>
      </div>

      <div class="flex items-center gap-3 sm:gap-4">
        
        <!-- NOTIFICATION SECTION -->
        <div class="relative">
          <button 
            id="notifBtn" 
            class="relative text-slate-600 hover:text-blue-600 transition p-2.5 rounded-xl hover:bg-slate-100 focus:outline-none" 
            aria-label="Notifications"
          >
            <i class="fa-regular fa-bell text-base sm:text-lg"></i>
            <span 
              id="notifBadge" 
              class="{{ $unreadCount > 0 ? '' : 'hidden' }} absolute top-1.5 right-1.5 bg-rose-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-white"
            >
              {{ $unreadCount }}
            </span>
          </button>

          <div 
            id="notifDropdown" 
            class="hidden absolute right-0 mt-2 w-80 bg-white border border-slate-200 rounded-2xl shadow-2xl py-2 z-50 transition-all"
          >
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
          <div 
            id="adminDropdownTrigger" 
            class="flex items-center gap-2.5 cursor-pointer group p-1.5 pr-3 rounded-full border border-slate-200/80 hover:border-blue-300 bg-white hover:bg-slate-50 transition select-none shadow-2xs"
          >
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
              <span class="text-xs font-bold text-slate-800 leading-tight">
                {{ $currentAdmin->full_name ?? $currentAdmin->username ?? 'Administrator' }}
              </span>
              <span class="text-[10px] text-slate-400 font-medium">Administrator</span>
            </div>

            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-0.5"></i>
          </div>

          <div 
            id="adminDropdownMenu" 
            class="hidden absolute right-0 mt-2 w-52 bg-white border border-slate-200 rounded-2xl shadow-2xl py-2 z-50 transition-all duration-200"
          >
            <div class="px-4 py-2.5 border-b border-slate-100">
              <p class="text-xs font-bold text-slate-800 truncate">
                {{ $currentAdmin->full_name ?? $currentAdmin->username ?? 'Administrator' }}
              </p>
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

    <!-- CONTENT BODY -->
    <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full space-y-8">

      <!-- Success Alert -->
      @if(session('success'))
        <div class="flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-2xl shadow-sm">
          <div class="flex items-center gap-3">
            <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
              <i class="fa-solid fa-check text-xs"></i>
            </div>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
          </div>
          <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-sm">&times;</button>
        </div>
      @endif

      <!-- STAT CARDS សង្ខេបទិន្នន័យ -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
        <!-- Card 1: Total Students -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">សិស្សសរុប (Total Students)</p>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-800 mt-1">{{ $totalStudentsCount }} <span class="text-xs font-normal text-slate-400">នាក់</span></h3>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
            <i class="fa-solid fa-user-graduate"></i>
          </div>
        </div>

        <!-- Card 2: Warning Alerts -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">សិស្សជាប់ការព្រមាន (Alerts)</p>
            <h3 class="text-2xl sm:text-3xl font-extrabold {{ $alertStudentsCount > 0 ? 'text-rose-600' : 'text-emerald-600' }} mt-1">
              {{ $alertStudentsCount }} <span class="text-xs font-normal text-slate-400">នាក់</span>
            </h3>
          </div>
          <div class="w-12 h-12 rounded-2xl {{ $alertStudentsCount > 0 ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center text-xl">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>
        </div>

        <!-- Card 3: Total Schedules -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">កាលវិភាគប្រជុំ (Schedules)</p>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-800 mt-1">{{ $totalMeetingsCount }} <span class="text-xs font-normal text-slate-400">កម្មវិធី</span></h3>
          </div>
          <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
            <i class="fa-solid fa-calendar-days"></i>
          </div>
        </div>
      </div>

      <!-- ផ្នែកទី ១៖ MEETING SCHEDULES -->
      <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900 flex items-center gap-2">
              <span class="w-2 h-6 rounded-full bg-blue-600 inline-block"></span>
              Sat-Sun Meetings Schedules
            </h1>
            <p class="text-xs text-slate-500 mt-0.5 pl-4">កាលវិភាគកម្មវិធីប្រជុំប្រចាំថ្ងៃសៅរ៍ និងអាទិត្យ</p>
          </div>
          <button 
            @click="openCreateModal = true" 
            class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-md shadow-blue-600/20 transition flex items-center justify-center gap-2 active:scale-95"
          >
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Add New Meeting</span>
          </button>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
              <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                <tr>
                  <th class="px-6 py-4 text-left">ID</th>
                  <th class="px-6 py-4 text-left">Meeting Name</th>
                  <th class="px-6 py-4 text-left">Start Time</th>
                  <th class="px-6 py-4 text-left">Stop Time</th>
                  <th class="px-6 py-4 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @forelse($meetings as $meeting)
                  <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-3.5 font-mono text-xs font-semibold text-slate-500">#{{ $meeting->meetting_id }}</td>
                    <td class="px-6 py-3.5 font-bold text-slate-800">{{ $meeting->meetting_name }}</td>
                    <td class="px-6 py-3.5">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                        <i class="fa-regular fa-clock text-[10px]"></i>
                        {{ $meeting->start }}
                      </span>
                    </td>
                    <td class="px-6 py-3.5">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-medium">
                        <i class="fa-regular fa-clock text-[10px]"></i>
                        {{ $meeting->stop }}
                      </span>
                    </td>
                    <td class="px-6 py-3.5 text-right whitespace-nowrap">
                      <button 
                        @click="openEditModal = true; editData = { id: '{{ $meeting->meetting_id }}', name: '{{ $meeting->meetting_name }}', start: '{{ date('Y-m-d\TH:i', strtotime($meeting->start)) }}', stop: '{{ date('Y-m-d\TH:i', strtotime($meeting->stop)) }}' }" 
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white text-xs font-semibold transition mr-1.5"
                      >
                        <i class="fa-solid fa-pen text-[10px]"></i> Edit
                      </button>
                      <form action="{{ route('meeting-sat-sunday.destroy', $meeting->meetting_id) }}" method="POST" class="inline" onsubmit="return confirm('តើអ្នកពិតជាចង់លុបកាលវិភាគនេះមែនទេ?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-semibold transition">
                          <i class="fa-solid fa-trash text-[10px]"></i> Delete
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-400 text-sm">
                      <i class="fa-regular fa-calendar-xmark text-2xl mb-2 block text-slate-300"></i>
                      មិនទាន់មានកាលវិភាគប្រជុំថ្ងៃសៅរ៍-អាទិត្យទេ។
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ផ្នែកទី ២៖ STUDENT ATTENDANCE (Sat-Sun) -->
      <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h2 class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900 flex items-center gap-2">
              <span class="w-2 h-6 rounded-full bg-emerald-500 inline-block"></span>
              Student Attendance Records (Sat - Sun)
            </h2>
            <p class="text-xs text-slate-500 mt-0.5 pl-4">
              កត់ត្រាវត្តមានសិស្ស (Absent &ge; 2 ដង ឬ Permission &ge; 4 ដង នឹងលោត<span class="text-rose-600 font-bold">ពណ៌ក្រហមព្រមាន</span>)
            </p>
          </div>

          <!-- ប៊ូតុង EXPORT EXCEL -->
          <button 
            type="button" 
            onclick="exportAttendanceToExcel()" 
            class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-2 active:scale-95"
          >
            <i class="fa-solid fa-file-excel text-sm"></i>
            <span>Export Excel (.xlsx)</span>
          </button>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('meeting-sat-sunday.index') }}" class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-sm flex flex-col md:flex-row gap-3">
          <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input 
              type="text" 
              name="search" 
              value="{{ request('search') }}" 
              placeholder="ស្វែងរកតាមរយៈ Student ID, ឈ្មោះខ្មែរ/អង់គ្លេស, ឬលេខទូរស័ព្ទ..." 
              class="w-full rounded-xl border border-slate-300 pl-9 pr-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            >
          </div>
          <select name="dorm_group_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Dorm Groups (គ្រប់ក្រុម)</option>
            @foreach($groups as $group)
              <option value="{{ $group->id }}" {{ request('dorm_group_id') == $group->id ? 'selected' : '' }}>{{ $group->group_name }}</option>
            @endforeach
          </select>
          <div class="flex gap-2">
            <button type="submit" class="flex-1 md:flex-none px-5 py-2.5 rounded-xl bg-slate-800 text-white text-sm font-semibold hover:bg-slate-700 transition flex items-center justify-center gap-2">
              <i class="fa-solid fa-filter text-xs"></i> Filter
            </button>
            <a href="{{ route('meeting-sat-sunday.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-medium hover:bg-slate-50 flex items-center justify-center transition">
              Reset
            </a>
          </div>
        </form>

        <!-- Students Attendance Table -->
        <div class="bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table id="attendanceTable" class="min-w-full divide-y divide-slate-200 text-sm">
              <thead class="bg-slate-50/90 text-slate-600 uppercase text-[11px] font-bold tracking-wider">
                <tr>
                  <th class="px-4 py-4 text-left">Photo</th>
                  <th class="px-4 py-4 text-left">Student ID</th>
                  <th class="px-4 py-4 text-left">Khmer Name</th>
                  <th class="px-4 py-4 text-left">English Name</th>
                  <th class="px-4 py-4 text-left">Gender</th>
                  <th class="px-4 py-4 text-left">Phone</th>
                  <th class="px-4 py-4 text-left">Dorm Group</th>
                  <th class="px-4 py-4 text-center">Full Time</th>
                  <th class="px-4 py-4 text-center">Absent</th>
                  <th class="px-4 py-4 text-center">Permission</th>
                  <th class="px-4 py-4 text-center">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @forelse($students as $student)
                  @php
                    $ft = (int)($student->sat_sun_full_time ?? 0);
                    $ab = (int)($student->sat_sun_absent ?? 0);
                    $pm = (int)($student->sat_sun_permission ?? 0);

                    $isAbsentAlert = $ab >= 2;
                    $isPermAlert = $pm >= 4;
                    $hasAlert = $isAbsentAlert || $isPermAlert;
                  @endphp
                  <tr class="student-row hover:bg-slate-50/90 transition-colors {{ $hasAlert ? 'bg-rose-50/30' : '' }}"
                      data-id="{{ $student->student_ID }}"
                      data-khmer="{{ $student->name_khmer }}"
                      data-english="{{ $student->name_english }}"
                      data-gender="{{ ucfirst($student->gender) }}"
                      data-phone="{{ $student->phone_number }}"
                      data-group="{{ $student->dormGroup?->group_name ?? 'N/A' }}"
                      data-fulltime="{{ $ft }}"
                      data-absent="{{ $ab }}"
                      data-permission="{{ $pm }}"
                      data-status="{{ $hasAlert ? 'Warning (Alert)' : 'Normal' }}"
                  >
                    <td class="px-4 py-3.5 whitespace-nowrap">
                      @if($student->profile_image)
                        <img src="{{ asset('storage/' . $student->profile_image) }}" class="w-10 h-10 rounded-full object-cover ring-2 ring-slate-200" alt="">
                      @else
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center text-slate-600 text-xs font-bold">
                          {{ mb_substr($student->name_english ?? 'S', 0, 1) }}
                        </div>
                      @endif
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap font-mono text-xs font-bold text-slate-900">{{ $student->student_ID }}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap font-medium text-slate-800">{{ $student->name_khmer }}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-slate-700">{{ $student->name_english }}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap capitalize text-slate-600 text-xs">{{ $student->gender }}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap text-slate-600 text-xs font-mono">{{ $student->phone_number }}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                      <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                        {{ $student->dormGroup?->group_name ?? '—' }}
                      </span>
                    </td>

                    <!-- Full Time -->
                    <td class="px-4 py-3.5 whitespace-nowrap text-center">
                      <span class="inline-flex items-center justify-center min-w-[28px] px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                        {{ $ft }}
                      </span>
                    </td>

                    <!-- Absent -->
                    <td class="px-4 py-3.5 whitespace-nowrap text-center">
                      @if($isAbsentAlert)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-sm ring-2 ring-rose-300 animate-pulse">
                          <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                          {{ $ab }}
                        </span>
                      @else
                        <span class="inline-flex items-center justify-center min-w-[28px] px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                          {{ $ab }}
                        </span>
                      @endif
                    </td>

                    <!-- Permission -->
                    <td class="px-4 py-3.5 whitespace-nowrap text-center">
                      @if($isPermAlert)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-600 text-white shadow-sm ring-2 ring-rose-300 animate-pulse">
                          <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                          {{ $pm }}
                        </span>
                      @else
                        <span class="inline-flex items-center justify-center min-w-[28px] px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/60">
                          {{ $pm }}
                        </span>
                      @endif
                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-3.5 whitespace-nowrap text-center">
                      <button 
                        type="button" 
                        @click="openAttendanceModal = true; attendData = {
                          id: '{{ $student->id }}',
                          student_ID: '{{ $student->student_ID }}',
                          name: '{{ $student->name_khmer }} ({{ $student->name_english }})',
                          sat_sun_full_time: {{ $ft }},
                          sat_sun_absent: {{ $ab }},
                          sat_sun_permission: {{ $pm }}
                        }"
                        class="px-3.5 py-1.5 rounded-xl bg-blue-600/10 text-blue-700 hover:bg-blue-600 hover:text-white transition-all font-semibold text-xs inline-flex items-center gap-1.5 shadow-2xs"
                      >
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>កត់វត្តមាន</span>
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="11" class="px-6 py-12 text-center text-slate-400">
                      <i class="fa-solid fa-users-slash text-3xl mb-2 block text-slate-300"></i>
                      មិនទាន់មានទិន្នន័យសិស្សទេ។
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </main>

  <!-- MODAL: កត់ត្រាវត្តមានសិស្ស (Sat-Sun) -->
  <div x-show="openAttendanceModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl shadow-2xl p-6 w-full max-w-md border border-slate-100" @click.outside="openAttendanceModal = false">
      <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-100">
        <div>
          <h2 class="text-base font-extrabold text-slate-900">កត់ត្រាវត្តមានសិស្ស (Sat-Sun)</h2>
          <p class="text-xs text-blue-600 font-semibold mt-0.5" x-text="attendData.student_ID + ' • ' + attendData.name"></p>
        </div>
        <button @click="openAttendanceModal = false" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold">&times;</button>
      </div>

      <form :action="'/meeting-sat-sunday/students/' + attendData.id + '/attendance'" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Full Time -->
        <div class="bg-emerald-50/50 p-3.5 rounded-2xl border border-emerald-100">
          <label class="block text-emerald-900 text-xs font-bold mb-1.5">Full Time (វត្តមានពេញ)</label>
          <div class="flex items-center gap-2">
            <button type="button" @click="if(attendData.sat_sun_full_time > 0) attendData.sat_sun_full_time--" class="w-10 h-10 rounded-xl bg-white border border-slate-200 font-bold text-slate-600 hover:bg-slate-100">-</button>
            <input type="number" name="sat_sun_full_time" x-model="attendData.sat_sun_full_time" min="0" required class="border border-slate-300 bg-white rounded-xl w-full py-2 px-3 text-center font-bold text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
            <button type="button" @click="attendData.sat_sun_full_time++" class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700">+</button>
          </div>
        </div>

        <!-- Absent -->
        <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/80">
          <div class="flex justify-between items-center mb-1.5">
            <label class="block text-slate-800 text-xs font-bold">Absent (អវត្តមាន)</label>
            <span class="text-[10px] bg-rose-100 text-rose-700 px-2 py-0.5 rounded-full font-bold">&ge; 2 ដង ព្រមានក្រហម</span>
          </div>
          <div class="flex items-center gap-2">
            <button type="button" @click="if(attendData.sat_sun_absent > 0) attendData.sat_sun_absent--" class="w-10 h-10 rounded-xl bg-white border border-slate-200 font-bold text-slate-600 hover:bg-slate-100">-</button>
            <input 
              type="number" 
              name="sat_sun_absent" 
              x-model="attendData.sat_sun_absent" 
              min="0" 
              required 
              :class="attendData.sat_sun_absent >= 2 ? 'border-rose-500 bg-rose-50 text-rose-600 font-extrabold' : 'border-slate-300 bg-white font-bold'"
              class="border rounded-xl w-full py-2 px-3 text-center text-sm focus:ring-2 focus:ring-blue-500 outline-none"
            >
            <button type="button" @click="attendData.sat_sun_absent++" class="w-10 h-10 rounded-xl bg-rose-600 text-white font-bold hover:bg-rose-700">+</button>
          </div>
          <p x-show="attendData.sat_sun_absent >= 2" class="text-[11px] text-rose-600 font-semibold mt-1.5 flex items-center gap-1">
            <i class="fa-solid fa-circle-exclamation"></i> សិស្សនេះអវត្តមាន ២ ដង ឬលើសពីនេះ!
          </p>
        </div>

        <!-- Permission -->
        <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/80">
          <div class="flex justify-between items-center mb-1.5">
            <label class="block text-slate-800 text-xs font-bold">Permission (សុំច្បាប់)</label>
            <span class="text-[10px] bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-bold">&ge; 4 ដង ព្រមានក្រហម</span>
          </div>
          <div class="flex items-center gap-2">
            <button type="button" @click="if(attendData.sat_sun_permission > 0) attendData.sat_sun_permission--" class="w-10 h-10 rounded-xl bg-white border border-slate-200 font-bold text-slate-600 hover:bg-slate-100">-</button>
            <input 
              type="number" 
              name="sat_sun_permission" 
              x-model="attendData.sat_sun_permission" 
              min="0" 
              required 
              :class="attendData.sat_sun_permission >= 4 ? 'border-rose-500 bg-rose-50 text-rose-600 font-extrabold' : 'border-slate-300 bg-white font-bold'"
              class="border rounded-xl w-full py-2 px-3 text-center text-sm focus:ring-2 focus:ring-blue-500 outline-none"
            >
            <button type="button" @click="attendData.sat_sun_permission++" class="w-10 h-10 rounded-xl bg-amber-500 text-white font-bold hover:bg-amber-600">+</button>
          </div>
          <p x-show="attendData.sat_sun_permission >= 4" class="text-[11px] text-rose-600 font-semibold mt-1.5 flex items-center gap-1">
            <i class="fa-solid fa-circle-exclamation"></i> សិស្សនេះសុំច្បាប់ ៤ ដង ឬលើសពីនេះ!
          </p>
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
          <button type="button" @click="openAttendanceModal = false" class="border border-slate-300 text-slate-700 hover:bg-slate-50 px-4 py-2.5 rounded-xl text-xs font-semibold transition">បោះបង់</button>
          <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-5 py-2.5 rounded-xl text-xs font-semibold shadow-md transition">រក្សាទុកវត្តមាន</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: CREATE MEETING SCHEDULE -->
  <div x-show="openCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl shadow-2xl p-6 w-full max-w-md border border-slate-100" @click.outside="openCreateModal = false">
      <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
        <h2 class="text-base font-extrabold text-slate-900">Create New Sat-Sun Meeting</h2>
        <button @click="openCreateModal = false" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold">&times;</button>
      </div>
      <form action="{{ route('meeting-sat-sunday.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
          <label class="block text-slate-700 text-xs font-bold uppercase mb-1.5">Meeting Name</label>
          <input type="text" name="meetting_name" placeholder="ឧ. ប្រជុំប្រចាំសប្តាហ៍..." required class="border border-slate-300 rounded-xl w-full py-2.5 px-3.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
          <label class="block text-slate-700 text-xs font-bold uppercase mb-1.5">Start Time</label>
          <input type="datetime-local" name="start" required class="border border-slate-300 rounded-xl w-full py-2.5 px-3.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
          <label class="block text-slate-700 text-xs font-bold uppercase mb-1.5">Stop Time</label>
          <input type="datetime-local" name="stop" required class="border border-slate-300 rounded-xl w-full py-2.5 px-3.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
          <button type="button" @click="openCreateModal = false" class="border border-slate-300 px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-xs font-semibold shadow-sm">Save Meeting</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: EDIT MEETING SCHEDULE -->
  <div x-show="openEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl shadow-2xl p-6 w-full max-w-md border border-slate-100" @click.outside="openEditModal = false">
      <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
        <h2 class="text-base font-extrabold text-slate-900">Edit Sat-Sun Meeting</h2>
        <button @click="openEditModal = false" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold">&times;</button>
      </div>
      <form :action="'/meeting-sat-sunday/' + editData.id" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div>
          <label class="block text-slate-700 text-xs font-bold uppercase mb-1.5">Meeting Name</label>
          <input type="text" name="meetting_name" x-model="editData.name" required class="border border-slate-300 rounded-xl w-full py-2.5 px-3.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
          <label class="block text-slate-700 text-xs font-bold uppercase mb-1.5">Start Time</label>
          <input type="datetime-local" name="start" x-model="editData.start" required class="border border-slate-300 rounded-xl w-full py-2.5 px-3.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
          <label class="block text-slate-700 text-xs font-bold uppercase mb-1.5">Stop Time</label>
          <input type="datetime-local" name="stop" x-model="editData.stop" required class="border border-slate-300 rounded-xl w-full py-2.5 px-3.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
          <button type="button" @click="openEditModal = false" class="border border-slate-300 px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-xs font-semibold shadow-sm">Update Meeting</button>
        </div>
      </form>
    </div>
  </div>

  <!-- JAVASCRIPT LOGIC -->
  <script>
    // មុខងារ Export ទិន្នន័យវត្តមានសិស្សទៅជា Excel (.xlsx)
    function exportAttendanceToExcel() {
      const rows = document.querySelectorAll('#attendanceTable tbody tr.student-row');
      
      if (rows.length === 0) {
        alert('មិនមានទិន្នន័យសិស្សសម្រាប់ Export ទេ!');
        return;
      }

      // រៀបចំក្បាលតារាង (Headers)
      const data = [
        [
          'No.',
          'Student ID',
          'Khmer Name',
          'English Name',
          'Gender',
          'Phone Number',
          'Dorm Group',
          'Full Time',
          'Absent',
          'Permission',
          'Attendance Status'
        ]
      ];

      // ទាញទិន្នន័យពីជួរនីមួយៗក្នុងតារាង
      rows.forEach((row, index) => {
        data.push([
          index + 1,
          row.dataset.id || '',
          row.dataset.khmer || '',
          row.dataset.english || '',
          row.dataset.gender || '',
          row.dataset.phone || '',
          row.dataset.group || '',
          parseInt(row.dataset.fulltime || 0, 10),
          parseInt(row.dataset.absent || 0, 10),
          parseInt(row.dataset.permission || 0, 10),
          row.dataset.status || 'Normal'
        ]);
      });

      // បង្កើត Worksheet និង Workbook
      const worksheet = XLSX.utils.aoa_to_sheet(data);

      // កំណត់ទទឹង Column នីមួយៗអោយស្អាតមិនបាច់ទាញមើល
      worksheet['!cols'] = [
        { wch: 6 },  // No.
        { wch: 15 }, // Student ID
        { wch: 22 }, // Khmer Name
        { wch: 22 }, // English Name
        { wch: 10 }, // Gender
        { wch: 16 }, // Phone Number
        { wch: 18 }, // Dorm Group
        { wch: 12 }, // Full Time
        { wch: 10 }, // Absent
        { wch: 12 }, // Permission
        { wch: 18 }  // Status
      ];

      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, 'Sat_Sun_Attendance');

      // បង្កើតឈ្មោះឯកសារភ្ជាប់ជាមួយកាលបរិច្ឆេទបច្ចុប្បន្ន
      const today = new Date().toISOString().slice(0, 10);
      const fileName = `Sat_Sun_Meeting_Attendance_${today}.xlsx`;

      // ទាញយកឯកសារ Excel
      XLSX.writeFile(workbook, fileName);
    }

    // Sidebar Mobile Logic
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

    window.addEventListener('resize', () => {
      if (window.innerWidth >= 1024) closeSidebar();
    });

    // Admin Dropdown Logic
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

    // Notification Dropdown Logic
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
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": "{{ csrf_token() }}"
            }
          })
          .then(res => res.json())
          .then(data => {
            notifBadge.classList.add('hidden');
            notifBadge.innerText = '0';
          })
          .catch(err => console.error(err));
        }
      });

      document.addEventListener('click', (e) => {
        if (!notifDropdown.contains(e.target) && !notifBtn.contains(e.target)) {
          notifDropdown.classList.add('hidden');
        }
      });
    }
  </script>
</body>
</html>