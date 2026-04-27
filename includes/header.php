<?php
// includes/header.php
// Tentukan halaman aktif berdasarkan file saat ini
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= isset($page_title) ? $page_title . ' — FigureVerse' : 'FigureVerse | Premium Action Figure Store' ?></title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            'display': ['Orbitron', 'monospace'],
            'heading': ['Rajdhani', 'sans-serif'],
            'body': ['Inter', 'sans-serif'],
          },
          colors: {
            maroon: {
              50:  '#fff0f0',
              100: '#ffdede',
              200: '#ffc2c2',
              300: '#ff9494',
              400: '#ff5555',
              500: '#ff1f1f',
              600: '#ed0000',
              700: '#c80000',
              800: '#a50000',
              900: '#7e0000',
              950: '#450000',
            },
            dark: {
              900: '#0a0a0f',
              800: '#111118',
              700: '#1a1a24',
              600: '#22222f',
              500: '#2d2d3d',
            }
          },
          animation: {
            'float': 'float 3s ease-in-out infinite',
            'glow': 'glow 2s ease-in-out infinite alternate',
          },
          keyframes: {
            float: {
              '0%, 100%': { transform: 'translateY(0)' },
              '50%': { transform: 'translateY(-10px)' },
            },
            glow: {
              '0%': { textShadow: '0 0 10px #c80000, 0 0 20px #c80000' },
              '100%': { textShadow: '0 0 20px #ff1f1f, 0 0 40px #ff1f1f, 0 0 60px #ff1f1f' },
            }
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #0a0a0f;
      color: #e8e8f0;
    }
    .font-display { font-family: 'Orbitron', monospace; }
    .font-heading { font-family: 'Rajdhani', sans-serif; }

    /* Scrollbar custom */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #111118; }
    ::-webkit-scrollbar-thumb { background: #c80000; border-radius: 3px; }

    /* Navbar glass */
    .navbar-glass {
      background: rgba(10, 10, 15, 0.85);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(200, 0, 0, 0.2);
    }

    /* Card hover effect */
    .product-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background: linear-gradient(135deg, #111118, #1a1a24);
      border: 1px solid rgba(200,0,0,0.15);
    }
    .product-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px rgba(200, 0, 0, 0.3);
      border-color: rgba(200,0,0,0.5);
    }

    /* Glow button */
    .btn-maroon {
      background: linear-gradient(135deg, #c80000, #7e0000);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    .btn-maroon::before {
      content: '';
      position: absolute;
      top: 0; left: -100%;
      width: 100%; height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
      transition: left 0.5s;
    }
    .btn-maroon:hover::before { left: 100%; }
    .btn-maroon:hover {
      box-shadow: 0 0 20px rgba(200,0,0,0.6);
      transform: translateY(-1px);
    }

    /* Section divider */
    .section-line {
      height: 2px;
      background: linear-gradient(90deg, transparent, #c80000, transparent);
    }

    /* Badge */
    .badge-featured {
      background: linear-gradient(135deg, #c80000, #ff1f1f);
      font-family: 'Rajdhani', sans-serif;
      font-weight: 700;
      letter-spacing: 0.05em;
    }

    /* Mobile menu transition */
    #mobile-menu {
      transition: max-height 0.3s ease, opacity 0.3s ease;
      max-height: 0;
      opacity: 0;
      overflow: hidden;
    }
    #mobile-menu.open {
      max-height: 300px;
      opacity: 1;
    }
  </style>
</head>
<body class="min-h-screen">

<!-- ===== NAVBAR ===== -->
<nav class="navbar-glass fixed top-0 left-0 right-0 z-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">

      <!-- Logo -->
      <a href="/figureverse/index.php" class="flex items-center gap-2 group">
        <div class="w-9 h-9 rounded-lg bg-maroon-700 flex items-center justify-center group-hover:bg-maroon-600 transition">
          <i class="fa-solid fa-shield-halved text-white text-sm"></i>
        </div>
        <span class="font-display text-lg font-bold text-white">
          Figure<span class="text-maroon-500">Verse</span>
        </span>
      </a>

      <!-- Desktop Nav -->
      <div class="hidden md:flex items-center gap-1">
        <a href="/figureverse/index.php"
           class="px-4 py-2 rounded-lg font-heading font-600 text-sm tracking-wide transition
                  <?= $current_page === 'index.php' ? 'bg-maroon-800 text-maroon-300' : 'text-gray-300 hover:text-white hover:bg-dark-700' ?>">
          Home
        </a>
        <a href="/figureverse/catalog.php"
           class="px-4 py-2 rounded-lg font-heading font-600 text-sm tracking-wide transition
                  <?= $current_page === 'catalog.php' ? 'bg-maroon-800 text-maroon-300' : 'text-gray-300 hover:text-white hover:bg-dark-700' ?>">
          Catalog
        </a>
        <a href="/figureverse/about.php"
           class="px-4 py-2 rounded-lg font-heading font-600 text-sm tracking-wide transition
                  <?= $current_page === 'about.php' ? 'bg-maroon-800 text-maroon-300' : 'text-gray-300 hover:text-white hover:bg-dark-700' ?>">
          About
        </a>
        <a href="/figureverse/admin/index.php"
           class="ml-2 px-4 py-2 rounded-lg font-heading font-semibold text-sm tracking-wide btn-maroon text-white">
          <i class="fa-solid fa-lock-open mr-1 text-xs"></i> Admin
        </a>
      </div>

      <!-- Mobile Hamburger -->
      <button onclick="toggleMobileMenu()" class="md:hidden text-gray-300 hover:text-white p-2 rounded-lg hover:bg-dark-700">
        <i class="fa-solid fa-bars text-xl" id="hamburger-icon"></i>
      </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu">
      <div class="pb-3 pt-1 flex flex-col gap-1">
        <a href="/figureverse/index.php" class="px-4 py-2 rounded-lg font-heading text-sm text-gray-300 hover:text-white hover:bg-dark-700 transition <?= $current_page === 'index.php' ? 'bg-maroon-800 text-maroon-300' : '' ?>">
          <i class="fa-solid fa-house mr-2"></i>Home
        </a>
        <a href="/figureverse/catalog.php" class="px-4 py-2 rounded-lg font-heading text-sm text-gray-300 hover:text-white hover:bg-dark-700 transition <?= $current_page === 'catalog.php' ? 'bg-maroon-800 text-maroon-300' : '' ?>">
          <i class="fa-solid fa-store mr-2"></i>Catalog
        </a>
        <a href="/figureverse/about.php" class="px-4 py-2 rounded-lg font-heading text-sm text-gray-300 hover:text-white hover:bg-dark-700 transition <?= $current_page === 'about.php' ? 'bg-maroon-800 text-maroon-300' : '' ?>">
          <i class="fa-solid fa-circle-info mr-2"></i>About
        </a>
        <a href="/figureverse/admin/index.php" class="px-4 py-2 rounded-lg font-heading text-sm btn-maroon text-white transition">
          <i class="fa-solid fa-lock-open mr-2"></i>Admin Panel
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- Spacer untuk fixed navbar -->
<div class="h-16"></div>

<script>
  function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const icon = document.getElementById('hamburger-icon');
    menu.classList.toggle('open');
    icon.className = menu.classList.contains('open')
      ? 'fa-solid fa-xmark text-xl'
      : 'fa-solid fa-bars text-xl';
  }
</script>