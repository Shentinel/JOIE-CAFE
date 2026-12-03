<?php
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>JOIÉ Café & Flower Studio — Purchasing & Supply Management System</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            espresso: {
              950: '#180B05',
              900: '#221208', // Matches your custom sidebar dark brown
              850: '#2A170C',
              800: '#381F12',
              700: '#4D2C1A',
            },
            cream: {
              50: '#FDFCF9',
              100: '#FAF6F0', // Matches your main content canvas
              200: '#F4ECE1',
              300: '#E7D9C7',
              400: '#D5BFAB',
            },
            amber: {
              brand: '#C77732',
              glow: '#E0924F',
              light: '#F8E8DA',
            },
            sage: {
              600: '#48634B',
              100: '#E5EDE7',
            }
          },
          fontFamily: {
            serif: ['"Playfair Display"', 'Georgia', 'serif'],
            sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
          }
        }
      }
    }
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Lucide Icons CDN -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #FAF6F0;
      color: #221208;
    }
    .font-serif-title {
      font-family: 'Playfair Display', Georgia, serif;
    }
    /* Custom subtle scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #F4ECE1;
    }
    ::-webkit-scrollbar-thumb {
      background: #D5BFAB;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #C77732;
    }
  </style>
</head>
<body class="h-full flex flex-col antialiased selection:bg-amber-brand selection:text-white">

  <!-- ========================================================================= -->
  <!-- 1. ADMIN LOGIN VIEW (Wireframe 1: ADMIN LOGIN PAGE)                      -->
  <!-- ========================================================================= -->
  <div id="login-view" class="fixed inset-0 z-50 bg-[#F5EFE6] flex items-center justify-center p-4">
    <!-- Subtle Background Accent -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-amber-brand/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-espresso-900/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="bg-white border border-cream-300 rounded-3xl p-8 sm:p-12 w-full max-w-md shadow-2xl relative">
      
      <!-- Logo & Wireframe Header Box -->
      <div class="text-center mb-8">
        <div class="w-16 h-16 rounded-2xl bg-espresso-900 text-cream-100 flex items-center justify-center font-serif-title text-3xl font-bold mx-auto mb-4 shadow-lg border-2 border-amber-brand">
          J
        </div>
        <h1 class="font-serif-title text-3xl font-bold text-espresso-950 tracking-tight">JOIÉ</h1>
        <p class="text-xs uppercase tracking-widest text-amber-brand font-semibold mt-1">Café &amp; Flower Studio</p>
        <div class="mt-3 py-1 px-3 inline-block bg-cream-200 text-espresso-850 rounded-full text-[11px] font-medium">
          Purchasing &amp; Supply Management System
        </div>
      </div>

      <!-- Login Form matching Wireframe Inputs -->
      <form id="admin-login-form" onsubmit="handleLogin(event)" class="space-y-4">
        <div>
          <label class="block text-xs font-bold text-espresso-950 uppercase tracking-wider mb-1.5">User ID / Cashier Station</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-espresso-800/40">
              <i data-lucide="user" class="w-4 h-4"></i>
            </span>
            <input 
              type="text" 
              id="login-username" 
              value="ADMINISTRATOR" 
              required
              class="w-full pl-10 pr-4 py-3 bg-cream-50 border border-cream-300 rounded-xl text-xs sm:text-sm text-espresso-950 placeholder-espresso-800/40 focus:outline-none focus:border-amber-brand focus:ring-2 focus:ring-amber-brand/20 transition-all font-medium" 
              placeholder="e.g. admin@joiecafe.com"
            />
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-espresso-950 uppercase tracking-wider mb-1.5">Access Security Pin</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-espresso-800/40">
              <i data-lucide="lock" class="w-4 h-4"></i>
            </span>
            <input 
              type="password" 
              id="login-password" 
              value="••••••••" 
              required
              class="w-full pl-10 pr-4 py-3 bg-cream-50 border border-cream-300 rounded-xl text-xs sm:text-sm text-espresso-950 placeholder-espresso-800/40 focus:outline-none focus:border-amber-brand focus:ring-2 focus:ring-amber-brand/20 transition-all font-medium" 
              placeholder="Enter PIN"
            />
          </div>
        </div>

        <div class="flex items-center justify-between text-xs text-espresso-800/70 pt-1">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" checked class="rounded border-cream-300 text-amber-brand focus:ring-amber-brand/30">
            <span>Remember terminal</span>
          </label>
          <span class="text-amber-brand font-semibold cursor-pointer hover:underline">Viber Sync PIN</span>
        </div>

        <button 
          type="submit" 
          class="w-full mt-4 py-3.5 px-4 bg-espresso-900 hover:bg-espresso-950 active:scale-[0.99] text-cream-100 font-bold text-xs uppercase tracking-widest rounded-xl transition-all shadow-md hover:shadow-xl flex items-center justify-center gap-2 border border-amber-brand/30">
          <span>Authorize &amp; Access Dashboard</span>
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
      </form>

      <p class="text-[11px] text-center text-espresso-800/50 mt-6">
        Protected system • Morning &amp; Evening shift inventory audit log active.
      </p>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MAIN APP CONTAINER (Sidebar + Dynamic Top Nav + Active Page Canvas)     -->
  <!-- ========================================================================= -->
  <div class="flex-1 flex overflow-hidden">
    
    <!-- LEFT SIDEBAR (Exactly styled after your uploaded screenshot & wireframes) -->
    <aside id="main-sidebar" class="w-72 sm:w-80 bg-espresso-900 flex-shrink-0 flex flex-col justify-between border-r border-espresso-950 transition-all duration-300 z-30">
      
      <!-- Top Brand Section -->
      <div class="p-6 sm:p-7">
        
        <!-- JOIÉ Café & Flower Studio Wordmark -->
        <div class="flex items-start justify-between">
          <div>
            <h1 class="font-serif-title text-3xl font-extrabold tracking-tight text-white leading-none">
              JOIÉ
            </h1>
            <p class="text-xs uppercase tracking-widest text-[#B37B47] font-semibold mt-1.5">
              Café &amp; Flower Studio
            </p>
          </div>
          <!-- L / Crest Icon from Wireframe -->
          <div class="w-8 h-8 rounded-full bg-espresso-800 border border-[#B37B47]/60 flex items-center justify-center text-cream-100 text-xs font-bold font-serif-title shadow-inner">
            L
          </div>
        </div>

        <div class="h-[1px] bg-espresso-800/80 my-6"></div>

        <!-- System Navigation Links (Matches your wireframe tabs) -->
        <nav class="space-y-1.5">
          
          <!-- Tab 1: Dashboard -->
          <button 
            onclick="switchTab('dashboard')" 
            id="nav-dashboard" 
            class="nav-btn w-full flex items-center gap-3.5 px-4 py-3 rounded-xl text-xs uppercase font-bold tracking-wider text-white bg-espresso-800/90 border-l-4 border-amber-brand transition-all">
            <i data-lucide="layout-dashboard" class="w-4 h-4 text-amber-brand"></i>
            <span>DASHBOARD</span>
          </button>

          <!-- Tab 2: Inventory -->
          <button 
            onclick="switchTab('inventory')" 
            id="nav-inventory" 
            class="nav-btn w-full flex items-center gap-3.5 px-4 py-3 rounded-xl text-xs uppercase font-bold tracking-wider text-cream-300/80 hover:text-white hover:bg-espresso-800/50 transition-all">
            <i data-lucide="boxes" class="w-4 h-4 text-cream-400"></i>
            <span>INVENTORY</span>
          </button>

          <!-- Tab 3: Restocking / Commissary Request -->
          <button 
            onclick="switchTab('restock')" 
            id="nav-restock" 
            class="nav-btn w-full flex items-center gap-3.5 px-4 py-3 rounded-xl text-xs uppercase font-bold tracking-wider text-cream-300/80 hover:text-white hover:bg-espresso-800/50 transition-all">
            <i data-lucide="truck" class="w-4 h-4 text-cream-400"></i>
            <span>RESTOCK / COMMISSARY</span>
            <span class="ml-auto px-2 py-0.5 rounded-full text-[10px] bg-rose-500/20 text-rose-300 font-bold">2 Due</span>
          </button>

          <!-- Tab 4: Stock Movement & Waste Log -->
          <button 
            onclick="switchTab('movement')" 
            id="nav-movement" 
            class="nav-btn w-full flex items-center gap-3.5 px-4 py-3 rounded-xl text-xs uppercase font-bold tracking-wider text-cream-300/80 hover:text-white hover:bg-espresso-800/50 transition-all">
            <i data-lucide="arrow-left-right" class="w-4 h-4 text-cream-400"></i>
            <span>STOCK MOVEMENTS</span>
          </button>

          <!-- Tab 5: Reports / Discrepancy Status -->
          <button 
            onclick="switchTab('report')" 
            id="nav-report" 
            class="nav-btn w-full flex items-center gap-3.5 px-4 py-3 rounded-xl text-xs uppercase font-bold tracking-wider text-cream-300/80 hover:text-white hover:bg-espresso-800/50 transition-all">
            <i data-lucide="file-bar-chart-2" class="w-4 h-4 text-cream-400"></i>
            <span>MONTHLY REPORT</span>
          </button>

        </nav>

        <!-- Current Shift Context Card based on interview -->
        <div class="mt-8 bg-espresso-950/70 p-4 rounded-2xl border border-espresso-800">
          <div class="flex items-center justify-between">
            <span class="text-[10px] font-bold uppercase tracking-wider text-cream-400">Current Shift</span>
            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-[10px] font-bold">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Active
            </span>
          </div>
          <div class="mt-2 flex items-center gap-2">
            <select id="shift-selector" onchange="changeShift(this.value)" class="bg-espresso-850 text-xs text-cream-100 rounded-lg px-2.5 py-1.5 border border-espresso-700 w-full focus:outline-none focus:border-amber-brand font-medium">
              <option value="morning">Morning Shift (Opening Count)</option>
              <option value="evening">Evening Shift (Closing Ending Stock)</option>
            </select>
          </div>
          <p class="text-[10px] text-cream-400/70 mt-2 leading-tight">
            Responsible: <strong class="text-cream-200">Cashier on Duty</strong> (Physical double-count check).
          </p>
        </div>

      </div>

      <!-- Bottom User Profile Card (Matches "Welcome, ADMINISTRATOR!" from your screenshot) -->
      <div class="p-6 border-t border-espresso-800/80 bg-espresso-950/50 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <!-- User Avatar matching green/sky illustration -->
          <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-[#B37B47] flex-shrink-0 bg-gradient-to-tr from-emerald-500 to-sky-300 flex items-center justify-center shadow-md">
            <i data-lucide="coffee" class="w-5 h-5 text-espresso-950"></i>
          </div>
          <div class="leading-tight">
            <span class="text-[11px] text-[#B37B47] block font-medium">Welcome,</span>
            <span class="text-xs font-bold text-white uppercase tracking-wider block">ADMINISTRATOR!</span>
          </div>
        </div>

        <button onclick="logout()" title="Logout" class="p-2 rounded-lg text-cream-400 hover:text-white hover:bg-espresso-800 transition-colors">
          <i data-lucide="log-out" class="w-4 h-4"></i>
        </button>
      </div>

    </aside>

    <!-- MAIN RIGHT CONTENT AREA (Light warm cream background #FAF6F0) -->
    <div class="flex-1 flex flex-col h-full overflow-hidden bg-cream-100">
      
      <!-- Top Action Bar -->
      <header class="h-20 bg-white/80 backdrop-blur-md border-b border-cream-300 px-6 sm:px-8 flex items-center justify-between flex-shrink-0">
        
        <div class="flex items-center gap-4">
          <button onclick="toggleSidebarMobile()" class="md:hidden p-2 text-espresso-950 hover:bg-cream-200 rounded-lg">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
          <div>
            <h2 id="page-title" class="font-serif-title text-2xl font-bold text-espresso-950">Executive Overview</h2>
            <p id="page-subtitle" class="text-xs text-espresso-800/70">Automatic daily stock records &amp; real-time commissary sync</p>
          </div>
        </div>

        <!-- Top Right Actions -->
        <div class="flex items-center gap-3">
          
          <!-- Quick Log Delivery Button -->
          <button onclick="openModal('delivery-modal')" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-emerald-800 hover:bg-emerald-900 text-white flex items-center gap-2 shadow-sm transition-all">
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span class="hidden sm:inline">Receive Delivery</span>
          </button>

          <!-- Quick Log Waste Button -->
          <button onclick="openModal('waste-modal')" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-cream-200 hover:bg-cream-300 text-espresso-950 border border-cream-300 flex items-center gap-2 transition-all">
            <i data-lucide="trash-2" class="w-4 h-4 text-rose-700"></i>
            <span class="hidden sm:inline">Log Waste / Spills</span>
          </button>

          <!-- Emergency Commissary Lalamove Restock Trigger -->
          <button onclick="openModal('restock-modal')" class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-amber-brand hover:bg-amber-glow text-white flex items-center gap-2 shadow-sm transition-all animate-pulse">
            <i data-lucide="truck" class="w-4 h-4"></i>
            <span>Request Restock</span>
          </button>

        </div>

      </header>

      <!-- Scrollable Main Canvas -->
      <main class="flex-1 overflow-y-auto p-6 sm:p-8 space-y-8">

        <!-- ========================================================================= -->
        <!-- SCREEN 1: DASHBOARD PAGE (Wireframe 2)                                   -->
        <!-- ========================================================================= -->
        <section id="view-dashboard" class="space-y-8">
          
          <!-- Metric KPI Cards Row (Matches top boxes in wireframe) -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            
            <!-- Card 1: Total SKUs Monitored -->
            <div class="bg-white rounded-2xl p-5 border border-cream-300 shadow-sm flex items-center justify-between">
              <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-espresso-800/60 block">Active Ingredients</span>
                <span class="font-serif-title text-3xl font-bold text-espresso-950 mt-1 block">42 Items</span>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1 mt-1">
                  <i data-lucide="check" class="w-3 h-3"></i> 34 in safe threshold
                </span>
              </div>
              <div class="w-12 h-12 rounded-2xl bg-amber-light text-amber-brand flex items-center justify-center">
                <i data-lucide="layers" class="w-6 h-6"></i>
              </div>
            </div>

            <!-- Card 2: Low Stock Warning -->
            <div class="bg-white rounded-2xl p-5 border border-cream-300 shadow-sm flex items-center justify-between">
              <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-espresso-800/60 block">Low Stock Alerts</span>
                <span class="font-serif-title text-3xl font-bold text-amber-brand mt-1 block">4 Items</span>
                <span class="text-[11px] text-amber-brand font-semibold flex items-center gap-1 mt-1">
                  <i data-lucide="alert-circle" class="w-3 h-3"></i> Needs replenishment
                </span>
              </div>
              <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
              </div>
            </div>

            <!-- Card 3: Commissary Restock Status -->
            <div class="bg-white rounded-2xl p-5 border border-cream-300 shadow-sm flex items-center justify-between">
              <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-espresso-800/60 block">Rush Deliveries</span>
                <span class="font-serif-title text-3xl font-bold text-espresso-950 mt-1 block">1 Lalamove</span>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1 mt-1">
                  <i data-lucide="clock" class="w-3 h-3"></i> ETA: 25 mins from commissary
                </span>
              </div>
              <div class="w-12 h-12 rounded-2xl bg-cream-200 text-espresso-900 flex items-center justify-center">
                <i data-lucide="truck" class="w-6 h-6"></i>
              </div>
            </div>

            <!-- Card 4: Discrepancy & Waste Recorded -->
            <div class="bg-white rounded-2xl p-5 border border-cream-300 shadow-sm flex items-center justify-between">
              <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-espresso-800/60 block">Today's Recorded Waste</span>
                <span class="font-serif-title text-3xl font-bold text-rose-700 mt-1 block">₱ 410.00</span>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1 mt-1">
                  <i data-lucide="shield-check" class="w-3 h-3"></i> 0 Unlogged discrepancies
                </span>
              </div>
              <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-700 flex items-center justify-center">
                <i data-lucide="trash" class="w-6 h-6"></i>
              </div>
            </div>

          </div>

          <!-- Middle Row: Bar Chart & Fast Depleting Ingredients (Matches wireframe's center chart + image/summary card) -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left Chart Card: 7-Day Stock Consumption Trend -->
            <div class="lg:col-span-7 bg-white p-6 rounded-3xl border border-cream-300 shadow-sm flex flex-col justify-between">
              <div class="flex items-center justify-between mb-4">
                <div>
                  <h3 class="font-serif-title text-lg font-bold text-espresso-950">Ingredient Consumption &amp; Restock Activity</h3>
                  <p class="text-xs text-espresso-800/70">Daily milk, beans, and bakery stock outflow over 7 days</p>
                </div>
                <span class="text-[11px] bg-cream-200 px-3 py-1 rounded-full font-bold text-espresso-900">This Week</span>
              </div>

              <!-- CSS/SVG Visual Bar Chart -->
              <div class="h-56 flex items-end justify-between gap-3 pt-6 pb-2 px-2 border-b border-cream-200">
                <!-- Mon -->
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                  <span class="text-[10px] font-bold text-espresso-800 opacity-0 group-hover:opacity-100 transition-opacity">78%</span>
                  <div class="w-full bg-cream-200 rounded-t-lg h-3/5 group-hover:bg-amber-brand transition-colors relative"></div>
                  <span class="text-[11px] text-espresso-800/70 font-semibold">Mon</span>
                </div>
                <!-- Tue -->
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                  <span class="text-[10px] font-bold text-espresso-800 opacity-0 group-hover:opacity-100 transition-opacity">65%</span>
                  <div class="w-full bg-cream-200 rounded-t-lg h-1/2 group-hover:bg-amber-brand transition-colors"></div>
                  <span class="text-[11px] text-espresso-800/70 font-semibold">Tue</span>
                </div>
                <!-- Wed -->
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                  <span class="text-[10px] font-bold text-espresso-800 opacity-0 group-hover:opacity-100 transition-opacity">84%</span>
                  <div class="w-full bg-cream-200 rounded-t-lg h-4/5 group-hover:bg-amber-brand transition-colors"></div>
                  <span class="text-[11px] text-espresso-800/70 font-semibold">Wed</span>
                </div>
                <!-- Thu -->
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                  <span class="text-[10px] font-bold text-espresso-800 opacity-0 group-hover:opacity-100 transition-opacity">70%</span>
                  <div class="w-full bg-cream-200 rounded-t-lg h-3/5 group-hover:bg-amber-brand transition-colors"></div>
                  <span class="text-[11px] text-espresso-800/70 font-semibold">Thu</span>
                </div>
                <!-- Fri (High volume) -->
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                  <span class="text-[10px] font-bold text-amber-brand opacity-0 group-hover:opacity-100 transition-opacity">96%</span>
                  <div class="w-full bg-amber-brand rounded-t-lg h-[92%] relative">
                    <span class="absolute -top-6 left-1/2 -translate-x-1/2 px-1.5 py-0.5 bg-espresso-950 text-white text-[9px] rounded font-bold">Peak</span>
                  </div>
                  <span class="text-[11px] text-espresso-950 font-bold">Fri</span>
                </div>
                <!-- Sat -->
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                  <span class="text-[10px] font-bold text-amber-brand opacity-0 group-hover:opacity-100 transition-opacity">98%</span>
                  <div class="w-full bg-amber-glow rounded-t-lg h-[96%]"></div>
                  <span class="text-[11px] text-espresso-950 font-bold">Sat</span>
                </div>
                <!-- Sun -->
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                  <span class="text-[10px] font-bold text-espresso-800 opacity-0 group-hover:opacity-100 transition-opacity">80%</span>
                  <div class="w-full bg-cream-200 rounded-t-lg h-4/5 group-hover:bg-amber-brand transition-colors"></div>
                  <span class="text-[11px] text-espresso-800/70 font-semibold">Sun</span>
                </div>
              </div>

              <div class="mt-4 flex items-center justify-between text-xs text-espresso-800/80">
                <div class="flex items-center gap-4">
                  <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-brand"></span> Peak Restocked Days</span>
                  <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-cream-200"></span> Normal Usage</span>
                </div>
                <span class="text-[11px] text-amber-brand font-bold cursor-pointer hover:underline" onclick="switchTab('report')">Detailed Audit Log →</span>
              </div>
            </div>

            <!-- Right Fast Depleting Ingredients Box (Matching right wireframe card) -->
            <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-cream-300 shadow-sm flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between mb-3">
                  <h3 class="font-serif-title text-lg font-bold text-espresso-950">Needs Restock Attention</h3>
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Immediate</span>
                </div>
                <p class="text-xs text-espresso-800/70 mb-4">Stock falling near minimum thresholds based on current cashier sales.</p>

                <div class="space-y-3.5">
                  <!-- Item 1 -->
                  <div class="p-3 bg-cream-50 rounded-2xl border border-cream-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-xl bg-amber-brand/10 text-amber-brand flex items-center justify-center font-bold">🥛</div>
                      <div>
                        <h4 class="text-xs font-bold text-espresso-950">Barista Whole Milk (1L)</h4>
                        <p class="text-[10px] text-rose-600 font-semibold">4 packs remaining (Min: 12)</p>
                      </div>
                    </div>
                    <button onclick="quickRestockItem('Barista Whole Milk 1L')" class="px-3 py-1.5 bg-espresso-900 hover:bg-amber-brand text-white text-[11px] font-bold rounded-xl transition-colors">
                      Restock
                    </button>
                  </div>

                  <!-- Item 2 -->
                  <div class="p-3 bg-cream-50 rounded-2xl border border-cream-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-xl bg-amber-brand/10 text-amber-brand flex items-center justify-center font-bold">🥐</div>
                      <div>
                        <h4 class="text-xs font-bold text-espresso-950">Butter Croissants (Raw)</h4>
                        <p class="text-[10px] text-rose-600 font-semibold">6 pcs remaining (Min: 20)</p>
                      </div>
                    </div>
                    <button onclick="quickRestockItem('Butter Croissants')" class="px-3 py-1.5 bg-rose-700 hover:bg-rose-800 text-white text-[11px] font-bold rounded-xl transition-colors">
                      Lalamove
                    </button>
                  </div>

                  <!-- Item 3 -->
                  <div class="p-3 bg-cream-50 rounded-2xl border border-cream-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-xl bg-amber-brand/10 text-amber-brand flex items-center justify-center font-bold">💐</div>
                      <div>
                        <h4 class="text-xs font-bold text-espresso-950">Baby's Breath &amp; Twine</h4>
                        <p class="text-[10px] text-amber-warm font-semibold">3 bunches left (Daily flower supply)</p>
                      </div>
                    </div>
                    <button onclick="quickRestockItem('Fresh Flower Bundles')" class="px-3 py-1.5 bg-espresso-900 hover:bg-amber-brand text-white text-[11px] font-bold rounded-xl transition-colors">
                      Restock
                    </button>
                  </div>
                </div>
              </div>

              <div class="pt-4 border-t border-cream-200 mt-4 flex items-center justify-between text-xs">
                <span class="text-espresso-800/70">Automated Viber Commissary Alert:</span>
                <span class="font-bold text-emerald-700">CONNECTED</span>
              </div>
            </div>

          </div>

          <!-- Bottom Two Cards (Matching wireframe's two bottom split tables) -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Left: Recent Stock Deliveries Received -->
            <div class="bg-white p-6 rounded-3xl border border-cream-300 shadow-sm">
              <div class="flex items-center justify-between mb-4 pb-2 border-b border-cream-200">
                <div class="flex items-center gap-2">
                  <i data-lucide="check-check" class="w-4 h-4 text-emerald-700"></i>
                  <h3 class="font-serif-title text-base font-bold text-espresso-950">Recent Deliveries Received (Morning Shift)</h3>
                </div>
                <button onclick="openModal('delivery-modal')" class="text-xs text-amber-brand font-bold hover:underline">+ Record New</button>
              </div>

              <div class="space-y-3">
                <div class="flex items-center justify-between p-3 rounded-xl bg-cream-50 text-xs">
                  <div>
                    <span class="font-bold text-espresso-950 block">PO-9842 — Commissary Daily Drops</span>
                    <span class="text-[11px] text-espresso-800/70">12x Croissants, 8x Sourdough Loaves, 15x Pastries</span>
                  </div>
                  <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 font-bold rounded-full text-[10px]">Received 07:30 AM</span>
                </div>

                <div class="flex items-center justify-between p-3 rounded-xl bg-cream-50 text-xs">
                  <div>
                    <span class="font-bold text-espresso-950 block">PO-9840 — Supplier Benguet Coffee Beans</span>
                    <span class="text-[11px] text-espresso-800/70">10kg Signature Arabica Whole Beans</span>
                  </div>
                  <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 font-bold rounded-full text-[10px]">Yesterday</span>
                </div>
              </div>
            </div>

            <!-- Right: Stock Movement Logged (Discrepancy & Spoilage Prevention) -->
            <div class="bg-white p-6 rounded-3xl border border-cream-300 shadow-sm">
              <div class="flex items-center justify-between mb-4 pb-2 border-b border-cream-200">
                <div class="flex items-center gap-2">
                  <i data-lucide="shield-alert" class="w-4 h-4 text-amber-brand"></i>
                  <h3 class="font-serif-title text-base font-bold text-espresso-950">Loss &amp; Waste Logs (Resolving Discrepancy)</h3>
                </div>
                <button onclick="openModal('waste-modal')" class="text-xs text-amber-brand font-bold hover:underline">+ Log Waste</button>
              </div>

              <div class="space-y-3">
                <div class="flex items-center justify-between p-3 rounded-xl bg-rose-50/70 text-xs border border-rose-100">
                  <div>
                    <span class="font-bold text-espresso-950 block">1L Whole Milk (Accidental Bar Spillage)</span>
                    <span class="text-[11px] text-rose-700">Logged by Cashier: Bea • Adjusted in Ending Stock</span>
                  </div>
                  <span class="px-2 py-1 bg-rose-200/80 text-rose-800 font-bold rounded text-[10px]">-1 unit</span>
                </div>

                <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50/60 text-xs border border-amber-100">
                  <div>
                    <span class="font-bold text-espresso-950 block">2x Pain au Chocolat (Baking Burn)</span>
                    <span class="text-[11px] text-amber-800">Approved by Owner • Replaced in oven count</span>
                  </div>
                  <span class="px-2 py-1 bg-amber-200/80 text-amber-800 font-bold rounded text-[10px]">-2 units</span>
                </div>
              </div>
            </div>

          </div>

        </section>

        <!-- ========================================================================= -->
        <!-- SCREEN 2: INVENTORY PAGE (Wireframe 3: INVENTORY PAGE)                   -->
        <!-- ========================================================================= -->
        <section id="view-inventory" class="hidden space-y-6">
          
          <!-- Filter Controls matching your Research (Daily vs Monthly Consumables) -->
          <div class="bg-white p-5 rounded-3xl border border-cream-300 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
            
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
              <!-- Category Toggle based on interview answers -->
              <button onclick="filterInventory('all')" id="btn-cat-all" class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-espresso-900 text-cream-100 transition-all">All Items (42)</button>
              <button onclick="filterInventory('daily')" id="btn-cat-daily" class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-cream-200 text-espresso-900 hover:bg-cream-300 transition-all">Daily / Pastries (Short-Span)</button>
              <button onclick="filterInventory('monthly')" id="btn-cat-monthly" class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-cream-200 text-espresso-900 hover:bg-cream-300 transition-all">Monthly (Syrups/Beans/Milk)</button>
              <button onclick="filterInventory('flowers')" id="btn-cat-flowers" class="px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-cream-200 text-espresso-900 hover:bg-cream-300 transition-all">Botanicals &amp; Blooms</button>
            </div>

            <!-- Search input matching wireframe top bar -->
            <div class="relative w-full md:w-72">
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-espresso-800/40">
                <i data-lucide="search" class="w-4 h-4"></i>
              </span>
              <input 
                type="text" 
                id="inventory-search" 
                oninput="searchInventoryTable()" 
                placeholder="Search SKU or ingredient..." 
                class="w-full pl-9 pr-4 py-2 bg-cream-50 border border-cream-300 rounded-xl text-xs focus:outline-none focus:border-amber-brand text-espresso-950 font-medium"
              />
            </div>

          </div>

          <!-- Inventory Table Card (Direct representation of Wireframe 3's horizontal listing) -->
          <div class="bg-white rounded-3xl border border-cream-300 shadow-sm overflow-hidden">
            
            <!-- Table Action / Context bar -->
            <div class="px-6 py-4 bg-cream-200/60 border-b border-cream-300 flex flex-wrap items-center justify-between gap-3 text-xs">
              <div class="flex items-center gap-2">
                <span class="font-bold text-espresso-950">Inventory Formula:</span>
                <span class="bg-white px-2.5 py-1 rounded-md border border-cream-300 text-espresso-900 font-mono text-[11px]">
                  Ending Stock = Beginning + Deliveries - Waste - Consumption
                </span>
              </div>
              <div class="flex items-center gap-2">
                <span class="text-espresso-800/70">Double-checked by:</span>
                <span class="font-bold text-espresso-950">Cashier (Shift End)</span>
              </div>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs" id="inventory-table">
                <thead class="bg-cream-100 text-espresso-950 font-bold uppercase tracking-wider text-[11px] border-b border-cream-300">
                  <tr>
                    <th class="p-4">SKU / Item</th>
                    <th class="p-4">Type</th>
                    <th class="p-4 text-center">Beg. Stock</th>
                    <th class="p-4 text-center text-emerald-700">+ Deliveries</th>
                    <th class="p-4 text-center text-rose-700">- Waste/Spill</th>
                    <th class="p-4 text-center font-bold">Ending Stock</th>
                    <th class="p-4 text-center">Stock Level Bar</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-right">Quick Restock</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-cream-200 font-medium text-espresso-950" id="inventory-tbody">
                  <!-- Injected via JavaScript below -->
                </tbody>
              </table>
            </div>

            <!-- Table Footer -->
            <div class="p-4 bg-cream-50 border-t border-cream-200 flex flex-col sm:flex-row items-center justify-between text-xs text-espresso-800/70 gap-3">
              <span>Showing 6 active sample key ingredients • Real-time database sync</span>
              <div class="flex gap-2">
                <button onclick="exportSheet()" class="px-3 py-1.5 rounded-lg bg-cream-200 hover:bg-cream-300 text-espresso-950 font-semibold flex items-center gap-1.5">
                  <i data-lucide="download" class="w-3.5 h-3.5"></i> Export CSV
                </button>
                <button onclick="openModal('restock-modal')" class="px-3 py-1.5 rounded-lg bg-espresso-900 text-white font-bold hover:bg-amber-brand flex items-center gap-1.5">
                  <i data-lucide="send" class="w-3.5 h-3.5"></i> Send to Commissary
                </button>
              </div>
            </div>

          </div>

        </section>

        <!-- ========================================================================= -->
        <!-- SCREEN 3: RESTOCK & COMMISSARY REQUESTS (Wireframe 4)                   -->
        <!-- ========================================================================= -->
        <section id="view-restock" class="hidden space-y-6">
          
          <!-- Top Stat Badges (Matching top cards on Wireframe 4) -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <div class="bg-white p-4 rounded-2xl border border-cream-300 shadow-sm flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-amber-light text-amber-brand flex items-center justify-center font-bold">
                <i data-lucide="clock" class="w-5 h-5"></i>
              </div>
              <div>
                <span class="text-[10px] uppercase font-bold text-espresso-800/60 block">Pending Requests</span>
                <span class="font-serif-title text-xl font-bold text-espresso-950">2 Orders</span>
              </div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-cream-300 shadow-sm flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                <i data-lucide="truck" class="w-5 h-5"></i>
              </div>
              <div>
                <span class="text-[10px] uppercase font-bold text-espresso-800/60 block">En Route (Lalamove)</span>
                <span class="font-serif-title text-xl font-bold text-emerald-700">1 Rider Assigned</span>
              </div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-cream-300 shadow-sm flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-cream-200 text-espresso-900 flex items-center justify-center font-bold">
                <i data-lucide="package-check" class="w-5 h-5"></i>
              </div>
              <div>
                <span class="text-[10px] uppercase font-bold text-espresso-800/60 block">Commissary Stock</span>
                <span class="font-serif-title text-xl font-bold text-espresso-950">94% Available</span>
              </div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-cream-300 shadow-sm flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold">
                <i data-lucide="alert-octagon" class="w-5 h-5"></i>
              </div>
              <div>
                <span class="text-[10px] uppercase font-bold text-espresso-800/60 block">Emergency Restocks</span>
                <span class="font-serif-title text-xl font-bold text-rose-700">Pastry Butter</span>
              </div>
            </div>

          </div>

          <!-- Restocking Table matching Wireframe 4's rows with Accept/Cancel buttons -->
          <div class="bg-white rounded-3xl border border-cream-300 shadow-sm overflow-hidden">
            
            <div class="p-6 border-b border-cream-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <h3 class="font-serif-title text-xl font-bold text-espresso-950">Commissary Supply Requisitions &amp; Delivery Tracking</h3>
                <p class="text-xs text-espresso-800/70">Replaces verbal WhatsApp ordering with verified commissary dispatch orders.</p>
              </div>

              <button onclick="openModal('restock-modal')" class="px-5 py-2.5 rounded-xl bg-espresso-900 hover:bg-amber-brand text-cream-100 text-xs font-bold uppercase tracking-wider flex items-center gap-2 shadow-md transition-all">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Create Restock Order</span>
              </button>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-left text-xs">
                <thead class="bg-cream-100 text-espresso-950 font-bold uppercase tracking-wider text-[11px] border-b border-cream-300">
                  <tr>
                    <th class="p-4">Requisition ID</th>
                    <th class="p-4">Requested Supplies</th>
                    <th class="p-4">Delivery Mode</th>
                    <th class="p-4">Destination</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-right">Approval Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-cream-200" id="restock-requests-tbody">
                  <!-- Row 1: Emergency Rush Lalamove -->
                  <tr class="hover:bg-cream-50 transition-colors">
                    <td class="p-4 font-mono font-bold text-espresso-950">
                      REQ-2026-089
                      <span class="block text-[10px] font-sans font-normal text-rose-600 font-semibold">URGENT RUSH</span>
                    </td>
                    <td class="p-4">
                      <span class="font-bold text-espresso-950 block">25x Butter Croissant Dough, 10x 1L Oat Milk</span>
                      <span class="text-[11px] text-espresso-800/70">Reason: Unexpected afternoon customer surge</span>
                    </td>
                    <td class="p-4">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-light text-amber-brand">
                        <i data-lucide="truck" class="w-3.5 h-3.5"></i> Lalamove Express
                      </span>
                    </td>
                    <td class="p-4 text-espresso-800/80">
                      Joié Main Café Bar
                    </td>
                    <td class="p-4 text-center">
                      <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full font-bold text-[10px]">
                        In-Transit (ETA 18m)
                      </span>
                    </td>
                    <td class="p-4 text-right">
                      <button onclick="markAsReceived('REQ-2026-089')" class="px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg font-bold text-[11px]">
                        Mark Received
                      </button>
                    </td>
                  </tr>

                  <!-- Row 2: Standard Morning Commissary Delivery -->
                  <tr class="hover:bg-cream-50 transition-colors">
                    <td class="p-4 font-mono font-bold text-espresso-950">
                      REQ-2026-088
                      <span class="block text-[10px] font-sans font-normal text-espresso-800/60">Scheduled Morning</span>
                    </td>
                    <td class="p-4">
                      <span class="font-bold text-espresso-950 block">15kg Signature Arabica Beans, 20L Whole Milk</span>
                      <span class="text-[11px] text-espresso-800/70">End of week stock replenishment</span>
                    </td>
                    <td class="p-4">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-cream-200 text-espresso-900">
                        Commissary Van
                      </span>
                    </td>
                    <td class="p-4 text-espresso-800/80">
                      Dry Storage &amp; Chiller
                    </td>
                    <td class="p-4 text-center">
                      <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full font-bold text-[10px]">
                        Delivered &amp; Logged
                      </span>
                    </td>
                    <td class="p-4 text-right">
                      <span class="text-[11px] text-espresso-800/50 font-medium">Completed</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

          </div>

        </section>

        <!-- ========================================================================= -->
        <!-- SCREEN 4: STOCK MOVEMENTS & DISCREPANCY AUDIT                            -->
        <!-- ========================================================================= -->
        <section id="view-movement" class="hidden space-y-6">
          <div class="bg-white p-6 rounded-3xl border border-cream-300 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-cream-200 gap-4">
              <div>
                <h3 class="font-serif-title text-xl font-bold text-espresso-950">Live Stock Movement Ledger</h3>
                <p class="text-xs text-espresso-800/70">Trace every unit received, consumed, or discarded to maintain zero ending discrepancies.</p>
              </div>
              <div class="flex gap-2">
                <button onclick="openModal('delivery-modal')" class="px-4 py-2 bg-emerald-800 text-white rounded-xl text-xs font-bold">+ New Delivery</button>
                <button onclick="openModal('waste-modal')" class="px-4 py-2 bg-rose-700 text-white rounded-xl text-xs font-bold">+ New Waste Log</button>
              </div>
            </div>

            <div class="mt-4 space-y-3" id="movement-ledger-container">
              <!-- Dynamically populated or updated when forms are submitted -->
              <div class="p-4 rounded-2xl bg-cream-50 border border-cream-200 flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">+</div>
                  <div>
                    <h4 class="text-xs font-bold text-espresso-950">Delivery Accepted: 12 packs Barista Milk</h4>
                    <p class="text-[11px] text-espresso-800/70">Synced from Viber GC Delivery confirmation • Added to Ending Balance</p>
                  </div>
                </div>
                <span class="text-xs font-mono font-bold text-emerald-800">+12 Units</span>
              </div>

              <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-800 flex items-center justify-center font-bold text-xs">-</div>
                  <div>
                    <h4 class="text-xs font-bold text-espresso-950">Waste Recorded: 2x Pain au Chocolat (burned)</h4>
                    <p class="text-[11px] text-rose-700">Staff effort logged via system modal • Prevented discrepancy</p>
                  </div>
                </div>
                <span class="text-xs font-mono font-bold text-rose-700">-2 Units</span>
              </div>
            </div>
          </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SCREEN 5: MONTHLY REPORT                                                 -->
        <!-- ========================================================================= -->
        <section id="view-report" class="hidden space-y-6">
          <div class="bg-white p-6 rounded-3xl border border-cream-300 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-cream-200 pb-4">
              <div>
                <h3 class="font-serif-title text-xl font-bold text-espresso-950">Monthly Inventory Reconciliation Sheet</h3>
                <p class="text-xs text-espresso-800/70">Generated at every end of the month for sauces, syrups, beans, and milks.</p>
              </div>
              <button onclick="window.print()" class="px-4 py-2 bg-espresso-900 text-cream-100 rounded-xl text-xs font-bold flex items-center gap-2">
                <i data-lucide="printer" class="w-4 h-4"></i> Print Monthly Report
              </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div class="p-4 bg-cream-50 rounded-2xl border border-cream-200">
                <span class="text-[10px] uppercase font-bold text-espresso-800/70">Total Monthly Purchases</span>
                <span class="font-serif-title text-2xl font-bold text-espresso-950 block mt-1">₱ 68,450.00</span>
              </div>
              <div class="p-4 bg-cream-50 rounded-2xl border border-cream-200">
                <span class="text-[10px] uppercase font-bold text-espresso-800/70">Total Commissary Deliveries</span>
                <span class="font-serif-title text-2xl font-bold text-emerald-800 block mt-1">18 Dispatches</span>
              </div>
              <div class="p-4 bg-cream-50 rounded-2xl border border-cream-200">
                <span class="text-[10px] uppercase font-bold text-espresso-800/70">Discrepancy Variance Rate</span>
                <span class="font-serif-title text-2xl font-bold text-emerald-700 block mt-1">0.02% (Near Zero)</span>
              </div>
            </div>
          </div>
        </section>

      </main>
    </div>

  </div>

  <!-- ========================================================================= -->
  <!-- MODAL 1: RECEIVE DELIVERY (Viber GC Sync)                                -->
  <!-- ========================================================================= -->
  <div id="delivery-modal" class="fixed inset-0 z-50 hidden bg-espresso-950/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full border border-cream-300 shadow-2xl overflow-hidden p-6 space-y-4">
      <div class="flex items-center justify-between pb-3 border-b border-cream-200">
        <h3 class="font-serif-title text-lg font-bold text-espresso-950">Receive &amp; Log Delivery</h3>
        <button onclick="closeModal('delivery-modal')" class="text-espresso-800/60 hover:text-espresso-950"><i data-lucide="x" class="w-5 h-5"></i></button>
      </div>
      <form onsubmit="handleDeliverySubmit(event)" class="space-y-3">
        <div>
          <label class="block text-xs font-bold text-espresso-950 uppercase mb-1">Select Item Delivered</label>
          <select id="delivery-item-select" class="w-full text-xs p-3 rounded-xl bg-cream-50 border border-cream-300 font-medium">
            <option value="MILK-001">Barista Whole Milk (1L)</option>
            <option value="BEAN-001">Signature Arabica Beans (kg)</option>
            <option value="BAKE-001">Butter Croissants (Raw Units)</option>
            <option value="BAKE-002">Pain au Chocolat</option>
            <option value="SYR-001">Madagascar Vanilla Syrup (Bottle)</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-espresso-950 uppercase mb-1">Quantity Received</label>
          <input type="number" id="delivery-qty" min="1" value="10" required class="w-full text-xs p-3 rounded-xl bg-cream-50 border border-cream-300 font-bold" />
        </div>
        <div>
          <label class="block text-xs font-bold text-espresso-950 uppercase mb-1">Source / Groupchat Ref</label>
          <input type="text" id="delivery-ref" value="Viber Deliveries GC - Commissary Drop" class="w-full text-xs p-3 rounded-xl bg-cream-50 border border-cream-300" />
        </div>
        <button type="submit" class="w-full py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-colors">
          Add Stock to Ending Balance
        </button>
      </form>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL 2: LOG WASTE / SPILLAGE                                            -->
  <!-- ========================================================================= -->
  <div id="waste-modal" class="fixed inset-0 z-50 hidden bg-espresso-950/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full border border-cream-300 shadow-2xl overflow-hidden p-6 space-y-4">
      <div class="flex items-center justify-between pb-3 border-b border-cream-200">
        <h3 class="font-serif-title text-lg font-bold text-espresso-950">Record Waste / Damaged Stock</h3>
        <button onclick="closeModal('waste-modal')" class="text-espresso-800/60 hover:text-espresso-950"><i data-lucide="x" class="w-5 h-5"></i></button>
      </div>
      <form onsubmit="handleWasteSubmit(event)" class="space-y-3">
        <div>
          <label class="block text-xs font-bold text-espresso-950 uppercase mb-1">Select Item</label>
          <select id="waste-item-select" class="w-full text-xs p-3 rounded-xl bg-cream-50 border border-cream-300 font-medium">
            <option value="BAKE-001">Butter Croissants (Raw Units)</option>
            <option value="BAKE-002">Pain au Chocolat</option>
            <option value="MILK-001">Barista Whole Milk (1L)</option>
            <option value="BEAN-001">Signature Arabica Beans (kg)</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-bold text-espresso-950 uppercase mb-1">Quantity Lost / Spoiled</label>
          <input type="number" id="waste-qty" min="1" value="1" required class="w-full text-xs p-3 rounded-xl bg-cream-50 border border-cream-300 font-bold" />
        </div>
        <div>
          <label class="block text-xs font-bold text-espresso-950 uppercase mb-1">Reason (Recorded for Owner)</label>
          <select id="waste-reason" class="w-full text-xs p-3 rounded-xl bg-cream-50 border border-cream-300 font-medium">
            <option value="Spilled during morning peak rush">Spilled during morning peak rush</option>
            <option value="Oven burned / Overbaked">Oven burned / Overbaked</option>
            <option value="Expired date threshold reached">Expired date threshold reached</option>
            <option value="Packaging damaged on transit">Packaging damaged on transit</option>
          </select>
        </div>
        <button type="submit" class="w-full py-3 bg-rose-700 hover:bg-rose-800 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-colors">
          Record Waste &amp; Deduct Ending Stock
        </button>
      </form>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- MODAL 3: COMMISSARY RESTOCK REQUISITION                                  -->
  <!-- ========================================================================= -->
  <div id="restock-modal" class="fixed inset-0 z-50 hidden bg-espresso-950/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full border border-cream-300 shadow-2xl overflow-hidden p-6 space-y-4">
      <div class="flex items-center justify-between pb-3 border-b border-cream-200">
        <div>
          <h3 class="font-serif-title text-lg font-bold text-espresso-950">Send Commissary Restock Requisition</h3>
          <p class="text-[11px] text-espresso-800/70">Replaces verbal WhatsApp ordering with immediate dispatch request</p>
        </div>
        <button onclick="closeModal('restock-modal')" class="text-espresso-800/60 hover:text-espresso-950"><i data-lucide="x" class="w-5 h-5"></i></button>
      </div>

      <form onsubmit="handleRestockSubmit(event)" class="space-y-3 text-xs">
        <div>
          <label class="block font-bold text-espresso-950 uppercase mb-1">Item to Requisition</label>
          <input type="text" id="restock-input-item" value="Butter Croissants & Whole Milk" required class="w-full p-3 rounded-xl bg-cream-50 border border-cream-300 font-semibold" />
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block font-bold text-espresso-950 uppercase mb-1">Quantity</label>
            <input type="text" id="restock-input-qty" value="30 units" required class="w-full p-3 rounded-xl bg-cream-50 border border-cream-300 font-semibold" />
          </div>
          <div>
            <label class="block font-bold text-espresso-950 uppercase mb-1">Dispatch Method</label>
            <select id="restock-dispatch" class="w-full p-3 rounded-xl bg-cream-50 border border-cream-300 font-semibold">
              <option value="Lalamove Rush (Emergency restock)">Lalamove Rush (Emergency Restock)</option>
              <option value="Regular Morning Commissary Delivery">Regular Morning Commissary Delivery</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block font-bold text-espresso-950 uppercase mb-1">Urgency Note</label>
          <textarea id="restock-notes" rows="2" class="w-full p-3 rounded-xl bg-cream-50 border border-cream-300 font-medium" placeholder="E.g. Sunday afternoon foot traffic surge, coffee beans depleting faster than forecast..."></textarea>
        </div>

        <button type="submit" class="w-full py-3.5 bg-amber-brand hover:bg-amber-glow text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md">
          Transmit Requisition to Commissary
        </button>
      </form>
    </div>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
    <div class="bg-espresso-950 text-cream-100 px-5 py-3 rounded-2xl shadow-2xl border border-amber-brand/40 flex items-center gap-3">
      <div class="w-6 h-6 rounded-full bg-amber-brand text-espresso-950 flex items-center justify-center font-bold text-xs">
        ✓
      </div>
      <span id="toast-message" class="text-xs font-semibold">Action completed successfully.</span>
    </div>
  </div>

  <!-- ========================================================================= -->
  <!-- JAVASCRIPT LOGIC: PERSISTENT INVENTORY STATE & WORKFLOWS                 -->
  <!-- ========================================================================= -->
  <script>
    // Initialize icons
    lucide.createIcons();

    // ==========================================
    // INVENTORY DATASET (Reflecting Q&A Specs)
    // Daily: Pastries/Short Span
    // Monthly: Sauces, Syrups, Beans, Milks
    // ==========================================
    let inventoryData = [
      {
        id: "MILK-001",
        name: "Barista Whole Milk (1L)",
        category: "monthly",
        categoryLabel: "Monthly / Consumable",
        begStock: 14,
        deliveries: 12,
        waste: 1,
        consumed: 18,
        minLevel: 10,
        unit: "packs",
        progress: 35, // Low
      },
      {
        id: "BEAN-001",
        name: "Signature Benguet Arabica Beans",
        category: "monthly",
        categoryLabel: "Monthly / Roastery",
        begStock: 8.0,
        deliveries: 10.0,
        waste: 0.2,
        consumed: 5.5,
        minLevel: 5.0,
        unit: "kg",
        progress: 75, // Healthy
      },
      {
        id: "BAKE-001",
        name: "Butter Croissant Dough (Frozen Raw)",
        category: "daily",
        categoryLabel: "Daily Pastries",
        begStock: 6,
        deliveries: 25,
        waste: 2,
        consumed: 23,
        minLevel: 15,
        unit: "pcs",
        progress: 25, // Critical
      },
      {
        id: "BAKE-002",
        name: "Pain au Chocolat (Viennoiserie)",
        category: "daily",
        categoryLabel: "Daily Pastries",
        begStock: 4,
        deliveries: 20,
        waste: 1,
        consumed: 16,
        minLevel: 10,
        unit: "pcs",
        progress: 40, // Low
      },
      {
        id: "SYR-001",
        name: "Madagascar Vanilla Syrup (750ml)",
        category: "monthly",
        categoryLabel: "Monthly / Syrups",
        begStock: 4,
        deliveries: 2,
        waste: 0,
        consumed: 1,
        minLevel: 2,
        unit: "bottles",
        progress: 85, // Good
      },
      {
        id: "FLWR-001",
        name: "Baby's Breath & Eucalyptus Bunches",
        category: "flowers",
        categoryLabel: "Daily Botanicals",
        begStock: 5,
        deliveries: 8,
        waste: 1,
        consumed: 9,
        minLevel: 4,
        unit: "stems",
        progress: 30, // Low
      }
    ];

    // Compute Ending Stock accurately
    function computeEndingStock(item) {
      return (item.begStock + item.deliveries) - item.waste - item.consumed;
    }

    // Render table rows
    function renderInventoryTable(itemsToRender = inventoryData) {
      const tbody = document.getElementById('inventory-tbody');
      tbody.innerHTML = '';

      itemsToRender.forEach(item => {
        const ending = computeEndingStock(item);
        
        // Determine status badge & color
        let statusBadge = '';
        let barColor = 'bg-emerald-600';

        if (ending <= item.minLevel * 0.5) {
          statusBadge = '<span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 animate-pulse">Critical Restock</span>';
          barColor = 'bg-rose-600';
        } else if (ending <= item.minLevel) {
          statusBadge = '<span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Low Stock</span>';
          barColor = 'bg-amber-brand';
        } else {
          statusBadge = '<span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Optimal</span>';
          barColor = 'bg-emerald-600';
        }

        const tr = document.createElement('tr');
        tr.className = "hover:bg-cream-50 transition-colors border-b border-cream-200";
        tr.innerHTML = `
          <td class="p-4">
            <span class="font-bold text-espresso-950 block">${item.name}</span>
            <span class="text-[10px] text-espresso-800/60 font-mono font-semibold">${item.id}</span>
          </td>
          <td class="p-4 text-xs text-espresso-800/70">
            ${item.categoryLabel}
          </td>
          <td class="p-4 text-center font-semibold text-espresso-950">
            ${item.begStock} ${item.unit}
          </td>
          <td class="p-4 text-center font-bold text-emerald-700 bg-emerald-50/40">
            +${item.deliveries}
          </td>
          <td class="p-4 text-center font-bold text-rose-700 bg-rose-50/40">
            -${item.waste}
          </td>
          <td class="p-4 text-center font-bold text-espresso-950 bg-cream-100/50">
            ${ending} ${item.unit}
          </td>
          <td class="p-4 text-center w-36">
            <div class="w-full bg-cream-200 h-2.5 rounded-full overflow-hidden">
              <div class="${barColor} h-full rounded-full transition-all duration-500" style="width: ${Math.min(100, Math.max(10, (ending / (item.minLevel * 2)) * 100))}%"></div>
            </div>
            <span class="text-[9px] text-espresso-800/60 block mt-1">Threshold: ${item.minLevel} ${item.unit}</span>
          </td>
          <td class="p-4 text-center">
            ${statusBadge}
          </td>
          <td class="p-4 text-right">
            <button onclick="quickRestockItem('${item.name}')" class="px-3 py-1.5 bg-espresso-900 hover:bg-amber-brand text-white rounded-lg text-[10px] font-bold uppercase transition-colors">
              Restock
            </button>
          </td>
        `;
        tbody.appendChild(tr);
      });

      lucide.createIcons();
    }

    // Filter table categories
    function filterInventory(category) {
      // Button states
      const buttons = ['all', 'daily', 'monthly', 'flowers'];
      buttons.forEach(b => {
        const btn = document.getElementById(`btn-cat-${b}`);
        if (b === category) {
          btn.className = "px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-espresso-900 text-cream-100 transition-all";
        } else {
          btn.className = "px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider bg-cream-200 text-espresso-900 hover:bg-cream-300 transition-all";
        }
      });

      if (category === 'all') {
        renderInventoryTable(inventoryData);
      } else {
        const filtered = inventoryData.filter(i => i.category === category);
        renderInventoryTable(filtered);
      }
    }

    // Search table
    function searchInventoryTable() {
      const query = document.getElementById('inventory-search').value.toLowerCase();
      const filtered = inventoryData.filter(i => 
        i.name.toLowerCase().includes(query) || 
        i.id.toLowerCase().includes(query) || 
        i.categoryLabel.toLowerCase().includes(query)
      );
      renderInventoryTable(filtered);
    }

    // Navigation Switcher
    function switchTab(tabId) {
      const views = ['dashboard', 'inventory', 'restock', 'movement', 'report'];
      views.forEach(v => {
        const viewEl = document.getElementById(`view-${v}`);
        const navEl = document.getElementById(`nav-${v}`);
        
        if (v === tabId) {
          viewEl.classList.remove('hidden');
          navEl.className = "nav-btn w-full flex items-center gap-3.5 px-4 py-3 rounded-xl text-xs uppercase font-bold tracking-wider text-white bg-espresso-800/90 border-l-4 border-amber-brand transition-all";
        } else {
          viewEl.classList.add('hidden');
          navEl.className = "nav-btn w-full flex items-center gap-3.5 px-4 py-3 rounded-xl text-xs uppercase font-bold tracking-wider text-cream-300/80 hover:text-white hover:bg-espresso-800/50 transition-all";
        }
      });

      // Update Top Title Bar
      const titles = {
        'dashboard': { t: 'Executive Overview', st: 'Automatic daily stock records & real-time commissary sync' },
        'inventory': { t: 'Physical Inventory & Count Sheet', st: 'Daily short-span bakes vs Monthly syrups, beans and milks' },
        'restock': { t: 'Commissary Restock Requisitions', st: 'One-click restock requests and Lalamove rush status' },
        'movement': { t: 'Stock Movement Ledger', st: 'Persistent delivery and waste audit logs' },
        'report': { t: 'Monthly Inventory Report', st: 'Reconciliation summary for the owner and commissary' }
      };

      document.getElementById('page-title').innerText = titles[tabId].t;
      document.getElementById('page-subtitle').innerText = titles[tabId].st;
    }

    // Login Form Submit
    function handleLogin(e) {
      e.preventDefault();
      document.getElementById('login-view').classList.add('hidden');
      triggerToast('Authenticated as Administrator. Daily stock ledger loaded.');
    }

    function logout() {
      document.getElementById('login-view').classList.remove('hidden');
    }

    // Shift Selector
    function changeShift(shift) {
      triggerToast(`Switched active count to: ${shift.toUpperCase()} Shift.`);
    }

    // Quick restock action
    function quickRestockItem(itemName) {
      document.getElementById('restock-input-item').value = itemName;
      openModal('restock-modal');
    }

    // Modal helpers
    function openModal(modalId) {
      document.getElementById(modalId).classList.remove('hidden');
    }
    function closeModal(modalId) {
      document.getElementById(modalId).classList.add('hidden');
    }

    // Toast helper
    let toastTimeout;
    function triggerToast(msg) {
      const toast = document.getElementById('toast');
      document.getElementById('toast-message').innerText = msg;
      toast.classList.remove('translate-y-20', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');

      clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => {
        toast.classList.remove('translate-y-0', 'opacity-100');
        toast.classList.add('translate-y-20', 'opacity-0');
      }, 3500);
    }

    // Handlers
    function handleDeliverySubmit(e) {
      e.preventDefault();
      const itemId = document.getElementById('delivery-item-select').value;
      const qty = parseFloat(document.getElementById('delivery-qty').value);
      
      const item = inventoryData.find(i => i.id === itemId);
      if (item) {
        item.deliveries += qty;
        renderInventoryTable();
        
        // Add to Ledger
        const ledger = document.getElementById('movement-ledger-container');
        const entry = document.createElement('div');
        entry.className = "p-4 rounded-2xl bg-cream-50 border border-cream-200 flex items-center justify-between";
        entry.innerHTML = `
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">+</div>
            <div>
              <h4 class="text-xs font-bold text-espresso-950">Delivery Received: ${qty} ${item.unit} ${item.name}</h4>
              <p class="text-[11px] text-espresso-800/70">Source: Viber Deliveries Sync • Added to Ending Stock</p>
            </div>
          </div>
          <span class="text-xs font-mono font-bold text-emerald-800">+${qty} ${item.unit}</span>
        `;
        ledger.prepend(entry);
      }

      closeModal('delivery-modal');
      triggerToast(`Logged delivery of ${qty} units. Ending balance adjusted!`);
    }

    function handleWasteSubmit(e) {
      e.preventDefault();
      const itemId = document.getElementById('waste-item-select').value;
      const qty = parseFloat(document.getElementById('waste-qty').value);
      const reason = document.getElementById('waste-reason').value;

      const item = inventoryData.find(i => i.id === itemId);
      if (item) {
        item.waste += qty;
        renderInventoryTable();

        // Add to Ledger
        const ledger = document.getElementById('movement-ledger-container');
        const entry = document.createElement('div');
        entry.className = "p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-center justify-between";
        entry.innerHTML = `
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-800 flex items-center justify-center font-bold text-xs">-</div>
            <div>
              <h4 class="text-xs font-bold text-espresso-950">Waste Recorded: ${qty} ${item.unit} ${item.name}</h4>
              <p class="text-[11px] text-rose-700">Reason: ${reason} • Discrepancy eliminated</p>
            </div>
          </div>
          <span class="text-xs font-mono font-bold text-rose-700">-${qty} ${item.unit}</span>
        `;
        ledger.prepend(entry);
      }

      closeModal('waste-modal');
      triggerToast(`Waste logged: -${qty} units. Discrepancy eliminated.`);
    }

    function handleRestockSubmit(e) {
      e.preventDefault();
      const item = document.getElementById('restock-input-item').value;
      const qty = document.getElementById('restock-input-qty').value;
      const dispatch = document.getElementById('restock-dispatch').value;

      const tbody = document.getElementById('restock-requests-tbody');
      const tr = document.createElement('tr');
      tr.className = "hover:bg-cream-50 transition-colors";
      tr.innerHTML = `
        <td class="p-4 font-mono font-bold text-espresso-950">
          REQ-2026-${Math.floor(100 + Math.random() * 900)}
          <span class="block text-[10px] font-sans font-normal text-amber-brand font-semibold">TRANSMITTED</span>
        </td>
        <td class="p-4">
          <span class="font-bold text-espresso-950 block">${qty} ${item}</span>
          <span class="text-[11px] text-espresso-800/70">Generated via System Restock Flow</span>
        </td>
        <td class="p-4">
          <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-light text-amber-brand">
            <i data-lucide="truck" class="w-3.5 h-3.5"></i> ${dispatch}
          </span>
        </td>
        <td class="p-4 text-espresso-800/80">Joié Café Bar</td>
        <td class="p-4 text-center">
          <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full font-bold text-[10px]">Awaiting Commissary</span>
        </td>
        <td class="p-4 text-right">
          <span class="text-xs text-espresso-800/50">Processing</span>
        </td>
      `;
      tbody.prepend(tr);

      closeModal('restock-modal');
      lucide.createIcons();
      triggerToast(`Restock requisition sent to Commissary via ${dispatch}!`);
      switchTab('restock');
    }

    function markAsReceived(reqId) {
      triggerToast(`Order ${reqId} confirmed received! Stock updated automatically.`);
    }

    function exportSheet() {
      triggerToast("Exporting Ending Stock Reconciliation CSV for Commissary...");
    }

    function toggleSidebarMobile() {
      const sidebar = document.getElementById('main-sidebar');
      sidebar.classList.toggle('hidden');
    }

    // Initial render
    window.onload = function() {
      renderInventoryTable();
    };
  </script>
</body>
</html>