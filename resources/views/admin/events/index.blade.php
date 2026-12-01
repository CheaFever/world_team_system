<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WT World Team Dom - Events Management</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!-- Inter Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- jsPDF and AutoTable for PDF Export -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            sidebarBg: '#101c42',
            sidebarHover: '#1a2c63',
            sidebarActive: '#3b82f6',
            bodyBg: '#f8fafc',
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Inter', sans-serif;
      -webkit-tap-highlight-color: transparent;
    }
    ::-webkit-scrollbar {
      width: 5px;
      height: 5px;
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
  </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased min-h-screen flex overflow-x-hidden">

  @php
    $currentAdmin = Auth::guard('admin')->user();
    $unreadCount = \App\Models\AdminNotification::where('is_read', false)->count();
    $recentNotifications = \App\Models\AdminNotification::latest()->take(5)->get();
  @endphp

  <!-- MOBILE SIDEBAR BACKDROP OVERLAY -->
  <div 
    id="sidebarBackdrop" 
    class="fixed inset-0 bg-slate-900/60 z-30 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden backdrop-blur-xs"
  ></div>

  <!-- SIDEBAR -->
  <aside 
    id="mainSidebar" 
    class="fixed lg:static top-0 bottom-0 left-0 w-64 bg-[#101c42] text-white flex flex-col justify-between z-40 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-none flex-shrink-0 min-h-screen"
  >
    <div class="p-5 flex flex-col gap-5 overflow-y-auto">
      
      <!-- Brand Logo & Name -->
      <div class="flex items-center justify-between px-1 pt-1">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-full bg-white flex items-center justify-center p-0.5 shadow-sm overflow-hidden border-2 border-white/80">
            <img 
              src="{{ asset('images/Logo WT.png') }}" 
              alt="WT Logo" 
              class="w-full h-full object-cover rounded-full"
              onerror="this.onerror=null; this.src='https://placehold.co/100x100/101c42/ffffff?text=WT';"
            />
          </div>

          <div>
            <div class="flex items-center gap-1.5">
              <h1 class="text-sm font-bold tracking-wide leading-tight text-white">WT</h1>
            </div>
            <p class="text-[13px] font-semibold text-slate-100 leading-tight">World Team Dom</p>
            <p class="text-[10px] text-slate-400 font-normal">Build Your Future</p>
          </div>
        </div>

        <button 
          id="closeSidebarBtn" 
          class="lg:hidden text-slate-400 hover:text-white p-1 rounded-lg focus:outline-none"
          aria-label="Close Sidebar"
        >
          <i class="fa-solid fa-xmark text-lg"></i>
        </button>
      </div>

      <!-- Navigation Menu -->
      <nav class="flex flex-col gap-1.5 mt-1">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-[#1a2c63] text-sm font-normal transition duration-150">
          <i class="fa-solid fa-house w-4 text-center"></i>
          <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.profile') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-[#1a2c63] text-sm font-normal transition duration-150">
          <i class="fa-regular fa-user w-4 text-center"></i>
          <span>Profile</span>
        </a>

        <a href="{{ route('admin.dorm-groups.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-[#1a2c63] text-sm font-normal transition duration-150">
          <i class="fa-solid fa-bed w-4 text-center"></i>
          <span>Dorm Groups</span>
        </a>

        <a href="{{ route('admin.students.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-[#1a2c63] text-sm font-normal transition duration-150">
          <i class="fa-solid fa-users w-4 text-center"></i>
          <span>Student Information</span>
        </a>

        <a href="{{ route('meeting-sunday.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-[#1a2c63] text-sm font-normal transition duration-150">
          <i class="fa-regular fa-calendar w-4 text-center"></i>
          <span>Meeting of Sunday</span>
        </a>
          <!-- Meeting of Monday to Wednesday -->
        <a href="{{ route('meeting-mw.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-[#1a2c63] text-sm font-normal transition duration-150">
          <i class="fa-regular fa-calendar-days w-4 text-center"></i>
          <span>Meeting of Monday to Wednesday</span>
        </a>

        <!-- Meeting of Saturday & Sunday -->
       <a href="{{ route('meeting-sat-sunday.index') }}"class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-[#1a2c63] text-sm font-normal transition duration-150">
          <i class="fa-regular fa-calendar-check w-4 text-center"></i>
          <span>Meeting of Saturday & Sunday</span>
        </a>
        <!-- Events (ACTIVE) -->
        <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl bg-[#3b82f6] text-white text-sm font-semibold shadow-sm transition">
          <i class="fa-regular fa-calendar-plus w-4 text-center"></i>
          <span>Events</span>
        </a>
      </nav>
    </div>

    <!-- Bottom Sidebar Quote Card -->
    <div class="relative overflow-hidden w-full h-40 flex flex-col justify-end p-4 border-t border-slate-700/50 flex-shrink-0">
      <img 
        src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=600&q=80" 
        alt="Campus Building" 
        class="absolute inset-0 w-full h-full object-cover opacity-30 filter brightness-75"
        onerror="this.onerror=null; this.src='https://placehold.co/600x300/101c42/ffffff?text=Western+Campus';"
      />
      <div class="absolute inset-0 bg-gradient-to-t from-[#101c42] via-[#101c42]/80 to-transparent"></div>
      
      <div class="relative z-10 text-center">
        <p class="text-[12px] font-semibold text-slate-100 tracking-tight leading-snug">Education is the key</p>
        <p class="text-[12px] font-semibold text-slate-100 tracking-tight leading-snug">to a brighter future</p>
      </div>
    </div>
  </aside>

  <!-- MAIN CONTENT CONTAINER -->
  <main class="flex-1 flex flex-col min-w-0 min-h-screen overflow-y-auto w-full">
    
    <!-- TOP NAVIGATION BAR -->
    <header class="w-full bg-white border-b border-slate-200/80 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-20 shadow-[0_1px_3px_rgba(0,0,0,0.03)]">
      
      <div class="flex items-center gap-3 flex-1 max-w-md">
        <button 
          id="mobileMenuBtn" 
          class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-100 focus:outline-none transition active:scale-95"
          aria-label="Open Navigation Menu"
        >
          <i class="fa-solid fa-bars text-lg"></i>
        </button>

        <div class="flex items-center gap-2">
          <i class="fa-regular fa-calendar-plus text-blue-600"></i>
          <span class="text-sm font-bold text-slate-800">Events Management System</span>
        </div>
      </div>

      <!-- Right: Notifications & Admin Profile Section -->
      <div class="flex items-center gap-3 sm:gap-5">
        
        <!-- NOTIFICATION SECTION -->
        <div class="relative">
          <button 
            id="notifBtn" 
            class="relative text-slate-600 hover:text-slate-900 transition p-2 rounded-full hover:bg-slate-50 focus:outline-none" 
            aria-label="Notifications"
          >
            <i class="fa-regular fa-bell text-base sm:text-lg"></i>
            
            <span 
              id="notifBadge" 
              class="{{ $unreadCount > 0 ? '' : 'hidden' }} absolute top-1 right-1 bg-red-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center border-2 border-white"
            >
              {{ $unreadCount }}
            </span>
          </button>

          <!-- Notification Dropdown Menu -->
          <div 
            id="notifDropdown" 
            class="hidden absolute right-0 mt-2 w-80 bg-white border border-slate-200 rounded-2xl shadow-xl py-2 z-50 transition-all"
          >
            <div class="px-4 py-2 border-b border-slate-100 flex items-center justify-between">
              <span class="text-xs font-bold text-slate-800">Notifications</span>
              <span class="text-[10px] bg-blue-50 text-blue-600 font-semibold px-2 py-0.5 rounded-full">
                ថ្មីៗ
              </span>
            </div>

            <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
              @forelse($recentNotifications as $notif)
                <div class="p-3 hover:bg-slate-50 transition text-left">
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
                  <span class="text-[9px] text-slate-400 mt-1 pl-4 block">{{ $notif->created_at->diffForHumans() }}</span>
                </div>
              @empty
                <div class="p-4 text-center text-xs text-slate-400">
                  មិនមានដំណឹងថ្មីទេ
                </div>
              @endforelse
            </div>
          </div>
        </div>

        <!-- Admin Profile Dropdown Button -->
        <div class="relative">
          <div 
            id="adminDropdownTrigger" 
            class="flex items-center gap-2.5 cursor-pointer group p-1.5 rounded-full hover:bg-slate-100 transition select-none"
          >
            <div class="w-9 h-9 rounded-full ring-2 ring-blue-500/30 overflow-hidden bg-slate-200 flex items-center justify-center shadow-inner group-hover:ring-blue-500 transition">
              @if($currentAdmin && $currentAdmin->image && file_exists(public_path('uploads/admins/' . $currentAdmin->image)))
                <img 
                  src="{{ asset('uploads/admins/' . $currentAdmin->image) }}" 
                  alt="Admin Photo" 
                  class="w-full h-full object-cover"
                />
              @else
                <div class="w-full h-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold">
                  {{ strtoupper(substr($currentAdmin->username ?? 'A', 0, 1)) }}
                </div>
              @endif
            </div>

            <div class="hidden sm:flex flex-col text-left">
              <span class="text-xs sm:text-sm font-bold text-slate-800 leading-tight">
                {{ $currentAdmin->full_name ?? $currentAdmin->username ?? 'Administrator' }}
              </span>
              <span class="text-[10px] text-slate-400 font-medium">Administrator</span>
            </div>

            <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 ml-0.5"></i>
          </div>

          <!-- Dropdown Menu -->
          <div 
            id="adminDropdownMenu" 
            class="hidden absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-2xl shadow-xl py-2 z-50 transition-all duration-200"
          >
            <div class="px-4 py-2 border-b border-slate-100">
              <p class="text-xs font-semibold text-slate-800 truncate">
                {{ $currentAdmin->full_name ?? $currentAdmin->username ?? 'Administrator' }}
              </p>
              <p class="text-[11px] text-slate-400 truncate">
                #ADM-{{ str_pad($currentAdmin->id ?? 1, 4, '0', STR_PAD_LEFT) }}
              </p>
            </div>

            <a href="{{ route('admin.profile') }}" class="px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 flex items-center gap-2.5 transition">
              <i class="fa-regular fa-user text-slate-400"></i>
              <span>My Profile</span>
            </a>

            <div class="border-t border-slate-100 my-1"></div>

            <form action="{{ route('admin.logout') }}" method="POST" class="m-0 p-0">
              @csrf
              <button 
                type="submit" 
                class="w-full text-left px-4 py-2 text-xs text-red-600 hover:bg-red-50 flex items-center gap-2.5 font-medium transition"
              >
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Log Out</span>
              </button>
            </form>
          </div>
        </div>

      </div>
    </header>

    <!-- EVENTS MANAGEMENT MAIN BODY CONTENT -->
    <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full space-y-6">

      <!-- Header Banner & Action Buttons -->
      <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-950 p-6 sm:p-8 rounded-3xl text-white shadow-xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
          <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Events Management Dashboard</h2>
          <p class="text-xs sm:text-sm text-slate-300 mt-1">Create, edit, delete, and export official event schedule posters with images.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
          <button type="button" onclick="exportAllEventsPDF()" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-sm font-semibold border border-white/20 transition flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-file-arrow-down text-blue-400"></i>
            <span>Export All (PDF)</span>
          </button>
          <button type="button" onclick="openCreateModal()" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-sm transition flex items-center gap-2">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Create Event</span>
          </button>
        </div>
      </div>

      <!-- Flash Alerts -->
      @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm flex items-center justify-between shadow-sm">
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
          </div>
          <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold">&times;</button>
        </div>
      @endif

      @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm shadow-sm">
          <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Search Input -->
      <div class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-sm flex items-center gap-3">
        <div class="relative flex-1">
          <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
          <input 
            type="text" 
            id="eventSearchInput" 
            placeholder="Search events by title or description..." 
            class="w-full rounded-xl border-slate-300 border pl-9 pr-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500"
          >
        </div>
      </div>

      <!-- Events Table -->
      <div class="bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table id="eventsTable" class="min-w-full divide-y divide-slate-200 text-left">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Image</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">ID</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Event Title</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Date</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Time Schedule</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Organizer</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-slate-500 uppercase">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
              @forelse($events ?? [] as $event)
                @php
                  $imgUrl = $event->image ? asset('storage/' . $event->image) : '';
                  $formattedDate = \Carbon\Carbon::parse($event->event_date)->format('M d, Y');
                  $formattedStartTime = \Carbon\Carbon::parse($event->start_time)->format('h:i A');
                  $formattedEndTime = \Carbon\Carbon::parse($event->end_time)->format('h:i A');$creatorName = $event->creator->full_name ?? $event->creator->username ?? 'Admin';
                  $descText =$event->description ?? '';
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                  <td class="px-4 py-3">
                    @if($event->image)
                      <img src="{{ $imgUrl }}" class="w-12 h-10 rounded-lg object-cover border border-slate-200 shadow-xs" alt="">
                    @else
                      <div class="w-12 h-10 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 text-xs"><i class="fa-regular fa-image"></i></div>
                    @endif
                  </td>
                  <td class="px-4 py-3 font-bold text-slate-400 text-xs">#{{ $event->event_ID }}</td>
                  <td class="px-4 py-3 font-bold text-slate-900">{{ $event->type_of_event }}</td>
                  <td class="px-4 py-3 text-xs text-slate-700">{{ $formattedDate }}</td>
                  <td class="px-4 py-3 text-xs text-indigo-700 font-bold whitespace-nowrap">{{ $formattedStartTime }} - {{$formattedEndTime }}</td>
                  <td class="px-4 py-3 text-xs text-slate-700">{{ $creatorName }}</td>
                  <td class="px-4 py-3 text-center whitespace-nowrap">
                    <div class="flex items-center justify-center gap-2">
                      <button type="button" onclick="exportSingleEventPDF('{{ $event->event_ID }}', '{{ addslashes($event->type_of_event) }}', '{{ addslashes($descText) }}', '{{$formattedDate }}', '{{ $formattedStartTime }}', '{{$formattedEndTime }}', '{{ addslashes($creatorName) }}', '{{$imgUrl }}')" class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white font-semibold text-xs transition">Poster PDF</button>
                      <button type="button" onclick="openEditModal({{ json_encode($event) }})" class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white font-semibold text-xs transition">Edit</button>
                      <form action="{{ route('admin.events.destroy', $event->event_ID) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុប Event នេះមែនទេ?');" class="inline">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white font-semibold text-xs transition">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                    <i class="fa-regular fa-calendar-xmark text-3xl mb-2 block"></i>
                    No events found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </main>

  <!-- ========================================================= -->
  <!-- 1. CREATE EVENT MODAL                                     -->
  <!-- ========================================================= -->
  <div id="createModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl max-h-[90vh] overflow-y-auto p-6">
      <div class="flex justify-between items-center mb-4 pb-2 border-b">
        <h3 class="text-lg font-bold text-slate-900">Create New Event</h3>
        <button onclick="closeModal('createModal')" class="text-slate-400 hover:text-slate-600 text-2xl font-bold">&times;</button>
      </div>
      
      <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Type of Event *</label>
          <input type="text" name="type_of_event" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Event Date *</label>
            <input type="date" name="event_date" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Start Time *</label>
            <input type="time" name="start_time" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">End Time *</label>
            <input type="time" name="end_time" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Description</label>
          <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Event Poster Image</label>
          <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
        </div>

        <div class="flex justify-end gap-2 pt-4 border-t">
          <button type="button" onclick="closeModal('createModal')" class="px-4 py-2 rounded-xl border text-slate-600 text-sm">Cancel</button>
          <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium">Save Event</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================= -->
  <!-- 2. EDIT EVENT MODAL                                       -->
  <!-- ========================================================= -->
  <div id="editModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl max-h-[90vh] overflow-y-auto p-6">
      <div class="flex justify-between items-center mb-4 pb-2 border-b">
        <h3 class="text-lg font-bold text-slate-900">Edit Event</h3>
        <button onclick="closeModal('editModal')" class="text-slate-400 hover:text-slate-600 text-2xl font-bold">&times;</button>
      </div>
      
      <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
        @csrf
        @method('PUT')
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Type of Event *</label>
          <input type="text" id="edit_type_of_event" name="type_of_event" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-amber-500">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Event Date *</label>
            <input type="date" id="edit_event_date" name="event_date" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Start Time *</label>
            <input type="time" id="edit_start_time" name="start_time" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">End Time *</label>
            <input type="time" id="edit_end_time" name="end_time" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Description</label>
          <textarea id="edit_description" name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Change Poster Image</label>
          <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
        </div>

        <div class="flex justify-end gap-2 pt-4 border-t">
          <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 rounded-xl border text-slate-600 text-sm">Cancel</button>
          <button type="submit" class="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-medium">Update Event</button>
        </div>
      </form>
    </div>
  </div>

  <!-- JAVASCRIPT LOGIC -->
  <script>
    // --- Mobile Sidebar Toggle Logic ---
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

    // --- Admin Dropdown Toggle ---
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

    // --- Notification Dropdown & Mark as Read Logic ---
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

    // --- Search Filter Logic ---
    const eventSearchInput = document.getElementById('eventSearchInput');
    if (eventSearchInput) {
      eventSearchInput.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#eventsTable tbody tr');
        rows.forEach(row => {
          if(row.cells.length < 5) return;
          row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none';
        });
      });
    }

    // --- Modal Control Functions ---
    function openCreateModal() {
      document.getElementById('createModal').classList.remove('hidden');
    }

    function openEditModal(event) {
      // ⚠️ ដាក់ URL ឱ្យចំ /admin/events/{id} ព្រោះ Folder ស្ថិតក្នុង admin ហើយ Route នៅក្រោម admin group
      document.getElementById('editForm').action = "{{ url('admin/events') }}/" + event.event_ID;
      document.getElementById('edit_type_of_event').value = event.type_of_event || '';
      document.getElementById('edit_event_date').value = event.event_date ? event.event_date.split('T')[0] : '';
      document.getElementById('edit_start_time').value = event.start_time ? event.start_time.substring(0, 5) : '';
      document.getElementById('edit_end_time').value = event.end_time ? event.end_time.substring(0, 5) : '';
      document.getElementById('edit_description').value = event.description || '';
      document.getElementById('editModal').classList.remove('hidden');
    }

    function closeModal(modalId) {
      document.getElementById(modalId).classList.add('hidden');
    }

    // --- PDF EXPORT FUNCTIONS (Poster & All Events) ---
    function exportSingleEventPDF(id, type, desc, date, startTime, endTime, organizer, imageUrl) {
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF();

      const generatePDF = (imgData) => {
        doc.setFillColor(16, 28, 66);
        doc.rect(0, 0, 210, 45, 'F');

        doc.setTextColor(255, 255, 255);
        doc.setFont("helvetica", "bold");
        doc.setFontSize(20);
        doc.text("WT WORLD TEAM DOM", 14, 20);

        doc.setFontSize(11);
        doc.setTextColor(148, 163, 184);
        doc.text("OFFICIAL EVENT POSTER", 14, 29);

        doc.setFontSize(10);
        doc.text("Event ID: #" + id, 196, 20, { align: 'right' });
        doc.text("Date: " + new Date().toLocaleDateString(), 196, 29, { align: 'right' });

        let startY = 55;
        if (imgData) {
          try {
            doc.addImage(imgData, 'JPEG', 35, startY, 140, 75);
            doc.setDrawColor(203, 213, 225);
            doc.rect(35, startY, 140, 75);
            startY += 85;
          } catch (e) {
            startY += 10;
          }
        } else {
          startY += 10;
        }

        doc.setFont("helvetica", "bold");
        doc.setFontSize(22);
        doc.setTextColor(16, 28, 66);
        doc.text(type, 105, startY, { align: 'center' });
        startY += 8;

        doc.setDrawColor(59, 130, 246);
        doc.setLineWidth(1.5);
        doc.line(70, startY, 140, startY);
        startY += 12;

        const details = [
          ["Event Date:", date],
          ["Time Schedule:", startTime + " - " + endTime],
          ["Organizer:", organizer],
          ["Description:", desc || "No description provided"]
        ];

        let currentY = startY;
        details.forEach(item => {
          doc.setFont("helvetica", "bold");
          doc.setFontSize(11);
          doc.setTextColor(30, 41, 59);
          doc.text(item[0], 25, currentY);

          doc.setFont("helvetica", "normal");
          doc.setTextColor(71, 85, 105);
          const splitText = doc.splitTextToSize(item[1], 120);
          doc.text(splitText, 65, currentY);
          currentY += (splitText.length * 7) + 4;
        });

        doc.setFontSize(9);
        doc.setTextColor(148, 163, 184);
        doc.text("WT World Team Dom Administration System", 105, 285, { align: 'center' });

        doc.save(`Event_Poster_${id}.pdf`);
      };

      if (imageUrl) {
        const img = new Image();
        img.crossOrigin = 'Anonymous';
        img.onload = function() {
          const canvas = document.createElement('canvas');
          canvas.width = img.naturalWidth || img.width;
          canvas.height = img.naturalHeight || img.height;
          const ctx = canvas.getContext('2d');
          ctx.drawImage(img, 0, 0);
          generatePDF(canvas.toDataURL('image/jpeg', 0.9));
        };
        img.onerror = () => generatePDF(null);
        img.src = imageUrl;
      } else {
        generatePDF(null);
      }
    }

    function exportAllEventsPDF() {
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF();

      doc.setFillColor(16, 28, 66);
      doc.rect(0, 0, 210, 35, 'F');

      doc.setTextColor(255, 255, 255);
      doc.setFont("helvetica", "bold");
      doc.setFontSize(18);
      doc.text("WT WORLD TEAM DOM", 14, 20);

      doc.setFontSize(10);
      doc.setTextColor(148, 163, 184);
      doc.text("All Events Summary Report", 14, 27);

      const rows = document.querySelectorAll('#eventsTable tbody tr');
      const tableData = [];

      rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 6) {
          tableData.push([
            cells[1].innerText.trim(),
            cells[2].innerText.trim(),
            cells[3].innerText.trim(),
            cells[4].innerText.trim(),
            cells[5].innerText.trim()
          ]);
        }
      });

      if (tableData.length === 0) {
        alert("No event data available to export.");
        return;
      }

      doc.autoTable({
        startY: 45,
        head: [['ID', 'Event Title', 'Date', 'Time Schedule', 'Organizer']],
        body: tableData,
        theme: 'striped',
        headStyles: { fillColor: [59, 130, 246], textColor: [255, 255, 255], fontStyle: 'bold' },
      });

      doc.save(`All_Events_Report_${new Date().toISOString().slice(0,10)}.pdf`);
    }
  </script>
</body>
</html>