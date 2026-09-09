{{-- =========================================================================
     GLOBAL SPOTLIGHT COMMAND CENTER SEARCH MODAL
     Ultra-Fast Instant Universal Search across the entire application
     ========================================================================= --}}
<div id="globalSpotlightModal" class="global-spotlight-overlay" style="display: none;" tabindex="-1">
    <div class="global-spotlight-backdrop" onclick="closeGlobalSearch()"></div>
    
    <div class="global-spotlight-container">
        {{-- Search Header --}}
        <div class="spotlight-header">
            <div class="spotlight-search-box">
                <i class="feather icon-search spotlight-icon" id="spotlightSearchIcon"></i>
                <div class="spotlight-spinner spinner-border text-primary" id="spotlightSpinner" role="status" style="display: none;"></div>
                
                <input type="text" 
                       id="spotlightSearchInput" 
                       class="spotlight-input" 
                       placeholder="{{ __('Search products, invoices, customers, suppliers, reports, menus... (Ctrl+K)') }}" 
                       autocomplete="off" 
                       spellcheck="false">
                
                <button type="button" class="spotlight-clear-btn" id="spotlightClearBtn" onclick="clearSpotlightQuery()" style="display: none;" title="{{ __('Clear text') }}">
                    <i class="feather icon-x"></i>
                </button>
                <div class="spotlight-esc-chip" onclick="closeGlobalSearch()" title="{{ __('Close (Esc)') }}">
                    <kbd>ESC</kbd>
                </div>
            </div>

            {{-- Category Filter Pills --}}
            <div class="spotlight-filter-bar" id="spotlightFilterBar">
                <button type="button" class="filter-pill is-active" data-type="all" onclick="setSpotlightFilter('all', this)">
                    <i class="feather icon-grid"></i> {{ __('All') }}
                </button>
                <button type="button" class="filter-pill" data-type="navigation" onclick="setSpotlightFilter('navigation', this)">
                    <i class="feather icon-compass"></i> {{ __('Menus & Pages') }}
                </button>
                <button type="button" class="filter-pill" data-type="products" onclick="setSpotlightFilter('products', this)">
                    <i class="feather icon-box"></i> {{ __('Products') }}
                </button>
                <button type="button" class="filter-pill" data-type="invoices" onclick="setSpotlightFilter('invoices', this)">
                    <i class="feather icon-file-text"></i> {{ __('Orders & Bills') }}
                </button>
                <button type="button" class="filter-pill" data-type="customers" onclick="setSpotlightFilter('customers', this)">
                    <i class="feather icon-users"></i> {{ __('Customers') }}
                </button>
                <button type="button" class="filter-pill" data-type="suppliers" onclick="setSpotlightFilter('suppliers', this)">
                    <i class="feather icon-truck"></i> {{ __('Suppliers') }}
                </button>
                <button type="button" class="filter-pill" data-type="purchases" onclick="setSpotlightFilter('purchases', this)">
                    <i class="feather icon-shopping-bag"></i> {{ __('Purchases') }}
                </button>
                <button type="button" class="filter-pill" data-type="users" onclick="setSpotlightFilter('users', this)">
                    <i class="feather icon-user-check"></i> {{ __('Staff') }}
                </button>
            </div>
        </div>

        {{-- Search Results Body --}}
        <div class="spotlight-body" id="spotlightResultsBody">
            <div class="spotlight-loading text-center py-5" id="spotlightLoading" style="display: none;">
                <div class="spinner-border text-primary" role="status" style="width: 2.2rem; height: 2.2rem;"></div>
                <div class="text-muted mt-2 font-weight-500">{{ __('Searching across the system...') }}</div>
            </div>
            
            <div id="spotlightResultsContainer">
                {{-- Loaded via AJAX --}}
            </div>
        </div>

        {{-- Search Footer --}}
        <div class="spotlight-footer">
            <div class="spotlight-keys d-none d-sm-flex align-items-center gap-3">
                <span><kbd class="key-kbd">↑</kbd> <kbd class="key-kbd">↓</kbd> {{ __('Navigate') }}</span>
                <span><kbd class="key-kbd">↵</kbd> {{ __('Select') }}</span>
                <span><kbd class="key-kbd">ESC</kbd> {{ __('Close') }}</span>
            </div>
            <div class="spotlight-quick-link ml-auto">
                <a href="{{ route('invoice.create') }}" class="btn btn-xs btn-primary d-inline-flex align-items-center" style="border-radius: 6px; font-weight: 600; padding: 4px 10px; font-size: 11.5px;">
                    <i class="feather icon-shopping-cart mr-1"></i> {{ __('Open POS Billing') }}
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* =============================================================================
   SPOTLIGHT GLOBAL SEARCH STYLES
   ============================================================================= */
.global-spotlight-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    z-index: 99999;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 60px 15px 30px;
    box-sizing: border-box;
    overflow: hidden;
    animation: spotlightFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes spotlightFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.global-spotlight-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

.global-spotlight-container {
    position: relative;
    width: 100%;
    max-width: 780px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 25px 60px -12px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.1);
    display: flex;
    flex-direction: column;
    max-height: 82vh;
    overflow: hidden;
    z-index: 2;
    animation: spotlightScaleIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes spotlightScaleIn {
    from { transform: scale(0.96) translateY(-10px); opacity: 0; }
    to { transform: scale(1) translateY(0); opacity: 1; }
}

.dark-theme .global-spotlight-container {
    background: #18120e;
    box-shadow: 0 25px 60px -12px rgba(0, 0, 0, 0.8), 0 0 0 1px rgba(255, 255, 255, 0.08);
    color: #f1f5f9;
}

/* Header & Search Input */
.spotlight-header {
    border-bottom: 1px solid #e2e8f0;
    background: #ffffff;
    padding: 12px 16px 8px;
    flex-shrink: 0;
}
.dark-theme .spotlight-header {
    background: #18120e;
    border-bottom-color: #2e2118;
}

.spotlight-search-box {
    display: flex;
    align-items: center;
    position: relative;
    gap: 12px;
}

.spotlight-icon {
    font-size: 1.25rem;
    color: #872c00;
    flex-shrink: 0;
}
.dark-theme .spotlight-icon {
    color: #ff7828;
}

.spotlight-spinner {
    width: 1.2rem;
    height: 1.2rem;
    border-width: 2px;
    flex-shrink: 0;
}

.spotlight-input {
    width: 100%;
    border: none;
    outline: none;
    font-size: 1.05rem;
    font-weight: 600;
    color: #0f172a;
    background: transparent;
    padding: 6px 0;
}
.dark-theme .spotlight-input {
    color: #f8fafc;
}
.spotlight-input::placeholder {
    color: #94a3b8;
    font-weight: 500;
}

.spotlight-clear-btn {
    background: #f1f5f9;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    cursor: pointer;
    font-size: 12px;
    transition: all 0.2s;
    flex-shrink: 0;
}
.spotlight-clear-btn:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.dark-theme .spotlight-clear-btn {
    background: #2b1d14;
    color: #cbd5e1;
}

.spotlight-esc-chip {
    cursor: pointer;
    flex-shrink: 0;
}
.spotlight-esc-chip kbd {
    background: #f1f5f9;
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 6px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-family: inherit;
}
.dark-theme .spotlight-esc-chip kbd {
    background: #231913;
    color: #94a3b8;
    border-color: #3a281d;
}

/* Filter Pills */
.spotlight-filter-bar {
    display: flex;
    align-items: center;
    gap: 6px;
    overflow-x: auto;
    padding-top: 10px;
    padding-bottom: 4px;
    scrollbar-width: none;
}
.spotlight-filter-bar::-webkit-scrollbar {
    display: none;
}

.filter-pill {
    background: #f1f5f9;
    border: 1px solid transparent;
    color: #475569;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.2s ease;
}
.filter-pill:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.filter-pill.is-active {
    background: #872c00;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(135, 44, 0, 0.25);
}
.dark-theme .filter-pill {
    background: #231913;
    color: #cbd5e1;
    border-color: #3a281d;
}
.dark-theme .filter-pill.is-active {
    background: #872c00;
    color: #ffffff;
    border-color: #ff7828;
}

/* Body / Results */
.spotlight-body {
    flex: 1;
    overflow-y: auto;
    padding: 12px 16px;
    min-height: 250px;
    max-height: calc(82vh - 125px);
}

.spotlight-group {
    margin-bottom: 18px;
}
.spotlight-group:last-child {
    margin-bottom: 6px;
}

.spotlight-group-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    margin-bottom: 6px;
    padding-left: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.dark-theme .spotlight-group-title {
    color: #94a3b8;
}

.spotlight-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 12px;
    border-radius: 10px;
    margin-bottom: 4px;
    text-decoration: none !important;
    color: inherit !important;
    cursor: pointer;
    background: transparent;
    border: 1px solid transparent;
    transition: all 0.15s ease;
}

.spotlight-item:hover,
.spotlight-item.is-selected {
    background: #f8fafc;
    border-color: #e2e8f0;
    transform: translateX(2px);
}
.dark-theme .spotlight-item:hover,
.dark-theme .spotlight-item.is-selected {
    background: #231913;
    border-color: #3a281d;
}

.spotlight-item-left {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
    min-width: 0;
}

.spotlight-item-icon {
    width: 38px;
    height: 38px;
    border-radius: 9px;
    background: #f1f5f9;
    color: #872c00;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    overflow: hidden;
}
.dark-theme .spotlight-item-icon {
    background: #2a1e16;
    color: #ff914d;
}

.spotlight-item-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.spotlight-item-info {
    flex: 1;
    min-width: 0;
}

.spotlight-item-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dark-theme .spotlight-item-title {
    color: #f1f5f9;
}

.spotlight-item-subtitle {
    font-size: 11.5px;
    color: #64748b;
    margin-top: 1px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dark-theme .spotlight-item-subtitle {
    color: #94a3b8;
}

.spotlight-item-meta {
    font-size: 11px;
    color: #872c00;
    font-weight: 600;
    margin-top: 2px;
}
.dark-theme .spotlight-item-meta {
    color: #ff914d;
}

.spotlight-item-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    margin-left: 10px;
}

.spotlight-enter-icon {
    color: #94a3b8;
    font-size: 12px;
    opacity: 0;
    transition: opacity 0.15s;
}
.spotlight-item:hover .spotlight-enter-icon,
.spotlight-item.is-selected .spotlight-enter-icon {
    opacity: 1;
    color: #872c00;
}

mark.spotlight-mark {
    background: #ffedd5;
    color: #872c00;
    padding: 0 2px;
    border-radius: 3px;
    font-weight: 800;
}
.dark-theme mark.spotlight-mark {
    background: #4a2105;
    color: #ffedd5;
}

/* Empty State */
.spotlight-empty {
    text-align: center;
    padding: 40px 20px;
    color: #64748b;
}
.spotlight-empty-icon {
    font-size: 40px;
    color: #cbd5e1;
    margin-bottom: 12px;
}

/* Footer */
.spotlight-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 16px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    font-size: 11.5px;
    color: #64748b;
    flex-shrink: 0;
}
.dark-theme .spotlight-footer {
    background: #150f0c;
    border-top-color: #2e2118;
    color: #94a3b8;
}

.key-kbd {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    padding: 1px 5px;
    font-size: 10px;
    font-weight: 700;
    color: #475569;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}
.dark-theme .key-kbd {
    background: #231913;
    border-color: #3a281d;
    color: #cbd5e1;
}

@media (max-width: 640px) {
    .global-spotlight-overlay {
        padding: 10px;
        align-items: flex-start;
    }
    .global-spotlight-container {
        max-height: 92vh;
        border-radius: 12px;
    }
}
</style>

<script>
/* =============================================================================
   SPOTLIGHT GLOBAL SEARCH LOGIC (AJAX & REALTIME KEYBOARD HANDLERS)
   ============================================================================= */
let spotlightSearchTimeout = null;
let currentSpotlightFilter = 'all';
let spotlightSelectedIndex = -1;

function openGlobalSearch(initialQuery = '') {
    const modal = document.getElementById('globalSpotlightModal');
    const input = document.getElementById('spotlightSearchInput');
    if (!modal || !input) return;

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    if (initialQuery) {
        input.value = initialQuery;
    }
    
    // Focus search input
    setTimeout(() => {
        input.focus();
        if (input.value) {
            input.select();
            performSpotlightSearch(input.value);
        } else {
            performSpotlightSearch('');
        }
    }, 50);
}

function closeGlobalSearch() {
    const modal = document.getElementById('globalSpotlightModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function clearSpotlightQuery() {
    const input = document.getElementById('spotlightSearchInput');
    if (input) {
        input.value = '';
        input.focus();
        document.getElementById('spotlightClearBtn').style.display = 'none';
        performSpotlightSearch('');
    }
}

function setSpotlightFilter(filterType, element) {
    currentSpotlightFilter = filterType;
    document.querySelectorAll('#spotlightFilterBar .filter-pill').forEach(btn => btn.classList.remove('is-active'));
    if (element) {
        element.classList.add('is-active');
    }
    const input = document.getElementById('spotlightSearchInput');
    performSpotlightSearch(input ? input.value : '');
}

function performSpotlightSearch(query) {
    const clearBtn = document.getElementById('spotlightClearBtn');
    const spinner = document.getElementById('spotlightSpinner');
    const searchIcon = document.getElementById('spotlightSearchIcon');
    const resultsContainer = document.getElementById('spotlightResultsContainer');
    const loadingState = document.getElementById('spotlightLoading');

    if (query && query.length > 0) {
        if (clearBtn) clearBtn.style.display = 'flex';
    } else {
        if (clearBtn) clearBtn.style.display = 'none';
    }

    if (spinner) spinner.style.display = 'block';
    if (searchIcon) searchIcon.style.display = 'none';

    clearTimeout(spotlightSearchTimeout);
    spotlightSearchTimeout = setTimeout(() => {
        fetch(`{{ route('global.search') }}?q=${encodeURIComponent(query)}&type=${currentSpotlightFilter}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (spinner) spinner.style.display = 'none';
            if (searchIcon) searchIcon.style.display = 'block';
            renderSpotlightResults(data, query);
        })
        .catch(err => {
            console.error('Global search error:', err);
            if (spinner) spinner.style.display = 'none';
            if (searchIcon) searchIcon.style.display = 'block';
            resultsContainer.innerHTML = `
                <div class="spotlight-empty">
                    <div class="spotlight-empty-icon"><i class="feather icon-alert-circle text-danger"></i></div>
                    <h5>{{ __('Search request failed') }}</h5>
                    <p class="text-muted font-12">{{ __('Please check server connection and try again.') }}</p>
                </div>
            `;
        });
    }, 150);
}

function highlightMatch(text, query) {
    if (!query || !text) return text || '';
    const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
    return String(text).replace(regex, '<mark class="spotlight-mark">$1</mark>');
}

function renderSpotlightResults(data, query) {
    const container = document.getElementById('spotlightResultsContainer');
    if (!container) return;

    spotlightSelectedIndex = -1;
    let html = '';

    const sections = data.sections || {};
    const sectionKeys = Object.keys(sections);

    if (sectionKeys.length === 0 || (data.total_count === 0 && query.trim() !== '')) {
        html = `
            <div class="spotlight-empty">
                <div class="spotlight-empty-icon"><i class="feather icon-search"></i></div>
                <h6 class="font-weight-bold">{{ __('No results found for') }} "<b>${escapeHtml(query)}</b>"</h6>
                <p class="text-muted font-12 mb-3">{{ __('Try searching for product name, barcode, invoice ID, customer phone number, or menu name.') }}</p>
                <div class="d-flex justify-content-center flex-wrap gap-2">
                    <button class="btn btn-sm btn-outline-secondary" onclick="setSpotlightFilter('all'); document.getElementById('spotlightSearchInput').value=''; performSpotlightSearch('');">
                        <i class="feather icon-refresh-cw mr-1"></i> {{ __('View Shortcuts') }}
                    </button>
                    <a href="{{ route('invoice.create') }}" class="btn btn-sm btn-primary">
                        <i class="feather icon-plus mr-1"></i> {{ __('New POS Sale') }}
                    </a>
                </div>
            </div>
        `;
        container.innerHTML = html;
        return;
    }

    sectionKeys.forEach(secKey => {
        const section = sections[secKey];
        if (!section || !section.items || section.items.length === 0) return;

        html += `
            <div class="spotlight-group">
                <div class="spotlight-group-title">
                    <i class="${section.icon || 'feather icon-layers'}"></i>
                    <span>${section.title}</span>
                    <span class="badge badge-light px-1.5 py-0.5 ml-1" style="font-size: 10px; font-weight: 700;">${section.items.length}</span>
                </div>
                <div class="spotlight-items-list">
        `;

        section.items.forEach(item => {
            const highlightedTitle = highlightMatch(item.title, query);
            const highlightedSub = highlightMatch(item.subtitle, query);

            let iconHtml = '';
            if (item.image) {
                iconHtml = `<img src="${item.image}" alt="">`;
            } else {
                iconHtml = `<i class="${item.icon || 'feather icon-arrow-right'}"></i>`;
            }

            let badgeHtml = '';
            if (item.badge) {
                badgeHtml = `<span class="badge ${item.badge_class || 'badge-secondary'} px-2 py-1" style="font-size: 10.5px; font-weight: 700;">${item.badge}</span>`;
            }

            let printBtnHtml = '';
            if (item.print_url) {
                printBtnHtml = `
                    <a href="${item.print_url}" target="_blank" class="btn btn-xs btn-outline-dark ml-1" title="{{ __('Print Receipt') }}" onclick="event.stopPropagation();">
                        <i class="feather icon-printer"></i>
                    </a>
                `;
            }

            html += `
                <a href="${item.url}" class="spotlight-item" data-url="${item.url}">
                    <div class="spotlight-item-left">
                        <div class="spotlight-item-icon">
                            ${iconHtml}
                        </div>
                        <div class="spotlight-item-info">
                            <div class="spotlight-item-title">${highlightedTitle}</div>
                            ${item.subtitle ? `<div class="spotlight-item-subtitle">${highlightedSub}</div>` : ''}
                            ${item.meta ? `<div class="spotlight-item-meta">${item.meta}</div>` : ''}
                        </div>
                    </div>
                    <div class="spotlight-item-right">
                        ${badgeHtml}
                        ${printBtnHtml}
                        <i class="feather icon-arrow-right spotlight-enter-icon"></i>
                    </div>
                </a>
            `;
        });

        html += `
                </div>
            </div>
        `;
    });

    container.innerHTML = html;

    // Highlight first item by default
    updateSpotlightSelection(0);
}

function escapeHtml(text) {
    if (!text) return '';
    return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
}

function updateSpotlightSelection(newIndex) {
    const items = document.querySelectorAll('#spotlightResultsContainer .spotlight-item');
    if (items.length === 0) {
        spotlightSelectedIndex = -1;
        return;
    }

    if (newIndex < 0) newIndex = items.length - 1;
    if (newIndex >= items.length) newIndex = 0;

    items.forEach((item, idx) => {
        if (idx === newIndex) {
            item.classList.add('is-selected');
            item.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        } else {
            item.classList.remove('is-selected');
        }
    });

    spotlightSelectedIndex = newIndex;
}

// Global Event Listeners for Keyboard & Input
document.addEventListener('DOMContentLoaded', function() {
    const spotlightInput = document.getElementById('spotlightSearchInput');
    const globalTopSearch = document.getElementById('globalTopSearch');

    // Clicking topbar search input opens Spotlight
    if (globalTopSearch) {
        globalTopSearch.addEventListener('click', function(e) {
            e.preventDefault();
            openGlobalSearch(this.value);
        });
        globalTopSearch.addEventListener('focus', function(e) {
            e.preventDefault();
            openGlobalSearch(this.value);
            this.blur();
        });
    }

    // Typing in Spotlight input triggers search
    if (spotlightInput) {
        spotlightInput.addEventListener('input', function() {
            performSpotlightSearch(this.value);
        });

        spotlightInput.addEventListener('keydown', function(e) {
            const items = document.querySelectorAll('#spotlightResultsContainer .spotlight-item');

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                updateSpotlightSelection(spotlightSelectedIndex + 1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                updateSpotlightSelection(spotlightSelectedIndex - 1);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (spotlightSelectedIndex >= 0 && items[spotlightSelectedIndex]) {
                    const url = items[spotlightSelectedIndex].getAttribute('data-url');
                    if (url) {
                        window.location.href = url;
                    }
                }
            } else if (e.key === 'Escape') {
                e.preventDefault();
                closeGlobalSearch();
            }
        });
    }

    // Keyboard Shortcut: Ctrl+K or Cmd+K
    window.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            const modal = document.getElementById('globalSpotlightModal');
            if (modal && modal.style.display === 'flex') {
                closeGlobalSearch();
            } else {
                openGlobalSearch();
            }
        }
        if (e.key === 'Escape') {
            const modal = document.getElementById('globalSpotlightModal');
            if (modal && modal.style.display === 'flex') {
                closeGlobalSearch();
            }
        }
    });
});
</script>