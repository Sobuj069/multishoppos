<script>
/**
 * Global Intelligent Auto-Filter System
 * Automatically filters listing tables & reports whenever the user:
 * 1. Selects an option in any dropdown / Select2 (Supplier, Customer, Branch, Category, etc.)
 * 2. Changes start date, end date, or any date picker
 * 3. Types in barcode, invoice no, purchase no, product name, or search query (with smart debounce & Enter key)
 */
(function ($) {
    'use strict';

    $(document).ready(function () {
        var searchDebounceTimer = null;
        var isSubmitting = false;

        // Helper to check if a form is a legitimate Filter Form
        function isFilterForm($form) {
            if (!$form || !$form.length) return false;

            // Exclude modal forms, delete confirmation forms, and save/create/edit POST forms
            if ($form.closest('.modal').length) return false;
            if ($form.attr('id') === 'auditForm') return false;
            if ($form.hasClass('no-auto-filter')) return false;

            var method = ($form.attr('method') || 'GET').toUpperCase();
            if (method !== 'GET') return false;

            // Check if form is within a filter container or contains filter controls
            if ($form.closest('.filter-card').length || 
                $form.closest('.pos-modern-card').length || 
                $form.closest('#h-hide').length || 
                $form.hasClass('auto-submit') || 
                $form.hasClass('filter-form')) {
                return true;
            }

            // Check if it contains submit buttons with 'Filter' or date/barcode inputs
            var hasFilterElements = $form.find('input[name="startDate"], input[name="endDate"], input[name="barcode"], input[name="search"], select[name="supplier_id"], select[name="customer_id"], select[name="branch_id"], select[name="product_id"]').length > 0;
            return hasFilterElements;
        }

        // Helper to submit the filter form cleanly
        function submitFilterForm($form) {
            if (isSubmitting || !isFilterForm($form)) return;
            isSubmitting = true;

            // Show subtle loading state on filter button if present
            var $submitBtn = $form.find('button[type="submit"], input[type="submit"], .btn-filter-action, .add_list_btn:not(.add_list_btn_reset)');
            if ($submitBtn.length) {
                $submitBtn.prop('disabled', true).css('opacity', '0.75');
                var origHtml = $submitBtn.html();
                if (!origHtml.includes('fa-spinner')) {
                    $submitBtn.html('<i class="fa fa-spinner fa-spin mr-1"></i> ' + (origHtml.replace(/<i[^>]*><\/i>/gi, '').trim() || 'Filtering...'));
                }
            }

            // Native submit without duplicate events
            $form[0].submit();
        }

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
                // Short timeout to ensure Select2 has synced value with underlying select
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
                submitFilterForm($form);
                return;
            }

            // Don't auto-trigger on navigation keys (Shift, Ctrl, Alt, Arrow keys, Tab, etc.)
            if (e.type === 'keyup' && [16, 17, 18, 9, 27, 37, 38, 39, 40].indexOf(e.keyCode) !== -1) {
                return;
            }

            // Debounce for 550ms after typing stops
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(function () {
                submitFilterForm($form);
            }, 550);
        });

        // 4. Submit immediately on blur / change of search inputs if value changed
        $(document).on('change', 'input[type="text"], input[type="search"]', function (e) {
            var $input = $(this);
            var $form = $input.closest('form');
            if (isFilterForm($form)) {
                clearTimeout(searchDebounceTimer);
                submitFilterForm($form);
            }
        });
    });
})(jQuery);
</script>
