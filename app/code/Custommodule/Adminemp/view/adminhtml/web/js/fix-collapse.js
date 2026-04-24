define(["jquery", "Magento_Ui/js/lib/collapsible"], function ($) {
    "use strict";

    // Fix for collapse() error
    if (typeof $.fn.collapse !== "function") {
        $.fn.collapse = function () {
            return this.collapsible();
        };
    }
});
