/* global HireOneBlogConfig */
(function () {
  'use strict';

  var cfg     = window.HireOneBlogConfig || {};
  var ajaxUrl = cfg.ajaxUrl || '';
  var nonce   = cfg.nonce   || '';
  var perPage = parseInt( cfg.perPage, 10 ) || 10;

  var state = { page: 1, search: '', loading: false };

  var root, contentArea, searchInput, searchIcon, searchClear, preloader, mainContent;

  // ── Preloader: hide skeleton, show real content ───────────────────────────────
  function revealContent() {
    if ( preloader )   preloader.style.display   = 'none';
    if ( mainContent ) mainContent.style.display = 'block';
    animateCards();
  }

  // ── AJAX: fetch grid + pagination ────────────────────────────────────────────
  function fetchPosts( opts ) {
    if ( state.loading ) return;
    state.loading = true;
    showSearchSpinner( true );

    var data = new FormData();
    data.append( 'action',   'hireone_blog_filter' );
    data.append( 'nonce',    nonce );
    data.append( 'per_page', perPage );
    data.append( 'page',     opts.page   !== undefined ? opts.page   : state.page );
    data.append( 'category', 0 );
    data.append( 'search',   opts.search !== undefined ? opts.search : state.search );

    fetch( ajaxUrl, { method: 'POST', body: data } )
      .then( function (r) { return r.json(); } )
      .then( function (res) {
        state.loading = false;
        showSearchSpinner( false );
        if ( res && res.success && contentArea ) {
          contentArea.innerHTML = res.data.html + res.data.pagination;
          bindPaginationClicks();
          animateCards();
        }
      } )
      .catch( function () {
        state.loading = false;
        showSearchSpinner( false );
      } );
  }

  // ── Search ────────────────────────────────────────────────────────────────────
  var searchTimer = null;

  function onSearchInput() {
    var val = searchInput ? searchInput.value : '';
    clearTimeout( searchTimer );
    updateClearBtn( val );
    searchTimer = setTimeout( function () {
      state.search = val;
      state.page   = 1;
      fetchPosts( { search: val, page: 1 } );
    }, 300 );
  }

  function onSearchClear() {
    if ( searchInput ) searchInput.value = '';
    state.search = '';
    state.page   = 1;
    updateClearBtn( '' );
    fetchPosts( { search: '', page: 1 } );
    if ( searchInput ) searchInput.focus();
  }

  function updateClearBtn( val ) {
    if ( !searchClear ) return;
    searchClear.style.display = val ? 'block' : 'none';
  }

  function showSearchSpinner( on ) {
    if ( !searchIcon ) return;
    if ( on ) {
      searchIcon.innerHTML = '<span class="ho-spinner"></span>';
    } else {
      searchIcon.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>';
    }
  }

  // ── Pagination ────────────────────────────────────────────────────────────────
  function bindPaginationClicks() {
    if ( !contentArea ) return;
    var nav = contentArea.querySelector( '.ho-pagination' );
    if ( !nav ) return;
    var total = parseInt( nav.dataset.total, 10 ) || 1;

    nav.querySelectorAll( '.ho-page-btn' ).forEach( function (btn) {
      btn.addEventListener( 'click', function () {
        var pg = parseInt( btn.dataset.page, 10 );
        if ( pg && pg !== state.page ) {
          state.page = pg;
          fetchPosts( { page: pg } );
          scrollToTop();
        }
      } );
    } );

    var prev = nav.querySelector( '.ho-page-prev' );
    var next = nav.querySelector( '.ho-page-next' );
    if ( prev ) prev.addEventListener( 'click', function () {
      if ( state.page > 1 ) { state.page--; fetchPosts( { page: state.page } ); scrollToTop(); }
    } );
    if ( next ) next.addEventListener( 'click', function () {
      if ( state.page < total ) { state.page++; fetchPosts( { page: state.page } ); scrollToTop(); }
    } );
  }

  function scrollToTop() {
    window.scrollTo( { top: root ? root.offsetTop - 40 : 0, behavior: 'smooth' } );
  }

  // ── Card entrance animation ───────────────────────────────────────────────────
  function animateCards() {
    if ( !contentArea ) return;
    contentArea.querySelectorAll( '.ho-card' ).forEach( function (card, i) {
      card.style.animationDelay = Math.min( i * 60, 480 ) + 'ms';
      card.classList.remove( 'ho-anim--fade-up' );
      void card.offsetWidth;
      card.classList.add( 'ho-anim--fade-up' );
    } );
  }

  // ── Init ──────────────────────────────────────────────────────────────────────
  function init() {
    root        = document.getElementById( 'hireone-blog-root' );
    contentArea = document.getElementById( 'ho-content-area' );
    searchInput = document.getElementById( 'ho-search-input' );
    searchIcon  = document.getElementById( 'ho-search-icon' );
    searchClear = document.getElementById( 'ho-search-clear' );
    preloader   = document.getElementById( 'ho-preloader' );
    mainContent = document.getElementById( 'ho-main-content' );

    if ( !root ) return;

    // Reveal content (hide preloader, show main)
    revealContent();

    if ( searchInput ) searchInput.addEventListener( 'input', onSearchInput );
    if ( searchClear ) searchClear.addEventListener( 'click', onSearchClear );

    bindPaginationClicks();
  }

  if ( document.readyState === 'loading' ) {
    document.addEventListener( 'DOMContentLoaded', init );
  } else {
    init();
  }

})();
