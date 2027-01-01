(function ($) {
    "use strict";


    /*===========================================
        =            Windows Load          =
    =============================================*/
    $(window).on('load', function () {
        preloader();
        mobileNavigation();
        initializeLenis();
    });


    /*===========================================
        =            Preloader          =
    =============================================*/
    function preloader() {
        $('#preloader').delay(0).fadeOut();
    };

    /** Initialize lenis smooth */
    function initializeLenis() {

        const lenis = new Lenis({
            duration: 1,
            smoothWheel: true,
            wheelMultiplier: 0.8,
            touchMultiplier: 0.8,
            lerp: 0.5
        });

        function lenisAnimationFrame(time) {
            lenis.raf(time);
            requestAnimationFrame(lenisAnimationFrame);
        }

        requestAnimationFrame(lenisAnimationFrame);
    }

    function mobileNavigation() {

        $('.hf-mobile-toggler').on('click', function () {
            $('.hf-mobile-menu, .hf-mobile-backdrop').addClass('active');
            $('body').addClass('hf-mobile-open');
            $(this).attr('aria-expanded', 'true');
        });

        $('.hf-mobile-close, .hf-mobile-backdrop').on('click', function () {
            $('.hf-mobile-menu, .hf-mobile-backdrop').removeClass('active');
            $('body').removeClass('hf-mobile-open');
            $('.hf-mobile-toggler').attr('aria-expanded', 'false');
        });

        $('.hf-mobile-dropdown').on('click', function () {
            $(this).toggleClass('active');
            $(this).attr('aria-expanded', $(this).hasClass('active'));
            $(this).next('.hf-mobile-submenu').stop(true, true).slideToggle(200);
        });

        $(window).on('resize', function () {
            if (window.innerWidth >= 992) {
                $('.hf-mobile-close').trigger('click');
            }
        });
    }


    /*===========================================
        =    		Mobile Menu			      =
    =============================================*/
    //SubMenu Dropdown Toggle
    if ($('.tgmenu__wrap li.menu-item-has-children ul').length) {
        $('.tgmenu__wrap .navigation li.menu-item-has-children').append('<div class="dropdown-btn"><span class="plus-line"></span></div>');
    }

    //Mobile Nav Hide Show
    if ($('.tgmobile__menu').length) {

        var mobileMenuContent = $('.tgmenu__wrap .tgmenu__main-menu').html();
        $('.tgmobile__menu .tgmobile__menu-box .tgmobile__menu-outer').append(mobileMenuContent);

        //Dropdown Button
        $('.tgmobile__menu li.menu-item-has-children .dropdown-btn').on('click', function () {
            $(this).toggleClass('open');
            $(this).prev('ul, .tg-mega-menu-wrap').slideToggle(300);
        });
        //Menu Toggle Btn
        $('.mobile-nav-toggler').on('click', function () {
            $('body').addClass('mobile-menu-visible');
        });

        //Menu Toggle Btn
        $('.tgmobile__menu-backdrop, .tgmobile__menu .close-btn').on('click', function () {
            $('body').removeClass('mobile-menu-visible');
        });
    };


    /*===========================================
        =     Menu sticky & Scroll to top      =
    =============================================*/
    $(window).on('scroll', function () {
        var scroll = $(window).scrollTop();
        if (scroll < 245) {
            $("#sticky-header").removeClass("sticky-menu");
            $('.scroll-to-target').removeClass('open');
            $("#header-fixed-height").removeClass("active-height");

        } else {
            $("#sticky-header").addClass("sticky-menu");
            $('.scroll-to-target').addClass('open');
            $("#header-fixed-height").addClass("active-height");
        }
    });


    /*===========================================
        =           Scroll Up  	         =
    =============================================*/
    if ($('.scroll-to-target').length) {
        $(".scroll-to-target").on('click', function () {
            var target = $(this).attr('data-target');
            // animate
            $('html, body').animate({
                scrollTop: $(target).offset().top
            }, 0);

        });
    }



    /*===========================================
        =          Data Background    =
    =============================================*/
    $("[data-background]").each(function () {
        $(this).css("background-image", "url(" + $(this).attr("data-background") + ")")
    });

    $("[data-bg-color]").each(function () {
        $(this).css("background-color", $(this).attr("data-bg-color"));
    });


    /*=============================================
        =            Header Top            =
    =============================================*/
    $(".tg-header__top-close").on("click", function () {
        $(".tg-header__top").toggleClass("active");
    });





    /*=============================================
        =    		pricing Active  	       =
    =============================================*/
    $(".pricing-tab-switcher, .tab-btn").on("click", function () {
        $(".pricing-tab-switcher, .tab-btn").toggleClass("active"),
            $(".pricing-tab").toggleClass("seleceted"),
            $(".pricing__price").toggleClass("change-subs-duration");
    });

    /*=============================================
        =    		Intersection Observer 	       =
    =============================================*/
    if (!!window.IntersectionObserver) {
        let observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active-animation");
                    //entry.target.src = entry.target.dataset.src;
                    observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: "0px 0px -100px 0px"
        });
        document.querySelectorAll('.has-animation').forEach(block => {
            observer.observe(block)
        });
    } else {
        document.querySelectorAll('.has-animation').forEach(block => {
            block.classList.remove('has-animation')
        });
    }

    /*=============================================
        =        Faq Active 	       =
    =============================================*/
    $(".accordion-header").on('click', function () {
        $(".accordion-item").removeClass("active"),
            $(this).parent().addClass("active")
    });



    /*=============================================
        =        Tooltip Active 	       =
    =============================================*/
    $(".tooltip-item").on('click', function () {
        $(".tooltip-item").removeClass("active"),
            $(this).addClass("active")
    });

    /*=============================================
        =       Pricing Active	       =
    =============================================*/
    $(".pricing__select").on('click', function () {
        $(this).parent().toggleClass("active")
    });






})(jQuery);
