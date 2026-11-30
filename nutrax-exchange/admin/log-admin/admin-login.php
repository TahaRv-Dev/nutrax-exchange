<?php
session_start();
if (isset($_SESSION['admin']['id'])) {
    header("Location: ../admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ورود ادمین</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @font-face {
      font-family: "yekan";
      src: url(../../assets/fonts/IRANYekanX-Bold.woff2);
    }
    * {
      font-family: "yekan";
      user-select: none;
    }
    input::placeholder {
      font-size: 13px;
    }
  </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 flex items-center justify-center h-screen transition-colors duration-300">
  <form action="handle-login.php" method="POST" onsubmit="return valid()"
        class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md w-full max-w-sm text-gray-800 dark:text-white">
        
    <?php if (isset($_SESSION['error'])): ?> 
      <div class="bg-red-100 dark:bg-red-700 border border-red-300 text-red-800 dark:text-red-200 text-sm p-4 rounded-lg mb-6 shadow">
        <?= $_SESSION['error'] ?>
      </div>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?> 
      <div class="bg-red-100 dark:bg-red-700 border border-red-300 text-red-800 dark:text-red-200 text-sm p-4 rounded-lg mb-6 shadow">
        <?= $_SESSION['success'] ?>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
          
          
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-xl font-bold">ورود به پنل مدیریت</h2>
      <button id="themeToggle"
              onclick="toggleTheme()"
              type="button"
              class="p-2 rounded-full bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 dark:hover:bg-gray-700 transition">
        <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg"
             class="h-6 w-6 text-gray-700 dark:text-gray-200 hidden" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 12.79A9 9 0 0112.21 3 7 7 0 1012 21a9 9 0 009-8.21z"/>
        </svg>
        <svg id="sunIcon" xmlns="http://www.w3.org/2000/svg"
             class="h-6 w-6 text-gray-700 dark:text-gray-200 hidden" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 3v1m0 16v1m8.66-8.66h-1M4.34 12H3m15.36 6.36l-.7-.7M6.34 6.34l-.7-.7m12.02 0l-.7.7M6.34 17.66l-.7.7M12 8a4 4 0 100 8 4 4 0 000-8z"/>
        </svg>
      </button>
    </div>

    <label class="block mb-2 text-sm font-medium">نام کاربری</label>
    <input type="text" name="username" id="uname"
           class="w-full p-2 border rounded mb-4 dark:bg-gray-700 dark:border-gray-600 dark:text-white" autocomplete="off" placeholder="نام کاربری خود را وارد کنید!">

    <label class="block mb-2 text-sm font-medium">رمز عبور</label>
    <input type="password" name="password" id="pass"
           class="w-full p-2 border rounded mb-4 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="رمز عبور خود را وارد کنید!">

     <div class="w-full text-red-500 p-2 rounded" id="err"></div>

    <button type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">ورود</button>
  </form>
  <script>
    function valid(){
      let uname = document.getElementById('uname').value;
      let pass = document.getElementById('pass').value;
      let err = document.getElementById('err');    
      err.textContent = "";

      if(uname == ""){
        err.textContent = "نام کاربری را وارد کنید!";
        return false;
      }
      if(uname.length <= 4 || uname.length >= 20){
        err.textContent = "نام کاربری را در محدوده ۴ تا ۲۰ کاراکتر وارد کنید!";
        return false;
      }
      if(pass == ""){
        err.textContent = "رمز عبور را وارد کنید!";
        return false;
      }
      if (pass.length < 8) {
          err.textContent = "رمز عبور باید حداقل ۸ کاراکتر داشته باشد!";
          return false;
      }
      if (!/[A-Z]/.test(pass)) {
          err.textContent = "رمز عبور باید حداقل یک حرف بزرگ داشته باشد!";
          return false;
      }
      if (!/[0-9]/.test(pass)) {
          err.textContent = "رمز عبور باید حداقل یک عدد داشته باشد!";
          return false;
      }
    }
    tailwind.config = { darkMode: "class" };

    if (localStorage.theme === 'dark') {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }

    function toggleTheme() {
      const html = document.documentElement;
      const moonIcon = document.getElementById('moonIcon');
      const sunIcon = document.getElementById('sunIcon');

      if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        localStorage.theme = 'light';
        sunIcon.classList.remove('hidden');
        moonIcon.classList.add('hidden');
      } else {
        html.classList.add('dark');
        localStorage.theme = 'dark';
        sunIcon.classList.add('hidden');
        moonIcon.classList.remove('hidden');
      }
    }

    window.onload = () => {
      const moonIcon = document.getElementById('moonIcon');
      const sunIcon = document.getElementById('sunIcon');
      if (localStorage.theme === 'dark') {
        moonIcon.classList.remove('hidden');
        sunIcon.classList.add('hidden');
      } else {
        moonIcon.classList.add('hidden');
        sunIcon.classList.remove('hidden');
      }
    };
  </script>
</body>
</html>
