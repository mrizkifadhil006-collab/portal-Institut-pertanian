<footer class="bg-light-primary text-light-on-primary border-t-4 border-gold-accent">
    <div class="container-page py-section">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-4">
                <div class="flex items-center gap-gutter-sm mb-gutter-md">
                    <span class="w-12 h-12 rounded bg-light-primary-container border-2 border-gold-accent flex items-center justify-center shrink-0">
                        <span class="font-display text-[20px] font-bold text-light-secondary-container leading-none">IP</span>
                    </span>
                    <div>
                        <p class="font-headline text-headline-md text-white leading-tight">Institut Pertanian</p>
                        <p class="font-label text-label-sm text-light-secondary-container tracking-[0.16em] uppercase mt-1">Unggul &bull; Berintegritas &bull; Berkelanjutan</p>
                    </div>
                </div>
                <p class="text-body-md text-light-primary-fixed/90 leading-7 max-w-sm">Perguruan tinggi yang berkomitmen pada pendidikan bermutu, riset berdampak, dan pengabdian bagi kemajuan bangsa.</p>
                <div class="mt-gutter-lg flex flex-col gap-3 text-body-sm text-light-primary-fixed">
                    <span class="inline-flex items-start gap-3"><span class="material-symbols-outlined text-[18px] text-gold-accent mt-0.5" aria-hidden="true">location_on</span><span>Jl. Raya Kebun Percobaan No. 1, Bogor 16680, Indonesia</span></span>
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-[18px] text-gold-accent" aria-hidden="true">call</span><span>(021) 555-0123</span></span>
                    <span class="inline-flex items-center gap-3"><span class="material-symbols-outlined text-[18px] text-gold-accent" aria-hidden="true">mail</span><a href="mailto:humas@ip.ac.id" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">humas@ip.ac.id</a></span>
                </div>
            </div>

            <div class="lg:col-span-2">
                <h3 class="font-title text-title-md text-white mb-gutter-md">Navigasi</h3>
                <ul class="flex flex-col gap-3 text-body-md text-light-primary-fixed">
                    <li><a href="{{ route('home') }}" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Profil</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Berita</a></li>
                    <li><a href="{{ route('home') }}#pengumuman" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Pengumuman</a></li>
                    <li><a href="{{ route('programs') }}" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Program Studi</a></li>
                    <li><a href="{{ route('facilities') }}" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Fasilitas</a></li>
                    <li><a href="{{ route('commodities.index') }}" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Komoditas</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="font-title text-title-md text-white mb-gutter-md">Sistem Informasi Akademik</h3>
                <ul class="flex flex-col gap-3 text-body-md text-light-primary-fixed">
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-gold-accent" aria-hidden="true">open_in_new</span><span>SIAKAD</span></a></li>
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-gold-accent" aria-hidden="true">open_in_new</span><span>E-Learning</span></a></li>
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-gold-accent" aria-hidden="true">open_in_new</span><span>Perpustakaan Digital</span></a></li>
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-gold-accent" aria-hidden="true">open_in_new</span><span>Penerimaan Mahasiswa Baru</span></a></li>
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-gold-accent" aria-hidden="true">open_in_new</span><span>Tracer Study & Alumni</span></a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="font-title text-title-md text-white mb-gutter-md">Layanan & Akses Cepat</h3>
                <ul class="flex flex-col gap-3 text-body-md text-light-primary-fixed">
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Kalender Akademik</a></li>
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Kemahasiswaan</a></li>
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Pusat Karier</a></li>
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Pengaduan Layanan</a></li>
                    <li><a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Peta Kampus</a></li>
                </ul>
                <div class="mt-gutter-lg">
                    <p class="font-label text-label-md text-light-primary-fixed/80 uppercase tracking-wider mb-3">Media Sosial</p>
                    <div class="flex items-center gap-3">
                        @foreach (['public' => 'Situs', 'smart_display' => 'YouTube', 'photo_camera' => 'Instagram'] as $icon => $label)
                            <a href="#" aria-label="{{ $label }}" class="w-10 h-10 rounded border border-white/20 flex items-center justify-center text-light-primary-fixed hover:bg-light-secondary-container hover:text-light-on-secondary-container hover:border-light-secondary-container transition-colors duration-state-change ease-state-change">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $icon }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="container-page py-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-3 text-body-sm text-light-primary-fixed/80">
            <p>&copy; {{ date('Y') }} Institut Pertanian. Seluruh hak cipta dilindungi.</p>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Kebijakan Privasi</a>
                <span class="text-gold-accent/50" aria-hidden="true">&bull;</span>
                <a href="#" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">Aksesibilitas</a>
            </div>
        </div>
    </div>
</footer>