define(["jquery", "underscore"], function ($, _) {
    "use strict";
    console.log("hello");

    return function (widget) {
        $.widget("mage.SwatchRenderer", widget, {
            _OnClick: function ($this, $widget) {
                this._super($this, $widget);
                this.updateCustomAttributes();
            },

            updateCustomAttributes: function () {
                // var container = $("#custom-attributes-grid-container");
                // console.log(container);
                var config = this.options.jsonConfig;
                var childId = this.getProductId();
                if (config.material && config.material[childId]) {
                    var data = config.material[childId];
                    console.log(data);
                    // console.log(container);
                    // // Build HTML
                    // var html =
                    //     '<div class="attribute-card">' +
                    //     '<div class="attribute-label">' +
                    //     data.label +
                    //     "</div>" +
                    //     '<div class="attribute-value">' +
                    //     data.value +
                    //     "</div>" +
                    //     "</div>";
                    // container.html(html);
                    if (data) {
                        $("#product-attribute-material").text(data);
                    }
                }
            },
        });
        return $.mage.SwatchRenderer;
    };
});
