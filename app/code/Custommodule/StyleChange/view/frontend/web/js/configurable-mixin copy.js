define([
    'jquery'
], function ($) {
    'use strict';

    return function (targetWidget) {
        return targetWidget.extend({

            _reloadPrice: function () {
                this._super();

                var productId = this.simpleProduct;

                if (!productId) {
                    return;
                }

                var data = this.options.spConfig.customData[productId];

                if (data && data.style_general) {
                    $('.style-general-value').text(data.style_general);
                }
            }

        });
    };
});