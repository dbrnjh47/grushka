// надписи и цвета на секторах
const prizes = [
  {
    text: "Межресничка в подарок",
    color: "#D6238D",
    pr: 70
  },
  { 
    text: "50% на любую услуг",
    color: "#E476B8",
    pr: 0
  },
  { 
    text: "-30% на вторую зону",
    color: "#A064F9",
    pr: 0
  },
  {
    text: "Сертификат на 1000 рублей",
    color: "#D6238D",
    pr: 30
  },
  {
    text: "-10% на любуюуслугу ",
    color: "#E476B8",
    pr: 0
  },
  {
    text: "Без выигрыша",
    color: "#A064F9",
    pr: 0
  },
  {
    text: "Массаж лица",
    color: "#D6238D",
    pr: 0
  },
  {
    text: "Любая услуга в подарок",
    color: "#E476B8",
    pr: 0
  },
  {
    text: "Межресничка в подарок",
    color: "#A064F9",
    pr: 0
  },
  {
    text: "Без выигрыша",
    color: "#D6238D",
    pr: 0
  },
  {
    text: "Сертификат на 1000 рублей",
    color: "#E476B8",
    pr: 30
  },
  {
    text: "Массаж лица",
    color: "#A064F9",
    pr: 0
  }
];

// создаём переменные для быстрого доступа ко всем объектам на странице — блоку в целом, колесу, кнопке и язычку
const wheel = document.querySelector(".deal-wheel");
const spinner = wheel.querySelector(".spinner");
var trigger = wheel.querySelector(".btn-spin");
var $win = null;
const ticker = wheel.querySelector(".ticker");

// на сколько секторов нарезаем круг
const prizeSlice = 360 / prizes.length;
// на какое расстояние смещаем сектора друг относительно друга
const prizeOffset = Math.floor(180 / prizes.length);
// прописываем CSS-классы, которые будем добавлять и убирать из стилей
const spinClass = "is-spinning";
const selectedClass = "selected";
// получаем все значения параметров стилей у секторов
const spinnerStyles = window.getComputedStyle(spinner);

// переменная для анимации
let tickerAnim;
// угол вращения
let rotation = 0;
// текущий сектор
let currentSlice = 0;
// переменная для текстовых подписей
let prizeNodes;

// расставляем текст по секторам
const createPrizeNodes = () => {
  // обрабатываем каждую подпись
  prizes.forEach(({ text, color, reaction }, i) => {
    // каждой из них назначаем свой угол поворота
    const rotation = ((prizeSlice * i) * -1) - prizeOffset;
    // добавляем код с размещением текста на страницу в конец блока spinner
    spinner.insertAdjacentHTML(
      "beforeend",
      // текст при этом уже оформлен нужными стилями
      `<li class="prize" data-reaction=${reaction} style="--rotate: ${rotation}deg">
        <span class="text">${text}</span>
      </li>`
    );
  });
};

// рисуем разноцветные секторы
const createConicGradient = () => {
  // устанавливаем нужное значение стиля у элемента spinner
  spinner.setAttribute(
    "style",
    `background: conic-gradient(
      from -90deg,
      ${prizes
        // получаем цвет текущего сектора
        .map(({ color }, i) => `${color} 0 ${(100 / prizes.length) * (prizes.length - i)}%`)
        .reverse()
      }
    );`
  );
};

// создаём функцию, которая нарисует колесо в сборе
const setupWheel = () => {
  // сначала секторы
  createConicGradient();
  // потом текст
  createPrizeNodes();
  // а потом мы получим список всех призов на странице, чтобы работать с ними как с объектами
  prizeNodes = wheel.querySelectorAll(".prize");
};

// определяем количество оборотов, которое сделает наше колесо
const spinertia = (min, max) => {
  min = Math.ceil(min);
  max = Math.floor(max);
  return Math.floor(Math.random() * (max - min + 1)) + min;
};

// функция запуска вращения с плавной остановкой
const runTickerAnimation = () => {
  // взяли код анимации отсюда: https://css-tricks.com/get-value-of-css-rotation-through-javascript/
  const values = spinnerStyles.transform.split("(")[1].split(")")[0].split(",");
  const a = values[0];
  const b = values[1];  
  let rad = Math.atan2(b, a);
  
  if (rad < 0) rad += (2 * Math.PI);
  
  const angle = Math.round(rad * (180 / Math.PI));
  const slice = Math.floor(angle / prizeSlice);

  // анимация язычка, когда его задевает колесо при вращении
  // если появился новый сектор
  if (currentSlice !== slice) {
    // убираем анимацию язычка
    ticker.style.animation = "none";
    // и через 10 миллисекунд отменяем это, чтобы он вернулся в первоначальное положение
    setTimeout(() => ticker.style.animation = null, 10);
    // после того, как язычок прошёл сектор - делаем его текущим 
    currentSlice = slice;
  }
  // запускаем анимацию
  tickerAnim = requestAnimationFrame(runTickerAnimation);
};

// функция выбора призового сектора
const selectPrize = () => {
  // const selected = Math.floor(rotation / prizeSlice);
  // prizeNodes[selected].classList.add(selectedClass);

  // выбор приза 

  const selected = Math.floor(rotation / prizeSlice);
  prizeNodes[selected].classList.add(selectedClass);
};

function validation()
{

  $text = $(".wheel__input").val();
  $text = $text.replace(/\s/g,'');
  console.log($text);
  if(!/^((8|\+7)[\- ]?)?(\(?\d{3}\)?[\- ]?)?[\d\- ]{7,10}$/.test($text))
  {
    toast('Ошибка!', 'Введите свой номер телефона!', 'error');
    throw "stop";
  }

}

// отслеживаем нажатие на кнопку
function triggerWheel(trigger_obg)
{
  validation();
  // $(".jq-toast-wrap").fadeOut(0);
  trigger = trigger_obg;

  trigger.disabled = true;
  // задаём начальное вращение колеса



  for($i = 0; $i < 1; $i--)
  {
    $win_num = Math.floor(Math.random() * prizes.length);
    $win = prizes[$win_num];

    $rand = Math.floor(Math.random() * 100) + 1;
    // console.log($win_num);
    if($rand <= $win["pr"])
    {
      break;
    }
  }
  // console.log($win);
  // rotation = Math.floor(Math.random() * 360 + spinertia(2000, 5000));
  rotation = Math.floor(((parseInt($win_num) / parseInt(prizes.length)) * 360) + 3600) + (Math.random() * (prizeSlice - 0) + 0);
  // console.log(rotation);




  // убираем прошлый приз
  prizeNodes.forEach((prize) => prize.classList.remove(selectedClass));
  // добавляем колесу класс "is-spinning", с помощью которого реализуем нужную отрисовку
  wheel.classList.add(spinClass);
  // через CSS говорим секторам, как им повернуться
  spinner.style.setProperty("--rotate", rotation);
  // возвращаем язычок в горизонтальную позицию
  ticker.style.animation = "none";
  // запускаем анимацию вращение
  runTickerAnimation();

  return $win; 
};

// отслеживаем, когда закончилась анимация вращения колеса
spinner.addEventListener("transitionend", () => {
  // останавливаем отрисовку вращения
  cancelAnimationFrame(tickerAnim);
  // получаем текущее значение поворота колеса
  rotation %= 360;
  // выбираем приз
  selectPrize();
  // убираем класс, который отвечает за вращение
  wheel.classList.remove(spinClass);
  // отправляем в CSS новое положение поворота колеса
  spinner.style.setProperty("--rotate", rotation);
  // делаем кнопку снова активной
  //trigger.disabled = false;

  console.log($win);

  localStorage.setItem('whell', 1);
  $(".btn_modal_wheel_wrapper").fadeOut();

  
});

// подготавливаем всё к первому запуску
setupWheel();