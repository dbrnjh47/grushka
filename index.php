<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="/css/fonts.css" />
  <link rel="stylesheet" href="/js/slick/slick.css" />
  <link rel="stylesheet" href="/js/slick/slick-theme.css" />
  <link rel="stylesheet" href="/css/style.css?v=11212" />
  <link rel="stylesheet" href="/js/wheel/style.css?v=1114" />
  <title>Grushka</title>

  <script src="/js/jquery-3.5.1.min.js"></script>

  <script src="/js/bpopup/jquery.bpopup.min.js"></script>
  <script src="/js/bpopup/_modal.js?v=3"></script>

  <link href="/js/toast/css/jquery.toast.css" rel="stylesheet">
  <script src="/js/toast/jquery.toast.js"></script>
  <script src="/js/toast/toast_error.js"></script>
</head>

<body>
  <script>
    if (localStorage.getItem('whell')) {
      $("body").append("<style>.btn_modal_wheel_wrapper{display: none;}</style>");
    } else {
      setTimeout(function tick3() {
        modal("#wheel_wrapper");
        console.log("#wheel_wrapper");
      }, 7000);
    }

    function validatePhone($phone) {
      $phone = $phone.replace(/\s/g, '');
      if (!/^((8|\+7)[\- ]?)?(\(?\d{3}\)?[\- ]?)?[\d\- ]{7,10}$/.test($phone)) {
        toast('Ошибка!', 'Введите свой номер телефона!', 'error');
        throw "stop";
      }
    }
  </script>
  <header class="header wrapper">
    <a href="#" class="header__logo"><img src="/img/logo.png" alt="" /></a>
    <div class="header__right">
      <a href="tel:+7-969-050-99-44" class="header__number">8-969-050-99-44</a>
      <a class="header__call" href="#sign_wrapper">Записаться</a>
    </div>
  </header>
  <main class="main">
    <section class="makeup wrapper">
      <h1 class="makeup__title">ПЕРМАНЕНТНЫЙ МАКИЯЖ</h1>
      <div class="makeup__slider slider single-item">
        <!-- <svg
            class="makeup__arrow makeup__arrow--left"
            width="30"
            height="29" 
            viewBox="0 0 30 29"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path d="M29 28L2 14.5L29 1" stroke="white" stroke-linecap="round" />
          </svg> -->
        <img class="makeup__photo" src="/img/before/webp-min/1.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/2.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/4.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/5.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/6.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/7.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/8.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/9.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/10.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/11.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/12.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/13.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/14.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/15.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/16.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/17.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/18.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/19.webp" />
        <img class="makeup__photo" src="/img/before/webp-min/3.webp" />

        <!-- <svg
            class="makeup__arrow makeup__arrow--right"
            width="30"
            height="29"
            viewBox="0 0 30 29"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path d="M1 1L28 14.5L1 28" stroke="white" stroke-linecap="round" />
          </svg> -->
      </div>
    </section>
    <section class="advantages wrapper">
      <h1 class="advantages__title">ПРЕИМУЩЕСТВА</h1>
      <div class="advantages__block">
        <ul class="advantages__list">
          <li class="advantages__item">
            <p class="advatages__number">01</p>
            <p class="advantages__text first first-item">
              Мастера с опытом от 5 лет. Призеры российских чемпионатов перманентного макияжа
            </p>
          </li>
          <li class="advantages__item">
            <p class="advatages__number">02</p>
            <p class="advantages__text first second-item">
              Создаем идеальные брови и губы мечты. Работаем во всех современных техниках
              перманентного макияжа
            </p>
          </li>
          <li class="advantages__item">
            <p class="advatages__number">03</p>
            <p class="advantages__text first third-item">
              Профессиональное оборудование и одноразовые расходные материалы
            </p>
          </li>
        </ul>
        <ul class="advantages__list">
          <li class="advantages__item">
            <p class="advatages__number">04</p>
            <p class="advantages__text second fourth-item">
              Гарантируем качество и соблюдение всех норм санитарной безопасности
            </p>
          </li>
          <li class="advantages__item">
            <p class="advatages__number">05</p>
            <p class="advantages__text second five-item">
              Индивидуальный подход. Более 5000 довольных клиентов
            </p>
          </li>
          <li class="advantages__item">
            <p class="advatages__number">06</p>
            <p class="advantages__text second six-item">
              Процедура длится всего 1,5 часа а результат держится до 2х лет
            </p>
          </li>
        </ul>
      </div>
    </section>
    <section class="sign wrapper" id="sign_wrapper">
      <div class="sign__form">
        <!-- <h1 class="sign__title">ЗАПИШИТЕСЬ К НАМ</h1> -->
        <div class="sign__inputs">
          <input type="text" class="sign-input" name="name" placeholder="Имя" />
          <input type="text" class="sign-input" name="phone" placeholder="Телефон" data-inputmask-alias="+ 7(999) 999 - 99 - 99" />
          <button class="sign-button gradi-bg">Записаться</button>
        </div>
      </div>
    </section>
    <script>
      $(".sign-button").click(function(e) {
        validatePhone($(".sign-input[name='phone']").val());
        if ($(".sign-input[name='name']").val() === "") {
          toast('Ошибка!', 'Введите своё имя!', 'error');
          throw "stop";
        }
        $(this).disabled = true;

        $.ajax({
          url: '/telega.php',
          type: "POST",
          data: {
            "phone": $(".sign-input[name='phone']").val(),
            "name": $(".sign-input[name='name']").val(),
          },

          success: function(data) {
            toast('Успешно!', 'Менеджер свяжется с Вами в ближайшее время!', 'success');
          },
          error: function(msg) {

          }
        });
      });
    </script>
    <section class="services wrapper">
      <h1 class="services__title">НАШИ УСЛУГИ</h1>
      <ul class="services__list">
        <li class="services__item">
          <h2 class="services__item-title services__item-title1">Перманентный макияж бровей</h2>
          <p class="services__item-text">
            Выполняется в авторских техниках “пудровое напыление” и “теневая растушевка”
          </p>
          <div class="services__item-block">
            <div class="video_wrapper" onclick="modalIframe(this);" data-modal-src="/video/3D4D75138BED2E2FD8944518EF9C9EB5_video_dashinit.mp4" data-modal-href="#modal-video">
              <img src="/img/image-2.jpg" alt="" />
            </div>

            <div class="services__item-wrapper">
              <ul class="item__list">
                <li class="item__list-text">Устраняет асимметрию</li>
                <li class="item__list-text">Создает идеальную форму и цвет</li>
                <li class="item__list-text">
                  Добавляет визуально волоски в тех местах где их нет или не хватает густоты
                </li>
                <li class="item__list-text">Придает выразительности взгляду</li>
                <li class="item__list-text">Маскирует шрамы и рубцы</li>
                <li class="item__list-text">Подчеркивает естественную красоту</li>
              </ul>
              <a class="item__sign-btn gradi-bg" href="#sign_wrapper">Записаться сейчас</a>
            </div>
          </div>
        </li>
        <li class="services__item">
          <h2 class="services__item-title">Перманентный макияж губ</h2>
          <p class="services__item-text">
            Выполняется в авторских техниках “акварель” и “бесконтурная”
          </p>
          <div class="services__item-block">
            <div class="video_wrapper" onclick="modalIframe(this);" data-modal-src="/video/302397005_553437916559704_4500085127110521761_n.mp4" data-modal-href="#modal-video">
              <img src="/img/image-3.jpg" alt="" />
            </div>
            <div class="services__item-wrapper">
              <ul class="item__list">
                <li class="item__list-text">Устраняет асимметрию губ</li>
                <li class="item__list-text">Создает идеальную форму и цвет</li>
                <li class="item__list-text">Маскирует шрамы, рубцы и белые гранулы Фордайса</li>
                <li class="item__list-text">Придает губам визуальный объем</li>
                <li class="item__list-text">Маскирует шрамы и рубцы</li>
                <li class="item__list-text">
                  Сохраняет естественную красоты без помады и блесков
                </li>
              </ul>
              <a class="item__sign-btn gradi-bg" href="#sign_wrapper">Записаться сейчас</a>
            </div>
          </div>
        </li>
        <li class="services__item">
          <h2 class="services__item-title services__item-title3">
            Перманентный макияж межресничного пространства и стрелки
          </h2>
          <p class="services__item-text">
            Выполняется в авторских техниках “теневая растушевка” и “полное заполнение”
          </p>
          <div class="services__item-block">
            <div class="video_wrapper" onclick="modalIframe(this);" data-modal-src="/video/dda13d2a4c8d488992a7f6b98661a566.mp4" data-modal-href="#modal-video">
              <img src="/img/image-4.jpg" alt="" />
            </div>
            <div class="services__item-wrapper">
              <ul class="item__list">
                <li class="item__list-text">Добавляет визуально объема ресницам</li>
                <li class="item__list-text">Придает выразительности взгляду</li>
                <li class="item__list-text">
                  Не размазывается и не стирается при контакте с водой
                </li>
              </ul>
              <a class="item__sign-btn gradi-bg" href="#sign_wrapper">Записаться сейчас</a>
            </div>
          </div>
        </li>
      </ul>
    </section>
    <section class="stars wrapper">
      <h1 class="stars__title">НАС ПОСЕЩАЮТ ЗВЕЗДЫ</h1>
      <div class="stars__slider slider multiple-items">

        <img class="stars__photo" src="/img/stars/webp-min/1.webp" />
        <img class="stars__photo" src="/img/stars/webp-min/2.webp" />
        <img class="stars__photo" src="/img/stars/webp-min/3.webp" />
        <img class="stars__photo" src="/img/stars/webp-min/4.webp" />
        <img class="stars__photo" src="/img/stars/webp-min/5.webp" />
        <img class="stars__photo" src="/img/stars/webp-min/6.webp" />
        <img class="stars__photo" src="/img/stars/webp-min/7.webp" />
        <img class="stars__photo" src="/img/stars/webp-min/8.webp" />

      </div>
    </section>
    <section class="reviews wrapper">
      <h1 class="reviews__title">ОТЗЫВЫ О НАС</h1>
      <div class="reviews__block">
        <div class="reviews-left">
          <img src="/img/yandex.png" alt="" />
          <p class="reviews__count">4.9</p>
          <svg width="60" height="58" viewBox="0 0 60 58" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M48.2367 56.9828C46.1021 58.5032 32.4056 48.8653 29.7824 48.8441C27.1591 48.8231 13.3084 58.2393 11.1987 56.6848C9.089 55.1302 14.0488 39.1627 13.2584 36.6685C12.468 34.1744 -0.793258 23.9486 0.037436 21.4675C0.868313 18.9863 17.6302 18.7558 19.7648 17.2354C21.8994 15.7152 27.5544 -0.0209795 30.1777 2.10004e-05C32.8008 0.0212041 38.2003 15.8463 40.31 17.4009C42.4197 18.9553 59.1758 19.4556 59.9664 21.9497C60.7568 24.4439 47.332 34.4549 46.5012 36.9361C45.6705 39.4172 50.3713 55.4624 48.2367 56.9828Z" fill="#F8B84E" />
          </svg>
        </div>
        <div class="reviews-right">
          <img src="/img/gis.png" alt="" />
          <p class="reviews__count">4.9</p>
          <svg width="60" height="58" viewBox="0 0 60 58" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M48.2367 56.9828C46.1021 58.5032 32.4056 48.8653 29.7824 48.8441C27.1591 48.8231 13.3084 58.2393 11.1987 56.6848C9.089 55.1302 14.0488 39.1627 13.2584 36.6685C12.468 34.1744 -0.793258 23.9486 0.037436 21.4675C0.868313 18.9863 17.6302 18.7558 19.7648 17.2354C21.8994 15.7152 27.5544 -0.0209795 30.1777 2.10004e-05C32.8008 0.0212041 38.2003 15.8463 40.31 17.4009C42.4197 18.9553 59.1758 19.4556 59.9664 21.9497C60.7568 24.4439 47.332 34.4549 46.5012 36.9361C45.6705 39.4172 50.3713 55.4624 48.2367 56.9828Z" fill="#F8B84E" />
          </svg>
        </div>
      </div>
      <div class="reviews__slider slider single-item__two">
        <!-- <svg
            class="reviews__arrow reviews__arrow--left single-left"
            width="30"
            height="29"
            viewBox="0 0 30 29"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path d="M29 28L2 14.5L29 1" stroke="white" stroke-linecap="round" />
          </svg> -->
        <img class="reviews__photo" src="/img/reviews/webp-min/1.webp" />
        <img class="reviews__photo" src="/img/reviews/webp-min/2.webp" />
        <img class="reviews__photo" src="/img/reviews/webp-min/3.webp" />
        <img class="reviews__photo" src="/img/reviews/webp-min/4.webp" />
        <img class="reviews__photo" src="/img/reviews/webp-min/5.webp" />
        <img class="reviews__photo" src="/img/reviews/webp-min/6.webp" />
        <img class="reviews__photo" src="/img/reviews/webp-min/7.webp" />
        <!-- <svg
            class="reviews__arrow reviews__arrow--right single-right"
            width="30"
            height="29"
            viewBox="0 0 30 29"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path d="M1 1L28 14.5L1 28" stroke="white" stroke-linecap="round" />
          </svg> -->
      </div>
    </section>
    <section class="masters wrapper">
      <h1 class="masters__title">ФОТО МАСТЕРОВ</h1>
      <div class="stars__slider slider multiple-items">

        <!-- <img class="masters__photo" src="/img/masters/webp-min/1.webp" /> -->
        <!-- <img class="masters__photo" src="/img/masters/webp-min/2.webp" /> -->
        <img class="masters__photo" src="/img/masters/webp-min/3.webp" />
        <img class="masters__photo" src="/img/masters/webp-min/4.webp" />
        <img class="masters__photo" src="/img/masters/webp-min/5.webp" />
        <!-- <img class="masters__photo" src="/img/masters/webp-min/6.webp" /> -->
        <!-- <img class="masters__photo" src="/img/masters/webp-min/7.webp" /> -->
        <img class="masters__photo" src="/img/masters/webp-min/8.webp" />
        <img class="masters__photo" src="/img/masters/webp-min/9.webp" />
        <!-- <img class="masters__photo" src="/img/masters/webp-min/10.webp" /> -->

      </div>
    </section>
    <div class="gifts-modal wrapper" id="record">
      <svg class="close-cross modal_close" width="62" height="62" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="31" cy="31" r="31" fill="white" />
        <path d="M18.0647 18.9898L44.1111 43.725" stroke="black" />
        <path d="M19.9868 44.2347L44.7221 18.1883" stroke="black" />
      </svg>
      <h1 class="gifts__title">
        Дарим <span>БЕСПЛАТНЫЙ</span> массаж лица в авторской технике у нашего косметолога
        кандидата медицинских наук
      </h1>
      <p class="gifts__text">Введи телефон чтобы воспользоваться подарком</p>
      <div class="modal__phone_wrapper">
        <input type="text" placeholder="+ 7(___) ___ - __ - __" data-inputmask-alias="+ 7(999) 999 - 99 - 99" class="gift__phone--input" />
        <div class="all-peoples">
          <svg width="30" height="20" viewBox="0 0 30 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M21.241 14.9159C20.337 14.6012 19.3593 14.5811 18.4553 14.2664C18.1808 14.1726 17.6383 14.0588 17.5245 13.7441C17.4174 13.436 17.4174 13.0744 17.3973 12.753C17.3839 12.4985 17.3772 12.2441 17.3772 11.9896C17.3772 11.8222 17.8058 11.4673 17.8995 11.3133C18.2611 10.7106 18.2946 9.90031 18.3616 9.21728C18.9442 9.37799 19.0178 8.29986 19.1183 7.97174C19.1919 7.74406 19.6406 6.17709 18.9442 6.39138C19.1116 6.09673 19.1785 5.73513 19.2254 5.407C19.3593 4.54986 19.4129 3.61235 19.1517 2.7753C18.6093 1.03422 16.9419 0.0565424 15.1808 0.00297083C13.3928 -0.0572971 11.5982 0.799847 10.9285 2.53423C10.6071 3.37798 10.6339 4.29539 10.741 5.17932C10.7879 5.58111 10.8549 6.02977 11.0557 6.39138C10.4062 6.19718 10.7544 7.57665 10.8281 7.81772C10.9352 8.15924 11.029 9.38469 11.6383 9.21728C11.6919 9.75969 11.7522 10.3155 11.8995 10.8445C11.9999 11.1994 12.2075 11.5008 12.4486 11.7753C12.5691 11.9092 12.6294 11.9226 12.6227 12.0967C12.616 12.6191 12.6294 13.1816 12.4955 13.6905C12.3616 14.1994 11.2432 14.4137 10.7946 14.5075C9.58922 14.7552 8.47762 14.8691 7.47315 15.6191C6.30127 16.4829 5.69189 17.8289 5.69189 19.282H24.308C24.308 17.3066 23.116 15.5655 21.241 14.9159C21.9977 15.1771 20.491 14.6548 21.241 14.9159ZM7.70752 16.8445C8.08253 16.4494 8.55797 16.1012 9.0736 15.907C9.77672 15.6392 10.5736 15.6526 11.3035 15.4651C11.9062 15.311 12.6562 15.07 13.1249 14.6347C13.5535 14.2329 13.6004 13.6168 13.6406 13.061C13.6741 12.5923 13.6674 12.1302 13.6674 11.6615C13.6674 11.3334 13.2857 11.1459 13.0982 10.8847C12.7968 10.4762 12.7834 9.86683 12.7232 9.37799C12.6964 9.1637 12.6897 8.88915 12.5089 8.74183C12.308 8.58111 12.1607 8.49406 12.0602 8.2396C11.9263 7.89138 11.8794 7.51638 11.7723 7.15477C11.7053 6.9204 11.9397 6.69941 12.0334 6.50522C12.2075 6.1503 11.9062 5.6012 11.8459 5.23289C11.6584 4.13468 11.6651 2.93601 12.4553 2.06547C14.0424 0.311007 17.6785 0.866812 18.2008 3.3311C18.3616 4.10119 18.2611 4.99852 18.0468 5.74852C17.9531 6.06995 17.8459 6.30432 18.0334 6.61906C18.3147 7.07441 18.1942 7.36906 18.0602 7.87799C17.9531 8.29986 17.8192 8.48736 17.4977 8.74852C17.2299 8.96281 17.27 9.49853 17.2232 9.80656C17.1696 10.1816 17.1361 10.5767 16.9084 10.8914C16.8214 11.0119 16.3459 11.3869 16.3459 11.5142C16.3459 12.2508 16.3125 13.0008 16.4397 13.7307C16.6138 14.7686 17.4843 15.0164 18.3549 15.3713C19.2388 15.7128 20.2634 15.5856 21.1205 16.0075C22.0044 16.4427 22.8549 17.2396 23.1093 18.224H6.89725C7.02449 17.6682 7.33252 17.2463 7.70752 16.8445C8.3236 16.195 7.31243 17.2664 7.70752 16.8445Z" fill="#27458F" />
            <path d="M7.50671 14.0588C7.97546 13.8244 8.48439 13.7709 9.00002 13.7173C9.18752 13.6972 9.27457 13.57 9.13395 13.3892C8.86609 13.0476 7.94198 12.9807 7.55359 12.8267C7.31252 12.7329 7.24555 12.6459 7.22546 12.378C7.21876 12.2575 7.1518 11.7217 7.24555 11.6347C7.31252 11.5677 7.73439 11.5945 7.82814 11.5811C8.20984 11.5342 8.59823 11.4539 8.95984 11.3133C9.11386 11.253 9.26118 11.1793 9.39511 11.0856C9.55582 10.9651 9.27457 10.6704 9.20091 10.5097C8.97323 10.0075 8.87279 9.45835 8.8393 8.90924C8.77234 7.83112 8.93975 6.74629 8.73886 5.67486C8.43752 4.03423 7.17189 3.21057 5.55805 3.21057C4.56028 3.21057 3.5759 3.55209 3.0201 4.42263C2.40402 5.38022 2.43751 6.57219 2.47099 7.66371C2.49108 8.28647 2.51786 8.91594 2.43081 9.53871C2.39063 9.80657 2.33036 10.0677 2.23661 10.3222C2.16295 10.5164 1.78795 10.9985 1.93527 11.099C2.49108 11.4941 3.42858 11.628 4.09822 11.5744C4.11831 11.9026 4.17858 12.3244 4.05804 12.6325C3.87054 13.1146 2.47099 13.2418 2.04911 13.3825C0.870537 13.7776 0 14.7619 0 16.0677H5.32367C5.41073 16.0677 5.74555 15.445 5.8393 15.3445C6.30805 14.8222 6.88394 14.3735 7.50671 14.0588C8.10939 13.7575 6.52903 14.5543 7.50671 14.0588ZM4.74108 14.9963H1.46652C1.94197 14.2061 3.13394 14.2597 3.91742 13.9784C4.64063 13.7173 5.10269 13.2753 5.17635 12.5052C5.18305 12.4182 5.18974 10.5499 5.11608 10.5499C4.53349 10.5298 3.92412 10.5432 3.34152 10.4561C3.80358 8.96282 3.36161 7.42263 3.60938 5.91593C3.79019 4.82441 4.48662 4.22173 5.59823 4.22173C6.66296 4.22173 7.45314 4.71727 7.68082 5.7887C8.00225 7.34228 7.54689 8.92933 8.04243 10.4695C7.67412 10.5633 7.28573 10.5767 6.90403 10.5901C6.71653 10.5967 6.52234 10.6034 6.33483 10.6101C6.2143 10.6168 6.25448 10.8244 6.24778 10.9249C6.18082 11.6548 5.91296 12.8066 6.49555 13.3959C5.85269 13.7976 5.15626 14.3535 4.74108 14.9963Z" fill="#27458F" />
            <path d="M24.6295 16.0677H30.0001C30.0001 14.7619 29.1228 13.7709 27.9443 13.3825C27.4018 13.2084 26.3572 13.1548 25.9688 12.686C25.7746 12.4517 25.8817 11.8557 25.9018 11.5744C26.1965 11.6012 26.5179 11.5543 26.8193 11.5142C27.0938 11.474 27.3617 11.4204 27.6228 11.3267C27.7434 11.2798 27.8639 11.2329 27.9777 11.1659C28.2389 11.0119 28.1184 10.9851 27.9844 10.7575C27.2545 9.532 27.5826 7.97843 27.5492 6.63244C27.5224 5.51414 27.2277 4.28869 26.2099 3.65922C25.2925 3.09003 23.9331 3.06994 22.9487 3.47172C20.1094 4.61012 21.7835 8.37352 20.8125 10.5298C20.6451 10.8914 20.4041 11.0186 20.8259 11.2329C21.0603 11.3534 21.3148 11.4338 21.5692 11.4941C21.9576 11.5878 22.3594 11.6414 22.7612 11.6548C22.8282 11.6548 22.7813 12.4985 22.7612 12.5856C22.6875 12.9137 21.971 13.0075 21.7032 13.0811C21.4286 13.1548 20.9733 13.1749 20.8393 13.4628C20.6384 13.8914 21.5023 13.7842 21.7166 13.8244C22.4063 13.9517 23.0157 14.3334 23.5514 14.7686C23.9465 15.0901 24.4822 15.5454 24.6295 16.0677ZM24.6027 14.253C24.2612 13.9383 23.9063 13.6302 23.5112 13.3825C24.1005 12.7932 23.8259 11.6481 23.759 10.9115C23.7188 10.4896 23.625 10.5967 23.2032 10.5833C22.8014 10.57 22.346 10.59 21.9643 10.4628C22.4465 8.9695 22.0514 7.43602 22.2992 5.91592C22.4867 4.77083 23.2701 4.20833 24.4085 4.20833C25.4398 4.20833 26.1496 4.72396 26.3639 5.74851C26.692 7.29539 26.1898 8.89584 26.6652 10.436C26.096 10.5231 25.5067 10.503 24.9309 10.5231C24.7902 10.5298 24.8036 12.2039 24.817 12.3512C24.8639 13.1347 25.2255 13.6101 25.9688 13.9115C26.7791 14.2396 28.0447 14.1526 28.5402 14.9762H25.5469C25.0715 14.9829 24.9509 14.5677 24.6027 14.253C24.8706 14.4941 24.2679 13.945 24.6027 14.253Z" fill="#27458F" />
          </svg>
          <p class="peoples-count">уже получили <span>1033</span></p>
        </div>
        <button class="get__gift-button">Получи купон на скидку</button>

        <script>
          $(".get__gift-button").click(function(e) {
            validatePhone($(".gift__phone--input").val());
            $(this).disabled = true;

            $.ajax({
              url: '/telega.php',
              type: "POST",
              data: {
                "title": "Купон на скидку",
                "phone": $(".gift__phone--input").val(),
              },

              success: function(data) {
                toast('Успешно!', 'Менеджер свяжется с Вами в ближайшее время!', 'success');
              },
              error: function(msg) {

              }
            });
          });
        </script>
      </div>
      <p class="sale-text">*Предложение действует только для новых клиентов</p>
      <img class="message-image" src="/img/message.png" alt="" />
      <svg class="star-one" width="71" height="71" viewBox="0 0 71 71" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M39.5338 30.6421L39.6503 31.3497L40.3579 31.4662L64.8471 35.5L40.3579 39.5338L39.6503 39.6503L39.5338 40.3579L35.5 64.8471L31.4662 40.3579L31.3497 39.6503L30.6421 39.5338L6.15288 35.5L30.6421 31.4662L31.3497 31.3497L31.4662 30.6421L35.5 6.15288L39.5338 30.6421Z" stroke="#00265F" stroke-width="2" />
      </svg>
      <svg class="star-two" width="71" height="71" viewBox="0 0 71 71" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M39.5338 30.6421L39.6503 31.3497L40.3579 31.4662L64.8471 35.5L40.3579 39.5338L39.6503 39.6503L39.5338 40.3579L35.5 64.8471L31.4662 40.3579L31.3497 39.6503L30.6421 39.5338L6.15288 35.5L30.6421 31.4662L31.3497 31.3497L31.4662 30.6421L35.5 6.15288L39.5338 30.6421Z" stroke="#00265F" stroke-width="2" />
      </svg>
      <svg class="star-three" width="71" height="71" viewBox="0 0 71 71" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M39.5338 30.6421L39.6503 31.3497L40.3579 31.4662L64.8471 35.5L40.3579 39.5338L39.6503 39.6503L39.5338 40.3579L35.5 64.8471L31.4662 40.3579L31.3497 39.6503L30.6421 39.5338L6.15288 35.5L30.6421 31.4662L31.3497 31.3497L31.4662 30.6421L35.5 6.15288L39.5338 30.6421Z" stroke="#00265F" stroke-width="2" />
      </svg>
      <svg class="star-four" width="71" height="71" viewBox="0 0 71 71" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M39.5338 30.6421L39.6503 31.3497L40.3579 31.4662L64.8471 35.5L40.3579 39.5338L39.6503 39.6503L39.5338 40.3579L35.5 64.8471L31.4662 40.3579L31.3497 39.6503L30.6421 39.5338L6.15288 35.5L30.6421 31.4662L31.3497 31.3497L31.4662 30.6421L35.5 6.15288L39.5338 30.6421Z" stroke="#00265F" stroke-width="2" />
      </svg>
    </div>


    <div class="wheel-modal wrapper" id="wheel_wrapper">
      <div class="wheel-header">
        <p class="wheel__action-time">Только до <span>30.06</span></p>
        <p class="wheel__prize-count">Разыграно 80 подарков из 100</p>
        <svg class="close-cross__two modal_close" width="62" height="62" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="31" cy="31" r="31" fill="white" />
          <path d="M18.0647 18.9898L44.1111 43.725" stroke="black" />
          <path d="M19.9868 44.2347L44.7221 18.1883" stroke="black" />
        </svg>
      </div>
      <div class="wheel__wrapper">
        <div class="wheel__left">
          <h1 class="wheel__title">ВЕСЬ ИЮНЬ ДАРИМ СКИДКИ ДО 100% НА УСЛУГИ GRUSHKA</h1>
          <p class="wheel__text">ВЫИГРЫВАЕТ КАЖДЫЙ УЧАСТВУЮЩИЙ!</p>
          <!-- <p class="wheel__instruction">Введите телефон и заберие ДЖЭКПОТ:</p> -->
          <div class="wheel__input-wrapper">
            <input type="text" placeholder="+ 7(___) ___ - __ - __" data-inputmask-alias="+ 7(999) 999 - 99 - 99" class="wheel__input" />
            <button class="prize__button">РАЗЫГРАТЬ ПОДАРОК 👆</button>
          </div>

          <script>
            $(".prize__button").click(function(e) {
              validatePhone($(".wheel__input").val());
              var priz = triggerWheel(this);
              $(this).disabled = true;

              $.ajax({
                url: '/telega.php',
                type: "POST",
                data: {
                  "title": "Приз " + priz["text"],
                  "phone": $(".wheel__input").val(),
                },

                success: function(data) {
                  toast('Успешно!', 'Менеджер свяжется с Вами в ближайшее время!', 'success');
                },
                error: function(msg) {

                }
              });
            });
          </script>
          <p class="prize__description">*Только для новых клиентов GRUSHKA</p>
        </div>
        <div class="wheel__right">
          <!-- <div class="arrow">
              <svg
                width="47"
                height="62"
                viewBox="0 0 47 62"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M29.8104 53.7784C26.2815 58.3047 23.5197 61.3734 23.5197 61.3734C23.5197 61.3734 20.7579 58.3047 17.1522 53.7784C12.3957 47.7945 6.10495 39.1255 2.80613 31.6073C1.34852 28.4619 0.504639 25.47 0.504639 23.015C0.504639 10.28 10.7847 0 23.5197 0C36.2546 0 46.5347 10.28 46.5347 23.015C46.5347 25.47 45.6908 28.4619 44.2332 31.6073C40.9344 39.1255 34.6436 47.7945 29.8104 53.7784Z"
                  fill="#656D78"
                />
              </svg>
            </div>
            <div class="wheel-center"></div>
            <div class="wheel__container">
              <div class="one wheel-bar">
                <div class="wheel-dot"></div>
                Массаж лица
              </div>
              <div class="two wheel-bar">
                <div class="wheel-dot"></div>
                Сертификат на 1000 рублей
              </div>
              <div class="three wheel-bar">
                <div class="wheel-dot"></div>
                Без выигрыша
              </div>
              <div class="four wheel-bar">
                <div class="wheel-dot"></div>
                Межресничка в подарок
              </div>
              <div class="five wheel-bar">
                <div class="wheel-dot"></div>
                Любая услуга в подарок
              </div>
              <div class="six wheel-bar">
                <div class="wheel-dot"></div>
                Массаж лица
              </div>
              <div class="seven wheel-bar">
                <div class="wheel-dot"></div>
                Без выигрыша
              </div>
              <div class="eight wheel-bar">
                <div class="wheel-dot"></div>
                -10% на любую услугу
              </div>
              <div class="nine wheel-bar">
                <div class="wheel-dot"></div>
                Сертификат на 1000 рублей
              </div>
              <div class="ten wheel-bar">
                <div class="wheel-dot"></div>
                -30% на вторую зону
              </div>
              <div class="eleven wheel-bar">
                <div class="wheel-dot"></div>
                50% на любую услугу
              </div>
              <div class="twelve wheel-bar">
                <div class="wheel-dot"></div>
                Межресничка в подарок
              </div>
            </div> -->

          <div class="deal-wheel">
            <!-- блок с призами -->
            <ul class="spinner" style="
                  background: conic-gradient(
                    from -90deg,
                    rgb(165, 213, 181) 0deg,
                    rgb(165, 213, 181) 12.5%,
                    rgb(136, 188, 87) 0deg,
                    rgb(136, 188, 87) 25%,
                    rgb(206, 59, 84) 0deg,
                    rgb(206, 59, 84) 37.5%,
                    rgb(231, 110, 80) 0deg,
                    rgb(231, 110, 80) 50%,
                    rgb(244, 164, 98) 0deg,
                    rgb(244, 164, 98) 62.5%,
                    rgb(232, 196, 104) 0deg,
                    rgb(232, 196, 104) 75%,
                    rgb(42, 157, 144) 0deg,
                    rgb(42, 157, 144) 87.5%,
                    rgb(77, 124, 143) 0deg,
                    rgb(77, 124, 143) 100%
                  );
                  --rotate: 349;
                ">
              <!-- <li class="prize" data-reaction="undefined" style="--rotate: -22deg">
                  <span class="text">Скидка 10%</span>
                </li>
                <li class="prize" data-reaction="undefined" style="--rotate: -67deg">
                  <span class="text">Дизайн в&nbsp;подарок</span>
                </li>
                <li class="prize" data-reaction="undefined" style="--rotate: -112deg">
                  <span class="text">Второй сайт бесплатно</span>
                </li>
                <li class="prize" data-reaction="undefined" style="--rotate: -157deg">
                  <span class="text">Скидка 50%</span>
                </li>
                <li class="prize" data-reaction="undefined" style="--rotate: -202deg">
                  <span class="text">Блог в&nbsp;подарок</span>
                </li>
                <li class="prize" data-reaction="undefined" style="--rotate: -247deg">
                  <span class="text">Скидок нет</span>
                </li>
                <li class="prize" data-reaction="undefined" style="--rotate: -292deg">
                  <span class="text">Таргет в&nbsp;подарок</span>
                </li> -->
              <!-- <li
                  class="prize selected"
                  data-reaction="undefined"
                  style="--rotate: -337deg"
                >
                  <span class="text">Скидка 30% на&nbsp;всё</span>
                </li> -->
            </ul>
            <!-- язычок барабана -->
            <div class="ticker" style=""></div>
            <!-- кнопка -->
            <button class="btn-spin">Испытай удачу</button>


          </div>
        </div>
      </div>
    </div>

    <div class="modal-video" id="modal-video">

    </div>

    <div class="fix-wrapper btn_modal_record activ">
      <div class="btn_modal_record_wrapper" onclick="modal(this);" data-modal-href="#record">
        <img src="/img/fix/icon/icon2.svg" alt="">
        <p>Скидка на первый визит</p>
      </div>
      <div class="btn_modal_wheel_wrapper" onclick="modal(this);" data-modal-href="#wheel_wrapper">
        <img src="/img/fix/icon/icon_whell2.svg" alt="">
        <p>Забрать гарантированный подарок</p>
      </div>
    </div>

    <a href="https://wa.me/79690509944" target="_blank" class="fix-wrapper-right fix-wrapper-wa">
      <div>
        Спросить в WA онлайн
      </div>
      <img src="/img/fix/icons8-whatsapp.svg" alt="">
    </a>

    <a href="tel:+7-969-050-99-44" class="fix-wrapper-right fix-wrapper-phone">
      <div>
        Заказать звонок
      </div>
      <img src="/img/fix/phone.png" alt="">
    </a>

    <div class="fix_button_bottom">
      <a href="#sign_wrapper">Записаться онлайн</a>
      <a href="tel:+7-969-050-99-44">Позвонить</a>
    </div>
  </main>
  <footer class="footer">
    <div class="company__wrapper company__wrapper1">
      <img src="/img/lk.png" alt="">
      <div class="wrapper_footer_block">
        <a href="tel:+7-969-050-99-44">8-969-050-99-44</a>
        <p>Москва, Тестовская 10</p>
      </div>
    </div>
    <div class="company__wrapper company__wrapper2">
      <p class="company">2013-<?php echo date("Y"); ?> © Сеть салонов красоты grushka</p>
      <!-- <div class="footer_info">
        <p>ИП Грушка Анатолий Александрович</p>
        <p>ИНН 668000728600</p>
      </div>
      <p class="company">сайт разработан <a href="https://t.me/akkvers" target="_blank">@akkvers</a></p> -->
    </div>
  </footer>


  <script src="/js/slick/slick.min.js"></script>
  <script src="/js/script.js?v=12222"></script>

  <script src="/js/inputmask/jquery.inputmask.bundle.js"></script>
  <script src="/js/inputmask/inputmask.js"></script>

  <script src="/js/wheel/script.js?v=1113"></script>
</body>

</html>