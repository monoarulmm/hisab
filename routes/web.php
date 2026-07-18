<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Middleware\Manager;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\NoticeController;




use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\StoreUserController;


Route::middleware(['auth'])->group(function () {
    // রেজিস্ট্রেশন পেজ
    Route::get('/store-user-reg', [StoreUserController::class, 'showRegistrationPage'])->name('store.user-reg');
    Route::post('/store/request-access', [StoreUserController::class, 'requestAccess'])->name('store.request-access');

    // নির্দিষ্ট স্টোর ড্যাশবোর্ড (পেন্ডিং রিকোয়েস্টসহ)
    Route::get('/store/dashboard/{store_id}', [StoreUserController::class, 'showStoreDashboard'])->name('store.dashboard');
    Route::put('/store/{store}/approve-member/{user}', [StoreUserController::class, 'approveMember'])
        ->name('store.approve-member')
        ->middleware('auth');

    Route::get('/my-stores', [StoreUserController::class, 'myStores'])->name('my.stores');

    // কোনো কার্ডে ক্লিক করলে ওই সুনির্দিষ্ট দোকানের ড্যাশবোর্ডে ঢোকার রাউট
    Route::get('/store/{store}/dashboard', [StoreUserController::class, 'enterStoreDashboard'])->name('store.single.dashboard');
});

Route::middleware(['auth', 'verified', AdminMiddleware::class])->group(function () {
    Route::delete('/admin/users/{id}', [DashboardController::class, 'destroy'])->name('admin.users.destroy');
});
Route::middleware(['auth'])->group(function () {

    // রিপোর্ট ইনডেক্স পেজ (যেখানে ৩টি কার্ড দেখা যাবে)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // ফাইনাল হিসাব শীট ডাউনলোড (PDF)
    Route::get('/reports/final-sheet/pdf/{id}', [ReportController::class, 'downloadFinalSheet'])->name('reports.final.pdf');
    // মিল হিস্টোরি রিপোর্ট ডাউনলোড (PDF)
    Route::get('/reports/meals/pdf/{id}', [ReportController::class, 'downloadMealReport'])->name('reports.meals.pdf');

    // খরচ বা বাজার লিস্ট রিপোর্ট ডাউনলোড (PDF)
    Route::get('/reports/expenses/pdf/{id}', [ReportController::class, 'downloadExpenseReport'])->name('reports.expenses.pdf');


    Route::get('/reports/download/pdf/{id}', [ReportController::class, 'downloadFinalSheetS'])->name('reports.final.pdf.S');
});

use App\Http\Controllers\MessController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\CalculationController;

Route::get('/', [DashboardController::class, 'index'])->name('home');

Route::post('/meal/update', [MealController::class, 'updateDailyMeal'])->name('meal.update');
Route::get('/meals', [MealController::class, 'myHistory'])->name('meal.history');
Route::get('/notices/{id}', [NoticeController::class, 'show'])->name('notices.show');

// ম্যানেজার এক্সেস প্রটেক্ট করার জন্য আপনি চাইলে এখানে 'manager' মিডলওয়্যার যোগ করতে পারেন
Route::prefix('manager')->name('manager.')->middleware(['auth', 'verified', Manager::class])->group(function () {

    // তারিখ অনুযায়ী মিলের লিস্ট দেখার রুট
    Route::get('/meals', [MealController::class, 'managerMealIndex'])->name('meals.index');

    // মিল আপডেট বা নতুন করে যোগ করার রুট
    Route::post('/meals/update', [MealController::class, 'updateManagerMeals'])->name('meals.update');
});




Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// মেস তৈরি ও জয়েন
Route::post('/mess/create', [MessController::class, 'createMess'])->name('mess.create');
Route::post('/mess/join', [MessController::class, 'joinMess'])->name('mess.join');

// মাস শুরু করা
Route::post('/start-new-month', [MessController::class, 'startNewMonth'])->name('mess.startMonth');

Route::middleware(['auth', 'verified', Manager::class])->group(function () {








    // manager
    // বাজার খরচ এন্ট্রি দেওয়ার রাউট
    Route::post('/expenses/store', [UserController::class, 'ex_store'])->name('expenses.store');
    Route::get('/expenses', [UserController::class, 'commonExpenses'])->name('expenses.common.index');
    Route::post('/expenses/common-store', [UserController::class, 'storeCommonExpense'])->name('expenses.common.store');
    Route::delete('/expenses/{id}', [UserController::class, 'destroy'])->name('expenses.destroy');

    Route::get('/member-details/{id}', [DashboardController::class, 'memberDetails'])->name('admin.member.details');


    Route::get('/manager/users', [UserController::class, 'index'])->name('manager.users');
    Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
    Route::post('/notices/store', [NoticeController::class, 'store'])->name('notices.store');
    Route::delete('/notices/{id}', [NoticeController::class, 'destroy'])->name('notices.destroy');

    // নতুন ইউজার তৈরির ফর্ম ও স্টোর রাউট
    Route::post('/manager/users/store', [UserController::class, 'storeUser'])->name('manager.users.store');
    Route::post('/manager/users/{id}/suspend', [UserController::class, 'suspend'])->name('manager.users.suspend');

    Route::get('/final-report/{sessionId}', [CalculationController::class, 'calculateFinalHishab'])->name('final.report');

    Route::post('/deposits/store', [UserController::class, 'd_store'])->name('deposits.store');


    Route::delete('/deposits/{id}', [UserController::class, 'destroyDeposit'])->name('deposits.destroy');
    Route::delete('/expenses/{id}', [UserController::class, 'destroyExpense'])->name('expenses.destroy');
    Route::delete('/meals/{id}', [UserController::class, 'destroyMeal'])->name('meals.destroy');
});

// ----Authentication-----Start------------------------//



Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetRequest']);
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetRequest'])->name('password.otp.resend');

// OTP রিসেট রাউটস
Route::get('password/otp-verify', function () {
    return view('auth.otp-verify');
})->name('password.otp.verify');
Route::post('password/otp-verify', [ForgotPasswordController::class, 'verifyOtp']);

Route::post('password/reset-new', [ForgotPasswordController::class, 'updatePassword'])->name('password.reset.new');

Route::get('/password-reset-form', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');

Route::get('password/reset/{token}', function ($token) {
    return view('auth.reset-form', ['token' => $token]);
})->name('password.reset');



Route::middleware(['auth'])->group(function () {
    // সেশন ম্যানেজমেন্ট রাউটস


    // ড্যাশবোর্ড বা সেশন লিস্ট দেখার জন্য
    Route::post('/session/create-upcoming', [SessionController::class, 'createUpcoming'])->name('session.create_upcoming');
    Route::post('/session/close/{id}', [SessionController::class, 'closeCurrent'])->name('session.close_current');
    Route::post('/session/activate/{id}', [SessionController::class, 'activateSession'])->name('session.activate');
    Route::delete('/session/delete/{id}', [SessionController::class, 'deleteSession'])->name('session.delete');



    Route::post('/session/start', [SessionController::class, 'startNewSession'])->name('session.start');
    Route::post('/session/close', [SessionController::class, 'closeSession'])->name('session.close');


    Route::get('/profile', [HomeController::class, 'edit'])->name('profile.edit');

    // প্রোফাইল ডাটা আপডেট করার জন্য
    Route::post('/profile/update', [HomeController::class, 'updateProfile'])->name('profile.update');
    Route::get('/expense-history', [HomeController::class, 'expenseHistory'])->name('member.expenses');
    Route::get('/expenses/{id}/details', [HomeController::class, 'expenseDetails'])->name('member.expenses.details');
    Route::get('/all-deposits', [HomeController::class, 'allDeposits'])->name('deposits.all');
});

// লগইন পেজ দেখার জন্য
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
// লগইন সাবমিট করার জন্য
Route::post('/login', [LoginController::class, 'login']);

// রেজিস্ট্রেশন প্রসেস (confirm password সহ)
use App\Http\Controllers\Auth\RegistrationController;

// রেজিস্ট্রেশন ফরম দেখানোর জন্য
Route::get('/join-now', [RegistrationController::class, 'index'])->name('register');

// ডাটা সেভ করার জন্য
Route::post('/custom-register', [RegistrationController::class, 'customRegister']);


// প্রোটেক্টেড রাউটস (লগইন ছাড়া ঢোকা যাবে না)
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});


// ----Authentication-----End------------------------//


Route::get('/quick-note', function () {
    return view('content.notes.manual_note');
})->name('quick.note');
Route::get('/calculator', function () {
    return view('content.calculator');
})->name('quick.calculator');
Route::get('/calendar', function () {
    return view('content.calander');
})->name('quick.calander');

use App\Http\Controllers\StoreController;


// ১. এই রাউট দুটি এখন লগইন ছাড়াও অ্যাক্সেস করা যাবে
Route::get('/store/create', [StoreController::class, 'create'])->name('store.create');
Route::post('/store/store', [StoreController::class, 'store'])->name('store.store');

// ২. বাকি রাউটগুলো শুধু লগইন করা ইউজারদের জন্য সুরক্ষিত থাকবে
Route::middleware(['auth'])->group(function () {
    Route::get('/stores', [StoreController::class, 'index'])->name('store.index');

    // POS/ইনভয়েস সিস্টেম (নির্দিষ্ট স্টোরের জন্য)
    Route::get('/pos/create/{store_id}', [StoreController::class, 'invoice_create'])->name('pos.create');
    Route::post('/pos/store', [StoreController::class, 'invoice_store'])->name('pos.store');
    Route::get('/pos/invoice/{id}', [StoreController::class, 'showInvoice'])->name('pos.invoice');
    Route::get('/store/{store_id}/history', [StoreController::class, 'history'])->name('pos.history');
    Route::get('/transactions/export', [StoreController::class, 'exportTransactions'])->name('transactions.export');
    Route::get('/pos/invoice/download/{id}', [StoreController::class, 'downloadInvoice'])->name('pos.invoice.download');
});
