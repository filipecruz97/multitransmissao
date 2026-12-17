/**
 * Multi-Transmissão — Vanilla JS (ES Modules)
 * Zero external UI framework dependencies.
 */

const initStickyHeader = () => {
    const header = document.querySelector('[data-site-header]');
    if (!header) return;

    const update = () => {
        if (window.scrollY > 36) {
            header.classList.add('bg-obsidian/96', 'shadow-xl', 'backdrop-blur-md', 'py-2.5');
            header.classList.remove('bg-obsidian/70', 'py-4');
        } else {
            header.classList.remove('bg-obsidian/96', 'shadow-xl', 'backdrop-blur-md', 'py-2.5');
            header.classList.add('bg-obsidian/70', 'py-4');
        }
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
};

const initMobileMenu = () => {
    const toggle = document.querySelector('[data-menu-toggle]');
    const drawer = document.querySelector('[data-mobile-menu]');
    const closeBtns = document.querySelectorAll('[data-menu-close]');
    if (!toggle || !drawer) return;

    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        drawer.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
    };

    toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        setOpen(!isOpen);
    });

    closeBtns.forEach((btn) => btn.addEventListener('click', () => setOpen(false)));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });
};

const initAccordions = () => {
    document.querySelectorAll('[data-acc-item]').forEach((item) => {
        const trigger = item.querySelector('[data-acc-trigger]');
        const panel = item.querySelector('[data-acc-panel]');
        const icon = item.querySelector('[data-acc-icon]');
        if (!trigger || !panel) return;

        trigger.addEventListener('click', () => {
            const expanded = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', String(!expanded));
            panel.classList.toggle('hidden', expanded);
            if (icon) {
                icon.classList.toggle('rotate-45', !expanded);
            }
        });
    });
};

const initLightbox = () => {
    const modal = document.querySelector('[data-lightbox-modal]');
    if (!modal) return;

    const imgEl = modal.querySelector('[data-lightbox-img]');
    const titleEl = modal.querySelector('[data-lightbox-title]');
    const closeEls = modal.querySelectorAll('[data-lightbox-close]');

    const close = () => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-lightbox-src]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const src = trigger.getAttribute('data-lightbox-src');
            const title = trigger.getAttribute('data-lightbox-caption') || '';
            if (imgEl && src) {
                imgEl.src = src;
                imgEl.alt = title;
            }
            if (titleEl) {
                titleEl.textContent = title;
            }
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    closeEls.forEach((el) => el.addEventListener('click', close));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            close();
        }
    });
};

const initContactForms = () => {
    document.querySelectorAll('[data-contact-form]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = form.querySelector('[type="submit"]');
            const statusBox = form.querySelector('[data-form-status]');
            const originalLabel = submitBtn ? submitBtn.innerHTML : '';

            // Clear previous field errors
            form.querySelectorAll('[data-field-error]').forEach((el) => {
                el.textContent = '';
                el.classList.add('hidden');
            });
            if (statusBox) {
                statusBox.className = 'hidden';
                statusBox.textContent = '';
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Enviando orçamento...';
            }

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                const data = await response.json();

                if (!response.ok) {
                    if (response.status === 422 && data.errors) {
                        Object.entries(data.errors).forEach(([field, messages]) => {
                            const errEl = form.querySelector(`[data-field-error="${field}"]`);
                            if (errEl && messages.length) {
                                errEl.textContent = messages[0];
                                errEl.classList.remove('hidden');
                            }
                        });
                    }
                    if (statusBox) {
                        statusBox.textContent = data.message || 'Verifique os campos destacados e tente novamente.';
                        statusBox.className = 'mt-4 rounded-[3px] border border-brand-red/60 bg-brand-red/15 px-4 py-3 text-lg text-white';
                    }
                    return;
                }

                form.reset();
                if (statusBox) {
                    statusBox.innerHTML = data.message || 'Recebemos sua solicitação! Nossa equipe entrará em contato em breve.';
                    statusBox.className = 'mt-4 rounded-[3px] border border-emerald-500/60 bg-emerald-500/15 px-4 py-3 text-lg text-emerald-200';
                }
            } catch {
                if (statusBox) {
                    statusBox.textContent = 'Não foi possível enviar no momento. Chame diretamente no nosso WhatsApp (41) 99846-0098.';
                    statusBox.className = 'mt-4 rounded-[3px] border border-brand-red/60 bg-brand-red/15 px-4 py-3 text-lg text-white';
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalLabel;
                }
            }
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initStickyHeader();
    initMobileMenu();
    initAccordions();
    initLightbox();
    initContactForms();
});
