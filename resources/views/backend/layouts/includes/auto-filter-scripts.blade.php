<script>
/**
 * Global Universal Intelligent Auto-Filter System
 * Automatically filters listing tables & reports without needing ANY manual Filter button:
 * 1. Selects an option in any dropdown / Select2 (Type, Status, Supplier, Customer, Branch, Category, etc.)
 * 2. Changes start date, end date, or any date picker
 * 3. Types in search query, barcode, invoice no, purchase no, product name (debounced & Enter key)
 * 4. Automatically hides any manual Filter buttons across all pages
 */
(function ($) {
    'use strict';

    $(document).ready(function () {
        var searchDebounceTimer = null;
        var isSubmitting = false;

        // Helper to check if a form is a legitimate Filter/Search Form
        function isFilterForm($form) {
            if (!$form || !$form.length) return false;

            // Exclude modal forms, delete confirmation forms, and save/create/edit POST forms
            if ($form.closest('.modal').length) return false;
            if ($form.attr('id') === 'auditForm') return false;
            if ($form.hasClass('no-auto-filter')) return false;

            var method = ($form.attr('method') || 'GET').toUpperCase();
            if (method !== 'GET') return false;

            return true;
        }

        // Helper to submit the filter form cleanly and store input focus
        function submitFilterForm($form, $activeInput) {
            if (isSubmitting || !isFilterForm($form)) return;
            isSubmitting = true;

            // Save active input name/id to restore focus after reload
            if ($activeInput && $activeInput.length) {
                var inputIdentifier = $activeInput.attr('name') || $activeInput.attr('id');
                if (inputIdentifier) {
                    sessionStorage.setItem('auto_filter_focused_input', inputIdentifier);
                }
            }

            // Native submit without duplicate events
            $form[0].submit();
        }

        // Restore focus to search input if page was reloaded by auto-filter
        var lastFocused = sessionStorage.getItem('auto_filter_focused_input');
        if (lastFocused) {
            sessionStorage.removeItem('auto_filter_focused_input');
            setTimeout(function () {
                var $el = $('input[name="' + lastFocused + '"], #' + lastFocused);
                if ($el.length && $el.is(':visible')) {
                    $el.focus();
                    var val = $el.val();
                    if (val) {
                        $el[0].setSelectionRange(val.length, val.length);
                    }
                }
            }, 100);
        }

        // Function to hide/remove all manual Filter buttons in GET forms
        function hideAllFilterButtons() {
            $('form').each(function () {
                var $f = $(this);
                var method = ($f.attr('method') || 'GET').toUpperCase();
                if (method === 'GET' && !$f.closest('.modal').length && !$f.hasClass('keep-filter-btn')) {
                    $f.find('button[type="submit"], input[type="submit"], .btn-filter-action, .btn-filter, .filter-submit-btn, .add_list_btn:not(.add_list_btn_reset)').each(function () {
                        var $btn = $(this);
                        if (!$btn.attr('data-toggle') && !$btn.attr('data-target') && !$btn.hasClass('add_list_btn_reset') && !$btn.hasClass('btn-reset') && !$btn.hasClass('keep-btn')) {
                            $btn.remove();
                        }
                    });
                }
            });
        }
        hideAllFilterButtons();
        $(document).ajaxComplete(function () {
            hideAllFilterButtons();
        });

        // 1. Instant Auto-Filter on Standard Select & Select2 Change
        $(document).on('change', 'select', function (e) {
            var $select = $(this);
            var $form = $select.closest('form');
            if (isFilterForm($form)) {
                submitFilterForm($form);
            }
        });

        // Select2 event bindings for instant reaction
        $(document).on('select2:select select2:clear', 'select', function (e) {
            var $select = $(this);
            var $form = $select.closest('form');
            if (isFilterForm($form)) {
                setTimeout(function () {
                    submitFilterForm($form);
                }, 50);
            }
        });

        // 2. Instant Auto-Filter on Date Picker Change
        $(document).on('change', 'input[type="date"], input[type="datetime-local"], input.datepicker', function (e) {
            var $input = $(this);
            var $form = $input.closest('form');
            if (isFilterForm($form)) {
                submitFilterForm($form);
            }
        });

        // 3. Smart Debounced Auto-Filter on Barcode / Search / Text Inputs
        $(document).on('input keyup', 'input[type="text"], input[type="search"], input[data-barcode-input]', function (e) {
            var $input = $(this);
            var $form = $input.closest('form');

            if (!isFilterForm($form)) return;

            // If Enter key pressed, submit immediately
            if (e.type === 'keyup' && (e.key === 'Enter' || e.keyCode === 13)) {
                e.preventDefault();
                clearTimeout(searchDebounceTimer);
                submitFilterForm($form, $input);
                return;
            }

            // Don't auto-trigger on navigation keys (Shift, Ctrl, Alt, Arrow keys, Tab, etc.)
            if (e.type === 'keyup' && [16, 17, 18, 9, 27, 37, 38, 39, 40].indexOf(e.keyCode) !== -1) {
                return;
            }

            // Debounce for 450ms after typing stops
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(function () {
                submitFilterForm($form, $input);
            }, 450);
        });

        // 4. Submit immediately on blur / change of search inputs if value changed
        $(document).on('change', 'input[type="text"], input[type="search"]', function (e) {
            var $input = $(this);
            var $form = $input.closest('form');
            if (isFilterForm($form)) {
                clearTimeout(searchDebounceTimer);
                submitFilterForm($form, $input);
            }
        });
    });
})(jQuery);
</script>
