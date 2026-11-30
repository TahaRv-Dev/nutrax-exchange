<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: welcome.php");
    exit();
}

$conn = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// دریافت وضعیت احراز هویت
$query = $conn->prepare("
    SELECT national_code, birth_date, selfie_image, national_card_image, `status`
    FROM kyc
    WHERE user_id = ?
    LIMIT 1
");

if (!$query) {
    die("Prepare failed: " . $conn->error);
}

$query->bind_param("i", $user_id);
$query->execute();

$query->store_result();

$kyc = null;

if ($query->num_rows > 0) {

    // ترتیب دقیقاً مطابق SELECT بالا باشه
    $query->bind_result(
        $national_code,
        $birth_date,
        $selfie_image,
        $national_card_image,
        $status
    );

    $query->fetch();

    $kyc = [
        'national_code' => $national_code,
        'birth_date' => $birth_date,
        'selfie_image' => $selfie_image,
        'national_card_image' => $national_card_image,
        'status' => $status
    ];
}

$query->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>صرافی نوتراکس</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css" />
    <style>
      .bitcoin-loader {
        width: 64px;
        height: 64px;
        border: 6px solid transparent;
        border-top-color: #f2a900; /* زرد بیت‌کوینی */
        border-radius: 50%;
        animation: wobbleSpin 1.2s ease-in-out infinite;
      }
      @keyframes wobbleSpin {
        0% {
          transform: rotate(0deg);
          border-top-color: #f2a900;
        }
        40% {
          transform: rotate(160deg);
          border-top-color: #f2a900;
        }
        60% {
          transform: rotate(220deg);
          border-top-color: transparent;
        }
        80% {
          transform: rotate(280deg);
          border-top-color: #f2a900;
        }
        100% {
          transform: rotate(360deg);
          border-top-color: #f2a900;
        }
      }
       /* انیمیشن تنفس */
      @keyframes breathe {
        0%, 100% {
          opacity: 1;
          transform: scale(1);
        }
        50% {
          opacity: 0.3;
          transform: scale(1.05);
        }
      }

      .animate-breathe {
        animation: breathe 2s ease-in-out infinite;
      }

      /* تشخیص خودکار دارک مود */
      html.dark {
        background-color: #1a202c;
        color: #e2e8f0;
      }

      html {
        background-color: #ffffff;
        color: #1a202c;
      }
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(20px) scale(0.95);
        }
        to {
          opacity: 1;
          transform: translateY(0) scale(1);
        }
      }
      .animate-slide {
        animation: slide-left 30s linear infinite;
      }
      @keyframes slide-left {
        from {
          transform: translateX(0);
        }
        to {
          transform: translateX(-50%);
        }
      }
      .no-scrollbar::-webkit-scrollbar {
        display: none;
      }

      .animate-fadeInUp {
        animation: fadeInUp 0.5s ease-out forwards;
      }
      @keyframes fadeIn {
        from {
          opacity: 0;
          transform: translateY(10px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .animate-fadeIn {
        animation: fadeIn 0.5s ease-in forwards;
      }
      .toast-enter {
        transform: translateY(-80px);
        opacity: 0;
      }

      .toast-exit {
        transform: translateY(-80px);
        opacity: 0;
      }
      @keyframes fadeIn2 {
        from {
          opacity: 0;
          transform: translateY(-80px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .toast-show {
        animation: fadeIn2 0.5s ease forwards;
      }
      /* انیمیشن‌ها */
      .animate-slide {
        animation: slide-left 30s linear infinite;
      }
      @keyframes slide-left {
        from {
          transform: translateX(0);
        }
        to {
          transform: translateX(-50%);
        }
      }

      .animate-fadeInUp {
        animation: fadeInUp 0.5s ease-out forwards;
      }
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      /* سوییچ حرفه‌ای */
      .switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 24px;
      }
      .switch input {
        opacity: 0;
        width: 0;
        height: 0;
      }
      .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 34px;
      }
      .slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 2px;
        bottom: 2px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
      }
      input:checked + .slider {
        background-color: #4caf50;
      }
      input:checked + .slider:before {
        transform: translateX(16px);
      }
    </style>
  </head>
  <body id="app-body">
    <!-- لودینگ تمام صفحه -->
     <div id="loader" class="fixed inset-0 flex items-center justify-center z-50">
      <div class="flex flex-col items-center space-y-4">
        <div class="bitcoin-loader"></div>
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-yellow-500 animate-breathe drop-shadow-xl">
        نوتراکس
      </h1>
      </div>
    </div>
<div id="main-content" class="hidden">
    <!-- هدر -->
    <header>
      <div class="mob-controls md:hidden">
        <button id="menu-toggle"><i class="fas fa-bars"></i></button>
      </div>
      <div class="logo">نوتراکس</div>
      <nav class="desktop-menu hidden md:flex">
        <a href="auth/kyc/kyc-basic.php"><i class="fas fa-user-check m-1"></i> احراز هویت</a>
        <a href="#"><i class="fas fa-headset m-1"></i> پشتیبانی</a>
        <a href="auth/logout.php"><i class="fas fa-sign-out m-1"></i>خروج</a>
        <button id="theme-toggle" class="flex items-center">
          <i class="fas theme-icon fa-moon text-lg"></i>
        </button>
      </nav>
    </header>
    
    <!-- نوبار -->
    <nav id="mobile-menu">
      <button id="menu-close"><i class="fas fa-times"></i></button>
      <a href="auth/kyc/kyc-basic.php"><i class="fas fa-user-check m-1"></i> احراز هویت</a>
      <a href="#"><i class="fas fa-headset m-1"></i> پشتیبانی</a>
      <a href="auth/logout.php"><i class="fas fa-sign-out m-1"></i>خروج</a>
      <button id="theme-toggle-mobile" class="flex items-center">
        <i class="fas theme-icon fa-moon text-lg"></i>
        <span class="ml-2">تغییر تم</span>
      </button>
    </nav>

    <main class="pt-4 pb-14">
      <!-- تب خانه -->
      <section
        class="tab-page active"
        id="home"
        class="bg-white dark:bg-gray-800 px-4 py-6"
      >

      <?php if (isset($_SESSION['success2'])): ?>
        <div id="successMessage" class="bg-green-100 dark:bg-green-700 border border-green-300 text-green-800 dark:text-green-200 text-sm p-4 rounded-lg mb-6 shadow">
          <?= $_SESSION['success2'] ?>
        </div>
        <?php unset($_SESSION['success2']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['success'])): ?>
        <div id="successMessage" class="bg-green-100 dark:bg-green-700 border border-green-300 text-green-800 dark:text-green-200 text-sm p-4 rounded-lg mb-6 shadow">
          <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['error'])): ?>
        <div id="errorMessage" class="bg-red-100 dark:bg-red-700 border border-red-300 text-red-800 dark:text-red-200 text-sm p-4 rounded-lg mb-6 shadow">
          <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['info'])): ?>
        <div id="infoMessage" class="bg-blue-100 dark:bg-blue-700 border border-blue-300 text-blue-800 dark:text-blue-200 text-sm p-4 rounded-lg mb-6 shadow">
          <?= $_SESSION['info'] ?>
        </div>
        <?php unset($_SESSION['info']); ?>
      <?php endif; ?>

        <!-- اسلایدر -->
        <div class="relative overflow-hidden max-w-full mx-auto rounded-xl">
          <div
            id="ghalebSlider"
            class="flex w-full transition-transform duration-500 ease-in-out"
            style="direction: ltr"
          >
            <div class="min-w-full flex justify-center items-center p-2">
              <img
                src="assets/icons/btc.svg"
                alt="bitcoin"
                class="max-w-xs h-40 object-contain rounded-xl"
              />
            </div>
            <div class="min-w-full flex justify-center items-center p-2">
              <img
                src="assets/icons/eth.svg"
                alt="ethereum"
                class="max-w-xs h-40 object-contain rounded-xl"
              />
            </div>
            <div class="min-w-full flex justify-center items-center p-2">
              <img
                src="assets/icons/telegram-svgrepo-com.svg"
                alt="telegram"
                class="max-w-xs h-40 object-contain rounded-xl"
              />
            </div>
            <div class="min-w-full flex justify-center items-center p-2">
              <img
                src="assets/icons/instagram-1-svgrepo-com.svg"
                alt="instagram"
                class="max-w-xs h-40 object-contain rounded-xl"
              />
            </div>
          </div>
        </div>

        <!-- Top Coins Row -->
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div
            class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow text-center"
          >
            <div class="text-sm text-indigo-500 mb-2">محبوب‌ترین</div>
            <img
              src="assets/icons/btc.svg"
              alt="BTC"
              class="mx-auto w-8 h-8 mb-2"
            />
            <div class="text-lg font-semibold text-gray-800 dark:text-gray-200">
              BTC
            </div>
            <div class="mt-1 text-gray-500 dark:text-gray-400">۶۷,۵۰۰ دلار</div>
            <div class="text-gray-500 dark:text-gray-400">
              ۱۱,۰۰۰,۰۰۰,۰۰۰ تومان
            </div>
          </div>
          <div
            class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow text-center"
          >
            <div class="text-sm text-indigo-500 mb-2">صعودی‌ترین</div>
            <img
              src="assets/icons/eth.svg"
              alt="ETH"
              class="mx-auto w-8 h-8 mb-2"
            />
            <div class="text-lg font-semibold text-gray-800 dark:text-gray-200">
              ETH
            </div>
            <div class="mt-1 text-gray-500 dark:text-gray-400">۱,۹۰۰ دلار</div>
            <div class="text-gray-500 dark:text-gray-400">۳۰۰,۰۰۰,۰۰۰ تومان</div>
          </div>
          <div
            class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow text-center"
          >
            <div class="text-sm text-indigo-500 mb-2">نزولی‌ترین</div>
            <img
              src="assets/icons/ltc.svg"
              alt="LTC"
              class="mx-auto w-8 h-8 mb-2"
            />
            <div class="text-lg font-semibold text-gray-800 dark:text-gray-200">
              LTC
            </div>
            <div class="mt-1 text-gray-500 dark:text-gray-400">۵۴ دلار</div>
            <div class="text-gray-500 dark:text-gray-400">۹,۰۰۰,۰۰۰ تومان</div>
          </div>
        </div>

        <!-- Shortcut Buttons -->
        <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
          <a
            href="#"
            class="flex flex-col items-center p-4 bg-white dark:bg-gray-700 rounded-lg shadow hover:shadow-lg transition transform hover:scale-105"
          >
            <div class="text-2xl mb-1">
              <svg
                class="w-6 h-6 text-green-600"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 3v12m-6-6l6 6 6-6"
                />
                <rect x="4" y="15" width="16" height="5" rx="2" />
              </svg>
            </div>
            <span class="text-sm text-gray-800 dark:text-gray-200">واریز</span>
          </a>
          <a
            href="#"
            class="flex flex-col items-center p-4 bg-white dark:bg-gray-700 rounded-lg shadow hover:shadow-lg transition transform hover:scale-105"
          >
            <div class="text-2xl mb-1">
              <svg
                class="w-6 h-6 text-blue-600"
                fill="currentColor"
                viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M3 17.25V21h3.75l11.06-11.06-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 000-1.41l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"
                />
              </svg>
            </div>
            <span class="text-sm text-gray-800 dark:text-gray-200">آموزش</span>
          </a>
          <a
            href="#"
            class="flex flex-col items-center p-4 bg-white dark:bg-gray-700 rounded-lg shadow hover:shadow-lg transition transform hover:scale-105"
          >
            <div class="text-2xl mb-1">
              <svg
                class="w-6 h-6 text-purple-600"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 36 36"
              >
                <circle
                  cx="18"
                  cy="18"
                  r="15"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="3"
                />
                <path
                  d="M18 18 L18 3 A15 15 0 0 1 33 18 Z"
                  fill="currentColor"
                />
              </svg>
            </div>
            <span class="text-sm text-gray-800 dark:text-gray-200"
              >پرتفولیو</span
            >
          </a>
          <a
            href="#"
            class="flex flex-col items-center p-4 bg-white dark:bg-gray-700 rounded-lg shadow hover:shadow-lg transition transform hover:scale-105"
          >
            <div class="text-2xl mb-1">
              <svg
                class="w-6 h-6 text-gray-700"
                xmlns="http://www.w3.org/2000/svg"
                fill="gray"
                viewBox="0 0 24 24"
              >
                <circle cx="5" cy="5" r="2" />
                <circle cx="12" cy="5" r="2" />
                <circle cx="19" cy="5" r="2" />
                <circle cx="5" cy="12" r="2" />
                <circle cx="12" cy="12" r="2" />
                <circle cx="19" cy="12" r="2" />
                <circle cx="5" cy="19" r="2" />
                <circle cx="12" cy="19" r="2" />
                <circle cx="19" cy="19" r="2" />
              </svg>
            </div>
            <span class="text-sm text-gray-800 dark:text-gray-200"
              >تنظیمات</span
            >
          </a>
        </div>

        <!-- Watchlist Section -->
        <div
          class="mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg text-center"
        >
          <p class="text-gray-500 dark:text-gray-400">
            شما هیچ ارزی را تحت نظر ندارید
          </p>
        </div>
        <script>
          const ghalebSlider = document.getElementById("ghalebSlider");
          const tedadSlideHa = ghalebSlider.children.length;
          let shomareJari = 0;

          function namayeshSlideBadi() {
            shomareJari = (shomareJari + 1) % tedadSlideHa;
            ghalebSlider.style.transform = `translateX(-${shomareJari * 100}%)`;
          }

          setInterval(namayeshSlideBadi, 3000);
        </script>
      </section>

      <!-- تب بازار -->
      <section class="tab-page" id="market">
        <div
          class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-6 lg:grid-cols-6 xl:grid-cols-6 gap-4 p-4"
        >
          <!-- Bitcoin -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/btc.svg"
              alt="Bitcoin"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Bitcoin
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >BTC</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-green-400">
                $40,000
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(+2.5%)</span
                >
              </p>
            </div>
          </div>

          <!-- Ethereum -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/eth.svg"
              alt="Ethereum"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Ethereum
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >ETH</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-green-400">
                $2,500
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(+1.2%)</span
                >
              </p>
            </div>
          </div>

          <!-- Litecoin -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/ltc.svg"
              alt="Litecoin"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Litecoin
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >LTC</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-red-400">
                $180
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(-0.8%)</span
                >
              </p>
            </div>
          </div>

          <!-- Ripple -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/xrp.svg"
              alt="XRP"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Ripple
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >XRP</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-green-400">
                $0.70
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(+0.5%)</span
                >
              </p>
            </div>
          </div>

          <!-- Cardano -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/ada.svg"
              alt="Cardano"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Cardano
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >ADA</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-green-400">
                $0.38
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(+3.1%)</span
                >
              </p>
            </div>
          </div>

          <!-- Binance Coin -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/bnb.svg"
              alt="BNB"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                BNB
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >BNB</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-green-400">
                $310
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(+0.9%)</span
                >
              </p>
            </div>
          </div>

          <!-- Dogecoin -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/doge.svg"
              alt="DOGE"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Dogecoin
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >DOGE</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-red-400">
                $0.08
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(-1.1%)</span
                >
              </p>
            </div>
          </div>

          <!-- Solana -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/sol.svg"
              alt="Solana"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Solana
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >SOL</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-green-400">
                $90
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(+4.2%)</span
                >
              </p>
            </div>
          </div>

          <!-- Ton -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/ton.svg"
              alt="Ton"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Toncoin
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >Ton</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-green-400">
                $4.5
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(+2.1%)</span
                >
              </p>
            </div>
          </div>

          <!-- Tron -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/trx.svg"
              alt="Tron"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Tron
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >TRX</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-green-400">
                $0.9
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(+6.9%)</span
                >
              </p>
            </div>
          </div>

          <!-- Tether -->
          <div
            class="bg-white dark:bg-gray-800 aspect-square rounded-2xl shadow-md p-4 flex flex-col justify-between items-center transition-transform transform hover:scale-105 hover:shadow-xl animate-fadeInUp"
          >
            <img
              src="assets/icons/usdt.svg"
              alt="Tether"
              class="max-w-14 max-h-14 mb-3"
            />
            <div class="text-center">
              <h3 class="font-bold text-gray-900 dark:text-white text-base">
                Tether
                <span class="text-xs text-gray-500 dark:text-gray-400"
                  >USDT</span
                >
              </h3>
              <p class="text-sm text-gray-800 dark:text-green-400">
                $1
                <span class="text-xs text-gray-500 dark:text-gray-300"
                  >(+0.4%)</span
                >
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- تب معامله -->
      <section
        id="trade"
        class="tab-page hidden px-4 py-6 bg-white dark:bg-gray-800 transition-all duration-300"
      >
        <!-- سوییچ بین معامله سریع و عادی -->
        <div class="flex justify-center mb-6 transition-all">
          <button
            id="switchToFast"
            class="px-4 py-2 rounded-r bg-gray-300 dark:bg-gray-600 text-gray-900 dark:text-white font-bold transition"
          >
            معامله سریع
          </button>
          <button
            id="switchToNormal"
            class="px-4 py-2 rounded-l bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-100 transition"
          >
            معامله عادی
          </button>
        </div>

        <!-- محتوای معامله سریع -->
        <div id="fastTrade" class="mb-6 transition-all duration-300">
          <div
            class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow max-w-md mx-auto transition-transform transform hover:scale-[1.01]"
          >
            <!-- سوییچ خرید/فروش -->
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center gap-2">
                <span id="fastTradeModeIcon"
                  ><i data-lucide="shopping-cart"></i
                ></span>
                <span
                  id="fastTradeModeText"
                  class="font-semibold text-green-500"
                  >خرید</span
                >
              </div>
              <button
                id="toggleFastTradeMode"
                class="text-sm px-2 py-1 bg-gray-200 dark:bg-gray-600 rounded transition"
              >
                تغییر حالت
              </button>
            </div>

            <!-- ورودی‌ها -->
            <div id="fastAssetSelectContainer">
              <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                >انتخاب ارز</label
              >
              <select
                id="fastAssetSelect"
                class="p-2 mb-3 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600 bg-white text-black w-full"
              >
                <option value="BTC">BTC</option>
                <option value="ETH">ETH</option>
                <option value="ADA">ADA</option>
              </select>
            </div>
            <div class="grid grid-cols-1 gap-3 transition-all duration-300">
              <input
                id="fastInputAmount"
                type="number"
                placeholder="مقدار ارز"
                class="p-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600 bg-white text-black"
              />
              <input
                id="fastInputTotal"
                type="number"
                placeholder="مبلغ (تومان)"
                class="p-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600 bg-white text-black"
              />
              <div class="text-sm text-gray-700 dark:text-gray-300">
                قیمت لحظه‌ای: <span id="fastPrice">10000</span> تومان
              </div>
              <div class="text-sm text-gray-700 dark:text-gray-300">
                موجودی: 0
              </div>

              <button
                id="fastTradeBtn"
                class="bg-green-500 hover:bg-green-600 text-white p-2 rounded transition duration-300"
              >
                خرید
              </button>
            </div>
          </div>
        </div>

        <!-- محتوای معامله عادی -->
        <div id="normalTrade" class="hidden transition-all duration-300">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- دفتر سفارشات -->
            <div
              class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow transition-transform transform hover:scale-[1.01]"
            >
              <h4
                class="text-lg font-semibold mb-2 text-gray-800 dark:text-gray-100"
              >
                دفتر سفارشات بازار
              </h4>
              <div class="text-sm text-gray-600 dark:text-gray-300">
                (نمایش داده‌های فرضی)
              </div>
            </div>

            <!-- فرم معامله -->
            <div
              class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow transition-transform transform hover:scale-[1.01]"
            >
              <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                  <span id="normalTradeModeIcon"
                    ><i data-lucide="shopping-cart"></i
                  ></span>
                  <span
                    id="normalTradeModeText"
                    class="font-semibold text-green-500"
                    >خرید</span
                  >
                </div>
                <button
                  id="toggleNormalTradeMode"
                  class="text-sm px-2 py-1 bg-gray-200 dark:bg-gray-600 rounded transition"
                >
                  تغییر حالت
                </button>
              </div>

              <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                >انتخاب ارز</label
              >
              <select
                id="normalAssetSelect"
                class="p-2 mb-3 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600 bg-white text-black w-full"
              >
                <option value="BTC">BTC</option>
                <option value="ETH">ETH</option>
                <option value="ADA">ADA</option>
              </select>

              <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                >قیمت (USDT)</label
              >
              <input
                id="orderPrice"
                type="number"
                placeholder="قیمت مورد نظر"
                class="p-2 mb-3 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600 bg-white text-black w-full"
              />

              <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                >مقدار</label
              >
              <input
                id="orderAmount"
                type="number"
                placeholder="مقدار ارز"
                class="p-2 mb-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600 bg-white text-black w-full"
              />

              <div class="flex gap-2 mb-2">
                <button
                  class="px-2 py-1 bg-gray-200 dark:bg-gray-600 text-xs rounded percent-btn"
                  data-percent="25"
                >
                  25%
                </button>
                <button
                  class="px-2 py-1 bg-gray-200 dark:bg-gray-600 text-xs rounded percent-btn"
                  data-percent="50"
                >
                  50%
                </button>
                <button
                  class="px-2 py-1 bg-gray-200 dark:bg-gray-600 text-xs rounded percent-btn"
                  data-percent="75"
                >
                  75%
                </button>
                <button
                  class="px-2 py-1 bg-gray-200 dark:bg-gray-600 text-xs rounded percent-btn"
                  data-percent="100"
                >
                  100%
                </button>
              </div>

              <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                >مجموع</label
              >
              <input
                id="orderTotal"
                type="number"
                placeholder="مجموع کل"
                class="p-2 mb-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600 bg-white text-black w-full"
              />

              <div
                id="normalBalance"
                class="text-sm text-gray-700 dark:text-gray-300 mb-2"
              >
                موجودی: 0
              </div>

              <button
                id="normalTradeBtn"
                class="bg-green-500 hover:bg-green-600 text-white p-2 rounded w-full transition duration-300"
              >
                خرید
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- Lucide Icons -->
      <script src="https://unpkg.com/lucide@latest"></script>
      <script>
        // Lucide icons
        lucide.createIcons();

        // تب‌ها
        const fastTrade = document.getElementById("fastTrade");
        const normalTrade = document.getElementById("normalTrade");
        const btnFast = document.getElementById("switchToFast");
        const btnNormal = document.getElementById("switchToNormal");

        btnFast.onclick = () => {
          fastTrade.classList.remove("hidden");
          normalTrade.classList.add("hidden");
          btnFast.classList.add("bg-gray-300", "dark:bg-gray-600", "font-bold");
          btnNormal.classList.remove(
            "bg-gray-300",
            "dark:bg-gray-600",
            "font-bold"
          );
          btnNormal.classList.add("bg-gray-200", "dark:bg-gray-700");
        };

        btnNormal.onclick = () => {
          fastTrade.classList.add("hidden");
          normalTrade.classList.remove("hidden");
          btnNormal.classList.add(
            "bg-gray-300",
            "dark:bg-gray-600",
            "font-bold"
          );
          btnFast.classList.remove(
            "bg-gray-300",
            "dark:bg-gray-600",
            "font-bold"
          );
          btnFast.classList.add("bg-gray-200", "dark:bg-gray-700");
        };

        // تغییر حالت خرید/فروش - سریع
        let isFastBuy = true;
        document.getElementById("toggleFastTradeMode").onclick = () => {
          isFastBuy = !isFastBuy;
          const btn = document.getElementById("fastTradeBtn");
          const txt = document.getElementById("fastTradeModeText");
          const icon = document.getElementById("fastTradeModeIcon");

          btn.textContent = isFastBuy ? "خرید" : "فروش";
          btn.className = `p-2 rounded transition duration-300 text-white ${
            isFastBuy
              ? "bg-green-500 hover:bg-green-600"
              : "bg-red-500 hover:bg-red-600"
          }`;
          txt.textContent = isFastBuy ? "خرید" : "فروش";
          txt.className = `font-semibold ${
            isFastBuy ? "text-green-500" : "text-red-500"
          }`;
          icon.innerHTML = `<i data-lucide="${
            isFastBuy ? "shopping-cart" : "send"
          }"></i>`;
          lucide.createIcons();
        };

        // تغییر حالت خرید/فروش - عادی
        let isNormalBuy = true;
        document.getElementById("toggleNormalTradeMode").onclick = () => {
          isNormalBuy = !isNormalBuy;
          const btn = document.getElementById("normalTradeBtn");
          const txt = document.getElementById("normalTradeModeText");
          const icon = document.getElementById("normalTradeModeIcon");

          btn.textContent = isNormalBuy ? "خرید" : "فروش";
          btn.className = `w-full p-2 rounded transition duration-300 text-white ${
            isNormalBuy
              ? "bg-green-500 hover:bg-green-600"
              : "bg-red-500 hover:bg-red-600"
          }`;
          txt.textContent = isNormalBuy ? "خرید" : "فروش";
          txt.className = `font-semibold ${
            isNormalBuy ? "text-green-500" : "text-red-500"
          }`;
          icon.innerHTML = `<i data-lucide="${
            isNormalBuy ? "shopping-cart" : "send"
          }"></i>`;
          lucide.createIcons();
        };

        // محاسبات معامله سریع
        const fastAmount = document.getElementById("fastInputAmount");
        const fastTotal = document.getElementById("fastInputTotal");
        const fastPrice = document.getElementById("fastPrice");

        function updateFastFields(changedInput) {
          const price = parseFloat(fastPrice.textContent) || 0;
          const amount = parseFloat(fastAmount.value);
          const total = parseFloat(fastTotal.value);

          if (changedInput === "amount" && !isNaN(amount)) {
            fastTotal.value = (amount * price).toFixed(0);
          } else if (changedInput === "total" && !isNaN(total)) {
            fastAmount.value = (total / price).toFixed(6);
          }
        }

        fastAmount.addEventListener("input", () => updateFastFields("amount"));
        fastTotal.addEventListener("input", () => updateFastFields("total"));

        // محاسبات معامله عادی
        const orderPrice = document.getElementById("orderPrice");
        const orderAmount = document.getElementById("orderAmount");
        const orderTotal = document.getElementById("orderTotal");

        function updateNormalFields(changedInput) {
          const price = parseFloat(orderPrice.value);
          const amount = parseFloat(orderAmount.value);
          const total = parseFloat(orderTotal.value);

          if (
            changedInput === "priceOrAmount" &&
            !isNaN(price) &&
            !isNaN(amount)
          ) {
            orderTotal.value = (price * amount).toFixed(2);
          } else if (
            changedInput === "total" &&
            !isNaN(price) &&
            !isNaN(total)
          ) {
            orderAmount.value = (total / price).toFixed(6);
          }
        }

        orderPrice.addEventListener("input", () =>
          updateNormalFields("priceOrAmount")
        );
        orderAmount.addEventListener("input", () =>
          updateNormalFields("priceOrAmount")
        );
        orderTotal.addEventListener("input", () => updateNormalFields("total"));

        const userBalance = 100; // مقدار واقعی یا فرضی

        document.getElementById(
          "normalBalance"
        ).textContent = `موجودی: ${userBalance} USDT`;

        const percentButtons = document.querySelectorAll(
          "#normalTrade .percent-btn"
        );

        percentButtons.forEach((btn) => {
          btn.addEventListener("click", () => {
            const price = parseFloat(orderPrice.value);
            if (!price || price <= 0) return;

            const percent = parseInt(btn.dataset.percent);
            const amount = (userBalance * percent) / 100 / price;
            orderAmount.value = amount.toFixed(6);
            updateNormalFields("priceOrAmount");
          });
        });
      </script>

      <!-- تب کیف پول -->
      <section
        id="wallet"
        class="tab-page px-4 py-6 bg-white dark:bg-gray-800 rounded hidden"
      >
        <!-- Total Balance -->
        <div class="flex flex-col lg:flex-row lg:items-start gap-6 mb-6">
          <!-- Total Balance -->
          <div
            class="lg:w-1/2 bg-gradient-to-r from-blue-500 to-purple-600 text-white p-4 rounded-lg shadow text-center"
          >
            <h2 class="text-xl font-semibold">ارزش تقریبی کیف پول</h2>
            <p class="text-3xl font-bold mt-1" id="totalBalance">Loading...</p>

            <!-- دکمه‌های عملیات مالی -->
            <div
              class="flex flex-col sm:flex-row gap-2 my-8 w-full max-w-3xl mx-auto justify-between"
            >
              <!-- واریز ریالی -->
              <button
                class="w-full sm:w-auto px-11 py-3 bg-green-500 bg-opacity-60 hover:bg-green-600 text-white font-medium rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 focus:outline-none flex items-center justify-center animate-fadeIn"
              >
                <i class="fas fa-arrow-down ml-2"></i>
                واریز ریالی
              </button>

              <!-- برداشت ریالی -->
              <button
                class="w-full sm:w-auto px-11 py-3 bg-red-500 bg-opacity-60 hover:bg-red-600 text-white font-medium rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 focus:outline-none flex items-center justify-center animate-fadeIn"
              >
                <i class="fas fa-arrow-up ml-2"></i>
                برداشت ریالی
              </button>

              <!-- انتقال ارزی -->
              <button
                class="w-full sm:w-auto px-11 py-3 bg-blue-500 bg-opacity-60 hover:bg-blue-600 text-white font-medium rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 focus:outline-none flex items-center justify-center animate-fadeIn"
              >
                <i class="fas fa-exchange-alt ml-2"></i>
                انتقال ارزی
              </button>
            </div>
          </div>

          <!-- Pie Chart -->
          <div class="lg:w-1/2 flex justify-center">
            <canvas
              id="assetPieChart"
              class="max-w-full h-auto"
              style="max-width: 300px"
            ></canvas>
          </div>
        </div>

        <!-- Search Box + Toggle Button -->
        <div class="mb-6 flex w-full gap-2">
          <!-- سرچ باکس -->
          <input
            id="searchAsset"
            type="text"
            placeholder="جستجو در ارزها..."
            class="w-4/5 p-2 border rounded dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"
          />

          <!-- Toggle Button -->
          <button
            id="toggleAllCoins"
            class="w-1/5 bg-gray-300 text-gray-800 rounded-lg transition-colors duration-300 flex items-center justify-center gap-1 hover:bg-gray-400 whitespace-nowrap"
          >
            <i class="fas fa-globe"></i>
            <span class="hidden sm:hidden md:inline">نمایش همه</span>
          </button>
        </div>

        <!-- Toast Notification -->
        <div
          id="toast"
          class="hidden sm:hidden fixed top-4 left-1/2 -translate-x-1/2 bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50 w-4/5 opacity-0"
          style="transform: translateY(-80px)"
        >
          <i class="fas fa-info-circle"></i>
          <span id="toastMessage">متن پیام</span>
        </div>

        <!-- Assets List -->
        <div
          id="assetList"
          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"
        >
          <!-- Dynamic Coins will be injected here -->
        </div>

        <!-- Transaction History -->
        <div class="mt-8">
          <h3
            class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2"
          >
            تاریخچه تراکنش‌ها
          </h3>
          <div id="transactionHistory" class="space-y-3">
            <!-- Transactions will be injected here -->
          </div>
        </div>
        <script>
          // داده‌های فرضی ارزها و موجودی‌ها
          const userBalances = {
            IRR: 5000000,
            BNB: 0.5,
            SOL: 3,
            LTC: 2,
            BTC: 0.0001,
            ETH: 0,
            USDT: 45,
            XRP: 0,
            ADA: 0,
            DOGE: 0,
          };

          // داده‌های فرضی تراکنش‌ها
          const transactions = [
            {
              asset: "BTC",
              type: "واریز",
              amount: "+0.005 BTC",
              date: "2025-05-01",
              status: "success",
            },
            {
              asset: "USDT",
              type: "برداشت",
              amount: "-100 USDT",
              date: "2025-05-02",
              status: "success",
            },
            {
              asset: "ETH",
              type: "واریز",
              amount: "+0.5 ETH",
              date: "2025-05-03",
              status: "success",
            },
            {
              asset: "XRP",
              type: "برداشت",
              amount: "-200 XRP",
              date: "2025-05-04",
              status: "pending",
            },
          ];

          // قیمت‌های ارزها
          const cryptoPrices = {
            BTC: 62000,
            ETH: 3100,
            ADA: 0.5,
            BNB: 300,
            XRP: 0.7,
            SOL: 100,
            DOGE: 0.08,
            LTC: 75,
            USDT: 1,
            IRR: 0.000024,
          };

          // محاسبه موجودی کل به USDT
          function calculateTotalBalance() {
            let total = 0;
            for (const [coin, balance] of Object.entries(userBalances)) {
              if (coin === "IRR") continue;
              total += balance * (cryptoPrices[coin] || 0);
            }
            return total.toFixed(2);
          }

          // رندر ارزها
          function renderAssets(filter = "") {
            const assetList = document.getElementById("assetList");
            assetList.innerHTML = "";

            for (const [coin, balance] of Object.entries(userBalances)) {
              if (!coin.toLowerCase().includes(filter.toLowerCase())) continue;
              if (!showAllCoins && balance <= 0) continue;

              const priceInUsdt = cryptoPrices[coin];
              const valueInUsdt = (balance * priceInUsdt).toFixed(2);

              const coinCard = document.createElement("div");
              coinCard.className =
                "bg-white dark:bg-gray-700 p-4 rounded-lg shadow transition hover:shadow-md";
              coinCard.innerHTML = `
                <div class="flex items-center justify-between mb-2">
                  <img src="assets/icons/${coin.toLowerCase()}.svg" alt="${coin}" class="w-8 h-8">
                  <span class="font-semibold text-gray-800 dark:text-white">${coin}</span>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-300">موجودی: ${balance} ${coin}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">ارزش: $${valueInUsdt}</div>
                <div class="mt-3 flex gap-2">
                  <button class="w-1/2 py-1 text-sm bg-green-500 hover:bg-green-600 text-white rounded">واریز</button>
                  <button class="w-1/2 py-2 text-sm bg-red-500 hover:bg-red-600 text-white rounded">برداشت</button>
                </div>
              `;
              assetList.appendChild(coinCard);
            }

            if (assetList.children.length === 0) {
              assetList.innerHTML = `<p class="col-span-full text-center text-gray-500 dark:text-gray-400">هیچ ارزی یافت نشد.</p>`;
            }
          }

          // رندر تاریخچه تراکنش
          function renderTransactions() {
            const historyContainer =
              document.getElementById("transactionHistory");
            historyContainer.innerHTML = "";
            transactions.forEach((tx) => {
              const txDiv = document.createElement("div");
              txDiv.className =
                "bg-white dark:bg-gray-700 p-3 rounded shadow-sm flex justify-between items-center";
              txDiv.innerHTML = `
                <div>
                  <div class="font-medium text-gray-800 dark:text-white">${tx.type}</div>
                  <div class="text-sm text-gray-500 dark:text-gray-300">${tx.amount} - ${tx.asset}</div>
                </div>
                <div class="text-xs text-gray-400">${tx.date}</div>
              `;
              historyContainer.appendChild(txDiv);
            });
          }

          // رندر نمودار Pie
          function renderPieChart() {
            const ctx = document
              .getElementById("assetPieChart")
              .getContext("2d");
            const labels = [];
            const data = [];
            const colors = [
              "#FF6384",
              "#36A2EB",
              "#FFCE56",
              "#4BC0C0",
              "#9966FF",
              "#FF9F40",
              "#4D5360",
              "#AC92EB",
              "#42b883",
            ];

            for (const [coin, balance] of Object.entries(userBalances)) {
              if (coin === "IRR" || balance <= 0) continue;
              const value = balance * (cryptoPrices[coin] || 0);
              if (value > 0) {
                labels.push(coin);
                data.push(value.toFixed(2));
              }
            }

            new Chart(ctx, {
              type: "pie",
              data: {
                labels: labels,
                datasets: [
                  {
                    data: data,
                    backgroundColor: colors.slice(0, data.length),
                  },
                ],
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                  legend: {
                    position: "right",
                    labels: {
                      color: "white",
                      font: { size: 12 },
                    },
                  },
                },
              },
            });
          }

          // متغیر وضعیت
          let showAllCoins = false;
          const toggleBtn = document.getElementById("toggleAllCoins");
          const searchInput = document.getElementById("searchAsset");

          // گوش دادن به کلیک دکمه Toggle + غیرفعال کردن برای 3 ثانیه
          toggleBtn.addEventListener("click", () => {
            // ⚠️ جلوگیری از کلیک مجدد زودهنگام
            if (toggleBtn.disabled) return;

            // غیرفعال کردن دکمه
            toggleBtn.disabled = true;
            toggleBtn.classList.add("opacity-70", "cursor-not-allowed");

            // تغییر وضعیت
            showAllCoins = !showAllCoins;

            // تغییر رنگ دکمه
            if (showAllCoins) {
              toggleBtn.classList.remove("bg-gray-300", "text-gray-800");
              toggleBtn.classList.add("bg-blue-500", "text-white");
              showToast("نمایش همه ارزها فعال شد", "success");
            } else {
              toggleBtn.classList.remove("bg-blue-500", "text-white");
              toggleBtn.classList.add("bg-gray-300", "text-gray-800");
              showToast("نمایش فقط موجودی فعال شد", "error");
            }

            // فعال کردن دوباره دکمه بعد از 3 ثانیه
            setTimeout(() => {
              toggleBtn.disabled = false;
              toggleBtn.classList.remove("opacity-70", "cursor-not-allowed");
            }, 3000);

            // رفرش لیست ارزها
            renderAssets(searchInput.value);
          });

          // تابع showToast با انیمیشن fadeIn2 و نمایش فقط در موبایل
          function showToast(message, type = "info") {
            const toast = document.getElementById("toast");
            const icon = toast.querySelector("i");
            const text = document.getElementById("toastMessage");

            // تنظیم رنگ و آیکون
            if (type === "success") {
              toast.className =
                "hidden sm:hidden fixed top-4 left-1/2 -translate-x-1/2 bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50 w-4/5 opacity-0";
              icon.className = "fas fa-check-circle";
            } else if (type === "error") {
              toast.className =
                "hidden sm:hidden fixed top-4 left-1/2 -translate-x-1/2 bg-red-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50 w-4/5 opacity-0";
              icon.className = "fas fa-exclamation-triangle";
            } else {
              toast.className =
                "hidden sm:hidden fixed top-4 left-1/2 -translate-x-1/2 bg-blue-500 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50 w-4/5 opacity-0";
              icon.className = "fas fa-info-circle";
            }

            // تنظیم متن
            text.textContent = message;

            // update DOM و نمایش توست با انیمیشن
            setTimeout(() => {
              toast.classList.remove("hidden");
              toast.classList.add("toast-show");
              toast.style.opacity = "1";
              toast.style.transform = "translateY(0)";
            }, 10);

            // پنهان کردن توست بعد از 3 ثانیه
            setTimeout(() => {
              toast.classList.remove("toast-show");
              toast.classList.add("hidden");
              toast.style.opacity = "0";
              toast.style.transform = "translateY(-80px)";
            }, 3000);
          }

          // جستجو
          document
            .getElementById("searchAsset")
            .addEventListener("input", (e) => {
              renderAssets(e.target.value);
            });

          // اجرای رندرها
          document.getElementById(
            "totalBalance"
          ).textContent = `$${calculateTotalBalance()} USDT`;
          renderAssets();
          renderTransactions();
          renderPieChart();
        </script>
      </section>

      <!-- تب حساب -->
      <section class="tab-page" id="account">
        <!-- Header پروفایل -->
        <div
          class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white p-6 rounded-lg shadow-lg mb-6 relative overflow-hidden"
        >
          <div
            class="absolute top-0 right-0 transform translate-x-1/4 -translate-y-1/4 opacity-20"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="200"
              height="200"
              viewBox="0 0 24 24"
              fill="currentColor"
            >
              <circle cx="12" cy="12" r="10" />
            </svg>
          </div>
          <div class="flex flex-col md:flex-row items-center relative z-10">
            <div
              class="w-20 h-20 rounded-full bg-white bg-opacity-20 flex items-center justify-center mb-4 md:mb-0 md:ml-4"
            >
              <i class="fas fa-user-circle text-4xl"></i>
            </div>
            <div class="text-center md:text-left mx-5">
              <h2 class="text-2xl font-bold text-center">نام کاربری</h2>
              <p class="text-sm text-gray-200 text-center">شناسه کاربری: <?php echo $_SESSION['user_id'];?></p>
              <div class="p-1 bg-gray-600 shadow rounded-lg text-sm text-gray-800 dark:text-gray-100 bg-opacity-30">
                <?php if (!$kyc): ?>
                  <a href="auth/kyc/kyc-basic.php" class="text-gray-200"><i class="fas fa-shield-alt text-red-400 ml-1"></i>شروع احراز هویت</a>
                <?php elseif ($kyc && empty($kyc['selfie_image']) || empty($kyc['national_card_image'])): ?>
                  <p class="text-yellow-500 text-center"><i class="fas fa-shield-alt text-yellow-500 ml-1"></i>احراز هویت پایه انجام شده است</p>
                  <a href="auth/kyc/kyc-full.php" class="text-gray-200">تکمیل احراز هویت</a>

                <?php elseif ($kyc['selfie_image'] && $kyc['national_card_image']): ?>
                  <?php if ($kyc['status'] === 'pending'): ?>
                    <p class="text-yellow-500"><i class="fas fa-shield-alt text-yellow-500 ml-1"></i>احراز هویت شما در حال بررسی است</p>
                  <?php elseif ($kyc['status'] === 'approved'): ?>
                    <p class="text-green-600"><i class="fas fa-shield-alt text-green-500 ml-1"></i>احراز هویت شما تایید شده است</p>
                  <?php elseif ($kyc['status'] === 'rejected'): ?>
                    <p class="text-red-600"><i class="fas fa-shield-alt text-red-500 ml-1"></i>احراز هویت شما رد شده است</p>
                    <a href="auth/kyc/kyc-full.php" class="text-gray-200">ارسال مجدد مدارک</a>
                  <?php endif; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- محتوای اصلی -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <!-- منوی سمت راست -->
          <div class="lg:col-span-1">
            <div
              class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-4 space-y-2"
            >
              <button
                class="account-tab-btn active w-full text-left p-3 rounded-lg flex items-center transition-all duration-300 hover:bg-indigo-100 dark:hover:bg-gray-600"
              >
                <i
                  class="fas fa-user-circle ml-3 text-indigo-600 dark:text-indigo-400"
                ></i>
                پروفایل
              </button>
              <button
                class="account-tab-btn w-full text-left p-3 rounded-lg flex items-center transition-all duration-300 hover:bg-indigo-100 dark:hover:bg-gray-600"
              >
                <i class="fas fa-lock ml-3 text-red-600 dark:text-red-400"></i>
                امنیت
              </button>
              <button
                class="account-tab-btn w-full text-left p-3 rounded-lg flex items-center transition-all duration-300 hover:bg-indigo-100 dark:hover:bg-gray-600"
              >
                <i
                  class="fas fa-history ml-3 text-yellow-600 dark:text-yellow-400"
                ></i>
                تاریخچه فعالیت
              </button>
              <button
                class="account-tab-btn w-full text-left p-3 rounded-lg flex items-center transition-all duration-300 hover:bg-indigo-100 dark:hover:bg-gray-600"
              >
                <i class="fas fa-cog ml-3 text-blue-600 dark:text-blue-400"></i>
                تنظیمات
              </button>
            </div>

            <div
              class="mt-6 bg-white dark:bg-gray-700 rounded-lg shadow-md p-4"
            >
              <h3 class="font-semibold mb-3">وضعیت امنیتی</h3>
              <div class="space-y-2">
                <div class="flex justify-between items-center">
                  <span class="text-sm">تایید دو مرحله ای</span>
                  <label class="switch">
                    <input type="checkbox" id="twoFactorToggle" />
                    <span class="slider"></span>
                  </label>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-sm">ورود با اثر انگشت</span>
                  <label class="switch">
                    <input type="checkbox" disabled />
                    <span class="slider"></span>
                  </label>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-sm">کدهای پشتیبان</span>
                  <button
                    id="generateBackupCodes"
                    class="text-xs px-2 py-1 bg-gray-200 dark:bg-gray-600 rounded hover:bg-gray-300 dark:hover:bg-gray-500 transition"
                  >
                    تولید کد
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- محتوای اصلی تب‌ها -->
          <div class="lg:col-span-2">
            <!-- تب پروفایل -->
            <div class="account-tab-content active" id="profile">
              <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">اطلاعات شخصی</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label
                      class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                      >نام</label
                    >
                    <input
                      type="text"
                      value="نام کاربری"
                      class="w-full p-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600"
                      disabled
                    />
                  </div>
                  <div>
                    <label
                      class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                      >ایمیل</label
                    >
                    <input
                      type="email"
                      value="example@email.com"
                      class="w-full p-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600"
                      disabled
                    />
                  </div>
                  <div>
                    <label
                      class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                      >شماره تلفن</label
                    >
                    <input
                      type="tel"
                      value="09123456789"
                      class="w-full p-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600"
                      disabled
                    />
                  </div>
                  <div>
                    <label
                      class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                      >کشور</label
                    >
                    <input
                      type="text"
                      value="ایران"
                      class="w-full p-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600"
                      disabled
                    />
                  </div>
                </div>
                <div class="mt-6 flex justify-end">
                  <button
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded transition"
                  >
                    ویرایش اطلاعات
                  </button>
                </div>
              </div>
            </div>

            <!-- تب امنیت -->
            <div class="account-tab-content hidden" id="security">
              <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">تنظیمات امنیتی</h3>
                <div class="space-y-4">
                  <div>
                    <label
                      class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                      >رمز عبور</label
                    >
                    <input
                      type="password"
                      value="••••••••"
                      class="w-full p-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600"
                      disabled
                    />
                    <button
                      class="mt-2 text-sm text-indigo-600 dark:text-indigo-400 hover:underline"
                    >
                      تغییر رمز
                    </button>
                  </div>
                  <div>
                    <label
                      class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                      >تایید دو مرحله ای</label
                    >
                    <div class="flex items-center">
                      <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" />
                        <div
                          class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"
                        ></div>
                      </label>
                      <span class="mr-3 text-sm">فعال</span>
                    </div>
                  </div>
                  <div>
                    <label
                      class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                      >کدهای پشتیبان</label
                    >
                    <button
                      class="px-3 py-2 bg-gray-200 dark:bg-gray-600 rounded hover:bg-gray-300 dark:hover:bg-gray-500 transition text-sm"
                    >
                      دریافت کد
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- تب تاریخچه فعالیت -->
            <div class="account-tab-content hidden" id="activity">
              <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">تاریخچه فعالیت</h3>
                <div class="space-y-3">
                  <div
                    class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-800 rounded"
                  >
                    <div>
                      <div class="font-medium">ورود به سیستم</div>
                      <div class="text-xs text-gray-500 dark:text-gray-400">
                        1404/02/15 - 14:30
                      </div>
                    </div>
                    <span class="text-green-500 text-sm">موفق</span>
                  </div>
                  <div
                    class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-800 rounded"
                  >
                    <div>
                      <div class="font-medium">برداشت ریالی</div>
                      <div class="text-xs text-gray-500 dark:text-gray-400">
                        1404/02/14 - 09:15
                      </div>
                    </div>
                    <span class="text-red-500 text-sm">در حال پردازش</span>
                  </div>
                  <div
                    class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-800 rounded"
                  >
                    <div>
                      <div class="font-medium">خرید BTC</div>
                      <div class="text-xs text-gray-500 dark:text-gray-400">
                        1404/02/13 - 18:45
                      </div>
                    </div>
                    <span class="text-green-500 text-sm">موفق</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- تب تنظیمات -->
            <div class="account-tab-content hidden" id="settings">
              <div class="bg-white dark:bg-gray-700 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">تنظیمات حساب</h3>
                <div class="space-y-4">
                  <div>
                    <label
                      class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                      >زبان</label
                    >
                    <select
                      class="w-full p-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600"
                    >
                      <option>فارسی</option>
                      <option>انگلیسی</option>
                    </select>
                  </div>
                  <div>
                    <label
                      class="block text-sm text-gray-700 dark:text-gray-300 mb-1"
                      >قالب</label
                    >
                    <select
                      class="w-full p-2 border rounded dark:bg-gray-800 dark:text-white dark:border-gray-600"
                    >
                      <option>نوتراکس استاندارد</option>
                      <option>حالت کلاسیک</option>
                    </select>
                  </div>
                  <div class="flex items-center">
                    <label class="inline-flex items-center cursor-pointer">
                      <input type="checkbox" class="sr-only peer" />
                      <div
                        class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"
                      ></div>
                      <span class="mr-3 text-sm">فعال کردن پیامک هوشمند</span>
                    </label>
                  </div>
                </div>
                <div class="mt-6 flex justify-end">
                  <button
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded transition"
                  >
                    ذخیره تغییرات
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <script>
          // مدیریت تب‌های حساب
          document.querySelectorAll(".account-tab-btn").forEach((btn) => {
            btn.addEventListener("click", () => {
              const target =
                btn.getAttribute("data-tab") ||
                btn.textContent.trim().toLowerCase();

              document
                .querySelectorAll(".account-tab-btn")
                .forEach((b) => b.classList.remove("active"));
              document
                .querySelectorAll(".account-tab-content")
                .forEach((c) => c.classList.add("hidden"));

              btn.classList.add("active");
              document.getElementById(target).classList.remove("hidden");
            });
          });
        </script>
      </section>
    </main>

    <nav class="mobile-tabbar p-1 h-13">
      <button data-tab="home" class="tab-active">
        <i class="fas fa-home text-sm"></i><span>خانه</span>
      </button>
      <button data-tab="market">
        <i class="fas fa-chart-line text-sm"></i><span>بازار</span>
      </button>
      <button data-tab="trade">
        <i class="fas fa-exchange-alt text-sm"></i><span>معامله</span>
      </button>
      <button data-tab="wallet">
        <i class="fas fa-wallet text-sm"></i><span>کیف پول</span>
      </button>
      <button data-tab="account">
        <i class="fas fa-user text-sm"></i><span>حساب</span>
      </button>
    </nav>
  </div>
    <script>
      // نمایش لودینگ برای 5 ثانیه و سپس نمایش محتوا
      setTimeout(() => {
        document.getElementById('loader').style.display = 'none';
        document.getElementById('main-content').classList.remove('hidden');
      }, 1500);

      // همه پیام‌هایی که باید ناپدید شوند
      window.addEventListener('DOMContentLoaded', () => {
      const messages = document.querySelectorAll('#successMessage, #errorMessage, #infoMessage');

      messages.forEach(message => {
        message.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        message.style.transformOrigin = 'top';

        setTimeout(() => {
          message.style.opacity = '0';
          message.style.transform = 'translateY(-20px) scaleY(0.8)';

          setTimeout(() => {
            message.remove();
          }, 800);
        }, 5000);
      });
    });
      
      // سوئیچ بین تب‌ها
      document.querySelectorAll(".mobile-tabbar button").forEach((btn) => {
        btn.addEventListener("click", () => {
          document
            .querySelectorAll(".tab-page")
            .forEach((p) => p.classList.remove("active"));
          document.getElementById(btn.dataset.tab).classList.add("active");

          document
            .querySelectorAll(".mobile-tabbar button")
            .forEach((b) => b.classList.remove("tab-active"));
          btn.classList.add("tab-active");
        });
      });

      // منوی موبایل
      const menuToggle = document.getElementById("menu-toggle"),
        menuClose = document.getElementById("menu-close"),
        mobileMenu = document.getElementById("mobile-menu");

      menuToggle?.addEventListener("click", () =>
        mobileMenu.classList.add("menu-open")
      );
      menuClose?.addEventListener("click", () =>
        mobileMenu.classList.remove("menu-open")
      );

      // تم روشن/تاریک
      function applyTheme(theme) {
        document.documentElement.classList.toggle("dark", theme === "dark");
        localStorage.theme = theme;
        document.querySelectorAll(".theme-icon").forEach((i) => {
          i.classList.toggle("fa-sun", theme === "dark");
          i.classList.toggle("fa-moon", theme !== "dark");
        });
      }

      const savedTheme = localStorage.theme,
        systemDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
      applyTheme(savedTheme ?? (systemDark ? "dark" : "light"));

      document
        .querySelectorAll(
          "#theme-toggle, #theme-toggle-mobile, #theme-toggle-mobile-2"
        )
        .forEach((btn) =>
          btn.addEventListener("click", () => {
            const next = document.documentElement.classList.contains("dark")
              ? "light"
              : "dark";
            applyTheme(next);
          })
        );
      let currentIndex = 0;
      const slides = document.querySelectorAll(".slide");
      const dots = document.querySelectorAll(".dot");

      function showSlide(index) {
        slides.forEach((slide, i) => {
          slide.classList.toggle("active", i === index);
          dots[i].classList.toggle("active", i === index);
        });
      }

      setInterval(() => {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
      }, 4000);
      tailwind.config = { darkMode: "class" }; // رفع مشکل لایت/دارک مود

       // محو کردن پیام‌ها بعد از 2 ثانیه (پیام های خطا یا موفقیت ورود به حساب)
      setTimeout(function() {
        var successMessage = document.getElementById('successMessage');
        var errorMessage = document.getElementById('errorMessage');

        if (successMessage) {
          successMessage.style.transition = "opacity 0.5s";
          successMessage.style.opacity = 0;
          setTimeout(function() {
            successMessage.style.display = 'none';
          }, 500);
        }

        if (errorMessage) {
          errorMessage.style.transition = "opacity 0.5s";
          errorMessage.style.opacity = 0;
          setTimeout(function() {
            errorMessage.style.display = 'none';
          }, 500);
        }
      }, 3000);
      setTimeout(() => {
        ['successMessage', 'errorMessage', 'infoMessage'].forEach(id => {
          const el = document.getElementById(id);
          if (el) {
            el.classList.add('opacity-0');
            setTimeout(() => el.remove(), 500);
          }
        });
      }, 2000);
    </script>
  </body>
</html>
