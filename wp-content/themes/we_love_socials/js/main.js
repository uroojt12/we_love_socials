$(document).ready(function () {
  /*========== Toggle ==========*/
  $(document).on("click", ".toggle", function () {
    $(".toggle").toggleClass("active");
    $("html").toggleClass("flow");
    $("[nav]").toggleClass("active");
  });

  $(document).on("click", "#nav > ul > li > a", function (event) {
    $(".toggle").removeClass("active");
    $("html").removeClass("flow");
    $("[nav]").removeClass("active");
    if (this.hash !== "") {
      event.preventDefault();

      var target = this.hash;
      var $target = $(target);

      // Scroll to the target section with an offset (e.g., 50 pixels from the top)
      $("html, body").animate(
        {
          scrollTop: $target.offset().top - 150,
        },
        800
      );
    }
  });

  w = $(window).width();
  if (w <= 992) {
  }

  /*_____ FAQ's _____*/
  $(document).on("click", ".faqBlk > h5", function () {
    $(".faqBlk")
      .not($(this).parent().toggleClass("active"))
      .removeClass("active");
    $(".faqBlk > .txt")
      .not($(this).parent().children(".txt").slideToggle())
      .slideUp();
  });

  /*========== File Upload ==========*/
  var imgFile;
  $(document).on("click", "#uploadDp", function () {
    imgFile = $(this).attr("data-file");
    $(this).parents("form").children(".uploadFile").trigger("click");
  });
  $(document).on("change", ".uploadFile", function () {
    // alert(imgFile);
    var file = $(this).val();
    $(".uploadImg").html(file);
  });

  /*========== Dropdown ==========*/
  $(document).on("click", ".drop_btn", function (e) {
    e.stopPropagation();
    var $this = $(this).parent().children(".drop_cnt");
    $(".drop_cnt").not($this).removeClass("active");
    var $parent = $(this).parent(".drop");
    $parent.children(".drop_cnt").toggleClass("active");
  });
  $(document).on("click", ".drop_cnt", function (e) {
    e.stopPropagation();
  });
  $(document).on("click", function () {
    $(".drop_cnt").removeClass("active");
  });
  /*----- video button -----*/

  var vid = $("video");
  // var vid = document.getElementById("bannerVid");
  $(document).on("click", ".fa-play", function () {
    $(this).parents().children(vid).trigger("play");

    $(this).removeClass("fa-play").addClass("fa-pause");
  });
  $(document).on("click", ".fa-pause", function () {
    $(this).parents().children(vid).trigger("pause");

    $(this).removeClass("fa-pause").addClass("fa-play");
  });

  /*========== Popup ==========*/
  $(document).on("click", ".popBtn", function () {
    var popUp = $(this).data("popup");
    $("body").addClass("flow");
    $(".popup[data-popup= " + popUp + "]").fadeIn();
  });
  $(document).on("click", ".crosBtn", function () {
    var popUp = $(this).parents(".popup").data("popup");
    $("body").removeClass("flow");
    $(".popup[data-popup= " + popUp + "]").fadeOut();
  });

  $(".datepicker").datepicker({
    dateFormat: "MM dd, yy",
    changeMonth: true,
    changeYear: true,
    yearRange: "1900:2060",
  });

  // Timepicker Js
  $(".timepicker").timepicki({
    reset: true,
  });

  // Select Js
  $(document).ready(function () {
    $(".selectpicker").selectpicker();
  });

  // Data Table Js
  var sortOrder = $("th.sortBy").index() > -1 ? $("th.sortBy").index() : 0;
  $(".dataTable").DataTable({
    order: [[sortOrder, "asc"]],
    pageLength: 25,
    columnDefs: [
      {
        orderable: false,
        targets: "no-sort",
      },
    ],
    responsive: true,
  });
  // rateYo
  $(".ratestars").rateYo({
    rating: 4.0,
    fullStar: true,
    // readOnly: true,
    normalFill: "#ddd",
    ratedFill: "#f6a623",
    starWidth: "14px",
    spacing: "2px",
  });

  $("#owl-testi").owlCarousel({
    autoplay: true,

    nav: false,

    navText: [
      '<i class="fi-chevron-left"></i>',
      '<i class="fi-chevron-right"></i>',
    ],

    // navText: [ 'prev', 'next' ],

    dots: true,

    loop: true,

    margin: 15,

    center: true,

    autoWidth: false,

    autoHeight: false,

    smartSpeed: 1000,

    animateOut: "fadeOut",

    autoplayTimeout: 10000,

    autoplayHoverPause: true,

    responsive: {
      0: {
        items: 1,

        autoplay: false,

        autoHeight: true,

        dots: true,

        nav: false,
      },

      600: {
        items: 2,
      },

      1000: {
        items: 3,
      },
    },
  });

  $(".owl-brands").owlCarousel({
    autoplay: true,
    dots: false,
    nav: true,
    navText: [
      '<i class="fi-chevron-left"></i>',
      '<i class="fi-chevron-right"></i>',
    ],
    loop: true,
    smartSpeed: 1000,
    autoplayTimeout: 10000,
    autoplayHoverPause: true,
    autoWidth: false,
    margin: 30,
    responsive: {
      0: {
        items: 2,
        autoWidth: false,
        margin: 10,
        nav: false,
        dots: true,
      },
      767: {
        items: 4,
      },
      1200: {
        items: 6,
      },
    },
  });

  var offSet = $("body").offset().top;
  var offSet = offSet + 50;
  $(window).scroll(function () {
    var scrollPos = $(window).scrollTop();
    if (scrollPos >= offSet) {
      $("header").addClass("fix");
    } else {
      $("header").removeClass("fix");
    }
  });

  $(window).scroll(function () {
    var scrollPos = $(window).scrollTop();
    $("section").each(function () {
      var topOffset = $(this).offset().top - 150;
      var bottomOffset = topOffset + $(this).outerHeight();
      var navLink = $('#nav > ul > li a[href="#' + this.id + '"]');
      if (scrollPos >= topOffset && scrollPos <= bottomOffset) {
        navLink.addClass("active");
      } else {
        navLink.removeClass("active");
      }
    });
  });
});

function textAreaAdjust(o) {
  o.style.height = "1px";
  o.style.height = 25 + o.scrollHeight + "px";
}

// smooth scroling effect================
// $("html").easeScroll({
//     stepSize: 40,
//     arrowScroll: 40
// });

/*========== Page Loader ==========*/
$(window).on("load", function () {
  $(".loader").delay(700).fadeOut();
  $("#pageloader").delay(1200).fadeOut("slow");
});
// =======
$(window).on("load", function () {
  AOS.init({
    easing: "ease-in-out-sine",
    offset: 100,
    duration: 800,
  });
});
