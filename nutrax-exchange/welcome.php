<!DOCTYPE html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>خوش آمدید به نوتراکس</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            fontFamily: {
              fontx: ["fontx", "sans-serif"],
            },
            animation: {
              fade: "fadeInUp 0.8s ease-in-out both",
            },
            keyframes: {
              fadeInUp: {
                "0%": { opacity: 0, transform: "translateY(20px)" },
                "100%": { opacity: 1, transform: "translateY(0)" },
              },
            },
          },
        },
      };
    </script>
    <style>
      @font-face {
        font-family: "fontx";
        src: url(assets/fonts/IRANYekanX-Bold.woff2);
      }
      * {
        font-family: "fontx";
        user-select: none;
      }
    </style>
  </head>
  <body
    class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 transition duration-300"
  >
    <!-- سوئیچ دارک/لایت
    <div class="absolute top-4 left-4 z-50">
      <button
        id="themeToggle"
        class="p-2 rounded-full bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 dark:hover:bg-gray-700 transition"
      >
        <svg
          id="moonIcon"
          xmlns="http://www.w3.org/2000/svg"
          class="h-6 w-6 text-gray-700 dark:text-gray-200 hidden"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M21 12.79A9 9 0 0112.21 3 7 7 0 1012 21a9 9 0 009-8.21z"
          />
        </svg>
        <svg
          id="sunIcon"
          xmlns="http://www.w3.org/2000/svg"
          class="h-6 w-6 text-gray-700 dark:text-gray-200 hidden"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 3v1m0 16v1m8.66-8.66h-1M4.34 12H3m15.36 6.36l-.7-.7M6.34 6.34l-.7-.7m12.02 0l-.7.7M6.34 17.66l-.7.7M12 8a4 4 0 100 8 4 4 0 000-8z"
          />
        </svg>
      </button>
    </div>
    -->

    <main
      class="min-h-screen flex flex-col items-center justify-center px-4 py-10 text-center space-y-10"
    >
      <!-- تیتر -->
      <section class="max-w-2xl animate-fade">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
          به نوتراکس خوش آمدید
        </h1>
        <p class="text-lg md:text-xl text-gray-600 dark:text-gray-300">
          پلتفرم هوشمند برای معاملات سریع، امن و ساده ارزهای دیجیتال
        </p>
      </section>

      <!-- نمایش پیام های موفقیت یا خطا -->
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

      <!-- دکمه‌ها -->
      <div class="flex gap-4 animate-fade delay-100">
        <a
          href="auth/login.php"
          class="px-6 py-2 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white shadow transition"
          >ورود</a
        >
        <a
          href="auth/register.php"
          class="px-6 py-2 rounded-full bg-blue-500 hover:bg-blue-600 text-white shadow transition"
          >ثبت‌نام</a
        >
      </div>

      <!-- کارت‌ها -->
      <section
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl w-full animate-fade delay-200"
      >
        <div
          class="bg-gray-100 dark:bg-gray-800 p-6 rounded-xl shadow hover:-translate-y-2 transition"
        >
          <h3 class="text-xl font-semibold mb-2">امنیت بالا</h3>
          <p class="text-sm text-gray-700 dark:text-gray-300">
            رمزنگاری پیشرفته، احراز هویت دو مرحله‌ای
          </p>
        </div>
        <div
          class="bg-gray-100 dark:bg-gray-800 p-6 rounded-xl shadow hover:-translate-y-2 transition"
        >
          <h3 class="text-xl font-semibold mb-2">تسویه سریع</h3>
          <p class="text-sm text-gray-700 dark:text-gray-300">
            برداشت فوری ریال و ارز دیجیتال
          </p>
        </div>
        <div
          class="bg-gray-100 dark:bg-gray-800 p-6 rounded-xl shadow hover:-translate-y-2 transition"
        >
          <h3 class="text-xl font-semibold mb-2">رابط کاربری مدرن</h3>
          <p class="text-sm text-gray-700 dark:text-gray-300">
            واکنش‌گرا و سازگار با همه دستگاه‌ها
          </p>
        </div>
        <div
          class="bg-gray-100 dark:bg-gray-800 p-6 rounded-xl shadow hover:-translate-y-2 transition"
        >
          <h3 class="text-xl font-semibold mb-2">پشتیبانی ۲۴ ساعته</h3>
          <p class="text-sm text-gray-700 dark:text-gray-300">
            پاسخگویی سریع در تمام ساعات
          </p>
        </div>
      </section>
    </main>

    <!-- اسکریپت سوئیچ دارک/لایت -->
    <script>
      const toggleBtn = document.getElementById("themeToggle");
      const html = document.documentElement;
      const moonIcon = document.getElementById("moonIcon");
      const sunIcon = document.getElementById("sunIcon");

      function updateIcons() {
        const isDark = html.classList.contains("dark");
        moonIcon.style.display = isDark ? "none" : "block";
        sunIcon.style.display = isDark ? "block" : "none";
      }

      toggleBtn.addEventListener("click", () => {
        html.classList.toggle("dark");
        updateIcons();
      });

      // تنظیم اولیه آیکون‌ها
      document.addEventListener("DOMContentLoaded", updateIcons);

      // محو شدن پیام ها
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
