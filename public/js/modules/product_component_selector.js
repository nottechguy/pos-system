defineModule("ProductComponentSelector", ["DynamicProductSearch"], function (global, requireModule, requireDynamic, requireLazy, module, exports, DPS) {
    'use strict';

    var isInitialized = false;

    function getSearchContainer() {
        return document.querySelector('.dynamic-product-search');
    }

    function updatePreview(product) {
        var preview = document.getElementById('selected_component_preview');
        var label = document.getElementById('selected_component_label');

        if (!preview || !label) return;

        var skuPart = product.sku ? ' (SKU: ' + product.sku + ')' : '';
        label.textContent = product.name + skuPart;
        preview.style.display = 'flex';
    }

    function selectProduct(product) {
        if (!product || !product.id) return;

        var container = getSearchContainer();
        if (container) {
            var hiddenInput = container.querySelector('[data-jsbind="hidden_id"]');
            var searchInput = container.querySelector('[data-jsbind="search_input"]');
            var dropdown = container.querySelector('[data-jsbind="dropdown"]');

            if (hiddenInput) hiddenInput.value = product.id;
            if (searchInput) searchInput.value = '';
            if (dropdown) dropdown.style.display = 'none';
        }

        updatePreview(product);

        var qtyInput = document.getElementById('quantity') || document.getElementById('component_qty');
        if (qtyInput) {
            qtyInput.focus();
            if (typeof qtyInput.select === 'function') {
                qtyInput.select();
            }
        }
    }

    function clearSelection() {
        var container = getSearchContainer();
        var preview = document.getElementById('selected_component_preview');
        var label = document.getElementById('selected_component_label');

        if (container) {
            var hiddenInput = container.querySelector('[data-jsbind="hidden_id"]');
            var searchInput = container.querySelector('[data-jsbind="search_input"]');
            var dropdown = container.querySelector('[data-jsbind="dropdown"]');

            if (hiddenInput) hiddenInput.value = '';
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
            if (dropdown) dropdown.style.display = 'none';
        }

        if (label) label.textContent = '';
        if (preview) preview.style.display = 'none';
    }

    function init() {
        if (isInitialized) return;
        isInitialized = true;

        DPS.onSelect(function(product) {
            selectProduct(product);
        });
    }

    init();

    exports.selectProduct = selectProduct;
    exports.clearSelection = clearSelection;
    exports.init = init;
}, true);