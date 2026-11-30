<?php
session_start();

$conn = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    $_SESSION['error'] = 'خطا در اتصال به دیتابیس.';
    header("Location: ../../welcome.php");
    exit;
}

// 1. بررسی لاگین بودن کاربر
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'برای ادامه باید وارد حساب کاربری شوید.';
    header("Location: ../../welcome.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. بررسی وجود رکورد کاربر در جدول kyc
$query = $conn->prepare("
    SELECT selfie_image, national_card_image
    FROM kyc
    WHERE user_id = ?
    LIMIT 1
");

if (!$query) {
    $_SESSION['error'] = 'خطا در آماده‌سازی کوئری.';
    header("Location: ../../welcome.php");
    exit;
}

$query->bind_param("i", $user_id);
$query->execute();
$query->store_result();

$kyc = null;

if ($query->num_rows > 0) {

    $query->bind_result($selfie_image, $national_card_image);
    $query->fetch();

    $kyc = [
        'selfie_image'        => $selfie_image,
        'national_card_image' => $national_card_image
    ];
}

$query->close();
$conn->close();

// اگر رکورد kyc وجود ندارد
if (!$kyc) {
    $_SESSION['info'] = 'لطفاً ابتدا اطلاعات پایه خود را وارد کنید.';
    header("Location: kyc-basic.php");
    exit;
}

if (empty($kyc['selfie_image']) || empty($kyc['national_card_image'])) {
    $_SESSION['info'] = 'لطفاً احراز هویت خود را تکمیل کنید.';
    // ادامه صفحه نمایش داده می‌شود، HTML بعدی لود خواهد شد
} else {
    // اگر هر دو عکس ارسال شده باشند → هدایت به صفحه اصلی
    $_SESSION['info'] = 'احراز هویت شما در حال بررسی است.';
    header("Location: ../../index.php");
    exit;
}

// اگر هر دو عکس ارسال شده باشند
$_SESSION['info'] = 'احراز هویت شما در حال بررسی است.';
header("Location: ../../index.php");
exit;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>احراز هویت تکمیلی</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @font-face {
      font-family: "fontx";
      src: url(../../assets/fonts/IRANYekanX-Bold.woff2);
    }
    * {
      font-family: "fontx";
      user-select: none;
    }
    .dark {
      background-color: #1a202c;
      color: #cbd5e0;
    }
    .dark .bg-white {
      background-color: #2d3748;
    }
    .dark .text-blue-500 {
      color: #4a90e2;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-gray-100 dark:bg-gray-800" id="body">
  <div class="bg-white dark:bg-gray-700 shadow-lg rounded-2xl p-8 w-full max-w-xl">
    <h2 class="text-2xl font-bold mb-4 text-center text-gray-800 dark:text-gray-200">احراز هویت تکمیلی</h2>

    <?php if (isset($_SESSION['success'])): ?>
      <div id="successMessage" class="bg-green-100 dark:bg-green-700 border border-green-300 text-green-800 dark:text-green-200 text-sm p-4 rounded-lg mb-6 shadow transition-opacity duration-500">
        <?= $_SESSION['success'] ?>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
      <div id="errorMessage" class="bg-red-100 dark:bg-red-700 border border-red-300 text-red-800 dark:text-red-200 text-sm p-4 rounded-lg mb-6 shadow transition-opacity duration-500">
        <?= $_SESSION['error'] ?>
      </div>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['info'])): ?>
      <div id="infoMessage" class="bg-blue-100 dark:bg-blue-700 border border-blue-300 text-blue-800 dark:text-blue-200 text-sm p-4 rounded-lg mb-6 shadow transition-opacity duration-500">
        <?= $_SESSION['info'] ?>
      </div>
      <?php unset($_SESSION['info']); ?>
    <?php endif; ?>

    <div class="bg-yellow-100 border border-yellow-300 text-yellow-700 text-sm p-4 rounded-lg mb-4 leading-7">
    <strong>راهنما:</strong>
    <ul class="list-disc pr-5 mt-2 space-y-1">
        <li>تصاویر باید با فرمت <strong>JPG</strong> یا <strong>PNG</strong> باشند و حجم آن‌ها بیشتر از <strong>۵ مگابایت</strong> نباشد.</li>
        <li>تصاویر باید واضح، خوانا و بدون تاری یا بازتاب نور باشند.</li>
        <li>در تصویر سلفی، دست‌نوشته‌ای همراه داشته باشید که روی آن نوشته شده باشد:</li>
    </ul>
    <div class="bg-white border border-yellow-200 rounded p-2 mt-2 text-sm dark:bg-gray-800 dark:border-gray-600">
        <p>اینجانب مسئولیت کامل صحت اطلاعات ارائه‌شده را بر عهده می‌گیرم و این پلتفرم هیچ مسئولیتی در قبال استفاده نادرست از حساب کاربری ندارد.</p>
        <p class="mt-1">[نام و نام خانوادگی] - [امضا] - [تاریخ دقیق امروز]</p>
    </div>
    <p class="mt-3">
        برای مشاهده نمونه تصویر سلفی با کارت ملی:
        <a href="../../assets/images/nemone.png" target="_blank" id="sample-link" class="text-blue-600 underline">نمونه تصویر</a>
    </p>
    </div>

    <form action="full-save.php" method="POST" enctype="multipart/form-data" onsubmit="return validateFullKYC()" class="space-y-6">

      <div>
        <label class="block mb-1 text-sm text-gray-700 dark:text-gray-300">تصویر کارت ملی</label>
        <input type="file" name="card_image" id="card_image" accept="image/*"
               class="block w-full text-sm border rounded-lg p-2 dark:bg-gray-600 dark:text-gray-200 dark:border-gray-500" />
        <img id="card_preview" class="mt-2 w-40 rounded shadow hidden" />
      </div>

      <div>
        <label class="block mb-1 text-sm text-gray-700 dark:text-gray-300">تصویر سلفی با کارت ملی و دست‌نوشته</label>
        <input type="file" name="selfie_image" id="selfie_image" accept="image/*"
               class="block w-full text-sm border rounded-lg p-2 dark:bg-gray-600 dark:text-gray-200 dark:border-gray-500" />
        <img id="selfie_preview" class="mt-2 w-40 rounded shadow hidden" />
      </div>

      <div class="text-red-500 text-sm" id="error_msg"></div>

      <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-bold py-2 rounded-lg transition">
        ارسال مدارک
      </button>
    </form>
  </div>

  <script>
    const prefersDarkMode = window.matchMedia('(prefers-color-scheme: dark)');
    const body = document.getElementById('body');
    if (prefersDarkMode.matches) body.classList.add('dark');
    prefersDarkMode.addEventListener('change', e => {
      e.matches ? body.classList.add('dark') : body.classList.remove('dark');
    });

    function validateFullKYC() {
      const card = document.getElementById("card_image").files[0];
      const selfie = document.getElementById("selfie_image").files[0];
      const error = document.getElementById("error_msg");

      error.innerText = "";

      if (!card || !selfie) {
        error.innerText = "هر دو تصویر را بارگذاری کنید.";
        return false;
      }

      const allowedTypes = ["image/jpeg", "image/png", "image/jpg"];
      const maxSize = 5 * 1024 * 1024; // ۵ مگابایت

      if (!allowedTypes.includes(card.type) || card.size > maxSize) {
        error.innerText = "تصویر کارت ملی باید jpg یا png و کمتر از ۵ مگابایت باشد.";
        return false;
      }

      if (!allowedTypes.includes(selfie.type) || selfie.size > maxSize) {
        error.innerText = "تصویر سلفی باید jpg یا png و کمتر از ۵ مگابایت باشد.";
        return false;
      }

      return true;
    }

    document.getElementById("card_image").addEventListener("change", function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = () => {
          const img = document.getElementById("card_preview");
          img.src = reader.result;
          img.classList.remove("hidden");
        };
        reader.readAsDataURL(file);
      }
    });

    document.getElementById("selfie_image").addEventListener("change", function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = () => {
          const img = document.getElementById("selfie_preview");
          img.src = reader.result;
          img.classList.remove("hidden");
        };
        reader.readAsDataURL(file);
      }
    });

    setTimeout(() => {
      ['successMessage', 'errorMessage', 'infoMessage'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
          el.classList.add('opacity-0');
          setTimeout(() => el.remove(), 500);
        }
      });
    }, 3000);
  </script>
</body>
</html>
