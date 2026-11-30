<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <title>ورود به نوتراکس</title>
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
      .dark .text-blue-500 {
        color: #4a90e2;
      }
    </style>
  </head>
  <body class="min-h-screen flex items-center justify-center p-4 bg-gray-100 dark:bg-gray-800" id="body">

    <div class="bg-white dark:bg-gray-700 shadow-lg rounded-2xl p-8 w-full max-w-xl">
      <h2 class="text-2xl font-bold mb-4 text-center text-gray-800 dark:text-gray-200">
        فرم ورود به نوتراکس
      </h2>

      <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-green-100 dark:bg-green-700 border border-green-300 text-green-800 dark:text-green-200 text-sm p-4 rounded-lg mb-6 shadow">
          <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 dark:bg-red-700 border border-red-300 text-red-800 dark:text-red-200 text-sm p-4 rounded-lg mb-6 shadow">
          <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>

      <form action="login-s.php" method="POST" class="space-y-5" onsubmit="return valid()">
        <!-- اینپوت ایمیل یا موبایل -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">ایمیل یا شماره موبایل</label>
          <input
            type="text"
            name="email_or_phone"
            id="email_phone"
            class="w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:text-gray-200 p-3"
            placeholder="ایمیل یا شماره موبایل خود را وارد کنید"
            autocomplete="off"
          />
        </div>

        <!-- اینپوت رمز عبور -->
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

         <div class="w-full text-red-400" id="err"></div>

        <button
          type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-bold py-2 rounded-lg transition"
        >
          ورود
        </button>
      </form>

      <br />
      <p class="text-center text-sm text-gray-600 dark:text-gray-400">
        <a href="register.php" class="text-blue-500 dark:text-blue-400">اگر حساب ندارید، ثبت‌نام کنید</a>
      </p>
    </div>

    <script>
       function valid() {
        let email_phone = document.getElementById("email_phone").value.trim();
        let pass = document.getElementById("pass").value.trim();
        let err = document.getElementById("err");
        err.innerHTML = ""; // پاک کردن پیام خطا در ابتدای هر بررسی

        if (email_phone == "") {
          err.innerHTML = "ایمیل یا شماره موبایل خود را وارد کنید!";
          return false;
        }
        // بررسی شماره موبایل
        if (/^\d+$/.test(email_phone)) {
          if (email_phone.length != 11) {
            err.innerHTML = "شماره موبایل باید ۱۱ رقمی باشد!";
            return false;
          }
          if (!email_phone.startsWith("09")) {
            err.innerHTML = "شماره موبایل باید با ۰۹ شروع شود!";
            return false;
          }
        }else{
          // بررسی ایمیل
          if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email_phone)) {
              err.innerHTML = "ایمیل اشتباه وارد شده است!";
              return false;
          }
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
    </script>
  </body>
</html>
