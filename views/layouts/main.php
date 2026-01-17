<?php
/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
  <meta charset="<?= Yii::$app->charset ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <?php $this->registerCsrfMetaTags() ?>
  <title><?= Html::encode($this->title ?: 'Diginet Media') ?></title>
  <?php
  $this->registerLinkTag([
      'rel' => 'icon',
      'type' => 'image/png',
      'href' => Yii::getAlias('@web/assets/img/favicon.png')
  ]);
  ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="preload" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" as="style" onload="this.rel='stylesheet'">
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#16a34a', 
            dark: '#0f172a',
            light: '#f8fafc'
          },
          fontFamily: {
            sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
          }
        }
      }
    }
  </script> -->

  <style type="text/tailwindcss">
    @layer base {
      html, body { @apply m-0 p-0; }
      h1 { @apply text-4xl md:text-6xl font-bold; }
      h2 { @apply text-3xl md:text-4xl font-semibold; }
      h3 { @apply text-2xl md:text-3xl font-semibold; }
      p  { @apply text-base md:text-lg; }
      a  { @apply transition-colors; }
    }

    html {
      scroll-behavior: smooth;
    }

    @keyframes appear {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .appear{
        animation: appear linear;
        animation-timeline: view();
        animation-range: entry 0% cover 40%;
    }

    #client-scroller {
      -ms-overflow-style: none; 
      scrollbar-width: none;  
    }
    #client-scroller::-webkit-scrollbar {
      display: none; 
    }

  </style>
  <?php $this->head() ?>
</head>
<body style="font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;" class="text-slate-800 bg-white min-h-screen <?= Yii::$app->controller->id . '-' . Yii::$app->controller->action->id ?>">
<?php $this->beginBody() ?>

<!-- Floating Chatbot -->
<div x-data="{ open: false }" class="fixed bottom-6 left-6 z-50">
  <button @click="open = !open"
    class="w-14 h-14 rounded-full bg-blue-500 text-white flex items-center justify-center shadow-lg hover:bg-blue-600 transition">
    <!-- <i class="fa-solid fa-robot text-xl"></i> -->
    <i class="fa-solid fa-comments text-xl"></i>
  </button>
  <div x-show="open" x-transition
      class="absolute bottom-20 left-0 w-80 bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col border border-slate-200">
      <div class="bg-blue-500 text-white px-4 py-3 flex items-center justify-between">
    <h3 class="font-semibold">Konsultan AI</h3>
    <button @click="open = false" class="hover:text-slate-200">
      <i class="fa-solid fa-xmark"></i>
    </button>
  </div>
    <div class="p-4 space-y-3 h-64 overflow-y-auto bg-slate-50">
      <div class="text-sm text-slate-600">Halo, ada yang bisa saya bantu?</div>
    </div>
    <form class="flex border-t border-slate-200">
      <input type="text" placeholder="Ketik pesan..."
        class="flex-1 px-3 py-2 text-sm outline-none bg-transparent">
      <button type="submit" class="px-4 text-blue-500 hover:text-blue-600">
        <i class="fa-solid fa-paper-plane"></i>
      </button>
    </form>
  </div>
</div>

<?php
$isHome = Yii::$app->controller->action->id === 'index';
?>

<!-- Mobile Sidebar -->
<div 
  x-data="{ openMenu: null }"
  id="mobile-menu-panel" 
  class="fixed top-0 left-0 w-72 h-full bg-gray-50 text-gray-900 -translate-x-full transition-transform duration-200 z-50"
>
  <div class="px-4 py-4 flex items-center justify-between border-b border-gray-200">
    <span class="font-semibold">Menu</span>
    <button id="close-menu-button" class="text-xl"><i class="fa-solid fa-xmark"></i></button>
  </div>
  
  <nav class="p-4 space-y-2">
    <a href="<?= $isHome ? '#beranda' : Url::to(['site/index']) . '#beranda' ?>" 
       class="block py-2 px-2 hover:text-blue-400"
       @click="openMenu=null">Beranda</a>
    <div>
      <button 
        @click="openMenu === 'tentang' ? openMenu=null : openMenu='tentang'" 
        class="w-full flex justify-between items-center py-2 px-2 hover:text-blue-400"
      >
        Tentang
        <i :class="openMenu === 'tentang' ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'" class="text-sm"></i>
      </button>
      <div x-show="openMenu === 'tentang'" x-transition class="pl-4 space-y-1">
        <a @click="openMenu=null" href="<?= $isHome ? '#tentang' : Url::to(['site/index']) . '#tentang' ?>" class="block py-2 px-2 hover:text-blue-400">Tentang Kami</a>
        <a @click="openMenu=null" href="<?= $isHome ? '#kantor' : Url::to(['site/index']) . '#kantor' ?>" class="block py-2 px-2 hover:text-blue-400">Kantor Kami</a>
      </div>
    </div>

    <a href="<?= $isHome ? '#layanan' : Url::to(['site/index']) . '#layanan' ?>" 
       class="block py-2 px-2 hover:text-blue-400"
       @click="openMenu=null">Layanan</a>
    <a href="<?= $isHome ? '#program' : Url::to(['site/index']) . '#program' ?>" 
       class="block py-2 px-2 hover:text-blue-400"
       @click="openMenu=null">Program</a>
    <a href="<?= $isHome ? '#penawaran' : Url::to(['site/index']) . '#penawaran' ?>" 
       class="block py-2 px-2 hover:text-blue-400"
       @click="openMenu=null">Penawaran</a>
    <div>
      <button 
        @click="openMenu === 'lainnya' ? openMenu=null : openMenu='lainnya'" 
        class="w-full flex justify-between items-center py-2 px-2 hover:text-blue-400"
      >
        Lainnya
        <i :class="openMenu === 'lainnya' ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'" class="text-sm"></i>
      </button>
      <div x-show="openMenu === 'lainnya'" x-transition class="pl-4 space-y-1">
        <a @click="openMenu=null" href="#klien" class="block py-2 px-2 hover:text-blue-400">Klien</a>
        <a @click="openMenu=null" href="#berita" class="block py-2 px-2 hover:text-blue-400">Berita</a>
      </div>
    </div>

    <a href="<?= $isHome ? '#kontak' : Url::to(['site/index']) . '#kontak' ?>" 
       class="block py-2 px-2 hover:text-blue-400"
       @click="openMenu=null">Kontak</a>
    <a href="<?= $isHome ? '#kunjungan-kantor' : Url::to(['site/index']) . '#kunjungan-kantor' ?>" 
       class="block py-2 px-2 hover:text-blue-400"
       @click="openMenu=null">Jadwal Kunjungan</a>
  </nav>
</div>

<div id="menu-overlay" class="fixed inset-0 bg-black/50 hidden z-40"></div>




<!-- Header Desktop -->
<div id="page-wrapper" class="relative">
  <header id="main-header" class="fixed top-0 left-0 w-full z-40 bg-transparent text-white transition-all duration-300 ease-in-out transform">
    <div class="mx-auto max-w-7xl px-4">
      <div class="flex items-center justify-between py-4">
        <a href="<?= $isHome ? '#beranda' : Url::to(['site/index']) . '#beranda' ?>" class="flex items-center gap-3">
          <span>
            <?= Html::img(Url::to('@web/assets/img/favicon.png'), [
              'class'=>'h-8 w-auto object-contain transition-all duration-300',
              'alt'=>'Logo', 'id'=>'logo-header'
            ]) ?>
          </span>
          <span class="font-semibold">Diginet Media</span>
        </a>

        <nav 
          x-data="{
            openMenu: null,
            lockedMenu: null,
            hover(menu) {
              if (this.lockedMenu !== menu) {
                this.openMenu = menu
              }
            },
            leave(menu) {
              if (this.lockedMenu !== menu) {
                this.openMenu = null
              }
            },
            toggle(menu) {
              if (this.lockedMenu === menu) {
                this.lockedMenu = null
                this.openMenu = null
              } else {
                this.lockedMenu = menu
                this.openMenu = menu
              }
            }
          }" 
          class="hidden lg:flex items-center gap-2 font-medium"
        >
          <a href="<?= $isHome ? '#beranda' : Url::to(['site/index']) . '#beranda' ?>" class="px-3 py-2 hover:text-blue-400">Beranda</a>          
          <div class="relative inline-block"
          @mouseenter="hover('tentang')"
          @mouseleave="leave('tentang')">
          <button @click.stop="toggle('tentang')" class="px-3 py-2 flex items-center gap-1 hover:text-blue-400">
            Tentang
            <!-- <i :class="openMenu === 'tentang' ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'" class="text-xs"></i> -->
          </button>
            <div
            x-show="openMenu === 'tentang'"
            x-transition
              @click.outside="lockedMenu === 'tentang' ? (lockedMenu = null, openMenu = null) : openMenu = null"
              class="absolute mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 text-gray-700 overflow-hidden z-50">
              <a @click="lockedMenu=null; openMenu=null"  href="<?= $isHome ? '#tentang' : Url::to(['site/index']) . '#tentang' ?>" class="block px-4 py-2 hover:border-l-4 hover:border-blue-400">Tentang Kami</a>              
              <a @click="lockedMenu=null; openMenu=null"  href="<?= $isHome ? '#kantor' : Url::to(['site/index']) . '#kantor' ?>" class="block px-4 py-2 hover:border-l-4 hover:border-blue-400">Kantor Kami</a>
            </div>
          </div>
          <a href="<?= $isHome ? '#layanan' : Url::to(['site/index']) . '#layanan' ?>" class="px-3 py-2 hover:text-blue-400">Layanan</a>          
          <a href="<?= $isHome ? '#program' : Url::to(['site/index']) . '#program' ?>" class="px-3 py-2 hover:text-blue-400">Program</a>          
          <a href="<?= $isHome ? '#penawaran' : Url::to(['site/index']) . '#penawaran' ?>" class="px-3 py-2 hover:text-blue-400">Penawaran</a>          
          <div class="relative inline-block"
          @mouseenter="hover('lainnya')"
          @mouseleave="leave('lainnya')">
          <button @click.stop="toggle('lainnya')" class="px-3 py-2 flex items-center gap-1 hover:text-blue-400">
            Lainnya
            <!-- <i :class="openMenu === 'lainnya' ? 'fa-solid fa-chevron-up' : 'fa-solid fa-chevron-down'" class="text-xs"></i> -->
            </button>
            <div
            x-show="openMenu === 'lainnya'"
            x-transition
              @click.outside="lockedMenu === 'lainnya' ? (lockedMenu = null, openMenu = null) : openMenu = null"
              class="absolute mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 text-gray-700 overflow-hidden z-50">
              <a @click="lockedMenu=null; openMenu=null"  href="#klien" class="block px-4 py-2 hover:border-l-4 hover:border-blue-400">Klien</a>
              <a @click="lockedMenu=null; openMenu=null"  href="#berita" class="block px-4 py-2 hover:border-l-4 hover:border-blue-400">Berita</a>
            </div>
          </div>
          <a href="<?= $isHome ? '#kontak' : Url::to(['site/index']) . '#kontak' ?>" class="px-3 py-2 hover:text-blue-400">Kontak</a>          
        </nav>




        <button id="open-menu-button" class="lg:hidden text-2xl">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>


  <!-- Content -->
  <main class="">
      <?= $content ?>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-10 ">
    <div class="max-w-7xl mx-auto px-6 text-white grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
        <div>
        <h2 class="text-xl font-bold">Diginet Media</h2>
        <ul class="mt-2 text-gray-100 text-sm md:text-base">
          <li class=""></li>
            Information Technology Consultant • Software Developer • Networking • Training
        </ul>
        </div><div>
        </div>
        <div>
        <h2 class="text-lg font-semibold mb-4">Ikuti Kami</h2>
        <div class="flex gap-4 text-2xl text-gray-100">
            <a href="#" class="hover:text-blue-400"><i class="fab fa-facebook"></i></a>
            <a href="#" class="hover:text-blue-400"><i class="fab fa-instagram"></i></a>
            <a href="#" class="hover:text-blue-400"><i class="fab fa-linkedin"></i></a>
        </div>
        </div>
    </div>
    <div class="border-t border-white mt-8 pt-4 text-center text-xs md:text-sm text-gray-500">
        Copyright© 2002-2025 DIGINET MEDIA. All Rights Reserved
    </div>
  </footer>
</div>


<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<?php
$this->registerJs(<<<'JS'
  // Mobile menu
  const pageWrapper = document.getElementById('page-wrapper');
  const openMenuButton = document.getElementById('open-menu-button');
  const closeMenuButton = document.getElementById('close-menu-button');
  const mobileMenuPanel = document.getElementById('mobile-menu-panel');
  const menuOverlay = document.getElementById('menu-overlay');

  function openMenu() {
    mobileMenuPanel.classList.remove('-translate-x-full');
    menuOverlay.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }
  function closeMenu() {
    mobileMenuPanel.classList.add('-translate-x-full');
    menuOverlay.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }

  openMenuButton?.addEventListener('click', openMenu);
  closeMenuButton?.addEventListener('click', closeMenu);
  menuOverlay?.addEventListener('click', closeMenu);

  // Header 
const header = document.getElementById('main-header');
const logoHeader = document.getElementById('logo-header');

let lastScrollTop = 0;
const delta = 10;
const isHome = document.body.classList.contains('site-index');

function applyHeaderDefault() {
  header.classList.remove('bg-transparent', 'text-white');
  header.classList.add('bg-gray-50/90', 'text-gray-900', 'backdrop-blur', 'shadow');
  logoHeader.classList.add('scale-[1.2]', 'invert');
}

if (!isHome) {
  applyHeaderDefault();
}

function onScroll() {
  if (!isHome) return; 

  const st = window.scrollY;
  if (Math.abs(lastScrollTop - st) <= delta) return;

  if (st > lastScrollTop && st > 40) {
    header.classList.add('-translate-y-full');
  } else {
    header.classList.remove('-translate-y-full');
  }

  if (st > 40) {
    logoHeader.classList.add('rotate-[12deg]');
  } else {
    logoHeader.classList.remove('rotate-[12deg]');
  }
  if (st > 80) {
    header.classList.remove('bg-transparent', 'text-white');
    header.classList.add('bg-gray-50/90', 'text-gray-900', 'backdrop-blur', 'shadow');
    logoHeader.classList.add('scale-[1.2]', 'rotate-[12deg]', 'invert');
  } else {
    header.classList.add('bg-transparent', 'text-white');
    header.classList.remove('bg-gray-50/90', 'text-gray-900', 'backdrop-blur', 'shadow');
    logoHeader.classList.remove('scale-[1.2]', 'rotate-[12deg]', 'invert');
  }

  lastScrollTop = st <= 0 ? 0 : st;
}

document.addEventListener('scroll', onScroll);


  // Smooth anchor scroll 
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const id = a.getAttribute('href').slice(1);
      const el = document.getElementById(id);
      if (el) {
        e.preventDefault();
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
  
  // Infinite Scroll
  function debounce(func, wait) {
      let timeout;
      return function executedFunction(...args) {
          const later = () => {
              clearTimeout(timeout);
              func(...args);
          };
          clearTimeout(timeout);
          timeout = setTimeout(later, wait);
      };
  }

  const scroller = document.getElementById('client-scroller');
  const content = document.getElementById('scroller-content');
  let originalItemCount = 0;
  let scrollerAnimationId;

  const initializeInfiniteScroller = () => {
      if (!scroller || !content) return;

      if (originalItemCount === 0 && content.children.length > 0) {
          originalItemCount = content.children.length;
      } else if (originalItemCount === 0) {
          return;
      }
      while (content.children.length > originalItemCount) {
          content.removeChild(content.lastChild);
      }
      const originalItems = Array.from(content.children);
      originalItems.forEach(item => {
          const clone = item.cloneNode(true);
          content.appendChild(clone);
      });
      if (scrollerAnimationId) {
          cancelAnimationFrame(scrollerAnimationId);
      }

      const isScrollable = scroller.scrollWidth > scroller.clientWidth;
      if (!isScrollable) return;

      let isPaused = false;
      const scrollSpeed = 1.5; 

      const animateScroll = () => {
          if (!isPaused) {
              scroller.scrollLeft += scrollSpeed;
              if (scroller.scrollLeft >= scroller.scrollWidth / 2) {
                  scroller.scrollLeft = 0;
              }
          }
          scrollerAnimationId = requestAnimationFrame(animateScroll);
      };
      
      animateScroll();

      // Event listener untuk interaksi mouse
      scroller.onmouseenter = () => { isPaused = true; };
      scroller.onmouseleave = () => {
          const originalSetWidth = scroller.scrollWidth / 2;
          if (scroller.scrollLeft >= originalSetWidth) {
              scroller.scrollLeft -= originalSetWidth;
          }
          isPaused = false;
      };
  };

  // Instruksi Utama
  window.addEventListener('load', initializeInfiniteScroller);
  window.addEventListener('resize', debounce(initializeInfiniteScroller, 250));

JS);
?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
