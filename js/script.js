$('.single-item').slick({
  infinite: true,
  slidesToScroll: 1,
  arrows: true,
  autoplay: true,
  autoplaySpeed: 2000,
});

var widthz = window.screen.width;

var multipleItems = $('.multiple-items');

if(widthz > 850)
{
  $.each(multipleItems, function (indexInArray, valueOfElement) { 
    $(valueOfElement).slick({
      infinite: true,
      slidesToShow: 2,
      slidesToScroll: 1,
      autoplay: true,
    autoplaySpeed: 2000,
    });
  });
} else 
{
  $.each(multipleItems, function (indexInArray, valueOfElement) { 
    $(valueOfElement).slick({
      infinite: true,
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplay: true,
    autoplaySpeed: 2000,
    });
  });
}


$('.single-item__two').slick({
  infinite: true,
  slidesToScroll: 1,
  arrows: true,
  autoplay: true,
  autoplaySpeed: 2000,
});

$('.single-item__three').slick({
  infinite: true,
  slidesToScroll: 1,
  arrows: true,
  autoplay: true,
  autoplaySpeed: 2000,
});

var fixWrapper = ".fix-wrapper-wa";
let timerId = setInterval(function tick() {
  $(".fix-wrapper-right").fadeOut(300);
  setTimeout(function tick2() {
  if(fixWrapper == ".fix-wrapper-wa")
  {
    fixWrapper = ".fix-wrapper-phone";
    $(fixWrapper).fadeIn(600).css("display", "flex");
  } else
  {
    fixWrapper = ".fix-wrapper-wa";
    
    $(fixWrapper).fadeIn(600).css("display", "flex");
  }}, 300);
}, 20000);

// setTimeout(function tick3() {
// $(".btn_modal_record").addClass("activ");
// }, 7000);

  setTimeout(function tick4() {

    console.log("#record");
    }, 60000);