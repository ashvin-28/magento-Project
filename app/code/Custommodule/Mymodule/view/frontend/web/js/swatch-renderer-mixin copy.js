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
                var childId = this.getProductId();

                if (config.material && config.material[childId]) {
                    var data = config.material[childId];
                    console.log("New Material Data:", data);

                    var targetElement = $("#product-attribute-material");
                    console.log(targetElement);
                    if (targetElement.length) {
                        targetElement.text(data);
                        // console.log(targetElement.text(data));
                    }
                    // ---------------
                }
            },
        });
        return $.mage.SwatchRenderer;
    };
});
