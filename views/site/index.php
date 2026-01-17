<?php
use yii\helpers\Url;
use yii\helpers\Html;
$this->title = 'Diginet Media';
?>

<!-- Hero -->
<?php
$this->registerJsFile(
    'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js',
    ['depends' => [\yii\web\JqueryAsset::class], 'defer' => true]
);
?>
<?php
$this->registerCss(<<<CSS
.progress-bar-fill {
    transition: width 0.2s ease;
    animation: none;
}
@keyframes fillBar {
    from { width: 0%; }
    to { width: 100%; }
}
CSS);
?>

<section id="beranda" class="relative h-screen w-full overflow-hidden">
    <!-- Desktop Tabs -->
    <div class="absolute bottom-6 w-full flex justify-center flex-wrap gap-2 z-40 hidden sm:flex max-w-7xl left-1/2 -translate-x-1/2 px-4">
        <?php foreach ($services as $index => $service): ?>
            <div class="service-tab relative flex-grow min-w-[120px] max-w-[200px] text-left text-white" data-index="<?= $index ?>">
                <button class="title-desktop service-tab hover:text-white text-sm md:text-base lg:text-lg xl:text-xl text-white/50 px-2 md:px-4 py-1 md:py-2 transition-all duration-300 ease-in-out truncate"
                    data-slide="<?= $index ?>">
                    <?= $service['title'] ?>
                </button>
                <div class="mt-1 h-1 w-full bg-white/20 overflow-hidden rounded">
                    <span class="progress-bar-fill progress-bar-desktop block h-full bg-blue-600 transition-[width] duration-200 ease-linear" style="width: 0%;"></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Mobile Tabs -->
    <div class="absolute bottom-6 left-0 w-full px-2 sm:hidden z-40">
        <div class="tab-track flex w-full transition-transform duration-300 ease-in-out">
            <?php foreach ($services as $index => $service): ?>
                <div class="service-tab-wrapper relative flex flex-col basis-1/5 min-w-0 max-w-[30vw] cursor-pointer text-center px-1"
                    data-index="<?= $index ?>">
                    <button class="title-id opacity-0 service-tab text-white px-1 sm:px-2 py-1 sm:py-2 text-[10px] sm:text-xs md:text-sm lg:text-base w-full truncate whitespace-nowrap overflow-hidden transition-all duration-300 ease-in-out"
                        data-slide="<?= $index ?>">
                        <?= $service['title'] ?>
                    </button>
                    <div class="mt-1 h-1 w-full bg-white/20 overflow-hidden rounded">
                        <span class="progress-bar-fill progress-bar-mobile block h-full bg-blue-600 transition-[width] duration-300 ease-linear" style="width: 0%;"></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="swiper h-screen object-cover">
        <div class="swiper-wrapper h-screen object-cover">
            <?php foreach ($services as $service): ?>
                <div class="swiper-slide bg-cover bg-center bg-no-repeat h-screen w-screen relative flex items-center justify-center" style="background-image: url('<?= $service['image'] ?>');">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/30 z-10"></div>
                    <div class="flex flex-col gap-3 h-auto max-w-7xl justify-start w-full px-10 md:px-0">
                        <div class="text-white z-20 max-w-2xl md:text-left leading-tight text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl"><?= $service['title'] ?></div>
                        <div class="text-white/70 z-20 max-w-2xl md:text-left leading-relaxed text-sm sm:text-base md:text-lg lg:text-xl"><?= $service['description'] ?></div>
                        <div class="flex flex-row max-w-2xl gap-2 items-center">
                            <a href="#layanan" class="flex flex-row items-center justify-center px-4 py-2 group bg-blue-600 rounded-full text-white z-20 gap-1">
                                <span class="text-base">Selengkapnya</span>
                                <span class="text-base group-hover:ml-2 transition-all duration-300"><i class="fa-solid fa-arrow-right "></i></span>
                            </a>
                            <a href="#kontak" class="text-nowrap flex flex-row items-center justify-center px-4 py-2 group border-2 border-blue-600 rounded-full text-white z-20 gap-1 hover:backdrop-blur-sm transition-all duration-300">
                                <span class="text-base">Hubungi Kami</span>
                                <span class="text-base group-hover:ml-2 transition-all duration-300"><i class="fa-solid fa-arrow-right "></i></span>
                            </a>
                        </div>
                    </div>
                    <div class=""></div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Pagination Dot optional -->
        <!-- <div class="swiper-pagination z-30"></div> -->
    </div>
</section>

<!-- Tentang -->
<section id="tentang" class="relative py-28 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col gap-28">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="space-y-6">
        <h2 class="text-5xl text-gray-900 leading-tight">
          Tentang Kami
        </h2>
        <p class="text-lg text-gray-600 max-w-lg">
          Kami adalah konsultan TI yang membantu bisnis mengadopsi teknologi secara efektif: perencanaan, pengembangan software kustom, implementasi jaringan, hingga pelatihan.
        </p>
        <div class="grid sm:grid-cols-2 gap-6 pt-6">
          <div class="bg-white rounded-2xl border border-gray-200 p-6 hover:border-blue-400 hover:shadow-md transition">
            <h3 class=" text-blue-600 text-lg">Berpengalaman</h3>
            <p class="text-gray-600 text-sm mt-2">Tim dengan jam terbang tinggi di berbagai sektor.</p>
          </div>
          <div class="bg-white rounded-2xl border border-gray-200 p-6 hover:border-blue-400 hover:shadow-md transition">
            <h3 class=" text-blue-600 text-lg">End-to-end</h3>
            <p class="text-gray-600 text-sm mt-2">Dari konsultasi hingga deployment &amp; maintenance.</p>
          </div>
        </div>
      </div>
      <div class="relative flex w-full justify-center invert h-full opacity-25">
        <img src="<?= Url::to('@web/assets/img/favicon.png') ?>" loading="lazy" decoding="async" alt="Tentang Kami" class="hidden lg:block">
      </div>
    </div>
    <div class="grid lg:grid-cols-3 gap-10 items-stretch">
      <div class="relative rounded-3xl overflow-hidden shadow-md border border-gray-200 group">
        <img src="<?= Url::to('@web/assets/img/ged3.png') ?>" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Gedung">
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
        <span class="absolute bottom-4 left-4 text-white  text-lg">Kantor Kami</span>
      </div>
      <div class="bg-white border border-gray-200 rounded-3xl p-10 shadow-md flex flex-col ">
        <h3 class="text-2xl mb-4">Visi</h3>
        <p class="leading-relaxed text-gray-700">
          Diginet Media menjadi salah satu perusahaan Konsultan spesialis Teknologi Informasi (TI) yang terdepan dan terpercaya.
        </p>
      </div>
      <div class="bg-white border border-gray-200 rounded-3xl p-10 shadow-md flex flex-col ">
        <h3 class="text-2xl mb-4">Misi</h3>
        <ul class="space-y-4 text-gray-700">
          <li class="flex items-start gap-3">
            <span class="w-7 h-7 flex items-center justify-center rounded-full bg-blue-100 text-sm">1</span>
            <span>Menyediakan Produk yang bermutu dengan jaminan yang dapat diandalkan.</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="w-7 h-7 flex items-center justify-center rounded-full bg-blue-100 text-sm">2</span>
            <span>Memberikan perhatian dan layanan terbaik kepada setiap klien kami.</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="w-7 h-7 flex items-center justify-center rounded-full bg-blue-100 text-sm">3</span>
            <span>Pemahaman akan pangsa pasar dan selalu memperhitungkan peluang untuk masuk ke pasar potensial.</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Layanan -->
<section id="layanan" class="relative py-28 bg-gray-100 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-4xl md:text-5xl text-gray-900">Layanan Kami</h2>
            <p class="mt-4 text-gray-600 text-lg">Solusi digital end-to-end untuk mendukung pertumbuhan bisnis anda.</p>
        </div>
        <div class="mt-20 grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php
            $items = [
                [
                    'icon'  => 'fa-laptop-code',
                    'title' => 'Web Desain',
                    'desc'  => 'Bangun website modern, responsif, dan cepat untuk meningkatkan citra & performa bisnis Anda.',
                    'url'   => ['details/web-desain'],
                    'color' => 'text-sky-400'
                ],
                [
                    'icon'  => 'fa-network-wired',
                    'title' => 'Networking',
                    'desc'  => 'Optimalkan jaringan, domain, dan hosting dengan infrastruktur yang aman & andal.',
                    'url'   => ['details/networking'],
                    'color' => 'text-emerald-400'
                ],
                [
                    'icon'  => 'fa-briefcase',
                    'title' => 'Corporate',
                    'desc'  => 'Kembangkan sistem korporasi yang efisien dan profesional untuk mendukung produktivitas perusahaan.',
                    'url'   => ['details/corporate'],
                    'color' => 'text-amber-500'
                ],
                [
                    'icon'  => 'fa-building',
                    'title' => 'E-Government',
                    'desc'  => 'Wujudkan pelayanan publik berbasis digital yang lebih transparan, efektif, dan mudah diakses.',
                    'url'   => ['details/egov'],
                    'color' => 'text-rose-500'
                ],
                [
                    'icon'  => 'fa-diagram-project',
                    'title' => 'System Integration',
                    'desc'  => 'Sambungkan berbagai aplikasi & layanan agar bekerja selaras, meningkatkan efisiensi kerja.',
                    'url'   => ['details/integration'],
                    'color' => 'text-indigo-400'
                ],
                [
                    'icon'  => 'fa-mobile-screen',
                    'title' => 'Mobile App',
                    'desc'  => 'Ciptakan aplikasi mobile yang intuitif, cepat, dan siap mendukung pertumbuhan bisnis Anda.',
                    'url'   => ['details/mobile-app'],
                    'color' => 'text-orange-500'
                ],
            ];
            foreach ($items as $it): ?>
                <a href="<?= Url::to($it['url']) ?>" class="block relative group overflow-hidden rounded-3xl shadow-xl">
                    <div class="relative min-h-72 bg-white/80 backdrop-blur-xl border border-blue-100 rounded-3xl p-10 ">
                        <div class="w-full h-full md:w-14 md:h-14 aspect-square md:w-14 md:h-14 flex items-center justify-center rounded-2xl bg-gradient-to-tr from-blue-600 to-blue-400 text-8xl md:text-xl text-teal-400">
                            <i class="fa-solid <?= $it['icon'] ?> <?= $it['color'] ?> text-8xl md:text-xl"></i>
                        </div>
                        <h3 class="mt-6 text-xl text-gray-900 "><?= $it['title'] ?></h3>
                        <p class="mt-3 text-gray-600 leading-relaxed text-sm"><?= $it['desc'] ?></p>
                    </div>
                    <div class="absolute inset-0 flex flex-col items-stretch justify-center bg-gray-800/90 backdrop-blur text-white text-lg  rounded-3xl translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                        <div class="h-full text-center pt-10 items-center">
                            <i class="fa-solid <?= $it['icon'] ?> <?= $it['color'] ?> text-4xl"></i>
                            <h3 class="h-full"><?= $it['title'] ?></h3>
                        </div>
                        <div class="h-full flex items-end justify-center">
                            <span class="mb-6">Learn More <i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Program (Magang & Kunjungan) -->
<section id="program" class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <h2 class="text-4xl md:text-5xl text-gray-800 mb-4">Program</h2>
            <p class="text-lg text-gray-600">Inisiatif kami untuk edukasi & kolaborasi industri</p>
        </div>
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 ">
            <!-- Program Internship -->
            <div class="relative bg-cover bg-center rounded-2xl shadow-xl overflow-hidden group/card "
                style="background-image: url('<?= Url::to('@web/assets/img/intern.webp') ?>');">
                <div class="absolute inset-0 bg-black/70 transition duration-500"></div>
                <div class="relative z-10 flex flex-col justify-end h-72 p-6">
                    <h3 class="text-2xl mb-3 text-white">Program Internship</h3>
                    <p class="text-sm text-slate-200 mb-5">Belajar langsung dalam dunia IT & software development.</p>
                    <a href="<?= Url::to(['form/form-magang']) ?>" 
                        class="inline-flex group/a items-center justify-center gap-2 px-4 py-2 rounded-full border-white border-1 hover:bg-white text-white hover:text-gray-900 shadow transition-all">
                            <span class="group-hover/a:text-gray-900">Daftar Sekarang</span>
                            <i class="group-hover/a:ml-2 transition-all duration-300 group-hover/a:text-gray-900 fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <!-- Jadwalkan Kunjungan  ---->
            <div class="relative bg-cover bg-center rounded-2xl shadow-lg overflow-hidden group/card"
                style="background-image: url('<?= Url::to('@web/assets/img/kantor.webp') ?>');">
                <div class="absolute inset-0 bg-black/70 transition duration-500"></div>
                <div class="relative z-10 flex flex-col justify-end h-72 p-6">
                    <h3 class="text-2xl mb-3 text-white">Jadwalkan Kunjungan</h3>
                    <p class="text-sm text-slate-200 mb-5">Diskusikan kebutuhan Anda langsung di kantor Diginet Media.</p>
                    <a href="<?= Url::to(['form/form-kunjungan-kantor']) ?>" 
                        class="inline-flex group/a items-center justify-center gap-2 px-4 py-2 rounded-full border-white border-1 hover:bg-white text-white hover:text-gray-900 shadow transition-all">
                        <span class="group-hover/a:text-gray-900">Ajukan Kunjungan</span>
                        <i class="group-hover/a:ml-2 transition-all duration-300 group-hover/a:text-gray-900 fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Berita -->
<section id="berita" class="relative py-28 bg-gray-100 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-4xl text-gray-900">
                Berita Terkini
            </h2>
            <p class="mt-4 text-gray-600 text-lg">Artikel dan kabar terbaru dari kami.</p>
        </div>
        <div class="mt-20 grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach ($newsPosts as $post): ?>
            <a href="<?= Url::to(['site/berita-detail', 'id' => $post->id]) ?>" 
                class="block relative group overflow-hidden rounded-3xl shadow-xl">
                <div class="relative min-h-[450px] bg-white/80 backdrop-blur-xl border border-blue-100 rounded-3xl shadow-sm hover:shadow-xl flex flex-col">
                    <div class="relative w-full aspect-video overflow-hidden rounded-t-3xl">
                        <img src="https://picsum.photos/seed/news<?= $post->id ?>/800/450" 
                            alt="<?= htmlspecialchars($post->title) ?>" 
                            loading="lazy" decoding="async"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg text-gray-900 ">
                            <?= htmlspecialchars($post->title) ?>
                        </h3>
                        <p class="mt-2 text-sm text-gray-600 line-clamp-3">
                            <?= htmlspecialchars(substr($post->body, 0, 120)) ?>...
                        </p>
                    </div>
                </div>
                <div class="absolute flex flex-col inset-0 items-stretch justify-center bg-gray-800/90 backdrop-blur text-white text-lg  rounded-3xl translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="text-xl text-white p-4 line-clamp-3 text-center">
                        <?= htmlspecialchars(substr($post->title, 0, 50)) ?>
                    </h3>
                    <p class="p-4 text-sm text-white/70 line-clamp-3 h-full text-center">
                        <?= htmlspecialchars(substr($post->body, 0, 120)) ?>...
                    </p>
                    <div class="flex items-end justify-center">
                        <span class="mb-6 ">Selengkapnya <i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="mt-16 flex justify-center">
            <nav class="inline-flex items-center space-x-1 sm:space-x-2 text-sm sm:text-base">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?>#berita" 
                    class="px-2 py-1 sm:px-4 sm:py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-blue-600 hover:text-white transition">
                    « Prev
                    </a>
                <?php endif; ?>
                <?php
                $showPages = 2; 
                $startPage = max(1, $currentPage - $showPages);
                $endPage   = min($totalPages, $currentPage + $showPages);
                if ($startPage > 1) {
                    echo '<a href="?page=1#berita" class="px-2 py-1 sm:px-4 sm:py-2 rounded-lg border border-slate-200 ' 
                        . ($currentPage == 1 ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100') 
                        . '">1</a>';
                    if ($startPage > 2) echo '<span class="px-2 sm:px-3 py-1 sm:py-2">...</span>';
                }
                for ($i = $startPage; $i <= $endPage; $i++) {
                    echo '<a href="?page=' . $i . '#berita" class="px-2 py-1 sm:px-4 sm:py-2 rounded-lg border border-slate-200 ' 
                        . ($i == $currentPage ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100') 
                        . '">' . $i . '</a>';
                }
                if ($endPage < $totalPages) {
                    if ($endPage < $totalPages - 1) echo '<span class="px-2 sm:px-3 py-1 sm:py-2">...</span>';
                    echo '<a href="?page=' . $totalPages . '#berita" class="px-2 py-1 sm:px-4 sm:py-2 rounded-lg border border-slate-200 ' 
                        . ($currentPage == $totalPages ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100') 
                        . '">' . $totalPages . '</a>';
                }
                ?>
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>" 
                    class="px-2 py-1 sm:px-4 sm:py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-blue-600 hover:text-white transition">
                    Next »
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</section>

<!-- Klien -->
<section id="klien" class="bg-gray-50 py-12 md:py-16 antialiased">
    <div class="container mx-auto px-4">
        <h2 class="text-center text-2xl md:text-3xl mb-4 md:mb-6 text-gray-900">
            Klien Kami
        </h2>
        <p class="text-center text-sm md:text-base text-gray-600 mb-8 md:mb-12">
            Dipercaya oleh klien dari seluruh pelosok Indonesia.
        </p>
        <div id="client-scroller" class="w-full overflow-x-auto 
            [mask-image:_linear-gradient(to_right,transparent_0,_black_32px,_black_calc(100%-32px),transparent_100%)] 
            md:[mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]">
            <div id="scroller-content" class="flex whitespace-nowrap">
                <?php foreach ($clients as $client): ?>
                <div class="mx-2 md:mx-4 flex-shrink-0 py-4 md:py-10 w-[160px] md:w-[280px]">
                    <div class="bg-white border border-gray-200 rounded-xl p-3 md:p-6 flex flex-col items-center h-full transition duration-300 hover:border-blue-400 hover:shadow-lg hover:-translate-y-2">
                        <img src="<?= Html::encode($client['logo']) ?>" 
                            loading="lazy" decoding="async"
                            alt="<?= Html::encode($client['nama']) ?> Logo" 
                            class="h-12 md:h-20 object-contain mb-3 md:mb-5">
                        <h3 class="text-base md:text-xl  text-gray-800 text-center mb-2 md:mb-4">
                            <?= Html::encode($client['nama']) ?>
                        </h3>
                        <div class="flex justify-center gap-2 md:gap-5 text-base md:text-xl mt-auto">
                            <a href="<?= Html::encode($client['sosmed']['facebook'] ?? '#') ?>" class="text-gray-400 hover:text-blue-600" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="<?= Html::encode($client['sosmed']['instagram'] ?? '#') ?>" class="text-gray-400 hover:text-blue-600" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="<?= Html::encode($client['sosmed']['twitter'] ?? '#') ?>" class="text-gray-400 hover:text-blue-600" target="_blank"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Kantor Kami -->
<section id="kantor" class="relative py-24 bg-gray-900 overflow-hidden bg-cover bg-center" style="background-image:url('<?= Url::to('@web/assets/img/kantor-1.webp') ?>')">
    <div class="absolute inset-0 bg-gradient-to-r from-gray-900/60 to-gray-900/40"></div>
    <div class="relative max-w-7xl mx-auto px-6 lg:px-12">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-4xl lg:text-5xl text-white">Kantor Kami</h2>
            <p class="mt-4 text-gray-300 text-lg">Temukan kami di berbagai wilayah strategis di Indonesia</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:border-blue-400/50 shadow-lg hover:shadow-blue-600/20 transition relative min-h-72">
                <h3 class="text-xl text-white mb-4">Yogyakarta<br><span class="text-blue-400">Kantor Pusat</span></h3>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                Jl. Ring Road Utara, Mraen No.108 RT 04 RW 10, Sendangadi, Mlati, Sleman, Yogyakarta
                </p>
                <a href="https://maps.app.goo.gl/vL5aybffXCfK5t4x9" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-600 text-white text-sm shadow-md transition absolute bottom-5 left-5">
                <i class="fa-solid fa-map-location-dot"></i> Lihat di Maps
                </a>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:border-blue-400/50 shadow-lg hover:shadow-blue-600/20 transition relative min-h-72">
                <h3 class="text-xl text-white mb-4">Sumatera Selatan</h3>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                    Perumahan VBS Blok C7 No.11, Kayu Ara, Sekayu, Kabupaten Musi Banyuasin
                </p>
                <a href="https://maps.app.goo.gl/PiTAaCUtzzRDqsRBA" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-600 text-white text-sm shadow-md transition absolute bottom-5 left-5">
                <i class="fa-solid fa-map-location-dot"></i> Lihat di Maps
                </a>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:border-blue-400/50 shadow-lg hover:shadow-blue-600/20 transition relative min-h-72">
                <h3 class="text-xl text-white mb-4">Sumatera Utara</h3>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                    Deli Serdang, Sumatera Utara
                </p>
                <a href="https://maps.app.goo.gl/EhMHcUCAWu6cAWyL9" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-600 text-white text-sm shadow-md transition absolute bottom-5 left-5">
                <i class="fa-solid fa-map-location-dot"></i> Lihat di Maps
                </a>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:border-blue-400/50 shadow-lg hover:shadow-blue-600/20 transition relative min-h-72">
                <h3 class="text-xl text-white mb-4">Kalimantan Selatan</h3>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                    Sungai Sipai, Kabupaten Banjar, Kalimantan Selatan
                </p>
                <a href="https://maps.app.goo.gl/ry14AtmtqkuzNc988" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-600 text-white text-sm shadow-md transition absolute bottom-5 left-5">
                <i class="fa-solid fa-map-location-dot"></i> Lihat di Maps
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Penawaran Khusus (Katalog & Demo) -->
<section id="penawaran" class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <h2 class="text-4xl md:text-5xl text-gray-800 mb-4">Penawaran Khusus</h2>
            <p class="text-lg text-gray-600">Kesempatan terbatas & layanan tambahan untuk Anda</p>
        </div>
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2  ">
            <!-- Katalog -->
            <div class="relative bg-cover bg-center rounded-2xl shadow-lg overflow-hidden group/card"
                style="background-image: url('<?= Url::to('@web/assets/img/katalog.webp') ?>');">
                <div class="absolute inset-0 bg-black/70 transition duration-500"></div>
                <div class="relative z-10 flex flex-col justify-end h-72 p-6">
                    <h3 class="text-2xl mb-3 text-white">Jelajahi Katalog</h3>
                    <p class="text-sm text-slate-200 mb-5">Temukan informasi lengkap tentang produk & solusi kami.</p>
                    <a href="<?= Url::to(['form/form-katalog']) ?>" 
                        class="inline-flex group/a items-center justify-center gap-2 px-4 py-2 rounded-full border-white border-1 hover:bg-white text-white hover:text-gray-900 shadow transition-all">
                        <span class="group-hover/a:text-gray-900">Minta Katalog</span>
                        <i class="group-hover/a:ml-2 transition-all duration-300 group-hover/a:text-gray-900 fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Demo Project -->
            <div class="relative bg-cover bg-center rounded-2xl shadow-lg overflow-hidden group/card"
                style="background-image: url('<?= Url::to('@web/assets/img/demo.webp') ?>');">
                <div class="absolute inset-0 bg-black/70 transition duration-500"></div>
                <div class="relative z-10 flex flex-col justify-end h-72 p-6">
                    <h3 class="text-2xl mb-3 text-white">Demo Project</h3>
                    <p class="text-sm text-slate-200 mb-5">Simulasi solusi kami sesuai kebutuhan Anda.</p>
                    <a href="<?= Url::to(['form/form-demo-project']) ?>" 
                        class="inline-flex group/a items-center justify-center gap-2 px-4 py-2 rounded-full border-white border-1 hover:bg-white text-white hover:text-gray-900 shadow transition-all">
                        <span class="group-hover/a:text-gray-900">Minta Demo</span>
                        <i class="group-hover/a:ml-2 transition-all duration-300 group-hover/a:text-gray-900 fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kontak -->
<section id="kontak" class="relative pb-24 pt-32 bg-gray-100 ">
  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-start">
    <!-- INFORMASI KONTAK -->
    <div class="space-y-8">
      <h2 class="text-3xl text-slate-800">Kontak Kami</h2>
      <p class="text-slate-500 leading-relaxed text-sm">
        Ada kebutuhan atau pertanyaan? Silakan tinggalkan pesan atau hubungi langsung tim kami melalui kontak berikut.
      </p>
      <ul class="space-y-6 text-slate-700 text-sm">
        <li class="flex items-start gap-4">
          <i class="fa-solid fa-phone text-blue-600 mt-1 w-5 text-center"></i>
          <div class="flex flex-col">
            <a href="tel:+62274623404" class="hover:text-blue-600">+62 274 623404</a>
            <a href="tel:+62274623515" class="hover:text-blue-600">+62 274 623515</a>
          </div>
        </li>
        <li class="flex items-start gap-4">
          <i class="fa-solid fa-mobile-screen-button text-blue-600 mt-1 w-5 text-center"></i>
          <div class="flex flex-col">
            <a href="https://wa.me/6281328168167" target="_blank" class="hover:text-blue-600">
              +62 813-2816-8167 (Santoso)
            </a>
            <a href="https://wa.me/6281227008168" target="_blank" class="hover:text-blue-600">
              +62 812-2700-8168 (Herman)
            </a>
          </div>
        </li>
      </ul>
    </div>
    <!-- FORM KONTAK -->
    <div class="bg-white rounded-2xl shadow-xl p-8 relative z-10 w-full max-w-lg mx-auto">
      <h3 class="text-2xl text-slate-800 mb-4">Formulir Pesan</h3>
      <p class="text-slate-500 mb-8 leading-relaxed text-sm">
        Lengkapi form berikut dan tim kami akan segera menghubungi Anda.
      </p>
      <form action="/submit-kontak" method="POST" class="space-y-6 text-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
          <div>
            <label class="block text-slate-700 mb-2">Nama</label>
            <input type="text" name="nama" required
              class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-600 outline-none transition"/>
          </div>
          <div>
            <label class="block text-slate-700 mb-2">Email</label>
            <input type="email" name="email" required
              class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-600 outline-none transition"/>
          </div>
        </div>
        <div>
          <label class="block text-slate-700 mb-2">Subjek</label>
          <input type="text" name="subjek"
            class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-600 outline-none transition"/>
        </div>
        <div>
          <label class="block text-slate-700 mb-2">Pesan</label>
          <textarea name="pesan" rows="4"
            class="w-full border border-slate-300 rounded-lg px-4 py-2.5 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-600 outline-none transition"></textarea>
        </div>
        <button type="submit"
          class="w-full px-6 py-3 rounded-full bg-blue-600 text-white  hover:bg-blue-600 shadow-md hover:shadow-lg transition">
          Kirim Pesan <i class="fa-solid fa-paper-plane ml-2"></i>
        </button>
      </form>
    </div>
  </div>
</section>

<?php
$this->registerJs(<<<'JS'
const swiper = new Swiper('.swiper', {
    loop: true,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    effect: 'fade',
    fadeEffect: {
        crossFade: true
    },
    speed: 1500,
    on: {
        slideChangeTransitionStart: function () {
            const index = swiper.realIndex;
            // Reset semua progress bar (mobile + desktop)
            document.querySelectorAll('.progress-bar-fill, .progress-bar-mobile, .progress-bar-desktop').forEach(bar => {
                bar.style.transition = 'none';
                bar.style.width = '0%';
                void bar.offsetWidth; // force repaint
            });
            // Ambil progress bar sesuai index
            const currentMobile = document.querySelector(`.service-tab-wrapper[data-index="${index}"] .progress-bar-mobile`);
            const currentDesktop = document.querySelector(`.service-tab[data-index="${index}"] .progress-bar-desktop`);
            [currentMobile, currentDesktop].forEach(bar => {
                if (bar) {
                    bar.style.transition = 'width 5s linear';
                    bar.style.width = '100%';
                }
            });
            // Mobile Tab animasi
            const tabWrappersMobile = document.querySelectorAll('.service-tab-wrapper[data-index]');
            tabWrappersMobile.forEach((tab, i) => {
                const titleBtn = tab.querySelector('.title-id');
                if (i === index) {
                    tab.classList.add('basis-3/5');
                    tab.classList.remove('basis-1/5');
                    titleBtn?.classList.remove('opacity-0', 'scale-90');
                    titleBtn?.classList.add('opacity-100', 'scale-100');
                } else {
                    tab.classList.add('basis-1/5');
                    tab.classList.remove('basis-3/5');
                    titleBtn?.classList.add('opacity-0', 'scale-90');
                    titleBtn?.classList.remove('opacity-100', 'scale-100');
                }
            });
            // Desktop Tab animasi
            const tabWrappersDesktop = document.querySelectorAll('.service-tab[data-index]');
            tabWrappersDesktop.forEach((tab, i) => {
                const titleBtn = tab.querySelector('.title-desktop');
                if (i === index) {
                    titleBtn?.classList.remove('text-white/50');
                    titleBtn?.classList.add('text-white', '-translate-y-[10px]', 'text-xl');
                } else {
                    titleBtn?.classList.add('text-white/50');
                    titleBtn?.classList.remove('text-white', '-translate-y-[10px]', 'text-xl');
                }
            });
        }
    }
});

document.querySelectorAll('.title-desktop').forEach((btn) => {
    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        swiper.slideToLoop(parseInt(this.dataset.slide), 0);
        swiper.autoplay.start();
    });
});
document.querySelectorAll('.service-tab-wrapper').forEach((wrapper) => {
    wrapper.addEventListener('click', function () {
        swiper.slideToLoop(parseInt(this.dataset.index), 0);
        swiper.autoplay.start();
    });
});
swiper.emit('slideChangeTransitionStart');
JS);
?>
