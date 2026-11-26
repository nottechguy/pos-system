defineModule("ProductComponentSelector", ["DynamicProductSearch"], function (global, requireModule, requireDynamic, requireLazy, module, exports, DPS) {
    'use strict';

    var isInitialized = false;

    function getSearchContainer() {
        return document.querySelector('.dynamic-product-search');
    }

    function getErrorElement(container) {
        if (!container) return null;
        var parentGroup = container.closest('.form-group') || container.parentNode;
        var errorEl = parentGroup.querySelector('[data-jsbind="component_error"]');

        if (!errorEl) {
            errorEl = document.createElement('span');
            errorEl.setAttribute('data-jsbind', 'component_error');
            errorEl.className = 'invalid-feedback';
            errorEl.style.display = 'none';
            errorEl.style.color = '#dc2626';
            errorEl.style.fontSize = '0.85rem';
            errorEl.style.marginTop = '4px';
            container.insertAdjacentElement('afterend', errorEl);
        }

        return errorEl;
    }

    function showError(message, focusSearch) {
        var container = getSearchContainer();
        var errorEl = getErrorElement(container);
        if (!errorEl) return;

        errorEl.textContent = message || 'Debe seleccionar un producto contenido.';
        errorEl.style.display = 'block';

        if (focusSearch && container) {
            var searchInput = container.querySelector('[data-jsbind="search_input"]');
            if (searchInput) {
                searchInput.focus();
            }
        }
    }

    function clearError() {
        var container = getSearchContainer();
        var errorEl = getErrorElement(container);
        if (errorEl) {
            errorEl.textContent = '';
            errorEl.style.display = 'none';
        }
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

        clearError();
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
        clearError();
    }

    function validateForm(form, container) {
        var isValid = true;
        var hiddenInput = container ? container.querySelector('[data-jsbind="hidden_id"]') : null;
        var productId = hiddenInput ? hiddenInput.value.trim() : '';

        if (!productId) {
            showError('Seleccione un producto contenido antes de continuar.', true);
            isValid = false;
        } else {
            clearError();
        }

        var qtyInput = form.querySelector('#quantity, #component_qty, input[name="quantity"]');
        if (qtyInput) {
            var qty = parseFloat(qtyInput.value);
            if (isNaN(qty) || qty <= 0) {
                isValid = false;
                if (productId) {
                    qtyInput.focus();
                }
            }
        }

        return isValid;
    }

    function bindFormValidation() {
        var container = getSearchContainer();
        var form = container ? container.closest('form') : null;
        if (!form || form.dataset.componentValidationBound === '1') return;

        form.dataset.componentValidationBound = '1';

        form.addEventListener('submit', function(event) {
            if (!validateForm(form, container)) {
                event.preventDefault();
            }
        });

        var searchInput = container ? container.querySelector('[data-jsbind="search_input"]') : null;
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                var hiddenInput = container.querySelector('[data-jsbind="hidden_id"]');
                if (!hiddenInput || !hiddenInput.value.trim()) {
                    clearError();
                }
            });
        }
    }

    function init() {
        if (isInitialized) return;
        isInitialized = true;

        bindFormValidation();

        DPS.onSelect(function(product) {
            selectProduct(product);
        });
    }

    init();

    exports.selectProduct = selectProduct;
    exports.clearSelection = clearSelection;
    exports.validateForm = validateForm;
    exports.init = init;
}, true);