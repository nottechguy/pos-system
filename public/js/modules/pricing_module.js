defineModule("PricingUIController", ["$"], function(global, requireModule, requireDynamic, requireLazy, module, exports, $) {
    'use strict';

    function confirmRuleDeletion(event) {
        if (!confirm("¿Eliminar esta regla de precios? Esto afectará de inmediato a los cálculos en el punto de venta.")) {
            event.preventDefault();
        }
    }

    exports.confirmRuleDeletion = confirmRuleDeletion;
});