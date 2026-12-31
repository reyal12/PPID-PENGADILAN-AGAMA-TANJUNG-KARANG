document.addEventListener('DOMContentLoaded', () => {
    // 1. Preloader smooth fade-out (1:1 Day Theme)
    const preloader = document.getElementById('preloader');
    const hidePreloader = () => {
        if (preloader) preloader.classList.add('preloader-hidden');
    };
    window.addEventListener('load', hidePreloader);
    setTimeout(hidePreloader, 650);

    // 2. Sticky Header & Back-to-Top button on scroll
    const header = document.getElementById('header');
    const backToTop = document.getElementById('back-to-top');
    const onScroll = () => {
        if (header) {
            header.classList.toggle('fixed-top', window.scrollY > 40);
        }
        if (backToTop) {
            backToTop.classList.toggle('active', window.scrollY > 120);
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    backToTop?.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // 3. AOS-style Scroll Reveal Animations (fade-up / zoom-in with delay)
    const aosElements = document.querySelectorAll('[data-aos]');
    if ('IntersectionObserver' in window && aosElements.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const delay = parseInt(entry.target.getAttribute('data-aos-delay') || '0', 10);
                    setTimeout(() => {
                        entry.target.classList.add('aos-animate');
                    }, delay);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        aosElements.forEach((el) => observer.observe(el));
    } else {
        aosElements.forEach((el) => el.classList.add('aos-animate'));
    }

    // 4. Mobile Slide-In Drawer (Thumb-Friendly Burger)
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileOverlay = document.getElementById('mobile-menu-drawer');
    const mobileClose = document.getElementById('mobile-menu-close');

    const closeMobileMenu = () => {
        if (!mobileOverlay) return;
        mobileOverlay.classList.remove('is-open');
        mobileToggle?.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('overflow-hidden');
    };

    mobileToggle?.addEventListener('click', () => {
        if (!mobileOverlay) return;
        mobileOverlay.classList.add('is-open');
        mobileToggle.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');
    });
    mobileClose?.addEventListener('click', closeMobileMenu);
    mobileOverlay?.addEventListener('click', (e) => {
        if (e.target === mobileOverlay) closeMobileMenu();
    });

    // 5. Accordion submenus in Mobile Drawer
    document.querySelectorAll('[data-accordion-trigger]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = document.getElementById(btn.getAttribute('data-accordion-trigger'));
            if (!panel) return;
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!expanded));
            panel.classList.toggle('hidden');
            const chevron = btn.querySelector('[data-chevron]');
            if (chevron) chevron.classList.toggle('rotate-180');
        });
    });

    // 6. Pop-up Modals (Hero Get Started / Lightbox / Accessibility / Live Chat)
    const openModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };
    const closeModal = (modal) => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            openModal(btn.getAttribute('data-open-modal'));
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            closeModal(btn.closest('[data-modal]'));
        });
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal);
        });
    });

    // 7. Website Ramah Disabilitas Accessibility Pop-up & Text-to-Speech (id-ID)
    let currentFontScale = 100;
    let ttsEnabled = false;
    const ttsStatus = document.getElementById('a11y-tts-status');

    document.getElementById('a11y-font-inc')?.addEventListener('click', () => {
        currentFontScale = Math.min(130, currentFontScale + 10);
        document.documentElement.style.fontSize = `${currentFontScale}%`;
    });
    document.getElementById('a11y-font-dec')?.addEventListener('click', () => {
        currentFontScale = Math.max(90, currentFontScale - 10);
        document.documentElement.style.fontSize = `${currentFontScale}%`;
    });
    document.getElementById('a11y-contrast')?.addEventListener('click', () => {
        document.body.classList.toggle('high-contrast');
    });
    document.getElementById('a11y-reset')?.addEventListener('click', () => {
        currentFontScale = 100;
        document.documentElement.style.fontSize = '';
        document.body.classList.remove('high-contrast');
        if (window.speechSynthesis) window.speechSynthesis.cancel();
    });
    document.getElementById('a11y-tts-toggle')?.addEventListener('click', () => {
        ttsEnabled = !ttsEnabled;
        if (ttsStatus) {
            ttsStatus.textContent = ttsEnabled
                ? 'Aktif: Blok teks di halaman untuk dibacakan suara.'
                : 'Nonaktif';
        }
        if (!ttsEnabled && window.speechSynthesis) window.speechSynthesis.cancel();
    });
    document.addEventListener('mouseup', () => {
        if (!ttsEnabled || !window.speechSynthesis) return;
        const selected = window.getSelection()?.toString().trim();
        if (selected && selected.length > 2) {
            window.speechSynthesis.cancel();
            const utter = new SpeechSynthesisUtterance(selected);
            utter.lang = 'id-ID';
            window.speechSynthesis.speak(utter);
        }
    });

    // 8. Floating Live Chat Pop-up Widget (Tawk-style)
    const chatToggle = document.getElementById('live-chat-toggle');
    const chatPopup = document.getElementById('live-chat-popup');
    const chatClose = document.getElementById('live-chat-close');
    chatToggle?.addEventListener('click', () => chatPopup?.classList.toggle('hidden'));
    chatClose?.addEventListener('click', () => chatPopup?.classList.add('hidden'));

    // 9. Escape key closes any open modal/drawer/popup
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeMobileMenu();
            document.querySelectorAll('[data-modal]').forEach((m) => closeModal(m));
            chatPopup?.classList.add('hidden');
        }
    });

    // 10. Admin sidebar toggle
    const adminSidebarToggle = document.getElementById('admin-sidebar-toggle');
    const adminSidebar = document.getElementById('admin-sidebar');
    const adminSidebarOverlay = document.getElementById('admin-sidebar-overlay');
    const toggleAdminSidebar = (forceClose = false) => {
        if (!adminSidebar) return;
        const isOpen = !adminSidebar.classList.contains('-translate-x-full');
        if (forceClose || isOpen) {
            adminSidebar.classList.add('-translate-x-full');
            adminSidebarOverlay?.classList.add('hidden');
        } else {
            adminSidebar.classList.remove('-translate-x-full');
            adminSidebarOverlay?.classList.remove('hidden');
        }
    };
    adminSidebarToggle?.addEventListener('click', () => toggleAdminSidebar(false));
    adminSidebarOverlay?.addEventListener('click', () => toggleAdminSidebar(true));

    // 11. Profil showcase: perpindahan foto sederhana dan tab aktif hijau
    const profileImage = document.getElementById('profile-showcase-img');
    document.querySelectorAll('.profile-showcase-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
            if (!profileImage) return;
            const nextImage = tab.getAttribute('data-profile-image');
            const nextAlt = tab.getAttribute('data-profile-alt') || '';
            profileImage.classList.add('profile-image-switching');
            window.setTimeout(() => {
                profileImage.src = nextImage;
                profileImage.alt = nextAlt;
                profileImage.classList.remove('profile-image-switching');
            }, 150);

            document.querySelectorAll('.profile-showcase-tab').forEach((item) => {
                const active = item === tab;
                item.classList.toggle('is-active', active);
                item.classList.toggle('border-[#0F5C3A]', active);
                item.classList.toggle('bg-[#0F5C3A]', active);
                item.classList.toggle('text-white', active);
                item.classList.toggle('border-slate-300', !active);
                item.classList.toggle('bg-white', !active);
                item.classList.toggle('text-[#141B17]', !active);
                item.setAttribute('aria-selected', String(active));
            });

        });
    });

    // 12. Conditional form toggles & File preview
    document.querySelectorAll('[data-toggle-target]').forEach((el) => {
        const updateVisibility = () => {
            const target = document.getElementById(el.getAttribute('data-toggle-target'));
            if (!target) return;
            const showWhen = el.getAttribute('data-toggle-value');
            const isChecked = el.type === 'checkbox'
                ? el.checked
                : (showWhen ? showWhen.split(',').includes(el.value) : Boolean(el.value));
            target.classList.toggle('hidden', !isChecked);
        };
        el.addEventListener('change', updateVisibility);
        updateVisibility();
    });

    document.querySelectorAll('[data-file-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const output = document.getElementById(input.getAttribute('data-file-preview'));
            if (!output) return;
            const files = Array.from(input.files || []);
            output.textContent = files.length
                ? files.map((f) => `${f.name} (${(f.size / 1024).toFixed(1)} KB)`).join(' • ')
                : '';
        });
    });
});
