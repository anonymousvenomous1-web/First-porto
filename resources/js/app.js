document.addEventListener('DOMContentLoaded', () => {
    document.documentElement.classList.add('js');
    initMobileNav();
    initProjectFilters();
    initProjectModal();
    initContactForm();
    initScrollReveal();
    initParticleWaves();
});

function initMobileNav() {
    const button = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (!button || !(menu instanceof HTMLDialogElement)) {
        return;
    }

    let restoreFocusAfterClose = true;

    function closeMenu(restoreFocus = true) {
        restoreFocusAfterClose = restoreFocus;
        if (menu.open) {
            menu.close();
        }
        document.body.classList.remove('dialog-open');
        button.setAttribute('aria-expanded', 'false');
        if (restoreFocus) {
            button.focus();
        }
    }

    button.addEventListener('click', () => {
        menu.showModal();
        document.body.classList.add('dialog-open');
        button.setAttribute('aria-expanded', 'true');
        menu.querySelector('.mobile-nav a')?.focus();
    });

    menu.querySelector('[data-mobile-menu-close]')?.addEventListener('click', () => {
        closeMenu();
    });

    menu.querySelectorAll('.mobile-nav a').forEach((link) => {
        link.addEventListener('click', () => closeMenu(false));
    });

    menu.addEventListener('click', (event) => {
        if (event.target === menu) {
            closeMenu();
        }
    });

    menu.addEventListener('close', () => {
        document.body.classList.remove('dialog-open');
        button.setAttribute('aria-expanded', 'false');
        if (restoreFocusAfterClose) {
            button.focus();
        }
        restoreFocusAfterClose = true;
    });

    window.matchMedia('(min-width: 941px)').addEventListener('change', (event) => {
        if (event.matches && menu.open) {
            closeMenu(false);
        }
    });
}

function initProjectFilters() {
    const tablist = document.getElementById('project-filter-tablist');
    const tabs = Array.from(document.querySelectorAll('.filter-tab'));
    const projects = Array.from(document.querySelectorAll('.project-row'));
    const emptyState = document.getElementById('project-filter-empty');
    const resultsStatus = document.getElementById('project-results-status');
    const projectList = document.getElementById('project-list');

    if (!tablist || !tabs.length || !projects.length) {
        return;
    }

    let activeTab = tabs.find((tab) => tab.getAttribute('aria-selected') === 'true') || tabs[0];

    function selectTab(tab, moveFocus = false) {
        activeTab = tab;
        const category = tab.dataset.category;
        let visibleCount = 0;

        tabs.forEach((currentTab) => {
            const isSelected = currentTab === tab;
            currentTab.setAttribute('aria-selected', String(isSelected));
            currentTab.tabIndex = isSelected ? 0 : -1;
        });

        projects.forEach((project) => {
            const isVisible = category === 'all' || project.dataset.category === category;
            project.hidden = !isVisible;
            visibleCount += Number(isVisible);
        });

        if (emptyState) {
            emptyState.hidden = visibleCount > 0;
        }

        if (projectList) {
            projectList.setAttribute('aria-labelledby', tab.id);
        }

        if (resultsStatus) {
            resultsStatus.textContent = `Menampilkan ${visibleCount} karya.`;
        }

        if (moveFocus) {
            tab.focus();
        }
    }

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => selectTab(tab));
    });

    tablist.addEventListener('keydown', (event) => {
        const currentIndex = tabs.indexOf(activeTab);
        let nextIndex = null;

        if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
            nextIndex = (currentIndex + 1) % tabs.length;
        } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
            nextIndex = (currentIndex - 1 + tabs.length) % tabs.length;
        } else if (event.key === 'Home') {
            nextIndex = 0;
        } else if (event.key === 'End') {
            nextIndex = tabs.length - 1;
        }

        if (nextIndex !== null) {
            event.preventDefault();
            selectTab(tabs[nextIndex], true);
        }
    });
}

function initProjectModal() {
    const modal = document.getElementById('project-modal');
    if (!(modal instanceof HTMLDialogElement)) {
        return;
    }

    const title = document.getElementById('modal-project-title');
    const category = document.getElementById('modal-project-category');
    const tagline = document.getElementById('modal-project-tagline');
    const description = document.getElementById('modal-project-description');
    const architectureWrapper = document.getElementById('modal-project-architecture-wrapper');
    const architecture = document.getElementById('modal-project-architecture');
    const metricsWrapper = document.getElementById('modal-project-metrics-wrapper');
    const metrics = document.getElementById('modal-project-metrics');
    const featuresWrapper = document.getElementById('modal-project-features-wrapper');
    const features = document.getElementById('modal-project-features');
    const techStack = document.getElementById('modal-project-tech-stack');
    const githubLink = document.getElementById('modal-project-github');
    const demoLink = document.getElementById('modal-project-demo');
    const errorMessage = document.getElementById('modal-project-error');
    let returnFocus = null;

    function setExternalLink(link, url, label) {
        if (!link || !url) {
            if (link) {
                link.hidden = true;
                link.removeAttribute('href');
            }
            return;
        }

        try {
            const parsedUrl = new URL(url);
            if (parsedUrl.protocol !== 'https:' && parsedUrl.protocol !== 'http:') {
                throw new TypeError('Project links must use HTTP or HTTPS.');
            }

            link.href = parsedUrl.href;
            link.setAttribute('aria-label', label);
            link.hidden = false;
        } catch (error) {
            console.error('Unable to open an invalid project URL.', error);
            link.hidden = true;
            link.removeAttribute('href');
            if (errorMessage) {
                errorMessage.hidden = false;
            }
        }
    }

    function openProject(button) {
        returnFocus = button;
        if (errorMessage) {
            errorMessage.hidden = true;
        }

        try {
            const data = JSON.parse(button.dataset.project || '{}');
            title.textContent = data.title || 'Detail proyek';
            category.textContent = data.category || '';
            tagline.textContent = data.tagline || '';
            description.textContent = data.description || '';

            architecture.textContent = data.architectureNotes || '';
            architectureWrapper.hidden = !data.architectureNotes;
            metrics.textContent = data.systemMetrics || '';
            metricsWrapper.hidden = !data.systemMetrics;

            features.replaceChildren();
            (Array.isArray(data.keyFeatures) ? data.keyFeatures : []).forEach((feature) => {
                const item = document.createElement('li');
                item.textContent = feature;
                features.appendChild(item);
            });
            featuresWrapper.hidden = features.childElementCount === 0;

            techStack.replaceChildren();
            (Array.isArray(data.techStack) ? data.techStack : []).forEach((technology) => {
                const item = document.createElement('span');
                item.textContent = technology;
                techStack.appendChild(item);
            });

            setExternalLink(demoLink, data.demoUrl, `Buka situs ${data.title}`);
            setExternalLink(githubLink, data.githubUrl, `Lihat kode sumber ${data.title}`);
        } catch (error) {
            console.error('Unable to render project details.', error);
            title.textContent = 'Detail proyek tidak tersedia';
            errorMessage.hidden = false;
            architectureWrapper.hidden = true;
            metricsWrapper.hidden = true;
            featuresWrapper.hidden = true;
            demoLink.hidden = true;
            githubLink.hidden = true;
        }

        modal.showModal();
        document.body.classList.add('dialog-open');
        modal.querySelector('[data-modal-close]')?.focus();
    }

    document.querySelectorAll('[data-open-project-modal]').forEach((button) => {
        button.addEventListener('click', () => openProject(button));
    });

    modal.querySelector('[data-modal-close]')?.addEventListener('click', () => modal.close());
    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.close();
        }
    });
    modal.addEventListener('close', () => {
        document.body.classList.remove('dialog-open');
        returnFocus?.focus();
    });
    modal.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab') {
            return;
        }

        const focusableElements = Array.from(modal.querySelectorAll('a[href], button:not(:disabled)'))
            .filter((element) => !element.hidden);
        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (event.shiftKey && document.activeElement === firstElement) {
            event.preventDefault();
            lastElement?.focus();
        } else if (!event.shiftKey && document.activeElement === lastElement) {
            event.preventDefault();
            firstElement?.focus();
        }
    });
}

function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const submitButton = form.querySelector('button[type="submit"]');
    const buttonText = document.getElementById('submit-btn-text');
    const spinner = document.getElementById('submit-btn-spinner');
    const statusBox = document.getElementById('contact-form-status');

    function clearErrors() {
        form.querySelectorAll('.field-error').forEach((error) => error.remove());
        form.querySelectorAll('[aria-invalid="true"]').forEach((field) => {
            field.setAttribute('aria-invalid', 'false');
            field.removeAttribute('aria-describedby');
        });
    }

    function showStatus(message, type) {
        if (!statusBox) {
            return;
        }

        statusBox.className = `form-status form-status-${type}`;
        statusBox.textContent = message;
        statusBox.hidden = false;
        statusBox.focus();
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearErrors();
        form.setAttribute('aria-busy', 'true');

        if (submitButton) {
            submitButton.disabled = true;
        }
        if (buttonText) {
            buttonText.textContent = 'Mengirim pesan';
        }
        if (spinner) {
            spinner.hidden = false;
        }
        showStatus('Pesan sedang dikirim.', 'loading');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });
            const data = await response.json();

            if (response.ok && data.success) {
                form.reset();
                showStatus(data.message || 'Pesan terkirim. Terima kasih sudah menghubungi saya.', 'success');
                return;
            }

            if (response.status === 422 && data.errors) {
                Object.entries(data.errors).forEach(([name, messages]) => {
                    const field = form.elements.namedItem(name);
                    if (!(field instanceof HTMLElement)) {
                        return;
                    }

                    const error = document.createElement('p');
                    error.className = 'field-error';
                    error.id = `${field.id}-error`;
                    error.textContent = messages[0];
                    field.insertAdjacentElement('afterend', error);
                    field.setAttribute('aria-invalid', 'true');
                    field.setAttribute('aria-describedby', error.id);
                });
                showStatus('Periksa kembali pesan yang ditandai sebelum mengirim ulang.', 'error');
                return;
            }

            showStatus('Pesan belum terkirim. Silakan coba lagi.', 'error');
        } catch (error) {
            console.error('Unable to submit the contact form.', error);
            showStatus('Koneksi bermasalah. Periksa jaringan lalu coba kirim lagi.', 'error');
        } finally {
            form.removeAttribute('aria-busy');
            if (submitButton) {
                submitButton.disabled = false;
            }
            if (buttonText) {
                buttonText.textContent = 'Kirim pesan';
            }
            if (spinner) {
                spinner.hidden = true;
            }
        }
    });
}

function initScrollReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) {
        return;
    }

    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        items.forEach((item) => item.classList.add('in-view'));
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                currentObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    items.forEach((item) => observer.observe(item));
}

function initParticleWaves() {
    const canvas = document.getElementById('parallax-stars-canvas');
    if (!(canvas instanceof HTMLCanvasElement)) {
        return;
    }

    const context = canvas.getContext('2d');
    if (!context) {
        console.error('The particle canvas could not create a 2D context.');
        return;
    }

    const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
    const motionToggle = document.getElementById('motion-toggle');
    const motionLabel = document.getElementById('motion-toggle-label');
    const particles = [];
    const pointer = { x: 0, y: 0, active: false, lastMovedAt: 0, waveStartedAt: 0 };
    let width = 0;
    let height = 0;
    let pixelRatio = 1;
    let scrollPosition = window.scrollY;
    let targetScrollPosition = scrollPosition;
    let animationFrame = null;
    let lastFrameTime = 0;
    let isPaused = motionPreference.matches;

    function createParticle() {
        const depth = Math.random();
        const layer = depth > 0.82 ? 3 : depth > 0.45 ? 2 : 1;

        return {
            x: Math.random() * width,
            y: Math.random() * height,
            radius: layer === 3 ? 1 + Math.random() * 0.8 : layer === 2 ? 0.65 + Math.random() * 0.5 : 0.35 + Math.random() * 0.35,
            alpha: layer === 3 ? 0.62 : layer === 2 ? 0.38 : 0.22,
            layer,
            parallax: layer * 0.025,
            driftX: (Math.random() - 0.5) * 0.12,
            driftY: (Math.random() - 0.5) * 0.1,
            phase: Math.random() * Math.PI * 2,
        };
    }

    function resizeCanvas() {
        const previousWidth = width;
        const previousHeight = height;
        width = window.innerWidth;
        height = window.innerHeight;
        pixelRatio = Math.min(window.devicePixelRatio || 1, 1.5);

        canvas.width = Math.round(width * pixelRatio);
        canvas.height = Math.round(height * pixelRatio);
        canvas.style.width = `${width}px`;
        canvas.style.height = `${height}px`;
        context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);

        if (previousWidth && previousHeight) {
            particles.forEach((particle) => {
                particle.x *= width / previousWidth;
                particle.y *= height / previousHeight;
            });
        }

        const particleCount = Math.min(140, Math.max(52, Math.round((width * height) / 12000)));
        while (particles.length < particleCount) {
            particles.push(createParticle());
        }
        particles.length = particleCount;

        if (isPaused) {
            drawFrame(performance.now(), 0);
        }
    }

    function drawFrame(time, frameScale) {
        context.clearRect(0, 0, width, height);
        scrollPosition += (targetScrollPosition - scrollPosition) * 0.075;

        const pointerEnergy = pointer.active
            ? Math.max(0, 1 - (time - pointer.lastMovedAt) / 1000)
            : 0;
        const waveAge = pointer.active ? Math.max(0, time - pointer.waveStartedAt) : Infinity;
        const waveRadius = Math.min(Math.max(width, height) * 0.7, waveAge * 0.34);
        const centerX = pointer.x;
        const centerY = pointer.y;

        if (pointerEnergy > 0 && waveAge < 2200) {
            const waveOpacity = Math.max(0, 1 - waveAge / 2200) * pointerEnergy;
            context.beginPath();
            context.arc(centerX, centerY, waveRadius, 0, Math.PI * 2);
            context.strokeStyle = `rgba(216, 185, 135, ${waveOpacity * 0.17})`;
            context.lineWidth = 0.8;
            context.stroke();
        }

        particles.forEach((particle) => {
            if (frameScale > 0) {
                particle.x += particle.driftX * frameScale;
                particle.y += particle.driftY * frameScale;

                if (particle.x < -2) particle.x = width + 2;
                if (particle.x > width + 2) particle.x = -2;
                if (particle.y < -2) particle.y = height + 2;
                if (particle.y > height + 2) particle.y = -2;
            }

            const pointerOffsetX = pointer.active ? (centerX / width - 0.5) * particle.layer * 16 : 0;
            const pointerOffsetY = pointer.active ? (centerY / height - 0.5) * particle.layer * 12 : 0;
            const scrollOffsetY = (scrollPosition * particle.parallax) % Math.max(height, 1);
            let drawX = particle.x + pointerOffsetX;
            let drawY = (particle.y - scrollOffsetY + pointerOffsetY + height) % height;
            let alpha = particle.alpha;

            if (pointerEnergy > 0) {
                const dx = drawX - centerX;
                const dy = drawY - centerY;
                const distance = Math.max(1, Math.hypot(dx, dy));
                const proximity = Math.max(0, 1 - distance / 210);
                const ringStrength = Math.exp(-Math.abs(distance - waveRadius) / 42)
                    * Math.max(0, 1 - waveAge / 2200);
                const displacement = proximity * pointerEnergy * 8 + ringStrength * 12;

                drawX += (dx / distance) * displacement;
                drawY += (dy / distance) * displacement;
                alpha = Math.min(0.9, alpha + proximity * pointerEnergy * 0.34 + ringStrength * 0.32);
            }

            const twinkle = 0.86 + Math.sin(time * 0.0012 + particle.phase) * 0.14;
            context.beginPath();
            context.arc(drawX, drawY, particle.radius, 0, Math.PI * 2);
            context.fillStyle = `rgba(241, 220, 184, ${alpha * twinkle})`;
            context.fill();
        });
    }

    function renderFrame(time) {
        if (isPaused || document.hidden) {
            animationFrame = null;
            return;
        }

        const frameScale = lastFrameTime ? Math.min((time - lastFrameTime) / 16.67, 2) : 1;
        lastFrameTime = time;
        drawFrame(time, frameScale);
        animationFrame = requestAnimationFrame(renderFrame);
    }

    function startAnimation() {
        if (!isPaused && !document.hidden && animationFrame === null) {
            lastFrameTime = 0;
            animationFrame = requestAnimationFrame(renderFrame);
        }
    }

    function stopAnimation() {
        if (animationFrame !== null) {
            cancelAnimationFrame(animationFrame);
            animationFrame = null;
        }
        drawFrame(performance.now(), 0);
    }

    function updateToggle() {
        if (!motionToggle || !motionLabel) {
            return;
        }

        motionToggle.hidden = motionPreference.matches;
        motionToggle.setAttribute('aria-pressed', String(isPaused));
        motionLabel.textContent = isPaused ? 'Lanjutkan gerak' : 'Jeda gerak';
    }

    motionToggle?.addEventListener('click', () => {
        if (motionPreference.matches) {
            return;
        }

        isPaused = !isPaused;
        updateToggle();
        if (isPaused) {
            stopAnimation();
        } else {
            startAnimation();
        }
    });

    window.addEventListener('pointermove', (event) => {
        const now = performance.now();
        const movedDistance = Math.hypot(event.clientX - pointer.x, event.clientY - pointer.y);
        pointer.x = event.clientX;
        pointer.y = event.clientY;
        pointer.active = true;
        pointer.lastMovedAt = now;
        if (movedDistance > 5) {
            pointer.waveStartedAt = now;
        }
    }, { passive: true });

    window.addEventListener('pointerdown', (event) => {
        pointer.x = event.clientX;
        pointer.y = event.clientY;
        pointer.active = true;
        pointer.lastMovedAt = performance.now();
        pointer.waveStartedAt = pointer.lastMovedAt;
    }, { passive: true });

    window.addEventListener('pointerout', (event) => {
        if (!event.relatedTarget) {
            pointer.active = false;
        }
    }, { passive: true });

    window.addEventListener('scroll', () => {
        targetScrollPosition = window.scrollY;
    }, { passive: true });

    window.addEventListener('resize', resizeCanvas, { passive: true });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            if (animationFrame !== null) {
                cancelAnimationFrame(animationFrame);
                animationFrame = null;
            }
        } else {
            startAnimation();
        }
    });

    motionPreference.addEventListener('change', (event) => {
        isPaused = event.matches;
        updateToggle();
        if (isPaused) {
            stopAnimation();
        } else {
            startAnimation();
        }
    });

    resizeCanvas();
    updateToggle();
    if (isPaused) {
        drawFrame(performance.now(), 0);
    } else {
        startAnimation();
    }
}
