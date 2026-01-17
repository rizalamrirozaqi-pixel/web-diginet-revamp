<?php
use yii\helpers\Url;
use yii\helpers\Html;
$this->title = 'Diginet Media';
?>


<!-- Hero -->
<?php
$this->registerCssFile('https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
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
                <span class="progress-bar-fill progress-bar-desktop block h-full bg-emerald-400 transition-[width] duration-200 ease-linear" style="width: 0%;"></span>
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

                <!-- Tombol -->
                <button class="title-id opacity-0 service-tab text-white px-1 sm:px-2 py-1 sm:py-2 text-[10px] sm:text-xs md:text-sm lg:text-base w-full truncate whitespace-nowrap overflow-hidden transition-all duration-300 ease-in-out"
                    data-slide="<?= $index ?>">
                    <?= $service['title'] ?>
                </button>

                <!-- Progress bar -->
                <div class="mt-1 h-1 w-full bg-white/20 overflow-hidden rounded">
                    <span class="progress-bar-fill progress-bar-mobile block h-full bg-emerald-400 transition-[width] duration-300 ease-linear" style="width: 0%;"></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>


    <div class="swiper h-screen object-cover">
        <div class="swiper-wrapper h-screen object-cover">
            <?php foreach ($services as $service): ?>
                <div class="swiper-slide bg-cover bg-center bg-no-repeat h-screen w-screen relative flex items-center justify-center" style="background-image: url('<?= $service['image'] ?>');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-black/40 z-10"></div>
                    <div class="flex flex-col gap-3 h-auto max-w-7xl justify-start w-full px-10 md:px-0">
                        <div class="text-white font-bold z-20 max-w-2xl md:text-left leading-tight text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl"><?= $service['title'] ?></div>
                        <div class="text-white/70 z-20 max-w-2xl md:text-left leading-relaxed text-sm sm:text-base md:text-lg lg:text-xl"><?= $service['description'] ?></div>
                        <div class="flex flex-row max-w-2xl gap-2 items-center">
                            <a href="#layanan" class="flex flex-row items-center justify-center px-4 py-2 group bg-emerald-600 rounded-full text-white z-20 gap-1">
                                <span class="text-base">Selengkapnya</span>
                                <span class="text-base group-hover:ml-2 transition-all duration-300"><i class="fa-solid fa-arrow-right "></i></span>
                            </a>
                            <a href="#kontak" class="text-nowrap flex flex-row items-center justify-center px-4 py-2 group border-2 border-emerald-600 rounded-full text-white z-20 gap-1 hover:backdrop-blur-sm transition-all duration-300">
                                <span class="text-base">Hubungi Kami</span>
                                <span class="text-base group-hover:ml-2 transition-all duration-300"><i class="fa-solid fa-arrow-right "></i></span>
                            </a>
                        </div>
                    </div>
                    <div class=""></div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination Dot -->
        <!-- <div class="swiper-pagination z-30"></div> -->
    </div>
</section>

<!-- Tentang -->
<section id="tentang" class="relative py-28 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col gap-28">
    <!-- Bagian atas -->
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="space-y-6">
        <h2 class="text-5xl font-extrabold text-gray-900 leading-tight">
          Tentang <span class="text-emerald-600">Kami</span>
        </h2>
        <p class="text-lg text-gray-600 max-w-lg">
          Kami adalah konsultan TI yang membantu bisnis mengadopsi teknologi secara efektif: perencanaan, pengembangan software kustom, implementasi jaringan, hingga pelatihan.
        </p>

        <div class="grid sm:grid-cols-2 gap-6 pt-6">
          <div class="bg-white rounded-2xl border border-gray-200 p-6 hover:border-emerald-400 hover:shadow-md transition">
            <h3 class="font-semibold text-emerald-600 text-lg">Berpengalaman</h3>
            <p class="text-gray-600 text-sm mt-2">Tim dengan jam terbang tinggi di berbagai sektor.</p>
          </div>
          <div class="bg-white rounded-2xl border border-gray-200 p-6 hover:border-emerald-400 hover:shadow-md transition">
            <h3 class="font-semibold text-emerald-600 text-lg">End-to-end</h3>
            <p class="text-gray-600 text-sm mt-2">Dari konsultasi hingga deployment &amp; maintenance.</p>
          </div>
        </div>
      </div>

      <div class="relative">
        <img src="<?= Url::to('@web/assets/img/it-consultant.png') ?>" alt="Tentang Kami" class="hidden lg:block">
      </div>
    </div>

    <!-- Bagian bawah -->
    <div class="grid lg:grid-cols-3 gap-10 items-stretch">
      <div class="relative rounded-3xl overflow-hidden shadow-md border border-gray-200 group">
        <img src="<?= Url::to('@web/assets/img/ged3.png') ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Gedung">
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
        <span class="absolute bottom-4 left-4 text-white font-semibold text-lg">Kantor Kami</span>
      </div>

      <div class="bg-white border border-gray-200 rounded-3xl p-10 shadow-md flex flex-col justify-center">
        <h3 class="text-2xl font-bold text-emerald-600 mb-4">Visi</h3>
        <p class="leading-relaxed text-gray-700">
          Diginet Media menjadi salah satu perusahaan Konsultan spesialis Teknologi Informasi (TI) yang terdepan dan terpercaya.
        </p>
      </div>

      <div class="bg-white border border-gray-200 rounded-3xl p-10 shadow-md flex flex-col justify-center">
        <h3 class="text-2xl font-bold text-emerald-600 mb-4">Misi</h3>
        <ul class="space-y-4 text-gray-700">
          <li class="flex items-start gap-3">
            <span class="w-7 h-7 flex items-center justify-center rounded-full bg-emerald-100 text-emerald-600 font-bold text-sm">1</span>
            <span>Menyediakan Produk yang bermutu dengan jaminan yang dapat diandalkan.</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="w-7 h-7 flex items-center justify-center rounded-full bg-emerald-100 text-emerald-600 font-bold text-sm">2</span>
            <span>Memberikan perhatian dan layanan terbaik kepada setiap klien kami.</span>
          </li>
          <li class="flex items-start gap-3">
            <span class="w-7 h-7 flex items-center justify-center rounded-full bg-emerald-100 text-emerald-600 font-bold text-sm">3</span>
            <span>Pemahaman akan pangsa pasar dan selalu memperhitungkan peluang untuk masuk ke pasar potensial.</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Layanan -->
<section id="layanan" class="relative py-28 bg-gray-50 overflow-hidden">

    <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-4xl font-extrabold text-gray-900">Layanan Kami</h2>
            <p class="mt-4 text-gray-600 text-lg">Solusi digital end-to-end untuk mendukung pertumbuhan bisnis anda.</p>
        </div>

        <div class="mt-20 grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php
            $items = [
                ['icon' => 'fa-laptop-code', 'title' => 'Web Desain', 'desc' => 'Website modern, cepat, dan responsif...', 'url' => ['details/web-desain-detail']],
                ['icon' => 'fa-network-wired', 'title' => 'Networking', 'desc' => 'Layanan domain, hosting, server...', 'url' => ['details/networking-detail']],
                ['icon' => 'fa-briefcase', 'title' => 'Corporate Solutions', 'desc' => 'Sistem korporasi dan enterprise...', 'url' => ['details/corporate-detail']],
                ['icon' => 'fa-building', 'title' => 'E-Government', 'desc' => 'Sistem digital pemerintahan...', 'url' => ['details/egov-detail']],
                ['icon' => 'fa-diagram-project', 'title' => 'System Integration', 'desc' => 'Integrasi berbagai sistem...', 'url' => ['details/system-integration-detail']],
                ['icon' => 'fa-mobile-screen', 'title' => 'Mobile Application', 'desc' => 'Aplikasi mobile untuk e-Presensi...', 'url' => ['details/mobile-app-detail']],
            ];

            foreach ($items as $it): ?>
                <a href="<?= Url::to($it['url']) ?>" class="block relative group overflow-hidden rounded-3xl">
                    <div class="relative bg-white/80 backdrop-blur-xl border border-emerald-100 rounded-3xl p-10 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-500">
                        <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-gradient-to-tr from-emerald-500 to-emerald-400 text-white text-xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid <?= $it['icon'] ?>"></i>
                        </div>

                        <h3 class="mt-6 text-xl font-bold text-gray-900 group-hover:text-emerald-600 transition-colors duration-300"><?= $it['title'] ?></h3>
                        <p class="mt-3 text-gray-600 leading-relaxed text-sm"><?= $it['desc'] ?></p>

                        <div class="absolute -bottom-1 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400/0 via-emerald-400 to-emerald-400/0 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-center"></div>
                    </div>

                    <div class="absolute inset-0 flex items-end justify-center bg-gray-800/80 text-white text-lg font-semibold rounded-3xl translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                        <span class="mb-6">Learn More <i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<!-- Kantor Kami -->
<section id="kantor" class="relative py-24 bg-gray-900 overflow-hidden">
    <div class="absolute inset-0">
        <img src="<?= Url::to('@web/assets/img/ged-3.png') ?>" 
            alt="Kantor Background" 
            class="w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900/90 via-gray-900/70 to-gray-900/90"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-12">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-white">Kantor Kami</h2>
            <p class="mt-4 text-gray-300 text-lg">Temukan kami di berbagai wilayah strategis di Indonesia</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:border-emerald-400/50 shadow-lg hover:shadow-emerald-500/20 transition">
                <h3 class="text-xl font-bold text-white mb-4">Yogyakarta<br><span class="text-emerald-400">Kantor Pusat</span></h3>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                Jl. Ring Road Utara, Mraen No.108 RT 04 RW 10, Sendangadi, Mlati, Sleman, Yogyakarta
                </p>
                <a href="https://maps.app.goo.gl/vL5aybffXCfK5t4x9" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-medium text-sm shadow-md transition">
                <i class="fa-solid fa-map-location-dot"></i> Lihat di Maps
                </a>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:border-emerald-400/50 shadow-lg hover:shadow-emerald-500/20 transition">
                <h3 class="text-xl font-bold text-white mb-4">Sumatera Selatan</h3>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                    Perumahan VBS Blok C7 No.11, Kayu Ara, Sekayu, Kabupaten Musi Banyuasin
                </p>
                <a href="https://maps.app.goo.gl/PiTAaCUtzzRDqsRBA" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-medium text-sm shadow-md transition">
                <i class="fa-solid fa-map-location-dot"></i> Lihat di Maps
                </a>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:border-emerald-400/50 shadow-lg hover:shadow-emerald-500/20 transition">
                <h3 class="text-xl font-bold text-white mb-4">Sumatera Utara</h3>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                    Deli Serdang, Sumatera Utara
                </p>
                <a href="https://maps.app.goo.gl/EhMHcUCAWu6cAWyL9" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-medium text-sm shadow-md transition">
                <i class="fa-solid fa-map-location-dot"></i> Lihat di Maps
                </a>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/10 hover:border-emerald-400/50 shadow-lg hover:shadow-emerald-500/20 transition">
                <h3 class="text-xl font-bold text-white mb-4">Kalimantan Selatan</h3>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                    Sungai Sipai, Kabupaten Banjar, Kalimantan Selatan
                </p>
                <a href="https://maps.app.goo.gl/ry14AtmtqkuzNc988" 
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-medium text-sm shadow-md transition">
                <i class="fa-solid fa-map-location-dot"></i> Lihat di Maps
                </a>
            </div>
        </div>
    </div>
</section>



<!-- Berita -->
<section id="berita" class="py-16 bg-white ">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Berita <span class="text-emerald-400">Terkini</span></h2>
            <p class="mt-2 text-lg leading-8 text-slate-600">Artikel dan kabar terbaru dari kami.</p>
        </div>

        <div class="mt-10 grid md:grid-cols-3 gap-8">
            <?php foreach ($newsPosts as $post): ?>
            <article class="flex flex-col border border-slate-200 rounded-xl overflow-hidden hover:shadow-lg duration-300 group hover:scale-[0.9] transition-all duration-1000">
                <img src="https://picsum.photos/seed/news<?= $post->id ?>/800/500" class="w-full h-48 object-cover group-hover:scale-[1.2] transition-all duration-300 " alt="<?= htmlspecialchars($post->title) ?>">
                <div class="p-5 flex flex-col flex-grow">
                    <h3 class="text-xl font-semibold text-gray-900"><?= htmlspecialchars($post->title) ?></h3>
                    <p class="mt-2 text-slate-600 flex-grow"><?= htmlspecialchars(substr($post->body, 0, 100)) ?>...</p>
                    <a href="<?= \yii\helpers\Url::to(['site/berita-detail', 'id' => $post->id]) ?>" class="mt-4 inline-flex items-center gap-2 text-emerald-400 font-semibold hover:underline">
                        Baca Selengkapnya
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="mt-12 flex justify-center">
            <nav class="inline-flex items-center space-x-1">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?>"
                    class="px-3 py-2 rounded-md border border-slate-200 text-slate-600 hover:bg-emerald-400 hover:text-white">
                    &laquo; Prev
                    </a>
                <?php endif; ?>
                <?php
                $showPages = 2; 
                $startPage = max(1, $currentPage - $showPages);
                $endPage   = min($totalPages, $currentPage + $showPages);
                if ($startPage > 1) {
                    echo '<a href="?page=1" class="px-3 py-2 rounded-md border border-slate-200 ' 
                        . ($currentPage == 1 ? 'bg-emerald-400 text-white' : 'text-slate-600 hover:bg-slate-100') 
                        . '">1</a>';

                    if ($startPage > 2) {
                        echo '<span class="px-3 py-2">...</span>';
                    }
                }
                for ($i = $startPage; $i <= $endPage; $i++) {
                    echo '<a href="?page=' . $i . '" class="px-3 py-2 rounded-md border border-slate-200 ' 
                        . ($i == $currentPage ? 'bg-emerald-400 text-white' : 'text-slate-600 hover:bg-slate-100') 
                        . '">' . $i . '</a>';
                }
                if ($endPage < $totalPages) {
                    if ($endPage < $totalPages - 1) {
                        echo '<span class="px-3 py-2">...</span>';
                    }
                    echo '<a href="?page=' . $totalPages . '" class="px-3 py-2 rounded-md border border-slate-200 ' 
                        . ($currentPage == $totalPages ? 'bg-emerald-400 text-white' : 'text-slate-600 hover:bg-slate-100') 
                        . '">' . $totalPages . '</a>';
                }
                ?>
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>"
                    class="px-3 py-2 rounded-md border border-slate-200 text-slate-600 hover:bg-emerald-400 hover:text-white">
                    Next &raquo;
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</section>


<!-- Klien -->
<section id="klien" class="bg-gray-50 py-16 antialiased">
    <div class="container mx-auto px-4">
        <h2 class="text-center text-3xl font-bold mb-6 text-gray-900">
            Klien Kami
        </h2>
        <p class="text-center text-base text-gray-600 mb-12">
            Dipercaya oleh klien dari seluruh pelosok Indonesia.
        </p>

        <div id="client-scroller" class="w-full overflow-x-auto [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]">
            <div id="scroller-content" class="flex whitespace-nowrap">
                
                <?php foreach ($clients as $client): ?>
                <div class="mx-4 flex-shrink-0 py-10" style="width: 280px;">
                    <div class="bg-white border border-gray-200 rounded-xl p-6 flex flex-col items-center h-full transition duration-300 hover:border-emerald-400 hover:shadow-lg hover:-translate-y-2">
                        <img src="<?= Html::encode($client['logo']) ?>" 
                            alt="<?= Html::encode($client['nama']) ?> Logo" 
                            class="h-20 object-contain mb-5">
                        
                        <h3 class="text-xl font-semibold text-gray-800 text-center mb-4">
                            <?= Html::encode($client['nama']) ?>
                        </h3>
                        
                        <div class="flex justify-center gap-5 text-xl mt-auto">
                            <a href="<?= Html::encode($client['sosmed']['facebook'] ?? '#') ?>" class="text-gray-400 hover:text-emerald-500" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="<?= Html::encode($client['sosmed']['instagram'] ?? '#') ?>" class="text-gray-400 hover:text-emerald-500" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="<?= Html::encode($client['sosmed']['twitter'] ?? '#') ?>" class="text-gray-400 hover:text-emerald-500" target="_blank"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>
</section>

<!-- Magang -->
<section id="magang" class="py-20 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
        <div class="relative">
            <img src="<?= Url::to('@web/assets/img/magang.png') ?>" alt="Magang">
        </div>
        <div class="space-y-6">
            <h2 class="text-3xl font-bold text-slate-800">Program Magang</h2>
            <p class="text-slate-600 leading-relaxed">
                Kami membuka program magang untuk mahasiswa dan fresh graduate yang ingin belajar langsung dalam dunia IT dan software development.
            </p>
            <a href="<?= \yii\helpers\Url::to(['form/form-magang']) ?>" class="inline-flex items-center gap-2 px-6 py-3 group rounded-full font-medium border border-slate-800 hover:bg-emerald-400 hover:border-emerald-400 hover:text-white transition-all duration-300">
                <span>Daftar Sekarang</span>
                <i class="fa-solid fa-arrow-right group-hover:ml-2 transition-all duration-300"></i>
            </a>
        </div>
    </div>
</section>

<!-- Katalog -->
<section id="katalog-produk" 
    class="relative py-24 bg-slate-50 bg-cover bg-center" 
    style="background-image: url('<?= Url::to('@web/assets/img/katalog-2.jpg') ?>');">
    
    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- Konten -->
    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 drop-shadow-lg">
            Jelajahi Katalog Produk Kami
        </h2>
        <p class="text-lg text-slate-100 mb-10 leading-relaxed">
            Temukan informasi lengkap tentang produk dan solusi kami dalam katalog digital.
        </p>
        <a href="<?= \yii\helpers\Url::to(['form/form-katalog']) ?>" class="inline-flex items-center gap-2 px-6 py-3 group rounded-full font-medium border border-slate-800 text-white hover:bg-emerald-400 hover:border-none transition-all duration-300">
            <span>Minta Katalog</span>
        <i class="fa-solid fa-arrow-right group-hover:ml-2 transition-all duration-300"></i>
        </a>
    </div>
</section>

<!-- Kunjungan -->
<section id="kunjungan-kantor" class="py-20 bg-slate-50">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <h2 class="text-4xl font-bold text-slate-800 mb-4">Jadwalkan Kunjungan ke Kantor</h2>
    <p class="text-slate-600 max-w-2xl mx-auto mb-8">
      Ingin bertemu langsung dengan tim kami? Atur jadwal kunjungan kantor dan diskusikan kebutuhan Anda dengan nyaman.
    </p>
    <a href="<?= \yii\helpers\Url::to(['form/form-kunjungan-kantor']) ?>" class="inline-flex items-center gap-2 px-6 py-3 group rounded-full font-medium border border-slate-800 hover:bg-emerald-400 hover:border-emerald-400 hover:text-white transition-all duration-300">
      <span>Ajukan Kunjungan</span>
      <i class="fa-solid fa-arrow-right group-hover:ml-2 transition-all duration-300"></i>
    </a>
  </div>
</section>

<!-- Demo Project -->
<section id="permintaan-demo" class="py-20 bg-slate-50">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <h2 class="text-4xl font-bold text-slate-800 mb-4">Coba Demo Project Langsung</h2>
            <p class="text-slate-600 leading-relaxed">
                Lihat bagaimana solusi kami bekerja secara langsung. Kami akan menyiapkan demo sesuai kebutuhan Anda, lengkap dengan penjelasan dan simulasi penggunaan.
            </p>
            <a href="<?= \yii\helpers\Url::to(['form/form-demo-project']) ?>" class="inline-flex items-center gap-2 px-6 py-3 group rounded-full font-medium border border-slate-800 hover:bg-emerald-400 hover:border-emerald-400 hover:text-white transition-all duration-300">
                <span>Minta Demo</span>
                <i class="fa-solid fa-arrow-right group-hover:ml-2 transition-all duration-300"></i>
            </a>
        </div>
        <div class="relative">
            <img src="<?= Url::to('@web/assets/img/demo-project.png') ?>" alt="Demo Project">
        </div>
    </div>
</section>


<!-- Kontak -->
<section id="kontak" class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
        <div>
            <h2 class="text-4xl font-bold text-slate-800 mb-4">Kontak Kami</h2>
            <p class="text-slate-600 mb-8">
                Ada kebutuhan atau pertanyaan? Silakan tinggalkan pesan, tim kami akan menghubungi Anda.
            </p>
            <ul class="space-y-6 text-slate-700">
                <li class="flex items-start gap-4">
                <i class="fa-solid fa-phone text-emerald-500 mt-1 w-5 text-center"></i>
                <div class="flex flex-col">
                    <a href="tel:+62274623404" class="hover:text-emerald-500">+62 274 623404</a>
                    <a href="tel:+62274623515" class="hover:text-emerald-500">+62 274 623515</a>
                </div>
                </li>
                <li class="flex items-start gap-4">
                <i class="fa-solid fa-mobile-screen-button text-emerald-500 mt-1 w-5 text-center"></i>
                <div class="flex flex-col">
                    <a href="https://wa.me/6281328168167" class="hover:text-emerald-500">+62 813-2816-8167 (Santoso)</a>
                    <a href="https://wa.me/6281227008168" class="hover:text-emerald-500">+62 812-2700-8168 (Herman)</a>
                </div>
                </li>
            </ul>
        </div>
        <form class="space-y-6 rounded-3xl p-6 bg-white shadow">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <input type="text" placeholder="Nama" class="w-full border-1 rounded-xl px-4 py-2 border-b border-slate-300 focus:border-emerald-500 focus:ring-0 px-0 py-3 bg-transparent">
                <input type="email" placeholder="Email" class="w-full border-1 rounded-xl px-4 py-2 border-b border-slate-300 focus:border-emerald-500 focus:ring-0 px-0 py-3 bg-transparent">
            </div>
            <input type="text" placeholder="Subjek" class="w-full border-1 rounded-xl px-4 py-2 border-b border-slate-300 focus:border-emerald-500 focus:ring-0 px-0 py-3 bg-transparent">
            <textarea rows="4" placeholder="Pesan" class="w-full border-1 rounded-xl px-4 py-2 border-b border-slate-300 focus:border-emerald-500 focus:ring-0 px-0 py-3 bg-transparent"></textarea>
            <button type="submit" class="mt-4 inline-flex items-center gap-2 bg-emerald-500 text-white px-6 py-3 rounded-full hover:bg-emerald-600 transition-all">
                Kirim Pesan <i class="fa-solid fa-paper-plane"></i>
            </button>
        </form>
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
        e.stopPropagation(); // cegah bubble ke parent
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

