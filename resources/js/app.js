import './bootstrap';

const slideshowState = new Map();
let commandBindingsAttached = false;

const initRevealAnimations = () => {
    const revealElements = Array.from(document.querySelectorAll('.sms-reveal'));

    revealElements.forEach((element, index) => {
        if (!element.dataset.revealDelay) {
            element.style.transitionDelay = `${Math.min(index * 45, 320)}ms`;
        }
    });

    if (!('IntersectionObserver' in window)) {
        revealElements.forEach((element) => element.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries, localObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                localObserver.unobserve(entry.target);
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -8% 0px' }
    );

    revealElements.forEach((element) => {
        if (element.classList.contains('is-visible')) {
            return;
        }

        observer.observe(element);
    });
};

const cleanupSlideshows = () => {
    for (const [root, state] of slideshowState.entries()) {
        if (document.body.contains(root)) {
            continue;
        }

        state.destroy();
        slideshowState.delete(root);
    }
};

const initSlideshows = () => {
    cleanupSlideshows();

    document.querySelectorAll('[data-slideshow]').forEach((root) => {
        if (slideshowState.has(root)) {
            return;
        }

        const slides = Array.from(root.querySelectorAll('[data-slide]'));
        const dots = Array.from(root.querySelectorAll('[data-slide-dot]'));
        const intervalMs = Number(root.dataset.interval || 5000);

        if (slides.length <= 1) {
            return;
        }

        let activeIndex = 0;
        let timer;

        const setActive = (nextIndex) => {
            activeIndex = (nextIndex + slides.length) % slides.length;

            slides.forEach((slide, index) => {
                slide.classList.toggle('is-active', index === activeIndex);
            });

            dots.forEach((dot, index) => {
                dot.classList.toggle('is-active', index === activeIndex);
            });
        };

        const start = () => {
            timer = window.setInterval(() => setActive(activeIndex + 1), intervalMs);
        };

        const stop = () => window.clearInterval(timer);

        const restart = () => {
            stop();
            start();
        };

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                setActive(index);
                restart();
            });
        });

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        root.addEventListener('focusin', stop);
        root.addEventListener('focusout', restart);

        setActive(0);
        start();

        slideshowState.set(root, { destroy: stop });
    });
};

const persistWidgetOrder = async (scope, order) => {
    try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        if (!token) {
            return;
        }

        await fetch('/dashboard/preferences/widgets', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ scope, order }),
        });
    } catch (error) {
        console.error('Failed to save widget order', error);
    }
};

const initWidgetBoards = () => {
    document.querySelectorAll('[data-widget-board]').forEach((board) => {
        if (board.dataset.widgetInit === '1') {
            return;
        }

        board.dataset.widgetInit = '1';
        const scope = board.dataset.widgetScope;
        const widgets = Array.from(board.querySelectorAll('[data-widget]'));
        const preferredOrder = (() => {
            try {
                return JSON.parse(board.dataset.widgetOrder || '[]');
            } catch (error) {
                return [];
            }
        })();

        if (preferredOrder.length) {
            const widgetMap = new Map(widgets.map((widget) => [widget.dataset.widget, widget]));
            preferredOrder.forEach((id) => {
                const widget = widgetMap.get(id);
                if (!widget) {
                    return;
                }

                board.appendChild(widget);
            });
        }

        let draggedWidget = null;
        let isDirty = false;

        widgets.forEach((widget) => {
            widget.draggable = true;
            widget.classList.add('sms-widget');

            widget.addEventListener('dragstart', (event) => {
                draggedWidget = widget;
                widget.classList.add('sms-widget-dragging');
                event.dataTransfer?.setData('text/plain', widget.dataset.widget || '');
                event.dataTransfer?.setDragImage(widget, 24, 24);
            });

            widget.addEventListener('dragend', () => {
                widget.classList.remove('sms-widget-dragging');
                draggedWidget = null;

                if (!isDirty || !scope) {
                    return;
                }

                isDirty = false;
                const order = Array.from(board.querySelectorAll('[data-widget]'))
                    .map((item) => item.dataset.widget)
                    .filter(Boolean);

                persistWidgetOrder(scope, order);
            });

            widget.addEventListener('dragover', (event) => {
                if (!draggedWidget || draggedWidget === widget) {
                    return;
                }

                event.preventDefault();
                const rect = widget.getBoundingClientRect();
                const shouldInsertBefore = event.clientY < rect.top + rect.height / 2;
                const referenceNode = shouldInsertBefore ? widget : widget.nextElementSibling;

                if (referenceNode === draggedWidget || draggedWidget.nextElementSibling === referenceNode) {
                    return;
                }

                board.insertBefore(draggedWidget, referenceNode);
                isDirty = true;
            });
        });
    });
};

const initSidebarSearch = () => {
    document.querySelectorAll('[data-sidebar-search]').forEach((input) => {
        if (input.dataset.sidebarSearchInit === '1') {
            return;
        }

        const nav = document.querySelector('[data-sidebar-nav]');

        if (!nav) {
            return;
        }

        const sectionMap = Array.from(nav.children)
            .filter((element) => element.tagName.toLowerCase() === 'div')
            .map((section) => ({
                section,
                links: Array.from(section.querySelectorAll('a')),
            }));

        const filter = () => {
            const query = input.value.trim().toLowerCase();

            sectionMap.forEach(({ section, links }) => {
                let visibleCount = 0;

                links.forEach((link) => {
                    const label = (link.dataset.navLabel || link.textContent || '').trim().toLowerCase();
                    const visible = query === '' || label.includes(query);
                    link.classList.toggle('hidden', !visible);
                    visibleCount += visible ? 1 : 0;
                });

                section.classList.toggle('hidden', query !== '' && visibleCount === 0);
            });
        };

        input.dataset.sidebarSearchInit = '1';
        input.addEventListener('input', filter);
        filter();
    });
};

const initCommandPalette = () => {
    const palette = document.querySelector('[data-command-palette]');
    const search = palette?.querySelector('[data-command-search]');
    const items = Array.from(palette?.querySelectorAll('[data-command-item]') || []);
    const openButtons = Array.from(document.querySelectorAll('[data-command-open]'));

    if (!palette || !search || !items.length) {
        return;
    }

    const openPalette = () => {
        palette.classList.remove('hidden');
        palette.classList.add('flex');
        search.value = '';
        items.forEach((item) => {
            item.classList.remove('hidden');
        });
        window.setTimeout(() => search.focus(), 10);
    };

    const closePalette = () => {
        palette.classList.add('hidden');
        palette.classList.remove('flex');
    };

    if (!commandBindingsAttached) {
        document.addEventListener('keydown', (event) => {
            if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                openPalette();
                return;
            }

            if (event.key === 'Escape') {
                closePalette();
            }
        });

        commandBindingsAttached = true;
    }

    openButtons.forEach((button) => {
        if (button.dataset.commandInit === '1') {
            return;
        }

        button.dataset.commandInit = '1';
        button.addEventListener('click', openPalette);
    });

    if (search.dataset.commandInit !== '1') {
        search.dataset.commandInit = '1';
        search.addEventListener('input', () => {
            const query = search.value.trim().toLowerCase();

            items.forEach((item) => {
                const label = (item.dataset.commandLabel || item.textContent || '').toLowerCase();
                item.classList.toggle('hidden', query.length > 0 && !label.includes(query));
            });
        });

        search.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter') {
                return;
            }

            const firstVisibleItem = items.find((item) => !item.classList.contains('hidden'));

            if (!firstVisibleItem) {
                return;
            }

            event.preventDefault();
            firstVisibleItem.click();
            closePalette();
        });
    }

    items.forEach((item) => {
        if (item.dataset.commandItemInit === '1') {
            return;
        }

        item.dataset.commandItemInit = '1';
        item.addEventListener('click', closePalette);
    });

    if (palette.dataset.commandInit !== '1') {
        palette.dataset.commandInit = '1';
        palette.addEventListener('click', (event) => {
            if (event.target === palette) {
                closePalette();
            }
        });
    }
};

const initUi = () => {
    initRevealAnimations();
    initSlideshows();
    initWidgetBoards();
    initSidebarSearch();
    initCommandPalette();
};

document.addEventListener('DOMContentLoaded', initUi);
document.addEventListener('livewire:navigated', initUi);
