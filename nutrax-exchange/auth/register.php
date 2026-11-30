<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>ثبت‌نام در نوتراکس</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
      @font-face {
        font-family: "fontx";
        src: url(../assets/fonts/IRANYekanX-Bold.woff2);
      }
      * {
        font-family: "fontx";
        user-select: none;
      }

      /* حالت‌های لایت و دارک */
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
    </style>
  </head>
  <body class="min-h-screen flex items-center justify-center p-4 bg-gray-100 dark:bg-gray-800" id="body">

    <div class="bg-white dark:bg-gray-700 shadow-lg rounded-2xl p-8 w-full max-w-xl">
      <h2 class="text-2xl font-bold mb-4 text-center text-gray-800 dark:text-gray-200">
        فرم ثبت‌نام نوتراکس
      </h2>

      <?php if (isset($_SESSION['success'])): ?>
        <div id="errorMessage" class="bg-green-100 dark:bg-green-700 border border-green-300 text-green-800 dark:text-green-200 text-sm p-4 rounded-lg mb-6 shadow">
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

      <form action="register-s.php" method="POST" class="space-y-5" onsubmit="return valid()">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">نام</label>
          <input
            type="text"
            name="firstName"
            id="fname"
            class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:text-gray-200 p-3"
            placeholder="نام خود را وارد کنید"
            autocomplete="off"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">نام خانوادگی</label>
          <input
            type="text"
            name="lastName"
            id="lname"
            class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:text-gray-200 p-3"
            placeholder="نام خانوادگی خود را وارد کنید"
            autocomplete="off"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">شماره موبایل</label>
          <input
            type="text"
            name="phone"
            id="tel"
            class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:text-gray-200 p-3"
            placeholder="شماره موبایل خود را وارد کنید"
            autocomplete="off"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">ایمیل</label>
          <input
            type="text"
            name="email"
            id="mail"
            class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:text-gray-200 p-3"
            placeholder="ایمیل خود را وارد کنید"
            autocomplete="off"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">رمز عبور</label>
          <input
            type="password"
            name="password"
            id="pass"
            class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:text-gray-200 p-3"
            placeholder="رمز عبور خود را وارد کنید"
            autocomplete="off"
          />
        </div>

        <div class="w-full text-red-400" id="err" ></div>

        <button
          type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-bold py-2 rounded-lg transition"
        >
          ثبت‌نام
        </button>
      </form>

      <br />
      <p class="text-center text-sm text-gray-600 dark:text-gray-400">
        <a href="login.php" class="text-blue-500 dark:text-blue-400">اگر حساب دارید، وارد شوید</a>
      </p>
    </div>

    <script>
      function valid() {
        let fname = document.getElementById("fname").value.trim();
        let lname = document.getElementById("lname").value.trim();
        let tel = document.getElementById("tel").value.trim();
        let mail = document.getElementById("mail").value.trim();
        let pass = document.getElementById("pass").value.trim();
        let err = document.getElementById("err");
        err.innerHTML = ""; // پاک کردن پیام خطا در ابتدای هر بررسی

        if (fname == "") {
            err.innerHTML = "نام خود را وارد کنید!";
            return false;
        }

        if (fname.length < 3 || fname.length > 10) {
            err.innerHTML = "نام خود را بین ۳ تا ۱۰ کاراکتر وارد کنید!";
            return false;
        }
        if (lname == "") {
            err.innerHTML = "نام خانوادگی خود را وارد کنید!";
            return false;
        }

        if (lname.length < 3 || lname.length > 20) {
            err.innerHTML = "نام خانوادگی خود را بین ۳ تا ۲۰ کاراکتر وارد کنید!";
            return false;
        }

        // بررسی شماره موبایل
        if (tel == "") {
            err.innerHTML = "شماره موبایل خود را وارد کنید!";
            return false;
        }
        if (!/^\d+$/.test(tel)) {
            err.innerHTML = "شماره موبایل باید عدد(انگلیسی) باشد!";
            return false;
        }
        if (tel.length != 11) {
            err.innerHTML = "شماره موبایل باید ۱۱ رقمی باشد!";
            return false;
        }
        if (!tel.startsWith("09")) {
            err.innerHTML = "شماره موبایل باید با ۰۹ شروع شود!";
            return false;
        }

        // بررسی ایمیل
        if (mail == "") {
            err.innerHTML = "ایمیل خود را وارد کنید!";
            return false;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) {
            err.innerHTML = "ایمیل اشتباه وارد شده است!";
            return false;
        }


        // بررسی رمز عبور
        if (pass == "") {
            err.innerHTML = "رمز عبور خود را وارد کنید!";
            return false;
        }
        if (pass.length < 8) {
            err.innerHTML = "رمز عبور باید حداقل ۸ کاراکتر داشته باشد!";
            return false;
        }
        if (!/[A-Z]/.test(pass)) {
            err.innerHTML = "رمز عبور باید حداقل یک حرف بزرگ داشته باشد!";
            return false;
        }
        if (!/[0-9]/.test(pass)) {
            err.innerHTML = "رمز عبور باید حداقل یک عدد داشته باشد!";
            return false;
        }
        if (!/[!@#$%^&*(),.?":{}|<>]/.test(pass)) {
            err.innerHTML = "رمز عبور باید حداقل یک کاراکتر خاص داشته باشد!";
            return false;
        }
        return true;
      }

      // تشخیص حالت دارک یا لایت مود
      const prefersDarkMode = window.matchMedia('(prefers-color-scheme: dark)');
      const body = document.getElementById('body');

      // تنظیم حالت صفحه بر اساس تنظیمات سیستم
      if (prefersDarkMode.matches) {
        body.classList.add('dark');
      }

      // گوش دادن به تغییرات حالت
      prefersDarkMode.addEventListener('change', (e) => {
        if (e.matches) {
          body.classList.add('dark');
        } else {
          body.classList.remove('dark');
        }
      });
      // محو شدن پیام ها
      setTimeout(() => {
        ['successMessage', 'errorMessage'].forEach(id => {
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
