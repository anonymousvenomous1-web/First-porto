document.addEventListener('DOMContentLoaded', () => {
    document.documentElement.classList.add('js');
    initMobileNav();
    initProjectFilters();
    initProjectModal();
    initContactForm();
    initScrollReveal();
    initAtomicMist();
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

    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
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
            resultsStatus.textContent = `Showing ${visibleCount} projects.`;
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
            title.textContent = data.title || 'Project details';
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
            setExternalLink(githubLink, data.githubUrl, `View the source code for ${data.title}`);
        } catch (error) {
            console.error('Unable to render project details.', error);
            title.textContent = 'Project details are unavailable';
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
    modal.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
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
            buttonText.textContent = 'Sending message';
        }
        if (spinner) {
            spinner.hidden = false;
        }
        showStatus('Sending your message...', 'loading');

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
                showStatus(data.message || 'Your message has been sent. Thank you for getting in touch.', 'success');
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
                showStatus('Please review the highlighted fields before trying again.', 'error');
                return;
            }

            showStatus('Your message could not be sent. Please try again.', 'error');
        } catch (error) {
            console.error('Unable to submit the contact form.', error);
            showStatus('There was a connection problem. Check your network and try again.', 'error');
        } finally {
            form.removeAttribute('aria-busy');
            if (submitButton) {
                submitButton.disabled = false;
            }
            if (buttonText) {
                buttonText.textContent = 'Send message';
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

function initAtomicMist() {
    const canvas = document.getElementById('atomic-mist-canvas');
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
    const mistColors = ['255, 112, 165', '255, 149, 187', '255, 190, 207'];
    const clouds = [
        { x: 0.16, y: 0.3 },
        { x: 0.76, y: 0.24 },
        { x: 0.67, y: 0.72 },
        { x: 0.25, y: 0.82 },
    ];
    const pointer = { x: 0, y: 0, active: false, lastMovedAt: 0 };
    let width = 0;
    let height = 0;
    let pixelRatio = 1;
    let scrollPosition = window.scrollY;
    let targetScrollPosition = scrollPosition;
    let animationFrame = null;
    let lastFrameTime = 0;
    let isPaused = motionPreference.matches;

    function createParticle() {
        const cloud = clouds[Math.floor(Math.random() * clouds.length)];
        const spread = Math.sqrt(Math.random()) * 0.34;
        const angle = Math.random() * Math.PI * 2;
        return {
            x: Math.min(width, Math.max(0, (cloud.x + Math.cos(angle) * spread) * width)),
            y: Math.min(height, Math.max(0, (cloud.y + Math.sin(angle) * spread) * height)),
            radius: 20 + Math.random() * 52,
            alpha: 0.08 + Math.random() * 0.08,
            layer: 1 + Math.floor(Math.random() * 3),
            parallax: 0.018 + Math.random() * 0.035,
            driftX: (Math.random() - 0.5) * 0.16,
            driftY: (Math.random() - 0.5) * 0.14,
            phase: Math.random() * Math.PI * 2,
            color: mistColors[Math.floor(Math.random() * mistColors.length)],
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

        const particleCount = Math.min(180, Math.max(72, Math.round((width * height) / 15000)));
        while (particles.length < particleCount) {
            particles.push(createParticle());
        }
        particles.length = particleCount;

        if (isPaused || document.hidden) {
            drawFrame(performance.now(), 0);
        }
    }

    function drawFrame(time, frameScale) {
        context.clearRect(0, 0, width, height);
        scrollPosition += (targetScrollPosition - scrollPosition) * 0.075;

        const pointerEnergy = pointer.active
            ? Math.max(0, 1 - (time - pointer.lastMovedAt) / 1600)
            : 0;
        const centerX = pointer.x;
        const centerY = pointer.y;

        context.save();
        context.globalCompositeOperation = 'screen';
        particles.forEach((particle) => {
            const scrollOffsetY = (scrollPosition * particle.parallax) % Math.max(height, 1);
            const pointerOffsetX = pointer.active ? (centerX / width - 0.5) * particle.layer * 14 : 0;
            const pointerOffsetY = pointer.active ? (centerY / height - 0.5) * particle.layer * 10 : 0;
            const drawX = particle.x + pointerOffsetX;
            const drawY = (particle.y - scrollOffsetY + pointerOffsetY + height) % height;
            const deltaX = drawX - centerX;
            const deltaY = drawY - centerY;
            const distance = Math.max(1, Math.hypot(deltaX, deltaY));
            const proximity = pointerEnergy * Math.max(0, 1 - distance / 300);
            const wave = pointerEnergy
                * Math.max(0, 1 - distance / 420)
                * Math.max(0, Math.sin(distance * 0.025 - time * 0.004));

            if (frameScale > 0) {
                const swirl = proximity * 0.7 + wave * 0.2;
                particle.x += (particle.driftX - (deltaY / distance) * swirl) * frameScale;
                particle.y += (particle.driftY + (deltaX / distance) * swirl) * frameScale;

                if (particle.x < -particle.radius) particle.x = width + particle.radius;
                if (particle.x > width + particle.radius) particle.x = -particle.radius;
                if (particle.y < -particle.radius) particle.y = height + particle.radius;
                if (particle.y > height + particle.radius) particle.y = -particle.radius;
            }

            const breathing = (Math.sin(time * 0.00055 + particle.phase) + 1) / 2;
            const drift = Math.sin(time * 0.00022 + particle.phase) * 3.5;
            const radius = particle.radius * (0.94 + breathing * 0.1 + proximity * 0.16 + wave * 0.1);
            const alpha = Math.min(0.28, particle.alpha + breathing * 0.015 + proximity * 0.12 + wave * 0.08);
            const mist = context.createRadialGradient(drawX + drift, drawY, 0, drawX + drift, drawY, radius);
            mist.addColorStop(0, `rgba(${particle.color}, ${alpha})`);
            mist.addColorStop(0.42, `rgba(${particle.color}, ${alpha * 0.42})`);
            mist.addColorStop(1, `rgba(${particle.color}, 0)`);
            context.fillStyle = mist;
            context.fillRect(drawX + drift - radius, drawY - radius, radius * 2, radius * 2);
        });
        context.restore();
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
        motionLabel.textContent = isPaused ? 'Resume motion' : 'Pause motion';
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
        pointer.x = event.clientX;
        pointer.y = event.clientY;
        pointer.active = true;
        pointer.lastMovedAt = now;
    }, { passive: true });

    window.addEventListener('pointerdown', (event) => {
        pointer.x = event.clientX;
        pointer.y = event.clientY;
        pointer.active = true;
        pointer.lastMovedAt = performance.now();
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
