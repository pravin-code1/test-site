/* global OneOpsBlogConfig */
(function() {
    'use strict';

    // ── Configuration from wp_localize_script ──
    var cfg = window.OneOpsBlogConfig || {};

    // ── State ──
    var state = {
        page: 1,
        search: '',
        loading: false,
        hasMore: true
    };

    // ── DOM References ──
    var root, grid, searchInput, searchIcon, searchClear,
        preloader, mainContent, loadMoreBtn, newsletterForm;

    // ── Search debounce timer ──
    var searchTimer = null;

    /**
     * Initialize the module: cache DOM references, bind events, reveal content.
     */
    function init() {
        root        = document.getElementById('oneops-blog-root');
        grid        = document.getElementById('oob-grid');
        searchInput = document.getElementById('oob-search-input');
        searchIcon  = document.getElementById('oob-search-icon');
        searchClear = document.getElementById('oob-search-clear');
        preloader   = document.getElementById('oob-preloader');
        mainContent = document.getElementById('oob-main-content');
        loadMoreBtn = document.getElementById('oob-load-more-btn');
        newsletterForm = document.getElementById('oob-newsletter-form');

        if (!root) return;

        revealContent();

        if (searchInput) searchInput.addEventListener('input', onSearchInput);
        if (searchClear) searchClear.addEventListener('click', onSearchClear);
        if (loadMoreBtn) loadMoreBtn.addEventListener('click', onLoadMore);
        if (newsletterForm) newsletterForm.addEventListener('submit', onNewsletterSubmit);
    }

    /**
     * Hide the preloader and reveal the main content area.
     */
    function revealContent() {
        if (preloader) preloader.style.display = 'none';
        if (mainContent) mainContent.style.display = '';
    }

    // ── Helper: show/hide clear button based on search value ──

    /**
     * Show or hide the search clear button depending on whether there is input.
     */
    function updateClearBtn(val) {
        if (!searchClear) return;
        searchClear.style.display = val.length > 0 ? '' : 'none';
    }

    // ── Helper: show/hide load-more button ──

    /**
     * Show the load-more button.
     */
    function showLoadMoreBtn() {
        if (loadMoreBtn) loadMoreBtn.style.display = '';
    }

    /**
     * Hide the load-more button.
     */
    function hideLoadMoreBtn() {
        if (loadMoreBtn) loadMoreBtn.style.display = 'none';
    }

    /**
     * Handle search input with 300ms debounce.
     * Resets page to 1 and replaces the grid content.
     */
    function onSearchInput() {
        var val = searchInput.value.trim();
        clearTimeout(searchTimer);
        updateClearBtn(val);

        searchTimer = setTimeout(function() {
            state.search = val;
            state.page = 1;
            state.hasMore = true;
            fetchAndReplaceGrid({ search: val, page: 1 });
        }, 300);
    }

    /**
     * Handle clearing the search input.
     * Resets search state and reloads the default grid.
     */
    function onSearchClear() {
        if (searchInput) searchInput.value = '';
        updateClearBtn('');
        clearTimeout(searchTimer);
        state.search = '';
        state.page = 1;
        state.hasMore = true;
        fetchAndReplaceGrid({ search: '', page: 1 });
    }

    /**
     * POST to AJAX endpoint and replace the grid content entirely.
     * Updates has_more state and toggles the load-more button visibility.
     * On network error: reverts state and re-enables controls.
     */
    function fetchAndReplaceGrid(opts) {
        if (state.loading) return;
        state.loading = true;

        var data = new FormData();
        data.append('action', 'oneops_blog_filter');
        data.append('nonce', cfg.nonce);
        data.append('per_page', cfg.perPage);
        data.append('page', opts.page);
        data.append('search', opts.search);

        fetch(cfg.ajaxUrl, { method: 'POST', body: data })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                state.loading = false;
                if (res && res.success) {
                    grid.innerHTML = res.data.html;
                    state.hasMore = res.data.has_more;
                    if (state.hasMore) {
                        showLoadMoreBtn();
                    } else {
                        hideLoadMoreBtn();
                    }
                }
            })
            .catch(function() {
                // Network error: revert state, re-enable controls
                state.loading = false;
                state.page = 1;
                state.search = searchInput ? searchInput.value.trim() : '';
            });
    }

    /**
     * Handle load-more button click.
     * Guards against concurrent requests and no-more-pages state.
     * Appends new cards to the grid on success; reverts page on failure.
     */
    function onLoadMore() {
        if (state.loading || !state.hasMore) return;
        state.loading = true;
        state.page++;

        var data = new FormData();
        data.append('action', 'oneops_blog_filter');
        data.append('nonce', cfg.nonce);
        data.append('per_page', cfg.perPage);
        data.append('page', state.page);
        data.append('search', state.search);

        fetch(cfg.ajaxUrl, { method: 'POST', body: data })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                state.loading = false;
                if (res && res.success) {
                    if (grid) {
                        grid.insertAdjacentHTML('beforeend', res.data.html);
                    }
                    state.hasMore = res.data.has_more;
                    if (!state.hasMore) hideLoadMoreBtn();
                }
            })
            .catch(function() {
                state.loading = false;
                state.page--;
            });
    }

    /**
     * Handle newsletter form submission via AJAX.
     * Prevents page reload, POSTs email to the server, and shows success/error message.
     */
    function onNewsletterSubmit(e) {
        e.preventDefault();

        var emailInput = newsletterForm.querySelector('input[type="email"]');
        if (!emailInput) return;

        var email = emailInput.value.trim();
        if (!email) return;

        var data = new FormData();
        data.append('action', 'oneops_blog_subscribe');
        data.append('nonce', cfg.nonce);
        data.append('email', email);

        fetch(cfg.ajaxUrl, { method: 'POST', body: data })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res && res.success) {
                    newsletterForm.innerHTML = '<p class="oob-newsletter-success">Thank you for subscribing!</p>';
                } else {
                    showNewsletterError(res && res.data && res.data.message ? res.data.message : 'Subscription failed. Please try again.');
                }
            })
            .catch(function() {
                showNewsletterError('A network error occurred. Please try again.');
            });
    }

    /**
     * Display an error message below the newsletter form.
     */
    function showNewsletterError(message) {
        var existing = newsletterForm.querySelector('.oob-newsletter-error');
        if (existing) existing.remove();

        var errorEl = document.createElement('p');
        errorEl.className = 'oob-newsletter-error';
        errorEl.textContent = message;
        newsletterForm.appendChild(errorEl);
    }

    /**
     * Animate cards in the grid with a staggered fade-up effect.
     */
    function animateCards() {
        var cards = grid ? grid.querySelectorAll('.oob-card') : [];
        for (var i = 0; i < cards.length; i++) {
            (function(card, delay) {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(function() {
                    card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, delay);
            })(cards[i], i * 80);
        }
    }

    // ── Entry Point ──
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
