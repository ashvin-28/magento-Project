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
                    // var targetElement = $("#product-attribute-material");
                    // var targetElement = $("#product-attribute-material");

                    // if (targetElement.length) {
                    var textToDisplay = "";

                    // if (typeof data === "object" && data !== null) {
                    console.log("texttodisplay");
                    // textToDisplay =
                    //     data.label || data.value || data.title || "";
                    var textToDisplay =
                        typeof data === "object"
                            ? Object.values(data).join(", ")
                            : data;

                    // textToDisplay = Object.values(data);
                    // } else {
                    //     textToDisplay = data;
                    // }

                    $("#product-attribute-material").text(textToDisplay);
                    console.log("Updated Text to:", textToDisplay);
                    // }
                }
            },
        });
        return $.mage.SwatchRenderer;
    };
});
