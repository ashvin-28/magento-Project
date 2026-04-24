/**
 * BSS Commerce Co.
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the EULA
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://bsscommerce.com/Bss-Commerce-License.txt
 *
 * @category   BSS
 * @package    Bss_InfiniteScroll
 * @author     Extension Team
 * @copyright  Copyright (c) 2018-2019 BSS Commerce Co. ( http://bsscommerce.com )
 * @license    http://bsscommerce.com/Bss-Commerce-License.txt
 */

define([
    "jquery",
    "underscore",
    "Bss_InfiniteScroll/js/jquery.goup.min",
    "Bss_InfiniteScroll/js/jquery-ias.min",
    "Bss_InfiniteScroll/js/jquery.lazyload",
    "jquery/ui",
], function ($, _) {
    "use strict";

    // Store original AJAX method
    var originalAjax = $.ajax;

    $.widget("bss.infinite_scroll", {
        options: {
            bss_lazy_loader: false,
            bss_lazy_threshold: false,
            isLazy: "",
            jsonConfig: {},
            pageSize: 1,
            productNum: 1,
            pageVar: "p",
            classes: {
                toolbar: ".toolbar-products .toolbar-number",
                item: ".item.product.product-item",
                container: ".column",
                pagination: ".pages .item",
                next: ".next",
                lazy: "img.lazy",
                prev: ".previous",
            },
        },

        _create: function () {
            var self = this;

            // Override AJAX to handle JSON responses
            this._overrideAjaxForJSON();

            $("html,body").scrollTop(0);
            setTimeout(function () {
                $.ias("destroy");
                self._intConfig();
            }, 300);
        },

        /**
         * Override AJAX to handle JSON responses
         */
        _overrideAjaxForJSON: function () {
            var self = this;

            // Override jQuery AJAX
            $.ajax = function (url, settings) {
                // Handle both (url, settings) and (settings) signatures
                var options;

                if (typeof url === "object") {
                    // First argument is settings object
                    options = $.extend({}, url);
                } else {
                    // First argument is URL, second is settings
                    options = $.extend({}, settings || {});
                    options.url = url;
                }

                // Store original success handler
                var originalSuccess = options.success;

                // Set dataType to text to get raw response
                options.dataType = "text";

                // Override success handler
                options.success = function (data, status, xhr) {
                    var processedData = data;

                    // Try to parse JSON and extract HTML
                    try {
                        if (
                            typeof data === "string" &&
                            data.trim().length > 0
                        ) {
                            var trimmedData = data.trim();
                            if (
                                trimmedData.charAt(0) === "{" ||
                                trimmedData.charAt(0) === "["
                            ) {
                                var jsonData = JSON.parse(data);

                                // Extract HTML from common Magento JSON structures
                                if (jsonData.products) {
                                    processedData = jsonData.products;
                                    if (window.console && window.console.log) {
                                        console.log(
                                            "BSS Infinite Scroll: Extracted products HTML from JSON",
                                        );
                                    }
                                } else if (jsonData.html) {
                                    processedData = jsonData.html;
                                    console.log(
                                        "BSS Infinite Scroll: Extracted html from JSON",
                                    );
                                } else if (jsonData.content) {
                                    processedData = jsonData.content;
                                    console.log(
                                        "BSS Infinite Scroll: Extracted content from JSON",
                                    );
                                } else if (jsonData.items) {
                                    processedData = jsonData.items;
                                    console.log(
                                        "BSS Infinite Scroll: Extracted items from JSON",
                                    );
                                }
                            }
                        }
                    } catch (e) {
                        // Not JSON or invalid JSON, use original data
                        if (window.console && window.console.log) {
                            console.log(
                                "BSS Infinite Scroll: Response is not JSON, using as is",
                            );
                        }
                    }

                    // Call original success handler if it exists
                    if (originalSuccess) {
                        originalSuccess.call(this, processedData, status, xhr);
                    }
                };

                // Call original AJAX
                return originalAjax.call(this, options);
            };
        },

        _intConfig: function () {
            var options = this.options,
                OptionsClassesItem = ".product-items " + options.classes.item,
                currentItem = parseInt($(OptionsClassesItem).length);

            if (!currentItem) {
                OptionsClassesItem = options.classes.item;
                currentItem = parseInt($(OptionsClassesItem).length);
            }

            var style = "",
                html = "",
                config = {},
                ias = $.ias({
                    container: options.classes.container,
                    item: OptionsClassesItem,
                    pagination: options.classes.pagination,
                    next: options.classes.next,
                    prev: options.classes.prev,
                    delay: 2000,
                    initialize: false,
                });

            $.each($(OptionsClassesItem), function (index) {
                var el = $(this);
                if (typeof el.attr("id") === "undefined") {
                    if (
                        parseInt(localStorage.getItem("lastPageVisited")) > 0 &&
                        index === 0
                    ) {
                        var prevNum =
                            (parseInt(localStorage.getItem("lastPageVisited")) -
                                1) *
                            options.pageSize;
                        options.productNum = prevNum + options.productNum;
                    }

                    el.attr("product-no", options.productNum);
                    options.productNum++;
                }
            });

            $(options.classes.lazy).lazyload();
            $(options.classes.toolbar).text(currentItem);
            if (options.jsonConfig.button.background_btn_loadmore) {
                style +=
                    "background: #" +
                    options.jsonConfig.button.background_btn_loadmore +
                    ";";
            }
            if (options.jsonConfig.button.color_btn_loadmore) {
                style +=
                    " color: #" +
                    options.jsonConfig.button.color_btn_loadmore +
                    ";";
            }
            ias.extension(new window.IASPagingExtension());
            if (options.jsonConfig.general.use_previous) {
                ias.extension(
                    new window.IASHistoryExtension({
                        prev: options.classes.prev,
                    }),
                );
            }
            config.offset = 9999;
            if (
                parseInt(options.jsonConfig.general.triggerpage_threshold) > 0
            ) {
                config.offset =
                    options.jsonConfig.general.triggerpage_threshold;
            }
            if (options.jsonConfig.button.text_btn_loadmore != null) {
                var loadMoreConfig =
                    '<div class="ias-trigger ias-trigger-next" style="text-align: center; cursor: pointer;"><button style="' +
                    style +
                    '">';
                loadMoreConfig += options.jsonConfig.button.text_btn_loadmore;
                loadMoreConfig += "</button></div>";
                config.html = loadMoreConfig;
            }
            if (options.jsonConfig.button.text_btn_prev != null) {
                var prevConfig =
                    '<div class="ias-trigger ias-trigger-prev" style="text-align: center; cursor: pointer;margin-bottom:35px"><button style="' +
                    style +
                    '">';
                prevConfig += options.jsonConfig.button.text_btn_prev;
                prevConfig += "</button></div>";
                config.htmlPrev = prevConfig;
            }
            if (Object.keys(config).length > 1) {
                ias.extension(new window.IASTriggerExtension(config));
            }
            if (options.jsonConfig.general.loadingIcon) {
                if (options.jsonConfig.general.loading_icon_text) {
                    html =
                        '<div class="ias-spinner" style="text-align: center;"><img src="' +
                        options.jsonConfig.general.loadingIcon +
                        '"/><span style="display:block;font-size:1.4rem;">' +
                        options.jsonConfig.general.loading_icon_text +
                        "</span></div>"; // optionally
                } else {
                    html =
                        '<div class="ias-spinner" style="text-align: center;"><img src="' +
                        options.jsonConfig.general.loadingIcon +
                        '"/></div>'; // optionally
                }
            }
            if (ias.extensions[3] === undefined) {
                if (html) {
                    ias.extension(
                        new window.IASSpinnerExtension({
                            html: html,
                        }),
                    );
                } else {
                    ias.extension(new window.IASSpinnerExtension({}));
                }
            }

            if (options.jsonConfig.button.text_end_load) {
                ias.extension(
                    new window.IASNoneLeftExtension({
                        text: options.jsonConfig.button.text_end_load,
                    }),
                );
            }

            if (options.bss_lazy_loader) {
                ias.on("render", function (items) {
                    var $items = $(items);
                    $items.find("img").each(function () {
                        var src = $(this).attr("src");
                        $(this).attr("data-src", $(this).attr("src"));
                        $(this).attr("srcset", "");
                        $(this).addClass("lazy");
                        $(this).attr(
                            "src",
                            "data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7",
                        );
                    });
                });

                ias.on("rendered", function () {
                    $("img").unveil(parseInt(options.bss_lazy_threshold));
                });
            }

            // Modify the loaded event to handle JSON response extraction
            ias.on("loaded", function (data, items) {
                // Check if data is a string that might be JSON
                var processedData = data;
                try {
                    if (typeof data === "string" && data.trim().length > 0) {
                        var trimmedData = data.trim();
                        if (
                            trimmedData.charAt(0) === "{" ||
                            trimmedData.charAt(0) === "["
                        ) {
                            var jsonData = JSON.parse(data);
                            if (jsonData.products) {
                                processedData = jsonData.products;
                            } else if (jsonData.html) {
                                processedData = jsonData.html;
                            } else if (jsonData.content) {
                                processedData = jsonData.content;
                            } else if (jsonData.items) {
                                processedData = jsonData.items;
                            }
                        }
                    }
                } catch (e) {
                    // Not JSON, use original data
                }

                // If processedData is different from original, update items
                if (processedData !== data) {
                    var $processedHtml = $(processedData);
                    var newItems = $processedHtml.find(OptionsClassesItem);
                    if (newItems.length) {
                        items = newItems;
                    }
                }

                /*Compatible with Bss_LayerNavigation*/
                if (window.getIsEnableLayerNavigation === "1") {
                    let nextButton = $(".ias-trigger-next");
                    let listSpinners = $(".ias-spinner");
                    while (listSpinners.length > 1) {
                        listSpinners[0].remove();
                        listSpinners = $(".ias-spinner");
                    }
                    if (nextButton.length) {
                        $(".ias-trigger-next").remove();
                    }
                }
                /*End compatible Bss_LayerNavigation*/

                var $items = $(items);
                $.each($items, function () {
                    var el = $(this);
                    if (typeof el.attr("product-no") === "undefined") {
                        el.attr("product-no", options.productNum);
                        options.productNum++;
                    }
                });

                currentItem = parseInt($(OptionsClassesItem).length);
                var loadedItem = parseInt($items.length);
                $(options.classes.toolbar).text(currentItem + loadedItem);

                setTimeout(function () {
                    if (options.isLazy) {
                        $(options.classes.lazy).lazyload();
                    }
                }, 100);
            });

            // save last page selected base on clicked product
            window.onbeforeunload = function (event) {
                var currentElement = $(document.activeElement);
                // 1. get sort order of element
                var sortOrder = $(
                    currentElement.parents(OptionsClassesItem),
                ).attr("product-no");
                // 2. calculate page number of that element
                if (typeof sortOrder === "undefined") {
                    localStorage.setItem("lastPageVisited", 0);
                } else {
                    var currentPage = Math.ceil(
                        parseInt(sortOrder) / parseInt(options.pageSize),
                    );
                    localStorage.setItem("lastPageVisited", currentPage);
                    // 3. replace state to exactly page
                    if (
                        window.history &&
                        window.history.replaceState &&
                        currentPage > 0
                    ) {
                        var url = new URL(location.href);
                        url.searchParams.set(options.pageVar, currentPage);
                        var modifiedUrl = url.toString();
                        history.replaceState(
                            history.state,
                            document.title,
                            modifiedUrl,
                        );
                    }
                }
            };

            ias.on("load", function (event) {
                // Don't override the ajaxOptions if it doesn't exist
                if (event && event.ajaxOptions) {
                    event.ajaxOptions.cache = true;
                }
                if (options.isLazy) {
                    $(options.classes.lazy).lazyload();
                }
            });

            $.ias().initialize();

            if (options.jsonConfig.gototop.enabled_gototop) {
                $.goup({
                    goupSpeed: options.jsonConfig.gototop.goup_speed,
                    location: options.jsonConfig.gototop.location,
                    locationOffset: parseInt(
                        options.jsonConfig.gototop.location_offset,
                    ),
                    bottomOffset: parseInt(
                        options.jsonConfig.gototop.bottom_offset,
                    ),
                    containerSize: parseInt(
                        options.jsonConfig.gototop.container_size,
                    ),
                    containerRadius: parseInt(
                        options.jsonConfig.gototop.container_radius,
                    ),
                    alwaysVisible: true,
                    trigger: options.jsonConfig.gototop.trigger,
                    hideUnderWidth: options.jsonConfig.gototop.hide_under_width,
                    containerColor:
                        "#" + options.jsonConfig.gototop.container_color,
                    arrowColor: "#" + options.jsonConfig.gototop.arrow_color,
                    title: options.jsonConfig.gototop.text_hover,
                    zIndex: options.jsonConfig.gototop.zindex,
                });
            }
        },

        /**
         * Clean up AJAX override when widget is destroyed
         */
        _destroy: function () {
            // Restore original AJAX method
            $.ajax = originalAjax;
            this._super();
        },
    });
    return $.bss.infinite_scroll;
});
