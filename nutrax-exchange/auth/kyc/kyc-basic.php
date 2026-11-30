<?php
session_start();

$conn = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// بررسی لاگین بودن کاربر
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'برای ادامه باید وارد حساب کاربری شوید.';
    header("Location: ../../welcome.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// بررسی وجود رکورد کاربر در جدول kyc
$query = $conn->prepare("
    SELECT selfie_image, national_card_image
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

    $query->bind_result($selfie_image, $national_card_image);
    $query->fetch();

    $kyc = [
        'selfie_image'        => $selfie_image,
        'national_card_image' => $national_card_image
    ];
}

$query->close();
$conn->close();

if ($kyc) {

    if (empty($kyc['selfie_image']) || empty($kyc['national_card_image'])) {

        $_SESSION['info'] = 'لطفاً احراز هویت خود را تکمیل کنید.';
        header("Location: kyc-full.php");
        exit;

    } else {

        $_SESSION['info'] = 'احراز هویت شما در حال بررسی است.';
        header("Location: ../../index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>احراز هویت پایه | نوتراکس</title>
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
    .dark .bg-blue-600 {
      background-color: #4a90e2;
    }
    .dark .border-gray-300 {
      border-color: #4a5568;
    }
    .dark .focus\:ring-blue-500 {
      box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.5);
    }
    .dark .text-blue-500 {
      color: #4a90e2;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-gray-100 dark:bg-gray-800" id="body">
  <div class="bg-white dark:bg-gray-700 shadow-lg rounded-2xl p-8 w-full max-w-xl">
    <h2 class="text-2xl font-bold mb-4 text-center text-gray-800 dark:text-gray-200">
      احراز هویت پایه
    </h2>

    <?php if (isset($_SESSION['error'])): ?>
        <div id="errorMessage" style="color: red; margin-bottom: 10px;">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div id="successMessage" style="color: green; margin-bottom: 10px;">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
     <?php if (isset($_SESSION['info'])): ?>
        <div id="infoMessage" style="color: green; margin-bottom: 10px;">
            <?= $_SESSION['info']; unset($_SESSION['info']); ?>
        </div>
    <?php endif; ?>

    <form action="basic-save.php" method="POST" class="space-y-5" onsubmit="return validateKYC()">
      <!-- کد ملی -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">کد ملی</label>
        <input
          type="text"
          name="national_code"
          id="national_code"
          class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:text-gray-200 p-3"
          placeholder="کد ملی خود را وارد کنید"
          maxlength="10"
          autocomplete="off"
        />
      </div>

      <!-- تاریخ تولد -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">تاریخ تولد</label>
        <input
          type="text"
          name="birth_date"
          id="birth_date"
          class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:text-gray-200 p-3"
          placeholder="مثلاً 1375/03/21"
          autocomplete="off"
        />
        <div id="date-error" class="text-red-500 text-sm mt-1"></div>
      </div>

      <!-- پیام خطا -->
      <div class="text-red-400 text-sm" id="error_msg"></div>

      <!-- دکمه ثبت -->
      <button
        type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-bold py-2 rounded-lg transition"
      >
        مرحله بعد
      </button>
    </form>
  </div>

  <script>
    function validateKYC() {
      const code = document.getElementById("national_code").value.trim();
      const date = document.getElementById("birth_date").value.trim();
      const err = document.getElementById("error_msg");
      const dateError = document.getElementById("date-error");

      err.innerHTML = "";
      dateError.innerText = "";

      if (code === "") {
        err.innerHTML = "لطفاً کد ملی خود را وارد کنید.";
        return false;
      }

      if (!/^\d{10}$/.test(code)) {
        err.innerHTML = "کد ملی باید ۱۰ رقمی و فقط عدد باشد.";
        return false;
      }

      if (date === "") {
        err.innerHTML = "لطفاً تاریخ تولد را وارد کنید.";
        return false;
      }

       const datePattern = /^(13|14)\d{2}\/(0[1-9]|1[0-2])\/(0[1-9]|[12]\d|3[01])$/;
      if (!datePattern.test(date)) {
        dateError.innerText = "فرمت تاریخ تولد معتبر نیست (مثلاً 1375/03/21)";
        return false;
      }

      return true;
    }

    // تشخیص حالت دارک مود
    const prefersDarkMode = window.matchMedia('(prefers-color-scheme: dark)');
    const body = document.getElementById('body');

    if (prefersDarkMode.matches) {
      body.classList.add('dark');
    }

    prefersDarkMode.addEventListener('change', (e) => {
      if (e.matches) {
        body.classList.add('dark');
      } else {
        body.classList.remove('dark');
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
    }, 2000);
  </script>
</body>
</html>
