<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RenteKata.lk — Rent & Sell Anything in Sri Lanka</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: {
              50:  '#eff6ff',
              100: '#dbeafe',
              200: '#bfdbfe',
              300: '#93c5fd',
              400: '#60a5fa',
              500: '#3b82f6',
              600: '#1d4ed8',
              700: '#1e40af',
              800: '#1e3a8a',
              900: '#0f1f5c',
              950: '#060e2e',
            },
            accent: {
              300: '#fde68a',
              400: '#fbbf24',
              500: '#f59e0b',
              600: '#d97706',
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            display: ['"Space Grotesk"', 'sans-serif'],
          },
          animation: {
            'float': 'float 6s ease-in-out infinite',
            'slide-up': 'slideUp 0.6s ease forwards',
            'fade-in': 'fadeIn 0.8s ease forwards',
            'pulse-slow': 'pulse 3s ease-in-out infinite',
          },
          keyframes: {
            float: {
              '0%, 100%': { transform: 'translateY(0px)' },
              '50%': { transform: 'translateY(-12px)' },
            },
            slideUp: {
              from: { opacity: 0, transform: 'translateY(30px)' },
              to: { opacity: 1, transform: 'translateY(0)' },
            },
            fadeIn: {
              from: { opacity: 0 },
              to: { opacity: 1 },
            }
          },
          backgroundImage: {
            'hero-gradient': 'linear-gradient(135deg, #060e2e 0%, #0f1f5c 40%, #1e3a8a 100%)',
            'card-gradient': 'linear-gradient(145deg, rgba(255,255,255,0.07) 0%, rgba(255,255,255,0.02) 100%)',
          }
        }
      }
    }
  </script>

  <style>
    * { box-sizing: border-box; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }

    /* Scrollbar */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #0f1f5c; }
    ::-webkit-scrollbar-thumb { background: #f59e0b; border-radius: 3px; }

    /* Glassmorphism */
    .glass {
      background: rgba(255,255,255,0.06);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255,255,255,0.12);
    }
    .glass-light {
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255,255,255,0.3);
    }

    /* Noise texture overlay */
    .noise::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.035'/%3E%3C/svg%3E");
      pointer-events: none;
      z-index: 0;
    }

    /* Gradient mesh blobs */
    .blob {
      position: absolute;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.18;
      pointer-events: none;
    }

    /* Hero search tab */
    .search-tab { transition: all 0.25s ease; }
    .search-tab.active {
      background: #f59e0b;
      color: #0f1f5c;
      font-weight: 700;
    }

    /* Category card hover */
    .cat-card {
      transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .cat-card:hover {
      transform: translateY(-8px) scale(1.02);
    }
    .cat-card:hover .cat-icon {
      transform: scale(1.15) rotate(-5deg);
      background: #f59e0b;
      color: #0f1f5c;
    }

    /* Listing card */
    .listing-card {
      transition: all 0.3s ease;
    }
    .listing-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 25px 50px rgba(0,0,0,0.15), 0 0 0 2px #f59e0b40;
    }
    .listing-card:hover .listing-img {
      transform: scale(1.06);
    }

    /* Animated gradient border */
    .grad-border {
      position: relative;
      background: linear-gradient(white, white) padding-box,
                  linear-gradient(135deg, #1d4ed8, #f59e0b, #1d4ed8) border-box;
      border: 2px solid transparent;
    }

    /* Badge pulse */
    .badge-live {
      animation: badgePulse 2s ease-in-out infinite;
    }
    @keyframes badgePulse {
      0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4); }
      50% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); }
    }

    /* Nav link underline */
    .nav-link {
      position: relative;
    }
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, #0f1f5c, #f59e0b);
      transition: width 0.3s ease;
      border-radius: 1px;
    }
    .nav-link:hover::after { width: 100%; }

    /* Step connector line */
    .step-line {
      position: absolute;
      top: 40px;
      left: 60%;
      width: 80%;
      height: 2px;
      background: linear-gradient(90deg, #1d4ed8 0%, transparent 100%);
    }

    /* Mobile menu */
    #mobileMenu {
      transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      max-height: 0;
      overflow: hidden;
    }
    #mobileMenu.open { max-height: 600px; }

    /* Stat counter */
    .stat-card {
      position: relative;
      overflow: hidden;
    }
    .stat-card::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle, rgba(245,158,11,0.12) 0%, transparent 70%);
    }

    /* Fade-in on scroll */
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* Search input glow */
    .search-input:focus {
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.35);
    }

    /* Marquee */
    .marquee-track {
      display: flex;
      animation: marquee 20s linear infinite;
      white-space: nowrap;
    }
    @keyframes marquee {
      from { transform: translateX(0); }
      to { transform: translateX(-50%); }
    }

    /* Tooltip */
    .tooltip { position: relative; }
    .tooltip:hover .tt { display: block; }
    .tt { display: none; position: absolute; bottom: 115%; left: 50%; transform: translateX(-50%); background: #0f1f5c; color: white; padding: 4px 10px; border-radius: 6px; font-size: 12px; white-space: nowrap; z-index: 50; }

    /* Shimmer skeleton */
    @keyframes shimmer {
      0% { background-position: -200% 0; }
      100% { background-position: 200% 0; }
    }

    /* ── Navbar: Logo Colors ── */
    #navbar {
      background: #ffffff;
      box-shadow: 0 2px 24px rgba(15, 31, 92, 0.08);
      border-bottom: 1px solid rgba(15, 31, 92, 0.06);
    }

    /* Logo image in navbar */
    .nav-logo {
      height: 52px;
      width: auto;
      max-width: 200px;
      object-fit: contain;
      display: block;
      /* Remove white background bleed with mix-blend-mode */
      mix-blend-mode: multiply;
      transition: opacity 0.2s ease, transform 0.2s ease;
    }
    .nav-logo:hover {
      opacity: 0.85;
      transform: scale(1.03);
    }

    /* When navbar is scrolled, add deeper shadow */
    #navbar.scrolled {
      box-shadow: 0 4px 32px rgba(15, 31, 92, 0.14);
    }


/* ── Logo Link Wrapper ── */
.nav-logo-link {
  display: flex;
  align-items: center;
  flex-shrink: 0;
  text-decoration: none;
}

/* ── Logo Image ── */
.nav-logo-img {
  height: 48px;           /* Fixed height */
  width: auto;            /* Auto width keeps aspect ratio */
  max-width: 180px;       /* Never overflow on small screens */
  object-fit: contain;
  display: block;

  /* Remove white background on dark navbar */
  mix-blend-mode: multiply;

  /* Smooth transitions */
  transition: opacity 0.2s ease, transform 0.2s ease;
}

/* Hover effect */
.nav-logo-link:hover .nav-logo-img {
  opacity: 0.85;
  transform: scale(1.03);
}

/* Active/click feedback */
.nav-logo-link:active .nav-logo-img {
  transform: scale(0.97);
}

/* Mobile: slightly smaller logo */
@media (max-width: 640px) {
  .nav-logo-img {
    height: 38px;
    max-width: 140px;
  }
}



  </style>
</head>

<body class="bg-white text-gray-900 overflow-x-hidden">

<!-- ═══════════════════════════════════════════════════
     NAVBAR
═══════════════════════════════════════════════════ -->
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-center justify-between h-16 md:h-20">

<!-- Logo -->
<a href="index.html" class="nav-logo-link" aria-label="RenteKata.lk Home">
  <img
    src="logo.png"
    alt="RenteKata.lk"
    class="nav-logo-img"
    loading="eager"
    decoding="async"
  />
</a>
      <!-- Desktop Nav -->
      <div class="hidden md:flex items-center gap-7">
        <a href="listings.html" class="text-[#0A0F3D] hover:text-[#03A9F4] flex items-center gap-2 font-medium text-sm transition-colors duration-200"><i class="fa-solid fa-grid-2 mr-1.5 text-accent-400"></i>Listings</a>
        <a href="categories.html" class="text-[#0A0F3D] hover:text-[#03A9F4] flex items-center gap-2 font-medium text-sm transition-colors duration-200"><i class="fa-solid fa-shapes mr-1.5 text-accent-400"></i>Categories</a>
        <a href="how-it-works.html" class="text-[#0A0F3D] hover:text-[#03A9F4] flex items-center gap-2 font-medium text-sm transition-colors duration-200"><i class="fa-solid fa-circle-info mr-1.5 text-accent-400"></i>How It Works</a>
        <a href="contact.html" class="text-[#0A0F3D] hover:text-[#03A9F4] flex items-center gap-2 font-medium text-sm transition-colors duration-200"><i class="fa-solid fa-headset mr-1.5 text-accent-400"></i>Contact</a>
      </div>

      <!-- Auth + Post -->
      <div class="hidden md:flex items-center gap-3">
        <a href="login.html" class="text-[#0A0F3D] hover:text-[#03A9F4] flex items-center gap-2 font-medium text-sm transition-colors duration-200">
          <i class="fa-solid fa-right-to-bracket mr-1.5"></i>Login
        </a>
        <a href="post.html" class="bg-accent-400 hover:bg-accent-500 text-primary-900 text-sm font-bold px-5 py-2.5 rounded-xl transition-all hover:scale-105 shadow-lg shadow-accent-400/30 flex items-center gap-2">
          <i class="fa-solid fa-plus text-xs"></i>Post an Ad
        </a>
      </div>

      <!-- Mobile Hamburger -->
      <button id="menuToggle" class="md:hidden text-primary-900 p-2 rounded-lg hover:bg-primary-50 border border-primary-100 transition-colors" onclick="toggleMenu()">
        <i class="fa-solid fa-bars text-xl" id="menuIcon"></i>
      </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden bg-white rounded-2xl mb-4 overflow-hidden shadow-xl border border-gray-100">
      <div class="p-5 space-y-1">
        <a href="listings.html" class="flex items-center gap-3 text-primary-900/80 hover:text-primary-900 hover:bg-primary-50 px-4 py-3 rounded-xl transition-all font-medium">
          <i class="fa-solid fa-grid-2 text-accent-500 w-5 text-center"></i>Listings
        </a>
        <a href="categories.html" class="flex items-center gap-3 text-primary-900/80 hover:text-primary-900 hover:bg-primary-50 px-4 py-3 rounded-xl transition-all font-medium">
          <i class="fa-solid fa-shapes text-accent-500 w-5 text-center"></i>Categories
        </a>
        <a href="how-it-works.html" class="flex items-center gap-3 text-primary-900/80 hover:text-primary-900 hover:bg-primary-50 px-4 py-3 rounded-xl transition-all font-medium">
          <i class="fa-solid fa-circle-info text-accent-500 w-5 text-center"></i>How It Works
        </a>
        <a href="contact.html" class="flex items-center gap-3 text-primary-900/80 hover:text-primary-900 hover:bg-primary-50 px-4 py-3 rounded-xl transition-all font-medium">
          <i class="fa-solid fa-headset text-accent-500 w-5 text-center"></i>Contact
        </a>
        <div class="pt-3 border-t border-gray-100 grid grid-cols-2 gap-2">
          <a href="login.html" class="text-center text-primary-900/70 border border-primary-200 px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-primary-50 transition-all">
            Login
          </a>
          <a href="post.html" class="text-center bg-accent-400 text-primary-900 px-4 py-2.5 rounded-xl text-sm font-bold hover:bg-accent-500 transition-all">
            + Ad
          </a>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- ═══════════════════════════════════════════════════
     HERO SECTION
═══════════════════════════════════════════════════ -->
<section class="relative min-h-screen flex items-center overflow-hidden noise" style="background: linear-gradient(135deg, #060e2e 0%, #0f1f5c 45%, #1e3a8a 100%);">

  <!-- Background blobs -->
  <div class="blob w-96 h-96 bg-blue-500 top-0 right-0 translate-x-1/3 -translate-y-1/4"></div>
  <div class="blob w-80 h-80 bg-accent-400 bottom-0 left-0 -translate-x-1/4 translate-y-1/4"></div>
  <div class="blob w-64 h-64 bg-blue-700 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>

  <!-- Geometric decorations -->
  <div class="absolute top-32 right-10 w-3 h-3 bg-accent-400 rounded-full animate-ping opacity-60"></div>
  <div class="absolute top-48 right-24 w-2 h-2 bg-blue-400 rounded-full animate-pulse opacity-40"></div>
  <div class="absolute bottom-32 left-20 w-4 h-4 bg-accent-400/30 rotate-45 animate-spin" style="animation-duration:8s;"></div>

  <!-- Grid pattern -->
  <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M0 40L40 0M-5 5L5-5M35 45L45 35\' stroke=\'%23ffffff\' stroke-width=\'0.5\'/%3E%3C/svg%3E'); background-size: 40px 40px;"></div>

  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 pt-24 pb-16 w-full">
    <div class="grid lg:grid-cols-2 gap-12 items-center">

      <!-- Left Content -->
      <div class="text-white">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 glass px-4 py-2 rounded-full mb-6 badge-live">
          <span class="w-2 h-2 bg-accent-400 rounded-full"></span>
          <span class="text-xs font-semibold text-accent-300 uppercase tracking-widest">Sri Lanka's #1 Rental Platform</span>
        </div>

        <!-- Headline -->
        <h1 class="font-display text-4xl sm:text-5xl xl:text-6xl font-bold leading-[1.1] mb-6">
          Rent Anything<br/>
          <span class="text-transparent bg-clip-text" style="background-image: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #fde68a 100%);">
            Rent It
          </span><br/>
          <span class="text-white/60 text-3xl sm:text-4xl xl:text-5xl font-medium">Or Sell It</span>
        </h1>

        <p class="text-blue-200/80 text-base sm:text-lg leading-relaxed mb-8 max-w-md">
          Vehicles, Tools, ICT Devices, Sound Systems, Rooms, Houses, Land and more — Connect with millions of Sri Lankans.
        </p>

        <!-- Stats row -->
        <div class="flex flex-wrap gap-6 mb-10">
          <div>
            <div class="font-display text-3xl font-bold text-accent-400">24K+</div>
            <div class="text-xs text-blue-300/70 uppercase tracking-wide">Active Listings</div>
          </div>
          <div class="w-px bg-white/10"></div>
          <div>
            <div class="font-display text-3xl font-bold text-accent-400">180K+</div>
            <div class="text-xs text-blue-300/70 uppercase tracking-wide">Users</div>
          </div>
          <div class="w-px bg-white/10"></div>
          <div>
            <div class="font-display text-3xl font-bold text-accent-400">25+</div>
            <div class="text-xs text-blue-300/70 uppercase tracking-wide">Categories</div>
          </div>
        </div>

        <!-- CTA Buttons -->
        <div class="flex flex-wrap gap-3">
          <a href="listings.html" class="inline-flex items-center gap-2 bg-accent-400 hover:bg-accent-500 text-primary-900 font-bold px-7 py-3.5 rounded-2xl transition-all hover:scale-105 shadow-xl shadow-accent-400/30 text-base">
            <i class="fa-solid fa-magnifying-glass"></i>Search
          </a>
          <a href="post.html" class="inline-flex items-center gap-2 glass hover:bg-white/15 text-white font-semibold px-7 py-3.5 rounded-2xl transition-all hover:scale-105 border border-white/20 text-base">
            <i class="fa-solid fa-plus"></i>List Now
          </a>
        </div>
      </div>

      <!-- Right: Search Card -->
      <div class="lg:block">
        <div class="glass rounded-3xl p-6 shadow-2xl border border-white/10">

          <!-- Tabs -->
          <div class="flex gap-1 mb-6 p-1 bg-white/5 rounded-2xl">
            <button class="search-tab active flex-1 py-2.5 px-3 rounded-xl text-sm font-semibold transition-all" onclick="setTab(this,'rent')">
              <i class="fa-solid fa-key mr-1.5"></i>Rent
            </button>
            <button class="search-tab flex-1 py-2.5 px-3 rounded-xl text-sm font-medium text-white/70 transition-all" onclick="setTab(this,'sell')">
              <i class="fa-solid fa-tag mr-1.5"></i>List
            </button>
            <button class="search-tab flex-1 py-2.5 px-3 rounded-xl text-sm font-medium text-white/70 transition-all" onclick="setTab(this,'buy')">
              <i class="fa-solid fa-cart-shopping mr-1.5"></i>Buy
            </button>
          </div>

          <!-- Search inputs -->
          <div class="space-y-3">
            <div class="relative">
              <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-primary-300 text-sm"></i>
              <input type="text" placeholder="Search for what you need..." class="search-input w-full bg-white/10 text-white placeholder-white/40 pl-11 pr-4 py-3.5 rounded-2xl border border-white/15 focus:border-accent-400 focus:outline-none text-sm font-medium transition-all" />
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div class="relative">
                <i class="fa-solid fa-shapes absolute left-4 top-1/2 -translate-y-1/2 text-primary-300 text-sm"></i>
                <select class="search-input w-full bg-white/10 text-white pl-11 pr-4 py-3.5 rounded-2xl border border-white/15 focus:border-accent-400 focus:outline-none text-sm appearance-none cursor-pointer transition-all">
                  <option value="" class="bg-primary-900">Category</option>
                  <option value="vehicle" class="bg-primary-900">🚗 Vehicles</option>
                  <option value="land" class="bg-primary-900">🏞️ Land</option>
                  <option value="tools" class="bg-primary-900">🔧 Tools</option>
                  <option value="ict" class="bg-primary-900">💻 ICT Devices</option>
                  <option value="sound" class="bg-primary-900">🎵 Sound System</option>
                  <option value="room" class="bg-primary-900">🛏️ Rooms</option>
                  <option value="house" class="bg-primary-900">🏠 Houses</option>
                  <option value="hotel" class="bg-primary-900">🏨 Hotels</option>
                  <option value="shop" class="bg-primary-900">🏪 Shops</option>
                </select>
              </div>

              <div class="relative">
                <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-primary-300 text-sm"></i>
                <select class="search-input w-full bg-white/10 text-white pl-11 pr-4 py-3.5 rounded-2xl border border-white/15 focus:border-accent-400 focus:outline-none text-sm appearance-none cursor-pointer transition-all">
                  <option value="" class="bg-primary-900">Location</option>
                  <option class="bg-primary-900">Colombo</option>
                  <option class="bg-primary-900">Kandy</option>
                  <option class="bg-primary-900">Galle</option>
                  <option class="bg-primary-900">Jaffna</option>
                  <option class="bg-primary-900">Kurunegala</option>
                  <option class="bg-primary-900">Negombo</option>
                  <option class="bg-primary-900">Matara</option>
                  <option class="bg-primary-900">Ratnapura</option>
                </select>
              </div>
            </div>

            <button class="w-full bg-accent-400 hover:bg-accent-500 text-primary-900 font-bold py-4 rounded-2xl flex items-center justify-center gap-2 transition-all hover:scale-[1.02] shadow-lg shadow-accent-400/30 text-base">
              <i class="fa-solid fa-magnifying-glass"></i>
              Search Now
            </button>
          </div>

          <!-- Popular searches -->
          <div class="mt-4 pt-4 border-t border-white/10">
            <p class="text-xs text-white/40 mb-2.5 uppercase tracking-wider">Popular:</p>
            <div class="flex flex-wrap gap-2">
              <a href="#" class="text-xs bg-white/10 hover:bg-accent-400/20 hover:text-accent-300 text-white/60 px-3 py-1.5 rounded-full transition-all border border-white/10 hover:border-accent-400/30">🚗 Cars</a>
              <a href="#" class="text-xs bg-white/10 hover:bg-accent-400/20 hover:text-accent-300 text-white/60 px-3 py-1.5 rounded-full transition-all border border-white/10 hover:border-accent-400/30">🏠 Houses</a>
              <a href="#" class="text-xs bg-white/10 hover:bg-accent-400/20 hover:text-accent-300 text-white/60 px-3 py-1.5 rounded-full transition-all border border-white/10 hover:border-accent-400/30">💻 Laptops</a>
              <a href="#" class="text-xs bg-white/10 hover:bg-accent-400/20 hover:text-accent-300 text-white/60 px-3 py-1.5 rounded-full transition-all border border-white/10 hover:border-accent-400/30">🎵 PA Systems</a>
              <a href="#" class="text-xs bg-white/10 hover:bg-accent-400/20 hover:text-accent-300 text-white/60 px-3 py-1.5 rounded-full transition-all border border-white/10 hover:border-accent-400/30">🔧 Machinery</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Wave bottom -->
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 60L60 50C120 40 240 20 360 15C480 10 600 20 720 25C840 30 960 30 1080 27.5C1200 25 1320 20 1380 17.5L1440 15V60H1380C1320 60 1200 60 1080 60C960 60 840 60 720 60C600 60 480 60 360 60C240 60 120 60 60 60H0Z" fill="white"/>
    </svg>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     MARQUEE TRUST BAR
═══════════════════════════════════════════════════ -->
<div class="bg-white border-b border-gray-100 py-3 overflow-hidden">
  <div class="flex overflow-hidden">
    <div class="marquee-track gap-8">
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-shield-check text-primary-600"></i>100% Verified Listings</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-lock text-primary-600"></i>Secure Transactions</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-headset text-primary-600"></i>24/7 Support</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-star text-accent-500"></i>Trusted by 180K+ Users</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-map-location-dot text-primary-600"></i>All Sri Lanka Districts</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-mobile-screen text-primary-600"></i>Mobile Friendly</span>
      <!-- Duplicate for seamless loop -->
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-shield-check text-primary-600"></i>100% Verified Listings</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-lock text-primary-600"></i>Secure Transactions</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-headset text-primary-600"></i>24/7 Support</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-star text-accent-500"></i>Trusted by 180K+ Users</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-map-location-dot text-primary-600"></i>All Sri Lanka Districts</span>
      <span class="inline-flex items-center gap-2 text-gray-400 text-sm font-medium px-6"><i class="fa-solid fa-mobile-screen text-primary-600"></i>Mobile Friendly</span>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════
     CATEGORIES SECTION
═══════════════════════════════════════════════════ -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <!-- Section header -->
    <div class="text-center mb-14 reveal">
      <div class="inline-flex items-center gap-2 bg-primary-50 border border-primary-100 text-primary-700 text-xs font-bold px-4 py-2 rounded-full mb-4 uppercase tracking-widest">
        <i class="fa-solid fa-grid-2 text-accent-500"></i>Browse Categories
      </div>
      <h2 class="font-display text-3xl sm:text-4xl font-bold text-primary-900 mb-4">
        Choose Your <span class="text-transparent bg-clip-text" style="background-image: linear-gradient(135deg, #1d4ed8, #f59e0b);">Category</span>
      </h2>
      <p class="text-gray-500 max-w-lg mx-auto text-base">25+ diverse categories — Rent or Buy everything from vehicles to hotel rooms.</p>
    </div>

    <!-- Category Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 reveal">

      <!-- Vehicles -->
      <a href="listings.html?cat=vehicles" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-car text-2xl text-primary-600"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">Vehicles</h3>
        <p class="text-xs text-gray-400 mt-1">Cars, Bikes, Vans</p>
        <span class="inline-block mt-2 text-xs bg-primary-50 text-primary-600 px-2.5 py-0.5 rounded-full font-semibold">4,820+</span>
      </a>

      <!-- Land -->
      <a href="listings.html?cat=land" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-mountain-sun text-2xl text-green-600"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">Land</h3>
        <p class="text-xs text-gray-400 mt-1">Plots, Farms, Gardens</p>
        <span class="inline-block mt-2 text-xs bg-green-50 text-green-600 px-2.5 py-0.5 rounded-full font-semibold">1,240+</span>
      </a>

      <!-- Tools -->
      <a href="listings.html?cat=tools" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-screwdriver-wrench text-2xl text-orange-600"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">Tools</h3>
        <p class="text-xs text-gray-400 mt-1">Power, Hand, Heavy</p>
        <span class="inline-block mt-2 text-xs bg-orange-50 text-orange-600 px-2.5 py-0.5 rounded-full font-semibold">890+</span>
      </a>

      <!-- ICT Devices -->
      <a href="listings.html?cat=ict" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-laptop text-2xl text-purple-600"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">ICT Devices</h3>
        <p class="text-xs text-gray-400 mt-1">Laptops, Cameras, Tablets</p>
        <span class="inline-block mt-2 text-xs bg-purple-50 text-purple-600 px-2.5 py-0.5 rounded-full font-semibold">2,100+</span>
      </a>

      <!-- Sound System -->
      <a href="listings.html?cat=sound" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-pink-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-music text-2xl text-pink-600"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">Sound Systems</h3>
        <p class="text-xs text-gray-400 mt-1">PA, DJ, Speakers</p>
        <span class="inline-block mt-2 text-xs bg-pink-50 text-pink-600 px-2.5 py-0.5 rounded-full font-semibold">430+</span>
      </a>

      <!-- Rooms -->
      <a href="listings.html?cat=rooms" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-teal-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-bed text-2xl text-teal-600"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">Rooms</h3>
        <p class="text-xs text-gray-400 mt-1">Single, Double, Suite</p>
        <span class="inline-block mt-2 text-xs bg-teal-50 text-teal-600 px-2.5 py-0.5 rounded-full font-semibold">3,600+</span>
      </a>

      <!-- Hotels -->
      <a href="listings.html?cat=hotels" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-yellow-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-hotel text-2xl text-yellow-600"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">Hotels</h3>
        <p class="text-xs text-gray-400 mt-1">Budget, Luxury, Resort</p>
        <span class="inline-block mt-2 text-xs bg-yellow-50 text-yellow-600 px-2.5 py-0.5 rounded-full font-semibold">680+</span>
      </a>

      <!-- Houses -->
      <a href="listings.html?cat=houses" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-house text-2xl text-indigo-600"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">Houses</h3>
        <p class="text-xs text-gray-400 mt-1">Rent & Sale</p>
        <span class="inline-block mt-2 text-xs bg-indigo-50 text-indigo-600 px-2.5 py-0.5 rounded-full font-semibold">5,200+</span>
      </a>

      <!-- Shops -->
      <a href="listings.html?cat=shops" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-store text-2xl text-red-500"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">Shops / Kadé</h3>
        <p class="text-xs text-gray-400 mt-1">Commercial, Retail</p>
        <span class="inline-block mt-2 text-xs bg-red-50 text-red-500 px-2.5 py-0.5 rounded-full font-semibold">970+</span>
      </a>

      <!-- Event Equipment -->
      <a href="listings.html?cat=events" class="cat-card group bg-white border-2 border-gray-100 hover:border-primary-200 rounded-2xl p-5 text-center cursor-pointer shadow-sm hover:shadow-xl">
        <div class="cat-icon w-14 h-14 bg-cyan-50 rounded-2xl flex items-center justify-center mx-auto mb-3 transition-all duration-300">
          <i class="fa-solid fa-tent text-2xl text-cyan-600"></i>
        </div>
        <h3 class="font-display font-700 text-gray-800 text-sm group-hover:text-primary-700 transition-colors">Event Items</h3>
        <p class="text-xs text-gray-400 mt-1">Tents, Chairs, Decor</p>
        <span class="inline-block mt-2 text-xs bg-cyan-50 text-cyan-600 px-2.5 py-0.5 rounded-full font-semibold">340+</span>
      </a>

      <!-- View All -->
      <a href="categories.html" class="cat-card group border-2 border-dashed border-primary-200 hover:border-primary-400 rounded-2xl p-5 text-center cursor-pointer bg-primary-50/50 hover:bg-primary-50 flex flex-col items-center justify-center">
        <div class="w-14 h-14 bg-primary-100 rounded-2xl flex items-center justify-center mx-auto mb-3 group-hover:bg-primary-600 transition-all duration-300">
          <i class="fa-solid fa-grid-2-plus text-2xl text-primary-600 group-hover:text-white transition-colors duration-300"></i>
        </div>
        <h3 class="font-display font-700 text-primary-700 text-sm">View All</h3>
        <p class="text-xs text-primary-400 mt-1">25+ Categories</p>
        <i class="fa-solid fa-arrow-right text-primary-400 mt-2 group-hover:translate-x-1 transition-transform text-sm"></i>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     FEATURED LISTINGS
═══════════════════════════════════════════════════ -->
<section class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10 reveal">
      <div>
        <div class="inline-flex items-center gap-2 bg-accent-400/15 border border-accent-400/30 text-accent-600 text-xs font-bold px-4 py-2 rounded-full mb-3 uppercase tracking-widest">
          <i class="fa-solid fa-fire"></i>Featured Listings
        </div>
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-primary-900">
          Hot <span class="text-accent-500">Deals</span> 🔥
        </h2>
      </div>
      <div class="flex gap-2">
        <button class="filter-btn active px-4 py-2 rounded-xl text-sm font-semibold bg-primary-600 text-white transition-all" onclick="filterListings(this,'all')">All</button>
        <button class="filter-btn px-4 py-2 rounded-xl text-sm font-medium text-gray-600 bg-white border border-gray-200 hover:border-primary-300 transition-all" onclick="filterListings(this,'rent')">Rent</button>
        <button class="filter-btn px-4 py-2 rounded-xl text-sm font-medium text-gray-600 bg-white border border-gray-200 hover:border-primary-300 transition-all" onclick="filterListings(this,'sale')">Sale</button>
        <a href="listings.html" class="px-4 py-2 rounded-xl text-sm font-semibold text-primary-600 border-2 border-primary-200 hover:bg-primary-600 hover:text-white transition-all">All <i class="fa-solid fa-arrow-right ml-1"></i></a>
      </div>
    </div>

    <!-- Listings Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 reveal">

      <!-- Card 1 - Vehicle -->
      <div class="listing-card bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 cursor-pointer group">
        <div class="relative overflow-hidden h-48" style="background:linear-gradient(135deg,#1e3a8a,#3b82f6);">
          <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa-solid fa-car text-6xl text-white/20 listing-img transition-transform duration-500"></i>
          </div>
          <div class="absolute top-3 left-3 flex gap-2">
            <span class="bg-accent-400 text-primary-900 text-xs font-bold px-2.5 py-1 rounded-lg">RENT</span>
            <span class="bg-white/20 backdrop-blur text-white text-xs font-semibold px-2.5 py-1 rounded-lg">Featured</span>
          </div>
          <button class="absolute top-3 right-3 w-8 h-8 bg-white/20 hover:bg-white/40 backdrop-blur rounded-lg flex items-center justify-center text-white transition-all">
            <i class="fa-regular fa-heart text-sm"></i>
          </button>
        </div>
        <div class="p-4">
          <div class="flex items-start justify-between mb-2">
            <div>
              <p class="text-xs text-gray-400 mb-1"><i class="fa-solid fa-tag text-primary-400 mr-1"></i>Vehicles</p>
              <h4 class="font-display font-700 text-gray-900 text-base leading-tight group-hover:text-primary-700 transition-colors">Toyota Aqua 2019</h4>
            </div>
          </div>
          <div class="flex items-center gap-1 text-gray-400 text-xs mb-3">
            <i class="fa-solid fa-location-dot text-primary-400"></i>
            <span>Colombo 3</span>
            <span class="mx-1">•</span>
            <i class="fa-solid fa-calendar text-primary-400"></i>
            <span>Daily/Monthly</span>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <span class="text-xl font-display font-bold text-primary-700">Rs. 4,500</span>
              <span class="text-xs text-gray-400">/day</span>
            </div>
            <div class="flex items-center gap-1">
              <i class="fa-solid fa-star text-accent-400 text-xs"></i>
              <span class="text-xs font-semibold text-gray-700">4.8</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2 - House -->
      <div class="listing-card bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 cursor-pointer group">
        <div class="relative overflow-hidden h-48" style="background:linear-gradient(135deg,#064e3b,#10b981);">
          <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa-solid fa-house text-6xl text-white/20 listing-img transition-transform duration-500"></i>
          </div>
          <div class="absolute top-3 left-3 flex gap-2">
            <span class="bg-green-400 text-white text-xs font-bold px-2.5 py-1 rounded-lg">FOR SALE</span>
          </div>
          <button class="absolute top-3 right-3 w-8 h-8 bg-white/20 hover:bg-white/40 backdrop-blur rounded-lg flex items-center justify-center text-white transition-all">
            <i class="fa-regular fa-heart text-sm"></i>
          </button>
          <div class="absolute bottom-3 right-3 glass px-2.5 py-1 rounded-lg">
            <span class="text-white text-xs font-semibold">3 Bed • 2 Bath</span>
          </div>
        </div>
        <div class="p-4">
          <div class="flex items-start justify-between mb-2">
            <div>
              <p class="text-xs text-gray-400 mb-1"><i class="fa-solid fa-tag text-primary-400 mr-1"></i>Houses</p>
              <h4 class="font-display font-700 text-gray-900 text-base leading-tight group-hover:text-primary-700 transition-colors">Modern 2-Story House</h4>
            </div>
          </div>
          <div class="flex items-center gap-1 text-gray-400 text-xs mb-3">
            <i class="fa-solid fa-location-dot text-primary-400"></i>
            <span>Kandy, Central</span>
            <span class="mx-1">•</span>
            <span>12 Perches</span>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <span class="text-xl font-display font-bold text-primary-700">Rs. 12.5M</span>
            </div>
            <div class="flex items-center gap-1">
              <i class="fa-solid fa-star text-accent-400 text-xs"></i>
              <span class="text-xs font-semibold text-gray-700">4.9</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3 - ICT -->
      <div class="listing-card bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 cursor-pointer group">
        <div class="relative overflow-hidden h-48" style="background:linear-gradient(135deg,#4c1d95,#8b5cf6);">
          <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa-solid fa-laptop text-6xl text-white/20 listing-img transition-transform duration-500"></i>
          </div>
          <div class="absolute top-3 left-3 flex gap-2">
            <span class="bg-accent-400 text-primary-900 text-xs font-bold px-2.5 py-1 rounded-lg">RENT</span>
          </div>
          <button class="absolute top-3 right-3 w-8 h-8 bg-white/20 hover:bg-white/40 backdrop-blur rounded-lg flex items-center justify-center text-white transition-all">
            <i class="fa-regular fa-heart text-sm"></i>
          </button>
        </div>
        <div class="p-4">
          <p class="text-xs text-gray-400 mb-1"><i class="fa-solid fa-tag text-primary-400 mr-1"></i>ICT Devices</p>
          <h4 class="font-display font-700 text-gray-900 text-base leading-tight group-hover:text-primary-700 transition-colors mb-2">MacBook Pro M3 16"</h4>
          <div class="flex items-center gap-1 text-gray-400 text-xs mb-3">
            <i class="fa-solid fa-location-dot text-primary-400"></i>
            <span>Colombo 7</span>
            <span class="mx-1">•</span>
            <span>Weekly Available</span>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <span class="text-xl font-display font-bold text-primary-700">Rs. 2,800</span>
              <span class="text-xs text-gray-400">/day</span>
            </div>
            <div class="flex items-center gap-1">
              <i class="fa-solid fa-star text-accent-400 text-xs"></i>
              <span class="text-xs font-semibold text-gray-700">5.0</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 4 - Sound System -->
      <div class="listing-card bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 cursor-pointer group">
        <div class="relative overflow-hidden h-48" style="background:linear-gradient(135deg,#831843,#ec4899);">
          <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa-solid fa-music text-6xl text-white/20 listing-img transition-transform duration-500"></i>
          </div>
          <div class="absolute top-3 left-3 flex gap-2">
            <span class="bg-accent-400 text-primary-900 text-xs font-bold px-2.5 py-1 rounded-lg">RENT</span>
            <span class="bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-lg animate-pulse">HOT</span>
          </div>
          <button class="absolute top-3 right-3 w-8 h-8 bg-white/20 hover:bg-white/40 backdrop-blur rounded-lg flex items-center justify-center text-white transition-all">
            <i class="fa-regular fa-heart text-sm"></i>
          </button>
        </div>
        <div class="p-4">
          <p class="text-xs text-gray-400 mb-1"><i class="fa-solid fa-tag text-primary-400 mr-1"></i>Sound Systems</p>
          <h4 class="font-display font-700 text-gray-900 text-base leading-tight group-hover:text-primary-700 transition-colors mb-2">Full PA System 10KW</h4>
          <div class="flex items-center gap-1 text-gray-400 text-xs mb-3">
            <i class="fa-solid fa-location-dot text-primary-400"></i>
            <span>Gampaha</span>
            <span class="mx-1">•</span>
            <span>With DJ Setup</span>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <span class="text-xl font-display font-bold text-primary-700">Rs. 18,000</span>
              <span class="text-xs text-gray-400">/event</span>
            </div>
            <div class="flex items-center gap-1">
              <i class="fa-solid fa-star text-accent-400 text-xs"></i>
              <span class="text-xs font-semibold text-gray-700">4.7</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 5 - Land -->
      <div class="listing-card bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 cursor-pointer group">
        <div class="relative overflow-hidden h-48" style="background:linear-gradient(135deg,#14532d,#22c55e);">
          <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa-solid fa-mountain-sun text-6xl text-white/20 listing-img transition-transform duration-500"></i>
          </div>
          <div class="absolute top-3 left-3">
            <span class="bg-green-400 text-white text-xs font-bold px-2.5 py-1 rounded-lg">FOR SALE</span>
          </div>
          <button class="absolute top-3 right-3 w-8 h-8 bg-white/20 hover:bg-white/40 backdrop-blur rounded-lg flex items-center justify-center text-white transition-all">
            <i class="fa-regular fa-heart text-sm"></i>
          </button>
        </div>
        <div class="p-4">
          <p class="text-xs text-gray-400 mb-1"><i class="fa-solid fa-tag text-primary-400 mr-1"></i>Land</p>
          <h4 class="font-display font-700 text-gray-900 text-base leading-tight group-hover:text-primary-700 transition-colors mb-2">Residential Land Plot</h4>
          <div class="flex items-center gap-1 text-gray-400 text-xs mb-3">
            <i class="fa-solid fa-location-dot text-primary-400"></i>
            <span>Nugegoda</span>
            <span class="mx-1">•</span>
            <span>20 Perches</span>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <span class="text-xl font-display font-bold text-primary-700">Rs. 4.8M</span>
              <span class="text-xs text-gray-400">/perch</span>
            </div>
            <div class="flex items-center gap-1">
              <i class="fa-solid fa-star text-accent-400 text-xs"></i>
              <span class="text-xs font-semibold text-gray-700">4.6</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 6 - Tools -->
      <div class="listing-card bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 cursor-pointer group">
        <div class="relative overflow-hidden h-48" style="background:linear-gradient(135deg,#7c2d12,#f97316);">
          <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa-solid fa-screwdriver-wrench text-6xl text-white/20 listing-img transition-transform duration-500"></i>
          </div>
          <div class="absolute top-3 left-3">
            <span class="bg-accent-400 text-primary-900 text-xs font-bold px-2.5 py-1 rounded-lg">RENT</span>
          </div>
          <button class="absolute top-3 right-3 w-8 h-8 bg-white/20 hover:bg-white/40 backdrop-blur rounded-lg flex items-center justify-center text-white transition-all">
            <i class="fa-regular fa-heart text-sm"></i>
          </button>
        </div>
        <div class="p-4">
          <p class="text-xs text-gray-400 mb-1"><i class="fa-solid fa-tag text-primary-400 mr-1"></i>Tools</p>
          <h4 class="font-display font-700 text-gray-900 text-base leading-tight group-hover:text-primary-700 transition-colors mb-2">Excavator JCB 3CX</h4>
          <div class="flex items-center gap-1 text-gray-400 text-xs mb-3">
            <i class="fa-solid fa-location-dot text-primary-400"></i>
            <span>Kurunegala</span>
            <span class="mx-1">•</span>
            <span>With Operator</span>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <span class="text-xl font-display font-bold text-primary-700">Rs. 35,000</span>
              <span class="text-xs text-gray-400">/day</span>
            </div>
            <div class="flex items-center gap-1">
              <i class="fa-solid fa-star text-accent-400 text-xs"></i>
              <span class="text-xs font-semibold text-gray-700">4.5</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 7 - Room -->
      <div class="listing-card bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 cursor-pointer group">
        <div class="relative overflow-hidden h-48" style="background:linear-gradient(135deg,#0f4c6e,#0ea5e9);">
          <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa-solid fa-bed text-6xl text-white/20 listing-img transition-transform duration-500"></i>
          </div>
          <div class="absolute top-3 left-3">
            <span class="bg-accent-400 text-primary-900 text-xs font-bold px-2.5 py-1 rounded-lg">RENT</span>
          </div>
          <button class="absolute top-3 right-3 w-8 h-8 bg-white/20 hover:bg-white/40 backdrop-blur rounded-lg flex items-center justify-center text-white transition-all">
            <i class="fa-regular fa-heart text-sm"></i>
          </button>
          <div class="absolute bottom-3 left-3 glass px-2.5 py-1 rounded-lg">
            <span class="text-white text-xs font-semibold">AC • WiFi • Hot Water</span>
          </div>
        </div>
        <div class="p-4">
          <p class="text-xs text-gray-400 mb-1"><i class="fa-solid fa-tag text-primary-400 mr-1"></i>Rooms</p>
          <h4 class="font-display font-700 text-gray-900 text-base leading-tight group-hover:text-primary-700 transition-colors mb-2">Furnished A/C Room</h4>
          <div class="flex items-center gap-1 text-gray-400 text-xs mb-3">
            <i class="fa-solid fa-location-dot text-primary-400"></i>
            <span>Borella</span>
            <span class="mx-1">•</span>
            <span>Near Hospital</span>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <span class="text-xl font-display font-bold text-primary-700">Rs. 22,000</span>
              <span class="text-xs text-gray-400">/month</span>
            </div>
            <div class="flex items-center gap-1">
              <i class="fa-solid fa-star text-accent-400 text-xs"></i>
              <span class="text-xs font-semibold text-gray-700">4.8</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 8 - Shop -->
      <div class="listing-card bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 cursor-pointer group">
        <div class="relative overflow-hidden h-48" style="background:linear-gradient(135deg,#7f1d1d,#ef4444);">
          <div class="absolute inset-0 flex items-center justify-center">
            <i class="fa-solid fa-store text-6xl text-white/20 listing-img transition-transform duration-500"></i>
          </div>
          <div class="absolute top-3 left-3">
            <span class="bg-accent-400 text-primary-900 text-xs font-bold px-2.5 py-1 rounded-lg">RENT</span>
          </div>
          <button class="absolute top-3 right-3 w-8 h-8 bg-white/20 hover:bg-white/40 backdrop-blur rounded-lg flex items-center justify-center text-white transition-all">
            <i class="fa-regular fa-heart text-sm"></i>
          </button>
        </div>
        <div class="p-4">
          <p class="text-xs text-gray-400 mb-1"><i class="fa-solid fa-tag text-primary-400 mr-1"></i>Shops / Kadé</p>
          <h4 class="font-display font-700 text-gray-900 text-base leading-tight group-hover:text-primary-700 transition-colors mb-2">Commercial Shop Space</h4>
          <div class="flex items-center gap-1 text-gray-400 text-xs mb-3">
            <i class="fa-solid fa-location-dot text-primary-400"></i>
            <span>Pettah</span>
            <span class="mx-1">•</span>
            <span>600 sq.ft</span>
          </div>
          <div class="flex items-center justify-between">
            <div>
              <span class="text-xl font-display font-bold text-primary-700">Rs. 65,000</span>
              <span class="text-xs text-gray-400">/month</span>
            </div>
            <div class="flex items-center gap-1">
              <i class="fa-solid fa-star text-accent-400 text-xs"></i>
              <span class="text-xs font-semibold text-gray-700">4.3</span>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- View All CTA -->
    <div class="text-center mt-10 reveal">
      <a href="listings.html" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-bold px-8 py-4 rounded-2xl transition-all hover:scale-105 shadow-xl shadow-primary-600/30 text-base">
        <i class="fa-solid fa-grid-2"></i>
        View All Listings
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     HOW IT WORKS
═══════════════════════════════════════════════════ -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="text-center mb-16 reveal">
      <div class="inline-flex items-center gap-2 bg-primary-50 border border-primary-100 text-primary-700 text-xs font-bold px-4 py-2 rounded-full mb-4 uppercase tracking-widest">
        <i class="fa-solid fa-route text-accent-500"></i>How It Works
      </div>
      <h2 class="font-display text-3xl sm:text-4xl font-bold text-primary-900 mb-4">
        <span class="text-accent-500">3 Simple</span> Steps
      </h2>
      <p class="text-gray-500 max-w-md mx-auto">Easily rent items or list your own in just a few steps.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal">

      <!-- Step 1 -->
      <div class="relative text-center group">
        <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-6 relative" style="background:linear-gradient(135deg,#1e3a8a,#3b82f6);">
          <i class="fa-solid fa-magnifying-glass text-white text-3xl group-hover:scale-110 transition-transform"></i>
          <div class="absolute -top-2 -right-2 w-8 h-8 bg-accent-400 rounded-full flex items-center justify-center font-display font-bold text-primary-900 text-sm shadow-lg">1</div>
        </div>
        <h3 class="font-display text-xl font-bold text-primary-900 mb-3">Search & Browse</h3>
        <p class="text-gray-500 text-sm leading-relaxed max-w-xs mx-auto">Select your location and category to browse available listings. Use advanced filters to narrow results.</p>
        <!-- Arrow -->
        <div class="hidden md:block absolute top-10 left-[calc(100%-20px)] w-10 text-primary-200 text-2xl">
          <i class="fa-solid fa-arrow-right"></i>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="relative text-center group">
        <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-6 relative" style="background:linear-gradient(135deg,#f59e0b,#fbbf24);">
          <i class="fa-solid fa-comments text-primary-900 text-3xl group-hover:scale-110 transition-transform"></i>
          <div class="absolute -top-2 -right-2 w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center font-display font-bold text-white text-sm shadow-lg">2</div>
        </div>
        <h3 class="font-display text-xl font-bold text-primary-900 mb-3">Contact & Confirm</h3>
        <p class="text-gray-500 text-sm leading-relaxed max-w-xs mx-auto">Chat directly with the owner. Negotiate the price and confirm dates.</p>
        <div class="hidden md:block absolute top-10 left-[calc(100%-20px)] w-10 text-primary-200 text-2xl">
          <i class="fa-solid fa-arrow-right"></i>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="relative text-center group">
        <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-6 relative" style="background:linear-gradient(135deg,#065f46,#10b981);">
          <i class="fa-solid fa-handshake text-white text-3xl group-hover:scale-110 transition-transform"></i>
          <div class="absolute -top-2 -right-2 w-8 h-8 bg-accent-400 rounded-full flex items-center justify-center font-display font-bold text-primary-900 text-sm shadow-lg">3</div>
        </div>
        <h3 class="font-display text-xl font-bold text-primary-900 mb-3">Rent & Enjoy</h3>
        <p class="text-gray-500 text-sm leading-relaxed max-w-xs mx-auto">Confirm the deal and receive the item. Leave a review and grow the community!</p>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     STATS SECTION
═══════════════════════════════════════════════════ -->
<section class="py-20 relative overflow-hidden noise" style="background:linear-gradient(135deg,#0f1f5c 0%, #1e40af 50%, #1e3a8a 100%);">
  <div class="blob w-80 h-80 bg-accent-400 -top-20 -right-20 opacity-10"></div>
  <div class="blob w-60 h-60 bg-blue-400 bottom-0 left-0 opacity-10"></div>

  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 reveal">

      <div class="stat-card glass rounded-2xl p-6 text-center border border-white/10">
        <div class="text-4xl font-display font-bold text-accent-400 mb-2">24K+</div>
        <div class="text-white/70 text-sm font-medium">Active Listings</div>
        <i class="fa-solid fa-list-ul text-white/20 text-3xl mt-3"></i>
      </div>

      <div class="stat-card glass rounded-2xl p-6 text-center border border-white/10">
        <div class="text-4xl font-display font-bold text-accent-400 mb-2">180K+</div>
        <div class="text-white/70 text-sm font-medium">Happy Users</div>
        <i class="fa-solid fa-users text-white/20 text-3xl mt-3"></i>
      </div>

      <div class="stat-card glass rounded-2xl p-6 text-center border border-white/10">
        <div class="text-4xl font-display font-bold text-accent-400 mb-2">25</div>
        <div class="text-white/70 text-sm font-medium">Districts Covered</div>
        <i class="fa-solid fa-map text-white/20 text-3xl mt-3"></i>
      </div>

      <div class="stat-card glass rounded-2xl p-6 text-center border border-white/10">
        <div class="text-4xl font-display font-bold text-accent-400 mb-2">4.8★</div>
        <div class="text-white/70 text-sm font-medium">Average Rating</div>
        <i class="fa-solid fa-star text-white/20 text-3xl mt-3"></i>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     TESTIMONIALS
═══════════════════════════════════════════════════ -->
<section class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="text-center mb-12 reveal">
      <div class="inline-flex items-center gap-2 bg-accent-400/15 border border-accent-400/30 text-accent-600 text-xs font-bold px-4 py-2 rounded-full mb-4 uppercase tracking-widest">
        <i class="fa-solid fa-quote-left"></i>Reviews
      </div>
      <h2 class="font-display text-3xl sm:text-4xl font-bold text-primary-900">
        What Our <span class="text-accent-500">Users</span> Say
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 reveal">

      <div class="grad-border bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
        <div class="flex items-center gap-1 mb-4">
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
        </div>
        <p class="text-gray-600 text-sm leading-relaxed mb-5">"Renting a house through RenteKata.lk was incredibly easy. I contacted the owner directly and moved in within 2 days!"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center font-display font-bold text-primary-700">K</div>
          <div>
            <div class="font-semibold text-gray-800 text-sm">Kavindra P.</div>
            <div class="text-xs text-gray-400">Colombo</div>
          </div>
        </div>
      </div>

      <div class="bg-primary-900 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center gap-1 mb-4">
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
        </div>
        <p class="text-blue-200 text-sm leading-relaxed mb-5">"I tried many platforms to rent a sound system. RenteKata.lk is simply the best — easy process, verified sellers, great prices!"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-accent-400 rounded-full flex items-center justify-center font-display font-bold text-primary-900">N</div>
          <div>
            <div class="font-semibold text-white text-sm">Nadeeka S.</div>
            <div class="text-xs text-blue-400">Gampaha</div>
          </div>
        </div>
      </div>

      <div class="grad-border bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-shadow">
        <div class="flex items-center gap-1 mb-4">
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star text-accent-400 text-sm"></i>
          <i class="fa-solid fa-star-half-stroke text-accent-400 text-sm"></i>
        </div>
        <p class="text-gray-600 text-sm leading-relaxed mb-5">"I rented business machinery here. Quick response and reasonable prices. I will definitely use RenteKata.lk again!"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center font-display font-bold text-green-700">R</div>
          <div>
            <div class="font-semibold text-gray-800 text-sm">Roshan M.</div>
            <div class="text-xs text-gray-400">Kandy</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     CTA BANNER
═══════════════════════════════════════════════════ -->
<section class="py-16 relative overflow-hidden" style="background:linear-gradient(135deg,#f59e0b 0%,#fbbf24 50%,#fde68a 100%);">
  <div class="blob w-60 h-60 bg-white/30 -top-10 -left-10"></div>
  <div class="blob w-40 h-40 bg-primary-600/20 bottom-0 right-10"></div>

  <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 text-center reveal">
    <div class="w-16 h-16 bg-primary-900/10 backdrop-blur rounded-2xl flex items-center justify-center mx-auto mb-6">
      <i class="fa-solid fa-rocket text-primary-900 text-3xl"></i>
    </div>
    <h2 class="font-display text-3xl sm:text-4xl font-bold text-primary-900 mb-4">
      List Your Item Right Now!
    </h2>
    <p class="text-primary-800/70 text-base mb-8 max-w-lg mx-auto">
      Free listing! Millions of users will see your item. Fast, easy, and secure.
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="register.html" class="inline-flex items-center justify-center gap-2 bg-primary-900 hover:bg-primary-800 text-white font-bold px-8 py-4 rounded-2xl transition-all hover:scale-105 shadow-xl text-base">
        <i class="fa-solid fa-user-plus"></i>
        Register for Free
      </a>
      <a href="post.html" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-primary-900 font-bold px-8 py-4 rounded-2xl transition-all hover:scale-105 shadow-lg border-2 border-primary-900/20 text-base">
        <i class="fa-solid fa-plus"></i>
        Post an Ad
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════════════ -->
<footer style="background:#060e2e;" class="pt-16 pb-8">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

      <!-- Brand -->
      <div class="lg:col-span-1">
        <div class="flex items-center gap-2.5 mb-4">
          <div class="w-9 h-9 bg-accent-400 rounded-xl flex items-center justify-center">
            <i class="fa-solid fa-tags text-primary-900 text-base"></i>
          </div>
          <div>
            <span class="font-display font-bold text-white text-xl">Rente<span class="text-accent-400">Kata</span>.lk</span>
          </div>
        </div>
        <p class="text-blue-300/60 text-sm leading-relaxed mb-5">Sri Lanka's #1 Rental Platform. Vehicles, Land, Tools, ICT, Rooms, Houses — Rent anything you need.</p>
        <div class="flex gap-3">
          <a href="#" class="w-9 h-9 glass rounded-xl flex items-center justify-center text-white/60 hover:text-white hover:bg-accent-400 transition-all">
            <i class="fa-brands fa-facebook-f text-sm"></i>
          </a>
          <a href="#" class="w-9 h-9 glass rounded-xl flex items-center justify-center text-white/60 hover:text-white hover:bg-accent-400 transition-all">
            <i class="fa-brands fa-instagram text-sm"></i>
          </a>
          <a href="#" class="w-9 h-9 glass rounded-xl flex items-center justify-center text-white/60 hover:text-white hover:bg-accent-400 transition-all">
            <i class="fa-brands fa-whatsapp text-sm"></i>
          </a>
          <a href="#" class="w-9 h-9 glass rounded-xl flex items-center justify-center text-white/60 hover:text-white hover:bg-accent-400 transition-all">
            <i class="fa-brands fa-tiktok text-sm"></i>
          </a>
        </div>
      </div>

      <!-- Categories -->
      <div>
        <h4 class="font-display font-bold text-white mb-5 text-sm uppercase tracking-widest">Categories</h4>
        <ul class="space-y-2.5">
          <li><a href="#" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-car text-xs"></i>Vehicles</a></li>
          <li><a href="#" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-house text-xs"></i>Houses</a></li>
          <li><a href="#" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-mountain-sun text-xs"></i>Land</a></li>
          <li><a href="#" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-laptop text-xs"></i>ICT Devices</a></li>
          <li><a href="#" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-music text-xs"></i>Sound Systems</a></li>
          <li><a href="#" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-store text-xs"></i>Shops</a></li>
        </ul>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="font-display font-bold text-white mb-5 text-sm uppercase tracking-widest">Quick Links</h4>
        <ul class="space-y-2.5">
          <li><a href="listings.html" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i>All Listings</a></li>
          <li><a href="post.html" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i>Post a Listing</a></li>
          <li><a href="how-it-works.html" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i>How It Works</a></li>
          <li><a href="about.html" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i>About Us</a></li>
          <li><a href="contact.html" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i>Contact</a></li>
          <li><a href="privacy.html" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i>Privacy Policy</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h4 class="font-display font-bold text-white mb-5 text-sm uppercase tracking-widest">Contact</h4>
        <ul class="space-y-3">
          <li class="flex items-start gap-3">
            <i class="fa-solid fa-location-dot text-accent-400 mt-0.5 text-sm"></i>
            <span class="text-blue-300/60 text-sm">No. 45, Galle Road,<br/>Colombo 03, Sri Lanka</span>
          </li>
          <li class="flex items-center gap-3">
            <i class="fa-solid fa-phone text-accent-400 text-sm"></i>
            <a href="tel:+94112345678" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors">+94 11 234 5678</a>
          </li>
          <li class="flex items-center gap-3">
            <i class="fa-solid fa-envelope text-accent-400 text-sm"></i>
            <a href="mailto:info@rentekata.lk" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors">info@rentekata.lk</a>
          </li>
          <li class="flex items-center gap-3">
            <i class="fa-brands fa-whatsapp text-accent-400 text-sm"></i>
            <a href="https://wa.me/94771234567" class="text-blue-300/60 hover:text-accent-400 text-sm transition-colors">WhatsApp Support</a>
          </li>
        </ul>

        <!-- App Store badges -->
        <div class="mt-5 space-y-2">
          <a href="#" class="flex items-center gap-2 glass rounded-xl px-3 py-2 hover:bg-white/10 transition-all border border-white/10 w-fit">
            <i class="fa-brands fa-apple text-white text-lg"></i>
            <div class="leading-none">
              <div class="text-[9px] text-white/50 uppercase tracking-wider">Download on the</div>
              <div class="text-white text-xs font-semibold font-display">App Store</div>
            </div>
          </a>
          <a href="#" class="flex items-center gap-2 glass rounded-xl px-3 py-2 hover:bg-white/10 transition-all border border-white/10 w-fit">
            <i class="fa-brands fa-google-play text-white text-lg"></i>
            <div class="leading-none">
              <div class="text-[9px] text-white/50 uppercase tracking-wider">Get it on</div>
              <div class="text-white text-xs font-semibold font-display">Google Play</div>
            </div>
          </a>
        </div>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
      <p class="text-blue-300/40 text-xs text-center">
        © 2025 RenteKata.lk — All rights reserved. Made with <i class="fa-solid fa-heart text-accent-400"></i> in Sri Lanka 🇱🇰
      </p>
      <div class="flex items-center gap-4">
        <a href="terms.html" class="text-blue-300/40 hover:text-blue-300/70 text-xs transition-colors">Terms</a>
        <a href="privacy.html" class="text-blue-300/40 hover:text-blue-300/70 text-xs transition-colors">Privacy</a>
        <a href="sitemap.html" class="text-blue-300/40 hover:text-blue-300/70 text-xs transition-colors">Sitemap</a>
      </div>
    </div>
  </div>
</footer>

<!-- ═══════════════════════════════════════════════════
     FLOATING ACTIONS
═══════════════════════════════════════════════════ -->

<!-- Scroll to Top -->
<button id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"
  class="fixed bottom-6 right-6 w-12 h-12 bg-primary-600 hover:bg-primary-700 text-white rounded-2xl shadow-xl flex items-center justify-center z-50 transition-all hover:scale-110 opacity-0 pointer-events-none"
  style="transition: opacity 0.3s, transform 0.2s;">
  <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- WhatsApp Float -->
<a href="https://wa.me/94771234567" target="_blank"
  class="fixed bottom-6 left-6 w-14 h-14 bg-green-500 hover:bg-green-600 text-white rounded-2xl shadow-xl flex items-center justify-center z-50 transition-all hover:scale-110 animate-float">
  <i class="fa-brands fa-whatsapp text-2xl"></i>
</a>

<!-- ═══════════════════════════════════════════════════
     SCRIPTS
═══════════════════════════════════════════════════ -->
<script>
  // Navbar scroll effect
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    const scrolled = window.scrollY > 60;
    if (scrolled) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }

    // Scroll top button
    const btn = document.getElementById('scrollTop');
    if (window.scrollY > 400) {
      btn.style.opacity = '1';
      btn.style.pointerEvents = 'all';
    } else {
      btn.style.opacity = '0';
      btn.style.pointerEvents = 'none';
    }
  });

  // Mobile menu toggle
  function toggleMenu() {
    const menu = document.getElementById('mobileMenu');
    const icon = document.getElementById('menuIcon');
    menu.classList.toggle('open');
    icon.className = menu.classList.contains('open')
      ? 'fa-solid fa-xmark text-xl'
      : 'fa-solid fa-bars text-xl';
  }

  // Search tabs
  function setTab(el, type) {
    document.querySelectorAll('.search-tab').forEach(t => {
      t.classList.remove('active');
      t.classList.add('text-white/70');
    });
    el.classList.add('active');
    el.classList.remove('text-white/70');
  }

  // Filter listings
  function filterListings(btn, type) {
    document.querySelectorAll('.filter-btn').forEach(b => {
      b.classList.remove('bg-primary-600', 'text-white');
      b.classList.add('text-gray-600', 'bg-white', 'border', 'border-gray-200');
    });
    btn.classList.add('bg-primary-600', 'text-white');
    btn.classList.remove('text-gray-600', 'bg-white', 'border-gray-200');
  }

  // Scroll reveal
  const revealElements = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.classList.add('visible');
        }, i * 80);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  revealElements.forEach(el => observer.observe(el));

  // Counter animation
  function animateCount(el, target, suffix = '') {
    let start = 0;
    const duration = 2000;
    const step = target / (duration / 16);
    const timer = setInterval(() => {
      start += step;
      if (start >= target) {
        el.textContent = target.toLocaleString() + suffix;
        clearInterval(timer);
      } else {
        el.textContent = Math.floor(start).toLocaleString() + suffix;
      }
    }, 16);
  }
</script>

</body>
</html>