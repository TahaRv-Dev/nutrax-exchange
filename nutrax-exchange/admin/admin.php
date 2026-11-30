<?php
session_start();
if (!isset($_SESSION['admin']['id'])) {
    header("Location: log-admin/admin-login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>مدیریت نوتراکس</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://unpkg.com/alpinejs"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    tailwind.config = {
      darkMode: 'class'
    }
  </script>
  <style>
    @font-face {
      font-family: "yekan-x";
      src: url(../assets/fonts/IRANYekanX-Bold.woff2);
    }
    *{
      font-family: "yekan-x" , sans-serif;
      font-weight: bold;
    }
  </style>
</head>
<body x-data="adminPanel()" :class="darkMode ? 'dark bg-gray-900 text-white' : 'bg-white text-gray-900'" class="font-sans">
  <div class="p-4 flex justify-between items-center border-b dark:border-gray-700">
    <h1 class="text-xl font-bold">پنل مدیریت نوتراکس <div class="text-sm text-right">(<span class="font-medium">IP دستگاه </span> <span x-text="admin.last_login_ip || '---'"></span>)</div></h1>

    <button @click="toggleDarkMode"
      class="p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <div class="relative w-6 h-6">
          <!-- خورشید -->
          <svg xmlns="http://www.w3.org/2000/svg"
              fill="currentColor"
              viewBox="0 0 24 24"
              class="absolute inset-0 w-6 h-6 transition-all duration-500 transform"
              :class="darkMode ? 'opacity-0 scale-75 rotate-90' : 'opacity-100 scale-100 rotate-0'">
            <circle cx="12" cy="12" r="5" />
            <line x1="12" y1="0.5" x2="12" y2="5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="12" y1="19" x2="12" y2="23.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="3.5" y1="3.5" x2="7" y2="7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="17" y1="17" x2="20.5" y2="20.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="0.5" y1="12" x2="5" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="19" y1="12" x2="23.5" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="3.5" y1="20.5" x2="7" y2="17" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="17" y1="7" x2="20.5" y2="3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>

          <!-- ماه -->
          <svg xmlns="http://www.w3.org/2000/svg"
              fill="currentColor"
              viewBox="0 0 24 24"
              class="absolute inset-0 w-6 h-6 transition-all duration-500 transform"
              :class="darkMode ? 'opacity-100 scale-100 rotate-0' : 'opacity-0 scale-75 -rotate-90'">
            <path d="M21.752 15.002A9 9 0 1112.998 2.25c.41 0 .818.025 1.222.074a.75.75 0 01.271 1.382 7.5 7.5 0 009.211 9.211.75.75 0 01-1.382.271z"/>
          </svg>
        </div>
    </button>
  </div>

  <div class="flex space-x-4 space-x-reverse p-4 border-b dark:border-gray-700">
    <button @click="tab = 'dashboard'" :class="tab === 'dashboard' ? activeTab : tabClass">داشبورد</button>
    <button @click="tab = 'users'" :class="tab === 'users' ? activeTab : tabClass">کاربران</button>
    <button @click="tab = 'transactions'" :class="tab === 'transactions' ? activeTab : tabClass">تراکنش‌ها</button>
    <button @click="tab = 'kyc'" :class="tab === 'kyc' ? activeTab : tabClass">احراز هویت</button>
    <button @click="tab = 'settings'" :class="tab === 'settings' ? activeTab : tabClass">تنظیمات</button>
  </div>

  <div class="p-4">

  <!-- تب داشبورد -->
  <template x-if="tab === 'dashboard'">
    <div class="space-y-6">
      <!-- ویجت‌ها -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <template x-for="(widget, index) in dashboardWidgets" :key="index">
          <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow hover:shadow-lg transform transition duration-300 hover:-translate-y-1">
            <div class="text-gray-600 dark:text-gray-300 text-sm" x-text="widget.label"></div>
            <div class="text-2xl font-bold text-gray-800 dark:text-white" x-text="widget.animatedValue"></div>
          </div>
        </template>
      </div>

      <!-- نمودار کاربران در ۳۰ روز اخیر -->
      <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow">
        <h3 class="text-md font-semibold mb-2 text-gray-800 dark:text-white">ثبت‌نام کاربران در ۳۰ روز گذشته</h3>
        <canvas id="userChart" class="w-full h-64"></canvas>
      </div>

      <!-- نمودار میله‌ای تراکنش‌ها -->
      <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow">
        <h3 class="text-md font-semibold mb-2 text-gray-800 dark:text-white">تراکنش‌ها به تفکیک نوع</h3>
        <canvas id="transactionChart" class="w-full h-64"></canvas>
      </div>

      <!-- جداول کاربران و تراکنش‌های اخیر -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow">
          <h3 class="text-md font-semibold mb-2 text-gray-800 dark:text-white">۵ کاربر اخیر</h3>
          <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-200">
              <tr>
                <th scope="col" class="px-3 py-2">نام</th>
                <th scope="col" class="px-3 py-2">نام خانوادگی</th>
                <th scope="col" class="px-3 py-2">شماره</th>
                <th scope="col" class="px-3 py-2">ایمیل</th>
              </tr>
            </thead>
            <tbody>
              <template x-for="user in recentUsers" :key="user.id">
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                  <td class="px-3 py-2" x-text="user.first_name"></td>
                  <td class="px-3 py-2" x-text="user.last_name"></td>
                  <td class="px-3 py-2" x-text="user.phone"></td>
                  <td class="px-3 py-2" x-text="user.email"></td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow">
          <h3 class="text-md font-semibold mb-2 text-gray-800 dark:text-white">۵ تراکنش اخیر</h3>
          <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-200">
              <tr>
                <th scope="col" class="px-3 py-2">کاربر</th>
                <th scope="col" class="px-3 py-2">نوع</th>
                <th scope="col" class="px-3 py-2">مبلغ</th>
                <th scope="col" class="px-3 py-2">ارز</th>
              </tr>
            </thead>
            <tbody>
              <template x-for="txn in recentTransactions" :key="txn.id">
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                  <td class="px-3 py-2" x-text="txn.user_id"></td>
                  <td class="px-3 py-2" x-text="txn.type"></td>
                  <td class="px-3 py-2" x-text="txn.amount"></td>
                  <td class="px-3 py-2" x-text="txn.currency"></td>
                </tr>
              </template>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </template>

    <!-- تب کاربران -->
    <template x-if="tab === 'users'">
      <div>
        <h2 class="text-lg font-semibold mb-4">کاربران تایید شده</h2>
        <input type="text" placeholder="جستجوی کاربران..." x-model="userSearch" class="mb-4 p-2 border rounded w-full" />
        <table class="w-full table-auto border-collapse">
          <thead class="bg-gray-100 dark:bg-gray-700">
            <tr>
              <th class="border px-2 py-3">نام</th>
              <th class="border px-2 py-3">نام خانوادگی</th>
              <th class="border px-2 py-3">شماره موبایل</th>
              <th class="border px-2 py-3">ایمیل</th>
              <th class="border px-2 py-3">تاریخ ثبت</th>
            </tr>
          </thead>
          <tbody>
            <template x-for="user in filteredUsers" :key="user.id">
              <tr class="text-sm text-center">
                <td class="border px-2 py-3" x-text="user.first_name"></td>
                <td class="border px-2 py-3" x-text="user.last_name"></td>
                <td class="border px-2 py-3" x-text="user.phone"></td>
                <td class="border px-2 py-3" x-text="user.email"></td>
                <td class="border px-2 py-3" x-text="user.created_at"></td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
    </template>

    <!-- تب تراکنش‌ها -->
    <template x-if="tab === 'transactions'">
      <div>
        <h2 class="text-lg font-semibold mb-4">تراکنش‌ها</h2>
        <input type="text" placeholder="جستجو در تراکنش‌ها..." class="mb-4 p-2 border rounded w-full" x-model="transactionSearch">
        <table class="w-full table-auto border-collapse">
          <thead class="bg-gray-100 dark:bg-gray-700">
            <tr>
              <th class="border px-2 py-3">کاربر</th>
              <th class="border px-2 py-3">نام</th>
              <th class="border px-2 py-3">نام خانوادگی</th>
              <th class="border px-2 py-3">نوع</th>
              <th class="border px-2 py-3">مقدار</th>
              <th class="border px-2 py-3">ارز</th>
              <th class="border px-2 py-3">وضعیت</th>
              <th class="border px-2 py-3">تاریخ</th>
            </tr>
          </thead>
          <tbody>
            <template x-for="tx in filteredTransactions" :key="tx.id">
              <tr class="text-sm text-center">
                <td class="border px-2 py-3" x-text="tx.user_id"></td>
                <td class="border px-2 py-3" x-text="tx.first_name"></td>
                <td class="border px-2 py-3" x-text="tx.last_name"></td>
                <td class="border px-2 py-3" x-text="tx.type"></td>
                <td class="border px-2 py-3" x-text="tx.amount"></td>
                <td class="border px-2 py-3" x-text="tx.currency"></td>
                <td class="border px-2 py-3" x-text="tx.status"></td>
                <td class="border px-2 py-3" x-text="tx.created_at"></td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
    </template>

    <!-- تب احراز هویت -->
    <template x-if="tab === 'kyc'">
      <div>
        <h2 class="text-lg font-semibold mb-4">درخواست‌های احراز هویت</h2>
        <input type="text" placeholder="جستجو در احراز هویت..." class="mb-4 p-2 border rounded w-full" x-model="kycSearch">
        <table class="w-full table-auto border-collapse">
          <thead class="bg-gray-100 dark:bg-gray-700">
            <tr>
              <th class="border px-2 py-1">نام</th>
              <th class="border px-2 py-1">نام خانوادگی</th>
              <th class="border px-2 py-1">کد ملی</th>
              <th class="border px-2 py-1">تولد</th>
              <th class="border px-2 py-1">کارت ملی</th>
              <th class="border px-2 py-1">سلفی</th>
              <th class="border px-2 py-1">عملیات</th>
            </tr>
          </thead>
          <tbody>
            <template x-for="item in filteredKyc" :key="item.id">
              <tr class="text-sm text-center">
                <td class="border px-2 py-1" x-text="item.first_name"></td>
                <td class="border px-2 py-1" x-text="item.last_name"></td>
                <td class="border px-2 py-1" x-text="item.national_code"></td>
                <td class="border px-2 py-1" x-text="item.birth_date"></td>
                <td class="border px-2 py-1">
                    <a :href="item.national_card_image" target="_blank">
                        <img :src="item.national_card_image" class="w-12 h-12 object-cover" />
                    </a>
                </td>
                <td class="border px-2 py-1">
                    <a :href="item.selfie_image" target="_blank">
                        <img :src="item.selfie_image" class="w-12 h-12 object-cover" />
                    </a>
                </td>
                <td class="border px-2 py-1 space-x-2 space-x-reverse">
                  <button @click="updateKycStatus(item.id, 'approved')" class="bg-green-500 text-white px-2 py-1 rounded">تأیید</button>
                  <button @click="updateKycStatus(item.id, 'rejected')" class="bg-red-500 text-white px-2 py-1 rounded">رد</button>
                </td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
    </template>

    <!-- تب تنظیمات -->
    <template x-if="tab === 'settings'">
      <div x-data="adminSettings()" x-init="init()" class="flex flex-wrap gap-6 justify-between items-start">

        <!-- فرم -->
        <div class="w-full lg:w-[49%] p-4 bg-white dark:bg-gray-800 rounded shadow min-h-[74vh]">
          <h2 class="flex items-center justify-between mb-4 text-lg font-semibold text-gray-800 dark:text-white">
            <span>تنظیمات حساب 
              <span class="mb-4 text-sm text-gray-600 dark:text-gray-300" x-text="admin.access === 'owner' ? 'مالک (Owner)' : 'مدیر (Admin)'"></span>
            </span>
            <div class="text-xs text-right text-gray-600 dark:text-gray-400 space-y-1">
              <p><span class="font-medium">آخرین ورود: </span> <span x-text="admin.last_login_at || '---'"></span></p>
            </div>
          </h2>

          <label class="block mb-2 text-sm text-gray-600 dark:text-gray-300">نام کاربری فعلی</label>
          <input type="text" x-model="username" readonly
                class="w-full mb-4 px-3 py-2 border rounded bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-white dark:border-gray-600">

          <label class="block mb-2 text-sm text-gray-600 dark:text-gray-300">نام کاربری جدید</label>
          <input type="text" x-model="newUsername"
                class="w-full mb-4 px-3 py-2 border rounded dark:bg-gray-700 dark:text-white dark:border-gray-600">

          <label class="block mb-2 text-sm text-gray-600 dark:text-gray-300">رمز عبور جدید</label>
          <input type="password" x-model="password"
                class="w-full mb-4 px-3 py-2 border rounded dark:bg-gray-700 dark:text-white dark:border-gray-600">

          <div class="items-center justify-between">
            <span x-text="message" :class="success ? 'text-green-600' : 'text-red-600'"></span>

            <button @click="updateAdmin"
                    class="mt-6 w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 transition-colors duration-300
                    text-white font-semibold py-3 rounded shadow-md flex items-center justify-center space-x-2
                    focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">ویرایش اطلاعات</button>
          </div>

          <!-- دکمه لاگ‌اوت -->
          <button
            @click="logout()"
            class="mt-6 w-full bg-red-600 hover:bg-red-700 active:bg-red-800 transition-colors duration-300
                  text-white font-semibold py-3 rounded shadow-md flex items-center justify-center space-x-2
                  focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2"
            type="button"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
            </svg>
            <span>خروج از حساب</span>
          </button>
        </div>

        <!-- جدول ادمین‌ها -->
        <div class="w-full lg:w-[49%] p-4 bg-white dark:bg-gray-800 rounded shadow min-h-[74vh]">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 border-b pb-2">لیست ادمین‌ها</h3>
          <div class="overflow-x-auto rounded shadow ring-1 ring-gray-200 dark:ring-gray-700">
            <table class="min-w-full text-sm text-left border-collapse">
              <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-white">
                <tr>
                  <th class="px-4 py-3 font-semibold">ID</th>
                  <th class="px-4 py-3 font-semibold">نام کاربری</th>
                  <th class="px-4 py-3 font-semibold">سطح دسترسی</th>
                  <th class="px-4 py-3 font-semibold">آخرین ورود</th>
                  <th class="px-4 py-3 font-semibold">IP</th>
                  <template x-if="admin.access === 'owner'">
                    <th class="px-4 py-3 font-semibold text-center">عملیات</th>
                  </template>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                <template x-for="item in adminsList" :key="item.id">
                  <template x-if="admin.access === 'owner' || item.access !== 'owner'">
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                      <td class="px-4 py-3" x-text="item.id"></td>
                      <td class="px-4 py-3" x-text="item.username"></td>
                      <td class="px-4 py-3 capitalize" x-text="item.access"></td>
                      <td class="px-4 py-3" x-text="item.last_login_at || '—'"></td>
                      <td class="px-4 py-3" x-text="item.last_login_ip || '—'"></td>
                      <template x-if="admin.access === 'owner'">
                        <td class="px-4 py-3 text-center">
                          <button @click="deleteAdmin(item.id)"
                                  class="text-red-600 hover:text-red-800 font-medium transition">
                            حذف
                          </button>
                        </td>
                      </template>
                    </tr>
                  </template>
                </template>
              </tbody>
            </table>
          </div>
        </div>

        <!-- فقط برای owner، فرم افزودن ادمین -->
        <template x-if="admin.access === 'owner'">
          <div class="w-full p-4 mt-2 bg-white dark:bg-gray-800 rounded shadow">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 border-b pb-2">افزودن ادمین جدید</h3>
            
            <div class="grid gap-4 md:grid-cols-3">
              <div>
                <label class="block mb-2 text-sm text-gray-600 dark:text-gray-300">نام کاربری</label>
                <input type="text" x-model="newAdmin.username"
                      class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:text-white dark:border-gray-600">
              </div>

              <div>
                <label class="block mb-2 text-sm text-gray-600 dark:text-gray-300">ایمیل</label>
                <input type="email" x-model="newAdmin.email"
                      class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:text-white dark:border-gray-600">
              </div>

              <div>
                <label class="block mb-2 text-sm text-gray-600 dark:text-gray-300">رمز عبور</label>
                <input type="password" x-model="newAdmin.password"
                      class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:text-white dark:border-gray-600">
              </div>
            </div>

            <div class="mt-6">
              <span x-text="addAdminMessage" :class="addAdminSuccess ? 'text-green-600' : 'text-red-600'"></span>

              <button @click="addAdmin"
                      class="mt-4 w-full bg-green-600 hover:bg-green-700 active:bg-green-800 transition-colors duration-300
                      text-white font-semibold py-3 rounded shadow-md flex items-center justify-center space-x-2
                      focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-offset-2">
                افزودن ادمین جدید
              </button>
            </div>
          </div>
        </template>
      </div>
    </template>
  </div>

  <script>
    function adminPanel() {
      return {
        tab: 'dashboard',
        users: [],
        transactions: [],
        kyc: [],
        admin: {}, // شامل username, last_login_at, last_login_ip
        username: '',
        newUsername: '',
        password: '',
        message: '',
        success: false,
        darkMode: false,
        adminsList: [],
        newAdmin: {
          username: '',
          email: '',
          password: ''
        },
        addAdminMessage: '',
        addAdminSuccess: false,
        widgets: {
          approvedUsers: 0,
          totalBuy: 0,
          totalSell: 0,
          pendingKyc: 0,
          totalTransactions: 0,
          totalDeposit: 0,
          totalWithdraw: 0,
          todayUsers: 0
        },
        recentUsers: [],
        recentTransactions: [],
        userSearch: '',
        transactionSearch: '',
        kycSearch: '',

        get tabClass() {
          return "px-4 py-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700";
        },
        get activeTab() {
          return "px-4 py-2 rounded bg-blue-500 text-white";
        },

        get filteredUsers() {
          return this.users.filter(u =>
            Object.values(u).some(val =>
              String(val).toLowerCase().includes(this.userSearch.toLowerCase())
            )
          );
        },
        get filteredTransactions() {
          return this.transactions.filter(tx =>
            Object.values(tx).some(val =>
              String(val).toLowerCase().includes(this.transactionSearch.toLowerCase())
            )
          );
        },
        get filteredKyc() {
          return this.kyc.filter(item =>
            Object.values(item).some(val =>
              String(val).toLowerCase().includes(this.kycSearch.toLowerCase())
            )
          );
        },

        toggleDarkMode() {
          this.darkMode = !this.darkMode;
          if (this.darkMode) {
            document.documentElement.classList.add('dark');
          } else {
            document.documentElement.classList.remove('dark');
          }
          localStorage.setItem('darkMode', this.darkMode);
        },

        fetchData() {
          fetch('get_users.php').then(res => res.json()).then(data => this.users = data);
          fetch('get_transactions.php').then(res => res.json()).then(data => this.transactions = data);
          fetch('get_kyc.php').then(res => res.json()).then(data => this.kyc = data);
          fetch('get_admin_info.php')
            .then(res => res.json())
            .then(data => {
              this.admin = data;
              this.username = data.username;
              this.newUsername = data.username;
            });
        },

        updateAdmin() {
          if (!this.newUsername || !this.password) {
            this.message = 'همه فیلدها الزامی است';
            this.success = false;
            return;
          }

          fetch('update_admin.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username: this.newUsername, password: this.password })
          })
          .then(res => res.json())
          .then(data => {
            this.message = data.message;
            this.success = data.success;
            if (data.success) {
              this.username = this.newUsername;
              this.password = '';
            }
          })
          .catch(() => {
            this.message = 'خطایی رخ داده است';
            this.success = false;
          });
        },

        logout() {
          fetch('log-admin/logout.php', { method: 'POST' })
            .then(() => {
              window.location.href = 'log-admin/admin-login.php';
            })
            .catch(() => {
              alert('خطا در خروج از حساب. لطفاً مجدداً تلاش کنید.');
            });
        },

        deleteAdmin(id) {
          if (confirm('آیا از حذف این ادمین مطمئن هستید؟')) {
            fetch('delete_admin.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ id })
            })
            .then(res => res.json())
            .then(() => this.fetchData());
          }
        },

        get dashboardWidgets() {
          return [
            { label: 'کاربران تأیید شده', animatedValue: this.widgets.approvedUsers },
            { label: 'خرید کل', animatedValue: this.widgets.totalBuy },
            { label: 'فروش کل', animatedValue: this.widgets.totalSell },
            { label: 'کاربران امروز', animatedValue: this.widgets.todayUsers },
            { label: 'تراکنش‌ها', animatedValue: this.widgets.totalTransactions },
            { label: 'درخواست‌های احراز هویت در انتظار', animatedValue: this.widgets.pendingKyc },
            { label: 'واریز کل', animatedValue: this.widgets.totalDeposit },
            { label: 'برداشت کل', animatedValue: this.widgets.totalWithdraw },
          ];
        },

        fetchDashboardStats() {
          fetch('get_dashboard_stats.php')
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                this.animateCount('approvedUsers', data.stats.approvedUsers);
                this.animateCount('totalBuy', data.stats.totalBuy);
                this.animateCount('totalSell', data.stats.totalSell);
                this.animateCount('pendingKyc', data.stats.pendingKyc);
                this.animateCount('totalTransactions', data.stats.totalTransactions);
                this.animateCount('totalDeposit', data.stats.totalDeposit);
                this.animateCount('totalWithdraw', data.stats.totalWithdraw);
                this.animateCount('todayUsers', data.stats.todayUsers);

                this.recentUsers = data.recentUsers;
                this.recentTransactions = data.recentTransactions;

                this.renderUserChart(data.userChart);
                this.renderTransactionChart(data.transactionChart);
              }
            });
        },

        animateCount(key, target) {
          const duration = 3000;
          const startTime = performance.now();

          const animate = (now) => {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            this.widgets[key] = Math.floor(progress * target);

            if (progress < 1) {
              requestAnimationFrame(animate);
            } else {
              this.widgets[key] = target;
            }
          };

          requestAnimationFrame(animate);
        },


        renderUserChart(data) {
          const ctx = document.getElementById('userChart').getContext('2d');
          new Chart(ctx, {
            type: 'line',
            data: {
              labels: data.labels,
              datasets: [{
                label: 'ثبت‌نام کاربران',
                data: data.values,
                backgroundColor: 'rgba(59,130,246,0.2)',
                borderColor: 'rgba(59,130,246,1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
              }]
            },
            options: {
              responsive: true,
              scales: {
                y: { beginAtZero: true }
              }
            }
          });
        },

        renderTransactionChart(data) {
          const ctx = document.getElementById('transactionChart').getContext('2d');
          new Chart(ctx, {
            type: 'bar',
            data: {
              labels: ['خرید', 'فروش', 'واریز', 'برداشت'],
              datasets: [{
                label: 'مقدار',
                data: [data.buy, data.sell, data.deposit, data.withdraw],
                backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444']
              }]
            },
            options: {
              responsive: true,
              scales: {
                y: { beginAtZero: true }
              }
            }
          });
        },

        addAdmin() {
          if (!this.newAdmin.username || !this.newAdmin.email || !this.newAdmin.password) {
            this.addAdminMessage = 'همه فیلدها الزامی است';
            this.addAdminSuccess = false;
            return;
          }

          fetch('add_admin.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(this.newAdmin)
          })
          .then(res => res.json())
          .then(data => {
            this.addAdminMessage = data.message;
            this.addAdminSuccess = data.success;

            if (data.success) {
              this.newAdmin.username = '';
              this.newAdmin.email = '';
              this.newAdmin.password = '';
              this.fetchData(); // آپدیت لیست ادمین‌ها
            }
          })
          .catch(() => {
            this.addAdminMessage = 'خطایی رخ داده است';
            this.addAdminSuccess = false;
          });
        },


        updateKycStatus(id, status) {
          fetch('update_kyc_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, status })
          })
          .then(res => res.json())
          .then(() => this.fetchData());
        },

      async fetchUsername() {
        const res = await fetch('get_admin_info.php');
        const data = await res.json();

        if (data.success) {
          this.username = data.username;
          this.admin.access = data.access;
          this.admin.last_login_ip = data.last_login_ip;
          this.admin.last_login_at = data.last_login_at;

          const adminsRes = await fetch('get_admins.php');
          const adminsData = await adminsRes.json();

          if (adminsData.success) {
            if (this.admin.access === 'admin') {
              this.adminsList = adminsData.admins.filter(a => a.access !== 'owner');
            } else {
              this.adminsList = adminsData.admins;
            }
          }
        }
      },

        init() {
          const storedMode = localStorage.getItem('darkMode');
          if (storedMode === 'true') {
            this.darkMode = true;
            document.documentElement.classList.add('dark');
          } else {
            this.darkMode = false;
            document.documentElement.classList.remove('dark');
          }
          this.fetchData();

          this.fetchUsername().then(() => {
            if (this.admin.access === 'owner') {
              this.fetchData();
            }
          });
          this.fetchDashboardStats();
        }
      }
    }

    document.addEventListener('alpine:init', () => {
      Alpine.data('adminPanel', adminPanel);
    });
  </script>
</body>
</html>
