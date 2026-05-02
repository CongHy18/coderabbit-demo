/* Validation form */
validateForm("validation-contact");
validateForm("validation-newsletter");
validateForm("validation-cart");
// validateForm('validation-user');

/* Load name input file */
NN_FRAMEWORK.loadNameInputFile = function () {
  if (isExist($(".custom-file input[type=file]"))) {
    $("body").on("change", ".custom-file input[type=file]", function () {
      var fileName = $(this).val();
      fileName = fileName.substr(
        fileName.lastIndexOf("\\") + 1,
        fileName.length,
      );
      $(this).siblings("label").html(fileName);
    });
  }
};

/* Back to top */
NN_FRAMEWORK.GoTop = function () {
  $(window).scroll(function () {
    if (!$(".scrollToTop").length)
      $("body").append(
        '<div class="scrollToTop"><svg width="58" height="58" viewBox="0 0 58 58" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18.5 29H39.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M29 18.5L39.5 29L29 39.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>',
      );
    if ($(this).scrollTop() > 100) {
      $(".scrollToTop").fadeIn();
    } else {
      $(".scrollToTop").fadeOut();
    }
  });

  $("body").on("click", ".scrollToTop", function () {
    $("html, body").animate({ scrollTop: 0 }, 0);
    return false;
  });
};

/* Menu */
// NN_FRAMEWORK.Menu = function () {
//   if (isExist($(".menu-mobile"))) {
//     $(".menu-mobile  ul  li  span").click(function (e) {
//       e.stopPropagation();
//       var icon = $(this).find("i");
//       if ($(this).hasClass("active")) {
//         $(this).removeClass("active");
//         icon.css("transform", "rotate(0deg)");
//       } else {
//         $(this).addClass("active");
//         icon.css("transform", "rotate(90deg)");
//       }
//     });
//   }

//   if (isExist($(".menu"))) {
//     $(".menu ul li a").each(function () {
//       $this = $(this);
//       if (!isExist($this.next("ul").find("li"))) {
//         $this.next("ul").remove();
//         $this.removeClass("has-child");
//       }
//     });
//   }

//   $(window).scroll(function () {
//     var height_scrol_fix = $(".header-wrapper").outerHeight();
//     if ($(window).scrollTop() >= height_scrol_fix) {
//       $(".menu-res").addClass("fixed-res");
//     } else {
//       $(".menu-res").removeClass("fixed-res");
//     }

//     if ($(window).scrollTop() >= height_scrol_fix) {
//       $(".menu").addClass("fixed");
//       $(".menu").removeClass("no-fixed");
//     } else {
//       $(".menu").removeClass("fixed");
//       $(".menu").addClass("no-fixed");
//     }
//   });
// };

NN_FRAMEWORK.Menu = function () {
  /* PLUS TOGGLE (DESKTOP + MOBILE SUB) */
  if (isExist($(".plus-nClick"))) {
    $(document).on("click", ".plus-nClick", function (e) {
      e.preventDefault();
      e.stopPropagation();

      var $currentLi = $(this).closest("li.has-submenu");
      $currentLi.toggleClass("opened");
      $currentLi.children("ul").slideToggle(200);
    });

    $("li.has-submenu").each(function () {
      var $li = $(this);
      var $ul = $li.children("ul");

      if (!isExist($ul)) {
        $li.find("> a .plus-nClick").remove();
      }

      if ($li.hasClass("opened")) {
        $ul.show();
      }
    });
  }

  /* FIX DROPDOWN POSITION */
  if (isExist($(".menu-lvl"))) {
    $(".menu-lvl > ul > li").hover(function () {
      var vitri = $(this).position().top;
      $(this)
        .find(".menu-lvl")
        .css({ top: vitri + "px" });
    });
  }

  /* STICKY MENU */
  // if (isExist($(".header-wrapper"))) {
  //   $(window).scroll(function () {
  //     if ($(window).scrollTop() >= $(".header-wrapper").height() / 2) {
  //       $(".menu-mobile-bar").addClass("fixed");
  //     } else {
  //       $(".menu-mobile-bar").removeClass("fixed");
  //     }
  //   });
  // }

  $(window).scroll(function () {
    var height_scrol_fix = $(".header-wrapper").outerHeight();
    if ($(window).scrollTop() >= height_scrol_fix) {
      $(".menu-mobile-bar").addClass("fixed-res");
    } else {
      $(".menu-mobile-bar").removeClass("fixed-res");
    }

    if ($(window).scrollTop() >= height_scrol_fix) {
      $(".menu").addClass("fixed");
      $(".menu").removeClass("no-fixed");
    } else {
      $(".menu").removeClass("fixed");
      $(".menu").addClass("no-fixed");
    }
  });

  /* REMOVE EMPTY UL */
  if (isExist($(".menu"))) {
    $(".menu ul li a").each(function () {
      var $this = $(this);

      if (!isExist($this.next("ul").find("li"))) {
        $this.next("ul").remove();
        $this.removeClass("has-child");
      }
    });
  }

  /* =========================
     MOBILE MENU BUILD
  ========================= */
  var menu_html = $("ul.menu-desktop").html();

  $(".load-menu").each(function () {
    $(this).html("<ul>" + menu_html + "</ul>");
  });

  /* REMOVE OLD CLASS */
  $(".load-menu ul li").removeClass("menu-category");

  /* ADD ARROW ICON */
  $(".menu-mobile-panel ul li").each(function () {
    if ($(this).children("div").children("ul").children("li").length > 0) {
      $(this).children("a").append('<i class="fas fa-chevron-right"></i>');
    }
  });

  /* TOGGLE SUB MENU MOBILE */
  $(".menu-mobile-panel ul li a i").on("click", function (e) {
    e.preventDefault();
    e.stopPropagation();

    var $li = $(this).closest("li");
    var $sub = $li.children("div").children("ul");

    if ($li.find("> a").hasClass("active2")) {
      $li.find("> a").removeClass("active2");
      $sub.slideUp(200);
    } else {
      $li.siblings().find("ul").slideUp(200);
      $li.siblings().find("> a").removeClass("active2");

      $li.find("> a").addClass("active2");
      $sub.slideDown(200);
    }
  });

  /* OPEN / CLOSE MENU */
  $(".icon-menu-mobi, .close-menu, .menu-backdrop").on("click", function () {
    $(".menu-mobile-panel").toggleClass("menu-mobile-active");
    $(".menu-backdrop").fadeToggle(200);
    $("body").toggleClass("no-scroll");
  });
};

/* Popup */
NN_FRAMEWORK.Popup = function () {
  if (isExist($("#popup"))) {
    validateForm("validation-popup");
    $("#popup").modal("show");
  }
};

/* Wow */
NN_FRAMEWORK.Wows = function () {
  new WOW().init();
};

/* Search */
NN_FRAMEWORK.Search = function () {
  if (isExist($(".icon-search"))) {
    $(".icon-search").click(function () {
      if ($(this).hasClass("active")) {
        $(this).removeClass("active");
        $(".search-grid")
          .stop(true, true)
          .animate({ opacity: "0", width: "0px" }, 200);
      } else {
        $(this).addClass("active");
        $(".search-grid")
          .stop(true, true)
          .animate({ opacity: "1", width: "230px" }, 200);
      }
      document.getElementById($(this).next().find("input").attr("id")).focus();
      $(".icon-search i").toggleClass("fa fa-search fa fa-times");
    });
  }

  if (isExist($(".search-auto"))) {
    $(".show-search").hide();
    $(".search-auto").keyup(function () {
      $keyword = $(this).val();
      if ($keyword.length >= 2) {
        $.get("tim-kiem-goi-y?keyword=" + $keyword, function (data) {
          if (data) {
            $(".show-search").show();
            $(".show-search").html(data);
          }
        });
      }
    });
  }
};

NN_FRAMEWORK.SwiperData = function (obj) {
  if (!isExist(obj)) return false;
  var name = obj.attr("data-swiper-name") || "swiper";
  var thumbs = obj.attr("data-swiper-thumbs");
  var more = obj.attr("data-swiper");

  if (more && more.search("|") >= 0) {
    more = more.split("|");
    var on = more.reduce((a, b) => {
      if (b.search("{") < 0) {
        var c = {
          [b.split(":")[0]]: useStrict(b.split(":")[1]),
        };
      } else {
        const b1 = String(b.split(":", 1));
        const b2 = useStrict(
          b.slice(String(b.split(":", 1)).length + 1).trim(),
        );
        var c = {
          [b1]: b2,
        };
      }
      return Object.assign({}, a, c);
    }, {});
  } else {
    on = "";
  }
  if (thumbs) {
    on.thumbs = { swiper: window[thumbs] };
  }

  window[name] = new Swiper(obj[0], on);

  if (window[name].passedParams.breakpoints) {
    if (window[name].params.direction == "vertical") {
      const entries = Object.entries(window[name].passedParams.breakpoints);
      function setHeight() {
        var height = obj.find(".item").outerHeight();
        var countItem = obj.find(".item").length;
        entries.forEach((v) => {
          var Breakpoint = v[0] > 0 ? v[0] : 0;
          if (Breakpoint > 0 && Breakpoint == window[name].currentBreakpoint) {
            var items =
              v[1].slidesPerView != undefined ? v[1].slidesPerView : 0;
            var margin = v[1].spaceBetween != undefined ? v[1].spaceBetween : 0;
          } else if (window[name].currentBreakpoint == "max") {
            var items = window[name].passedParams.slidesPerView;
            var margin = window[name].passedParams.spaceBetween;
          }
          if (window[name].params.direction == "vertical") {
            if (countItem < items) {
              obj.css({
                height: height * countItem + (countItem - 1) * margin,
              });
              obj.find(".swiper-slide").addClass("h-auto");
            } else {
              obj.css({
                height: height * items + (items - 1) * margin,
              });
            }
            window[name].update();
          } else {
            obj.css({ height: "" });
            window[name].update();
          }
        });
      }
      setHeight();
      $(window).resize(setHeight());
    }
  } else {
    if (window[name].params.direction == "vertical") {
      function setHeight() {
        var height = obj.find(".item").outerHeight();
        var countItem = obj.find(".item").length;
        var items = window[name].passedParams.slidesPerView;
        var margin = window[name].passedParams.spaceBetween;
        if (countItem < items) {
          obj.css({
            height: height * countItem + (countItem - 1) * margin,
          });
          obj.find(".swiper-slide").addClass("h-auto");
        } else {
          obj.css({ height: height * items + (items - 1) * margin });
        }
        window[name].update();
      }
      setHeight();
      $(window).resize(setHeight());
    }
  }
  return window[name];
};

/* Swiper */
NN_FRAMEWORK.Swiper = function () {
  if (isExist($(".swiper-auto"))) {
    $(".swiper-auto[data-swiper-name]").each(function () {
      NN_FRAMEWORK.SwiperData($(this));
    });
    $(".swiper-auto:not([data-swiper-name])").each(function () {
      NN_FRAMEWORK.SwiperData($(this));
    });
  }
};

NN_FRAMEWORK.Api = function () {
  if (isExist($(".myPaging"))) {
    $(document).on("click", ".myPaging .tab", async function (event) {
      event.preventDefault();

      const $this = $(this);
      if ($this.hasClass("active")) return;

      $this.parents(".myPaging").find(".tab").removeClass("active");
      $this.addClass("active");
      const url = $this.data("url");
      const table = $this.data("table");
      const type = $this.data("type");
      const eshow = $this.data("eshow");
      const per_page = $this.data("perpage");
      const id_list = $this.data("list");
      const id_cat = $this.data("cat");
      const status = $this.data("status");
      const format = $this.data("format");
      try {
        $.ajax({
          url: url,
          type: "GET",
          data: {
            table_select: table,
            type_select: type,
            el_show: eshow,
            per_page: per_page,
            id_list: id_list,
            id_cat: id_cat,
            status: status,
            format: format,
          },
          success: function (result) {
            $("." + eshow).html(result);
            if (format == "splide") {
              NN_FRAMEWORK.Splide();
            }
          },
        });
      } catch (err) {
        console.error("Lỗi khi fetch dữ liệu:", err);
      }
    });

    $(".myPaging").each(function () {
      const $container = $(this);
      setTimeout(function () {
        $container.find(".tab").first().trigger("click");
      }, 1000);
    });

    // Nếu muốn scroll về vị trí
    // $(document).on('click', '.page-link', function (event) {
    //     $('html, body').animate({
    //         scrollTop: $('.myPaging').offset().top,
    //     }, 0);
    // });
  }

  if (isExist($(".item-search"))) {
    $(".item-search input").click(function () {
      Filter();
    });
  }

  if (isExist($(".sort-select-main"))) {
    $(".sort-select-main p a").click(function () {
      $(".sort-select-main p a").removeClass("check");
      $(this).addClass("check");
      Filter();
    });
  }

  $(".filter").click(function (e) {
    $(".left-product").toggleClass("show");
  });
  TextSort();
};

NN_FRAMEWORK.Main = function () {
  var imgElements = document.querySelectorAll("img");
  imgElements.forEach(function (img) {
    if (!img.hasAttribute("alt")) {
      img.alt = WEBSITE_NAME;
    }
  });

  var anchorElements = document.querySelectorAll("a");
  anchorElements.forEach(function (anchor) {
    if (!anchor.hasAttribute("aria-label")) {
      anchor.setAttribute("aria-label", WEBSITE_NAME); // Thêm thuộc tính aria-label
    }
  });

  Fancybox.bind("[data-fancybox]", {});

  $(".content-main table").each(function () {
    if (!$(this).parent().hasClass("table-responsive")) {
      $(this).before('<div class="table-responsive"></div>');
      $(this).prev(".table-responsive").append($(this));
    }
  });

  $(".content-main img").each(function () {
    const $img = $(this);
    const src = $img.attr("src");
    const $parent = $img.parent();

    if (!$parent.is("a")) {
      $img.wrap(`<a data-fancybox href="${src}"></a>`);
    } else {
      $parent.attr({
        "data-fancybox": "",
        href: src,
      });
    }
  });

  if (isExist($(".toolbar"))) {
    $(".footer-wrap").css({ paddingBottom: $(".toolbar").innerHeight() });
  }
};

NN_FRAMEWORK.Img = function () {
  const images = document.querySelectorAll("img");
  images.forEach((img) => {
    const handleImageLoad = () => {
      const width = img.clientWidth;
      const height = img.clientHeight;
      const hw = img.getAttribute("width");
      if (width > 0 && height > 0 && !hw) {
        img.setAttribute("width", width);
        img.setAttribute("height", height);
      }
    };

    img.addEventListener("load", handleImageLoad);
    if (img.complete) {
      handleImageLoad();
    }
  });
};
NN_FRAMEWORK.FormStuff = function () {
  initSumoselect();
  $("form").on("submit", function (e) {
    var $form = $(this);
    var isValid = true;

    $form.find(".sumoselect").each(function () {
      var val = $(this).val();
      var $sumoWrap = $(this).closest(".SumoSelect");
      var $feedback = $(this)
        .parents(".form-group-select")
        .find(".invalid-feedback");

      if (val == "0" || val === null || val === "") {
        $sumoWrap.addClass("error");
        $feedback.show();
        isValid = false;
      } else {
        $sumoWrap.removeClass("error");
        $feedback.hide();
      }
    });

    if (!isValid) {
      e.preventDefault();
      e.stopPropagation();
    }

    $form.addClass("was-validated");
  });

  $("body").on("click", ".show-password", function () {
    if ($(this).hasClass("active")) {
      $(this).removeClass("active");
      $(this).parents(".input-user").find("#password").attr("type", "password");
    } else {
      $(this).addClass("active");
      $(this).parents(".input-user").find("#password").attr("type", "text");
    }
    $(this).find("i").toggleClass("fas fa-eye fas fa-eye-slash");
  });

  reloadTextarea();
};

NN_FRAMEWORK.AOS = function () {
  function onElementHeightChange(elm, callback) {
    var lastHeight = elm.clientHeight;
    var newHeight;
    (function run() {
      newHeight = elm.clientHeight;
      if (lastHeight !== newHeight) callback();
      lastHeight = newHeight;
      if (elm.onElementHeightChangeTimer) {
        clearTimeout(elm.onElementHeightChangeTimer);
      }
      elm.onElementHeightChangeTimer = setTimeout(run, 500);
    })();
  }

  AOS.init({
    duration: 1000,
    once: true,
    startEvent: "manual",
    disable: "mobile",
    disableMutationObserver: true,
  });

  onElementHeightChange(document.body, function () {
    AOS.refresh();
    checkAOS();
  });

  function checkAOS() {
    const scrollTop = $(window).scrollTop();
    const windowHeight = $(window).height();
    const offsetTrigger = 150;

    $("[data-aos]:not(.aos-animate)").each(function () {
      const $elem = $(this);
      const elemTop = $elem.offset().top;
      if (scrollTop + windowHeight > elemTop + offsetTrigger) {
        $elem.addClass("aos-animate");
      }
    });
  }

  checkAOS();
  $(window).on("scroll", function () {
    checkAOS();
  });
};
NN_FRAMEWORK.Splide = function () {
  // const { Grid } = window.splide.Extensions;

  if (isExist($(".splide.newsnb:not(.is-initialized)"))) {
    new Splide(".splide.newsnb", {
      lazyLoad: "nearby",
      pauseOnHover: false,
      pauseOnFocus: false,
      type: "slide",
      rewind: true,
      autoplay: false,
      interval: 2500,
      speed: 1000,
      perPage: 3,
      perMove: 1,
      gap: 20,
      pagination: false,
      arrows: true,
      waitForTransition: false,
      updateOnMove: true,
      breakpoints: {
        870: { perPage: 2, gap: 15 },
        600: { perPage: 1, gap: 15 },
      },
    }).mount();
  }

  if (isExist($(".splide.procategory:not(.is-initialized)"))) {
    $(".splide.procategory:not(.is-initialized)").each(function () {
      new Splide(this, {
        lazyLoad: "nearby",
        pauseOnHover: false,
        pauseOnFocus: false,
        type: "slide",
        rewind: false,
        autoplay: false,
        interval: 2500,
        gap: 20,
        drag: "free",
        autoWidth: true,
        pagination: false,
        arrows: false,
        waitForTransition: false,
        updateOnMove: true,
      }).mount();
    });
  }

  // if (isExist($(".splide.pronb:not(.is-initialized)"))) {
  //   let pronb = new Splide(".splide.pronb", {
  //     lazyLoad: "nearby", pauseOnHover: false, pauseOnFocus: false,
  //     type: "slide", rewind: true, autoplay: false, interval: 2500, speed: 1000,
  //     perPage: 4, perMove: 1, gap: 20,
  //     pagination: false, arrows: false,
  //     waitForTransition: false, updateOnMove: true,
  //     breakpoints: {
  //       870: { perPage: 3, gap: 15, },
  //       600: { perPage: 2, gap: 15, },
  //     }
  //   });

  //   $(document).on('click', '.pronb-nav--left', function () {
  //     pronb.go("<");
  //   });

  //   $(document).on('click', '.pronb-nav--right', function () {
  //     pronb.go(">");
  //   });

  //   pronb.mount();
  // }

  if (isExist($(".splide.slideshow:not(.is-initialized)"))) {
    new Splide(".splide.slideshow", {
      lazyLoad: "nearby",
      pauseOnHover: false,
      pauseOnFocus: false,
      type: "slide",
      rewind: true,
      autoplay: false,
      interval: 2500,
      speed: 1000,
      perPage: 1,
      perMove: 1,
      gap: 15,
      pagination: false,
      arrows: false,
      waitForTransition: false,
      updateOnMove: true,
    }).mount();
  }

  document.querySelectorAll(".splide.splide-custom").forEach((el) => {
    if (!el.classList.contains("is-initialized")) {
      const toBool = (val, def = false) => {
        if (val === undefined) return def;
        return val === "true" || val === "1";
      };

      const gap = el.dataset.gap ? parseInt(el.dataset.gap) : 10;
      const perPage = el.dataset.perPage ? parseInt(el.dataset.perPage) : 3;

      const gapMd = el.dataset.gapMd ? parseInt(el.dataset.gapMd) : gap;
      const gapSm = el.dataset.gapSm ? parseInt(el.dataset.gapSm) : gap;

      const speed = el.dataset.speed ? parseInt(el.dataset.speed) : 1000;

      const interval = el.dataset.interval
        ? parseInt(el.dataset.interval)
        : 2500;

      const perPageMd = el.dataset.perPageMd
        ? parseInt(el.dataset.perPageMd)
        : 2;
      const perPageSm = el.dataset.perPageSm
        ? parseInt(el.dataset.perPageSm)
        : 1;

      const type = el.dataset.type || "slide";
      const arrows = toBool(el.dataset.arrows, true);
      const pagination = toBool(el.dataset.pagination, false);
      const autoplay = toBool(el.dataset.autoplay, true);

      new Splide(el, {
        lazyLoad: "nearby",
        type: type,
        autoplay: autoplay,
        interval: interval,
        speed: speed,
        perPage: perPage,
        gap: gap,
        arrows: arrows,
        pagination: pagination,
        updateOnMove: false,
        breakpoints: {
          870: { perPage: perPageMd, gap: gapMd },
          600: { perPage: perPageSm, gap: gapSm },
        },
      }).mount();
    }
  });

  if (isExist($(".splide.vertical:not(.is-initialized)"))) {
    var splide = new Splide(".splide.vertical", {
      lazyLoad: "nearby",
      pauseOnHover: false,
      pauseOnFocus: false,
      type: "slide",
      rewind: true,
      autoplay: false,
      interval: 2500,
      speed: 1000,
      pagination: false,
      arrows: false,
      perPage: 2,
      perMove: 1,
      gap: 10,
      direction: "ttb",
      height: "auto",
      drag: false, //free
      waitForTransition: false,
      updateOnMove: true,
    });
    splide.on("ready", function () {
      let totalGap = splide.options.gap * (splide.options.perPage - 1);
      let firstSlide = splide.Components.Slides.getAt(0).slide;
      let containerHeight =
        splide.options.perPage * firstSlide.clientHeight + 1 + totalGap;
      splide.options = {
        height: containerHeight + "px",
      };
    });
    splide.mount();
  }

  if (isExist($(".splide.prodetail__thumb:not(.is-initialized)"))) {
    let prodetail__thumb = new Splide(".splide.prodetail__thumb", {
      lazyLoad: "nearby",
      pauseOnHover: false,
      pauseOnFocus: false,
      type: "slide",
      rewind: true,
      pagination: false,
      arrows: false,
      gap: 15,
      waitForTransition: false,
      updateOnMove: true,
    });

    if (isExist($(".splide.prodetail__nav:not(.is-initialized)"))) {
      let prodetail__nav = new Splide(".splide.prodetail__nav", {
        lazyLoad: "nearby",
        pauseOnHover: false,
        pauseOnFocus: false,
        type: "slide",
        perPage: 4,
        perMove: 1,
        gap: 10,
        pagination: false,
        arrows: false,
        isNavigation: true,
        waitForTransition: false,
        updateOnMove: true,
      });

      prodetail__thumb.on("move", function (newIndex) {
        let newVerticalIndex = newIndex % prodetail__nav.length;
        prodetail__nav.go(newVerticalIndex);
      });

      prodetail__nav.on("move", function (newIndex) {
        let newVerticalIndex = newIndex % prodetail__thumb.length;
        prodetail__thumb.go(newVerticalIndex);
      });

      const navSlides = document.querySelectorAll(
        ".splide.prodetail__nav .splide__slide",
      );
      navSlides.forEach((slide, index) => {
        slide.addEventListener("click", () => {
          prodetail__thumb.go(index);
        });
      });

      prodetail__nav.mount();
    }
    prodetail__thumb.mount();
  }
};
NN_FRAMEWORK.shinerLogo = function () {
  jQuery.browser = {};
  (function () {
    jQuery.browser.msie = false;
    jQuery.browser.version = 0;
    if (navigator.userAgent.match(/MSIE ([0-9]+)\./)) {
      jQuery.browser.msie = true;
      jQuery.browser.version = RegExp.$1;
    }
  })();
  $(window).bind("load", function () {
    $(".peShiner").each(function () {
      var api = $(this).peShiner({
        api: true,
        paused: true,
        reverse: true,
        repeat: 1,
        color: "oceanHL",
      });
      api.resume();
    });
  });
};

NN_FRAMEWORK.Loading = function () {
  setTimeout(function () {
    $(".mask").addClass("hideg");
    $("#loading").fadeOut();
  }, 0);
};

/* Ready */
$(document).ready(function () {
  NN_FRAMEWORK.Api();
  NN_FRAMEWORK.FormStuff();
  NN_FRAMEWORK.Popup();
  NN_FRAMEWORK.Swiper();
  NN_FRAMEWORK.Splide();
  NN_FRAMEWORK.Loading();
  NN_FRAMEWORK.GoTop();
  NN_FRAMEWORK.Menu();
  NN_FRAMEWORK.shinerLogo();
  NN_FRAMEWORK.Search();
  NN_FRAMEWORK.loadNameInputFile();
  NN_FRAMEWORK.Main();
  // NN_FRAMEWORK.AOS();
  if (isExist($(".comment-page"))) {
    new Comments(".comment-page", BASE);
  }
  // new Cart(BASE);
});

window.addEventListener("load", () => {
  NN_FRAMEWORK.Img();
});
