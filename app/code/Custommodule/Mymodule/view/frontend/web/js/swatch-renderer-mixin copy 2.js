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
                var config = this.options.jsonConfig;
                var productId = this.getProductId();

                if (
                    productId &&
                    config.material &&
                    config.material[productId]
                ) {
                    var materialData = config.material[productId];
                    console.log(materialData);

                    var targetElement = $("#product-attribute-material");

                    if (targetElement.length) {
                        targetElement.text(materialData);
                    }
                }
            },

            getProductId: function () {
                var products = this._CalcProducts();
                if (products.length === 1) {
                    return products[0];
                }
                return false;
            },
        });
        return $.mage.SwatchRenderer;
    };
});
