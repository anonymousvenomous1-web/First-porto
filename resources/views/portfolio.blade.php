<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portofolio Kikii, pengembang web full-stack yang merancang pengalaman digital dengan perhatian pada detail dan kenyamanan pengguna.">
    <meta name="theme-color" content="#11100f">
    <title>Kikii | Pengembang Web Full-Stack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <a class="skip-link" href="#main-content">Langsung ke konten</a>

    <div class="site-backdrop" aria-hidden="true">
        <canvas id="parallax-stars-canvas" width="1440" height="900"></canvas>
    </div>

    <header class="site-header">
        <a class="wordmark" href="{{ route('portfolio.index') }}" aria-label="Kikii, halaman utama">
            <span class="wordmark-symbol" aria-hidden="true">K</span>
            <span>Kikii<span class="wordmark-domain">.dev</span></span>
        </a>

        <nav class="desktop-nav" aria-label="Navigasi utama">
            <a href="#projects">Karya</a>
            <a href="#approach">Pendekatan</a>
            <a href="#contact">Kontak</a>
        </nav>

        <div class="header-actions">
            <a class="header-contact" href="#contact">Mulai percakapan</a>
            <button class="menu-toggle" id="mobile-menu-btn" type="button" aria-expanded="false" aria-controls="mobile-menu">
                <span>Menu</span>
                <span class="menu-toggle-mark" aria-hidden="true"><i></i><i></i></span>
            </button>
        </div>
    </header>

    <dialog class="mobile-menu" id="mobile-menu" aria-label="Navigasi seluler">
        <div class="mobile-menu-head">
            <span class="wordmark"><span class="wordmark-symbol" aria-hidden="true">K</span><span>Kikii<span class="wordmark-domain">.dev</span></span></span>
            <button class="text-button" type="button" data-mobile-menu-close>Tutup</button>
        </div>
        <nav class="mobile-nav" aria-label="Navigasi seluler">
            <a href="#projects"><span>01</span>Karya</a>
            <a href="#approach"><span>02</span>Pendekatan</a>
            <a href="#contact"><span>03</span>Kontak</a>
        </nav>
        <p class="mobile-menu-note">Pengembang web full-stack</p>
    </dialog>

    <main id="main-content">
        <section class="hero" id="top" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Portofolio pribadi <span>/</span> Kikii</p>
                <h1 id="hero-title">Membangun web yang <em>terasa matang.</em></h1>
                <p class="hero-intro">
                    Saya Kikii, pengembang web full-stack. Saya merancang pengalaman digital yang tertata, responsif, dan nyaman digunakan.
                </p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#projects">Lihat karya</a>
                    <a class="button button-quiet" href="#contact">Ceritakan idemu</a>
                </div>
            </div>

            <div class="hero-foot">
                <p class="hero-caption">Desain yang jernih. Teknologi yang tepat guna.</p>
                <button class="motion-toggle" id="motion-toggle" type="button" aria-pressed="false">
                    <span class="motion-toggle-icon" aria-hidden="true"></span>
                    <span id="motion-toggle-label">Jeda gerak</span>
                </button>
            </div>
            <a class="scroll-cue" href="#projects"><span aria-hidden="true"></span>Gulir untuk melihat karya</a>
        </section>

        <section class="section projects-section" id="projects" aria-labelledby="projects-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Pilihan karya</p>
                    <h2 id="projects-title">Proyek dengan <em>tujuan yang jelas.</em></h2>
                </div>
                <p class="section-intro">Setiap proyek dimulai dari kebutuhan yang nyata, lalu dibangun dengan struktur dan pengalaman yang saling mendukung.</p>
            </div>

            @if ($projects->isNotEmpty())
                <div class="project-filters" id="project-filter-tablist" role="tablist" aria-label="Filter kategori karya">
                    @foreach ($categories as $key => $label)
                        <button
                            class="filter-tab"
                            id="filter-tab-{{ $key }}"
                            type="button"
                            role="tab"
                            aria-selected="{{ $key === 'all' ? 'true' : 'false' }}"
                            aria-controls="project-list"
                            tabindex="{{ $key === 'all' ? '0' : '-1' }}"
                            data-category="{{ $key }}"
                        >{{ $label }}</button>
                    @endforeach
                </div>
                <p class="visually-hidden" id="project-results-status" aria-live="polite"></p>

                <div class="project-list" id="project-list" role="tabpanel" aria-labelledby="filter-tab-all">
                    @foreach ($projects as $index => $project)
                        @php
                            $projectPayload = [
                                'title' => $project->title,
                                'category' => $project->category_label,
                                'tagline' => $project->tagline,
                                'description' => $project->description,
                                'architectureNotes' => $project->architecture_notes,
                                'keyFeatures' => $project->key_features ?? [],
                                'techStack' => $project->tech_stack ?? [],
                                'githubUrl' => $project->github_url,
                                'demoUrl' => $project->demo_url,
                                'systemMetrics' => $project->system_metrics,
                            ];
                        @endphp
                        <article class="project-row" data-category="{{ $project->category }}">
                            <p class="project-index">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</p>
                            <div class="project-copy">
                                <div class="project-title-line">
                                    <h3>{{ $project->title }}</h3>
                                    @if ($project->is_featured)
                                        <span class="featured-label">Pilihan</span>
                                    @endif
                                </div>
                                <p class="project-category">{{ $project->category_label }}</p>
                                <p class="project-description">{{ $project->tagline }}</p>
                            </div>
                            <div class="project-stack" aria-label="Teknologi proyek">
                                @foreach (array_slice($project->tech_stack ?? [], 0, 3) as $technology)
                                    <span>{{ $technology }}</span>
                                @endforeach
                            </div>
                            <div class="project-actions">
                                <button
                                    class="text-button project-detail-button"
                                    type="button"
                                    data-open-project-modal
                                    data-project="{{ json_encode($projectPayload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                                >Lihat detail</button>
                                @if ($project->demo_url)
                                    <a class="project-external-link" href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka situs {{ $project->title }}">Situs</a>
                                @endif
                                @if ($project->github_url)
                                    <a class="project-external-link" href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" aria-label="Lihat kode sumber {{ $project->title }}">Kode</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <p class="filter-empty-state" id="project-filter-empty" hidden>Tidak ada karya pada kategori ini.</p>
            @elseif ($projectsUnavailable)
                <div class="project-empty-state" role="status">
                    <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Daftar karya</p>
                    <h3>Karya belum dapat dimuat.</h3>
                    <p>Terjadi kendala saat mengambil daftar proyek. Coba muat ulang halaman beberapa saat lagi.</p>
                    <a class="text-link" href="{{ route('portfolio.index') }}#projects">Muat ulang halaman</a>
                </div>
            @else
                <div class="project-empty-state">
                    <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Daftar karya</p>
                    <h3>Belum ada karya yang ditampilkan.</h3>
                    <p>Sementara itu, kamu bisa menghubungi saya untuk membicarakan ide atau kebutuhan proyek.</p>
                    <a class="text-link" href="#contact">Hubungi saya</a>
                </div>
            @endif
        </section>

        <section class="section approach-section" id="approach" aria-labelledby="approach-title">
            <div class="approach-intro">
                <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Cara saya bekerja</p>
                <h2 id="approach-title">Teknologi mengikuti <em>kebutuhan manusia.</em></h2>
                <p>Saya memilih alat berdasarkan pekerjaan yang perlu diselesaikan. Hasilnya harus mudah dipahami, dirawat, dan digunakan di berbagai ukuran layar.</p>
            </div>

            <dl class="approach-details">
                <div>
                    <dt>Fondasi</dt>
                    <dd>Laravel dan PHP untuk membangun alur aplikasi serta mengelola data.</dd>
                </div>
                <div>
                    <dt>Antarmuka</dt>
                    <dd>HTML, Tailwind CSS, dan JavaScript untuk pengalaman yang responsif dan jelas.</dd>
                </div>
                <div>
                    <dt>Perhatian</dt>
                    <dd>Semantik, aksesibilitas, dan pengujian ikut dipertimbangkan sejak awal.</dd>
                </div>
            </dl>
        </section>

        <section class="section contact-section" id="contact" aria-labelledby="contact-title">
            <div class="contact-intro">
                <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Kontak</p>
                <h2 id="contact-title">Mari mulai dari <em>percakapan.</em></h2>
                <p>Punya ide, pertanyaan, atau kebutuhan proyek? Kirim pesan. Saya akan membalas melalui email yang kamu cantumkan.</p>
                <a class="contact-email" href="mailto:gamergoblin889@gmail.com">gamergoblin889@gmail.com</a>
                <p class="contact-location">Jawa Barat, Indonesia</p>
            </div>

            <div class="contact-form-wrap">
                @if (session('success'))
                    <p class="form-status form-status-success" role="status" tabindex="-1">{{ session('success') }}</p>
                @endif

                <p class="form-status" id="contact-form-status" role="status" aria-live="polite" tabindex="-1" hidden></p>

                <form id="contact-form" action="{{ route('portfolio.contact.store') }}" method="POST">
                    @csrf
                    <div class="honeypot" aria-hidden="true">
                        <label for="company_hp">Biarkan bidang ini kosong</label>
                        <input type="text" id="company_hp" name="company_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-row">
                        <div class="form-field">
                            <label for="contact-name">Nama</label>
                            <input id="contact-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" @if ($errors->has('name')) aria-describedby="contact-name-error" @endif>
                            @error('name')
                                <p class="field-error" id="contact-name-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-field">
                            <label for="contact-email">Email</label>
                            <input id="contact-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @if ($errors->has('email')) aria-describedby="contact-email-error" @endif>
                            @error('email')
                                <p class="field-error" id="contact-email-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="form-field">
                        <label for="contact-subject">Subjek</label>
                        <input id="contact-subject" name="subject" type="text" value="{{ old('subject') }}" required aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}" @if ($errors->has('subject')) aria-describedby="contact-subject-error" @endif>
                        @error('subject')
                            <p class="field-error" id="contact-subject-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="contact-message">Pesan</label>
                        <textarea id="contact-message" name="message" rows="5" required aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}" @if ($errors->has('message')) aria-describedby="contact-message-error" @endif>{{ old('message') }}</textarea>
                        @error('message')
                            <p class="field-error" id="contact-message-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button class="button button-primary form-submit" type="submit">
                        <span id="submit-btn-text">Kirim pesan</span>
                        <span class="submit-spinner" id="submit-btn-spinner" aria-hidden="true" hidden></span>
                    </button>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <a class="wordmark" href="{{ route('portfolio.index') }}" aria-label="Kikii, kembali ke halaman utama">
            <span class="wordmark-symbol" aria-hidden="true">K</span>
            <span>Kikii<span class="wordmark-domain">.dev</span></span>
        </a>
        <p>Dirancang dan dibangun dengan perhatian pada detail.</p>
        <a class="footer-top-link" href="#top">Kembali ke atas</a>
    </footer>

    <dialog class="project-modal" id="project-modal" aria-labelledby="modal-project-title">
        <div class="project-modal-head">
            <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span><span id="modal-project-category"></span></p>
            <button class="modal-close" type="button" data-modal-close aria-label="Tutup detail proyek">Tutup</button>
        </div>
        <div class="project-modal-content">
            <h2 id="modal-project-title"></h2>
            <p class="modal-tagline" id="modal-project-tagline"></p>
            <p class="modal-description" id="modal-project-description"></p>
            <div class="modal-detail-block" id="modal-project-architecture-wrapper" hidden>
                <h3>Pendekatan</h3>
                <p id="modal-project-architecture"></p>
            </div>
            <div class="modal-detail-block" id="modal-project-metrics-wrapper" hidden>
                <h3>Catatan proyek</h3>
                <p id="modal-project-metrics"></p>
            </div>
            <div class="modal-detail-block" id="modal-project-features-wrapper" hidden>
                <h3>Fitur</h3>
                <ul id="modal-project-features"></ul>
            </div>
            <div class="modal-tech-stack" id="modal-project-tech-stack"></div>
            <div class="modal-links">
                <a class="button button-primary" id="modal-project-demo" target="_blank" rel="noopener noreferrer" hidden>Buka situs</a>
                <a class="button button-quiet" id="modal-project-github" target="_blank" rel="noopener noreferrer" hidden>Lihat kode</a>
            </div>
            <p class="modal-error" id="modal-project-error" role="status" hidden>Detail proyek tidak dapat dimuat. Tutup jendela ini lalu coba lagi.</p>
        </div>
    </dialog>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelector('.form-status-success')?.focus();
            });
        </script>
    @endif
</body>
</html>
