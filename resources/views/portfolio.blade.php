<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Kikii's portfolio. A full-stack web developer from West Java, building thoughtful digital experiences with care for detail and usability.">
    <meta name="theme-color" content="#120b10">
    <title>Kikii | Full-Stack Web Developer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <div class="site-backdrop" aria-hidden="true">
        <canvas id="atomic-mist-canvas" width="1440" height="900"></canvas>
    </div>

    <header class="site-header">
        <a class="wordmark" href="{{ route('portfolio.index') }}" aria-label="Kikii, home page">
            <span class="wordmark-symbol" aria-hidden="true">Q</span>
            <span>Kikii<span class="wordmark-domain">.Laravel</span></span>
        </a>

        <nav class="desktop-nav" aria-label="Main navigation">
            <a href="#projects">Work</a>
            <a href="#approach">Approach</a>
            <a href="#contact">Contact</a>
        </nav>

        <div class="header-actions">
            <a class="header-contact" href="#contact">Get in touch</a>
            <button class="menu-toggle" id="mobile-menu-btn" type="button" aria-expanded="false" aria-controls="mobile-menu">
                <span>Menu</span>
                <span class="menu-toggle-mark" aria-hidden="true"><i></i><i></i></span>
            </button>
        </div>
    </header>

    <dialog class="mobile-menu" id="mobile-menu" aria-label="Mobile navigation">
        <div class="mobile-menu-head">
            <span class="wordmark"><span class="wordmark-symbol" aria-hidden="true">Q</span><span>Kikii<span class="wordmark-domain">.Laravel</span></span></span>
            <button class="text-button" type="button" data-mobile-menu-close>Close</button>
        </div>
        <nav class="mobile-nav" aria-label="Mobile navigation">
            <a href="#projects"><span>01</span>Work</a>
            <a href="#approach"><span>02</span>Approach</a>
            <a href="#contact"><span>03</span>Contact</a>
        </nav>
        <p class="mobile-menu-note">Full-stack web developer</p>
    </dialog>

    <main id="main-content">
        <section class="hero" id="top" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Hello, I'm Kiki.</p>
                <h1 id="hero-title">I build for the <em>web.</em></h1>
                <div class="hero-aside">
                    <p class="hero-intro">
                        I'm a full-stack web developer based in West Java. Here are a few projects I've worked on.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="#projects">View my work</a>
                        <a class="button button-quiet" href="#contact">Get in touch</a>
                    </div>
                </div>
            </div>

            <div class="hero-foot">
                <p class="hero-caption">The background responds to your pointer. Pause the motion at any time.</p>
                <button class="motion-toggle" id="motion-toggle" type="button" aria-pressed="false">
                    <span class="motion-toggle-icon" aria-hidden="true"></span>
                    <span id="motion-toggle-label">Pause motion</span>
                </button>
            </div>
            <a class="scroll-cue" href="#projects"><span aria-hidden="true"></span>Scroll to see my work</a>
        </section>

        <section class="section projects-section" id="projects" aria-labelledby="projects-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Selected work</p>
                    <h2 id="projects-title">A few things <em>I've built.</em></h2>
                </div>
                <p class="section-intro">Open a project for details, or visit its live site.</p>
            </div>

            @if ($projects->isNotEmpty())
                <div class="project-filters" id="project-filter-tablist" role="tablist" aria-label="Filter projects by category">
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
                                        <span class="featured-label">Featured</span>
                                    @endif
                                </div>
                                <p class="project-category">{{ $project->category_label }}</p>
                                <p class="project-description">{{ $project->tagline }}</p>
                            </div>
                            <div class="project-stack" aria-label="Project technologies">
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
                                >View details</button>
                                @if ($project->demo_url)
                                    <a class="project-external-link" href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" aria-label="Open the live preview of {{ $project->title }} in a new tab">{{ $project->demo_url }}</a>
                                @endif
                                @if ($project->github_url)
                                    <a class="project-external-link" href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" aria-label="View the source code for {{ $project->title }}">Source code</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

            <p class="filter-empty-state" id="project-filter-empty" hidden>No projects in this category.</p>
            @elseif ($projectsUnavailable)
                <div class="project-empty-state" role="status">
                <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Project list</p>
                <h3>Projects are temporarily unavailable.</h3>
                <p>Something went wrong while loading the project list. Please try reloading the page in a moment.</p>
                <a class="text-link" href="{{ route('portfolio.index') }}#projects">Reload page</a>
                </div>
            @else
                <div class="project-empty-state">
                <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Project list</p>
                <h3>No projects to show yet.</h3>
                <p>There are no projects here at the moment. If you have a question, send me a message.</p>
                <a class="text-link" href="#contact">Get in touch</a>
                </div>
            @endif
        </section>

        <section class="section approach-section" id="approach" aria-labelledby="approach-title">
            <div class="approach-intro">
                <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>How I work</p>
                <h2 id="approach-title">The tools I use, <em>and why.</em></h2>
                <p>I choose technology to fit each project. I often use Laravel and PHP for application logic, with HTML, Tailwind CSS, and JavaScript for the interface.</p>
            </div>

            <dl class="approach-details">
                <div>
                    <dt>Applications</dt>
                    <dd>Laravel and PHP for application logic.</dd>
                </div>
                <div>
                    <dt>Interfaces</dt>
                    <dd>HTML, Tailwind CSS, and JavaScript for responsive, clear interfaces.</dd>
                </div>
                <div>
                    <dt>The details</dt>
                    <dd>I pay attention to semantics, accessibility, and testing.</dd>
                </div>
            </dl>
        </section>

        <section class="section contact-section" id="contact" aria-labelledby="contact-title">
            <div class="contact-intro">
                <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span>Contact</p>
                <h2 id="contact-title">Have a project <em>to discuss?</em></h2>
                <p>Send me a message using the form, or email me directly.</p>
                <a class="contact-email" href="mailto:gamergoblin889@gmail.com" aria-label="Email Kikii">gamergoblin889@gmail.com</a>
                <p class="contact-location">West Java, Indonesia</p>
            </div>

            <div class="contact-form-wrap">
                @if (session('success'))
                    <p class="form-status form-status-success" role="status" tabindex="-1">{{ session('success') }}</p>
                @endif

                <p class="form-status" id="contact-form-status" role="status" aria-live="polite" tabindex="-1" hidden></p>

                <form id="contact-form" action="{{ route('portfolio.contact.store') }}" method="POST">
                    @csrf
                    <div class="honeypot" aria-hidden="true">
                        <label for="company_hp">Leave this field empty</label>
                        <input type="text" id="company_hp" name="company_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-row">
                        <div class="form-field">
                            <label for="contact-name">Name</label>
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
                        <label for="contact-subject">Subject</label>
                        <input id="contact-subject" name="subject" type="text" value="{{ old('subject') }}" required aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}" @if ($errors->has('subject')) aria-describedby="contact-subject-error" @endif>
                        @error('subject')
                            <p class="field-error" id="contact-subject-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-field">
                        <label for="contact-message">Message</label>
                        <textarea id="contact-message" name="message" rows="5" required aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}" @if ($errors->has('message')) aria-describedby="contact-message-error" @endif>{{ old('message') }}</textarea>
                        @error('message')
                            <p class="field-error" id="contact-message-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <button class="button button-primary form-submit" type="submit">
                        <span id="submit-btn-text">Send message</span>
                        <span class="submit-spinner" id="submit-btn-spinner" aria-hidden="true" hidden></span>
                    </button>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <a class="wordmark" href="{{ route('portfolio.index') }}" aria-label="Kikii, return to the home page">
            <span class="wordmark-symbol" aria-hidden="true">Q</span>
            <span>Kikii<span class="wordmark-domain">.Laravel</span></span>
        </a>
        <p>Made by Kiki in West Java.</p>
        <a class="footer-top-link" href="#top">Back to top</a>
    </footer>

    <dialog class="project-modal" id="project-modal" aria-labelledby="modal-project-title">
        <div class="project-modal-head">
            <p class="eyebrow"><span class="eyebrow-rule" aria-hidden="true"></span><span id="modal-project-category"></span></p>
            <button class="modal-close" type="button" data-modal-close aria-label="Close project details">Close</button>
        </div>
        <div class="project-modal-content">
            <h2 id="modal-project-title"></h2>
            <p class="modal-tagline" id="modal-project-tagline"></p>
            <p class="modal-description" id="modal-project-description"></p>
            <div class="modal-detail-block" id="modal-project-architecture-wrapper" hidden>
                <h3>Approach</h3>
                <p id="modal-project-architecture"></p>
            </div>
            <div class="modal-detail-block" id="modal-project-metrics-wrapper" hidden>
                <h3>Project notes</h3>
                <p id="modal-project-metrics"></p>
            </div>
            <div class="modal-detail-block" id="modal-project-features-wrapper" hidden>
                <h3>Features</h3>
                <ul id="modal-project-features"></ul>
            </div>
            <div class="modal-tech-stack" id="modal-project-tech-stack"></div>
            <div class="modal-links">
                <a class="button button-primary" id="modal-project-demo" target="_blank" rel="noopener noreferrer" hidden>Visit live site</a>
                <a class="button button-quiet" id="modal-project-github" target="_blank" rel="noopener noreferrer" hidden>View source code</a>
            </div>
            <p class="modal-error" id="modal-project-error" role="status" hidden>Project details could not be loaded. Close this window and try again.</p>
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
