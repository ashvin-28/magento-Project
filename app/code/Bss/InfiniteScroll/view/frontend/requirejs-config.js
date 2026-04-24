var config = {
    map: {
        "*": {
            infiniteScroll: "Bss_InfiniteScroll/js/infinite-scroll",
        },
    },
    paths: {
        jqueryIas: "Bss_InfiniteScroll/js/jquery-ias.min",
        goUp: "Bss_InfiniteScroll/js/jquery.goup.min",
        lazyLoad: "Bss_InfiniteScroll/js/jquery.lazyload",
    },
    shim: {
        jqueryIas: ["jquery"],
        goUp: ["jquery"],
        lazyLoad: ["jquery"],
    },
};

// var config = {
//     map: {
//         "*": {
//             "jquery/ui": "jquery-ui",
//             "Bss_InfiniteScroll/js/jquery-ias.min":
//                 "Bss_InfiniteScroll/js/jquery-ias.min",
//             "Bss_InfiniteScroll/js/jquery.goup.min":
//                 "Bss_InfiniteScroll/js/jquery.goup.min",
//             "Bss_InfiniteScroll/js/jquery.lazyload":
//                 "Bss_InfiniteScroll/js/jquery.lazyload",
//         },
//     },
//     shim: {
//         "jquery-ui": {
//             deps: ["jquery"],
//         },
//         "Bss_InfiniteScroll/js/jquery-ias.min": {
//             deps: ["jquery"],
//         },
//         "Bss_InfiniteScroll/js/jquery.goup.min": {
//             deps: ["jquery"],
//         },
//         "Bss_InfiniteScroll/js/jquery.lazyload": {
//             deps: ["jquery"],
//         },
//     },
//     // Add this to ensure our override loads after IAS
//     deps: ["Bss_InfiniteScroll/js/jquery-ias-override"],
// };
