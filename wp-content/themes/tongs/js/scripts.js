// DOM Ready
$(document).ready(function() {

    $( '#prt-slider').sliderPro({
        width: '100%',
        fade: true,
        fadeDuration : 800,
        touchSwipe : false,
        buttons: false,
        fadeArrows : true,
        arrows : true,
        fullScreen: false,
        shuffle: false,
        thumbnailArrows: false,
        autoplay: true,
        autoHeight: true
    });
    $( '#home-slider').sliderPro({
        width: '100%',
        fade: true,
        fadeDuration : 800,
        touchSwipe : false,
        buttons: false,
        fadeArrows : true,
        arrows : true,
        fullScreen: false,
        shuffle: false,
        thumbnailArrows: false,
        autoplay: true,
        autoHeight: true
    });

    // wow js
    new WOW().init();


    //alert($(window).height());
    if($(window).height() > ( $('.main_content').outerHeight()+ $('header').outerHeight() + $('footer').outerHeight()) ){

        $('.footer_bottom ').css("position","fixed");
        $('.footer_bottom ').addClass("fixed");
        //alert('aaa');

    }

    resize_page();


    new ResizeSensor(jQuery('.content_box'), function(){
        resize_page();
    });



});

$(window).load(function() {
   resize_page();
});

$('iframe').on('load', function(){
   // resize_page();
});

function resize_page(){
    var banner_height = $('.banner').height();
    var win_height = $(window).height();
    var nav_height = $('.top-header').outerHeight();
    var footer_height = $('footer').outerHeight();
    var content_height = $(".right_content,.main_content").outerHeight();

    //var frame = $('iframe');

    //$('iframe').on('load', function(){
    //    frame.load(resizeIframe);
    //});
    // if(frame.length>0){
    ///     frame.load(resizeIframe);
    // }

    if((nav_height + footer_height + content_height) > banner_height ){



       // if(frame.length>0){

            //var if_height =  $('iframe').contents().height()
            var content_height = $(".right_content,.main_content").outerHeight();

       // }
       var no_resize =  $('.banner').hasClass("no-resize")
        if(no_resize == false){
            $('.banner').height((nav_height + footer_height + content_height - 70))
        }
    }
}

