defineModule("CustomerEditURLState", ["QueryString", "TabBar"], function (
    global,
    requireModule,
    requireDynamic,
    requireLazy,
    module,
    exports,
    QueryString,
    TabBar
) {
    'use strict';

    var customerTabBar = new TabBar('customer-edit-tabbar');

    var MODE_TO_INDEX = {
        info: 0,
        prices: 1
    };

    var INDEX_TO_MODE = {
        0: 'info',
        1: 'prices'
    };

    function activateTab(index) {
        if (typeof index !== "number") return;
        var length = customerTabBar.getTabListLength();
        if (index < 0 || index >= length) return;
        customerTabBar.setActiveTab(index);
    }

    function handleSearchParams() {
        var qs = new QueryString(window.location.search);
        var mode = qs.get("mode");
        if (!mode) return;

        var index = MODE_TO_INDEX[mode];
        if (typeof index === "number") {
            activateTab(index);
        }
    }

    function bindTabChanges() {
        customerTabBar.onTabChange(function (tab, index) {
            if (typeof index !== "number") return;
            var mode = INDEX_TO_MODE[index];
            if (!mode) return;

            var current = new QueryString(window.location.search);
            current.set("mode", mode);

            var newURL = window.location.pathname + current.toString();
            window.history.replaceState(null, "", newURL);
        });
    }

    function init() {
        handleSearchParams();
        bindTabChanges();
    }

    exports.init = init;
}, null);