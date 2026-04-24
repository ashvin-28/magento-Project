define(["jquery", "underscore", "jquery/ui"], function ($, _) {
    "use strict";

    return function (widget) {
        $.widget("mage.SwatchRenderer", widget, {
            _OnClick: function ($this, $widget) {
                this._super($this, $widget);
                this.updateCustomAttributes();
            },

            updateCustomAttributes: function () {
                var config = this.options.jsonConfig;
                var childId = this.getProductId();

                if (config.material && config.material[childId]) {
                    var data = config.material[childId];
                    console.log("New Material Data Object:", data);
                    $(".product-info-stock-sku .value").text(
                        data.childData.sku,
                    );
                    $(".price-final_price .value").text(data.childData.price);

                    $($('td[data-th="Style General"]')).text(
                        data.customValue[0],
                    );
                    $($('td[data-th="Material"]')).text(data.customValue[1]);
                    $($('td[data-th="Style General"]')).text(
                        data.style_general,
                    );
                    $($('td[data-th="Pattern"]')).text(data.customValue[2]);
                    $($('td[data-th="Climate"]')).text(data.customValue[3]);
                    $($('td[data-th="Eco Collection"]')).text(
                        data.customValue[4],
                    );

                    // $(".custom-eco-value").text(data.eco_collection);
                    // $("#product-attribute-value").html(data.material);
                    // $("#product-attribute-material").text(data[0]);
                    // $("#product-attribute-collection").text(data[1]);
                    // console.log("Updated Text to:", textToDisplay);
                    // }
                }
            },
        });
        return $.mage.SwatchRenderer;
    };
});
