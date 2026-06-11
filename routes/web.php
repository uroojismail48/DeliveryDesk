<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\CourierLoginController;
use App\Http\Controllers\Auth\CourierRegisterController;
 use App\Http\Controllers\Admin\BranchController as AdminBranchController;

use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\InvoiceController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\NotificationController;
 use App\Http\Controllers\BranchController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\User\ParcelController;
use App\Http\Controllers\Admin\ParcelController as AdminParcelController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\RiderController as AdminRiderController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
 use App\Http\Controllers\Agent\AgentController; 
 use App\Http\Controllers\Admin\OtherController; 

use App\Http\Controllers\RiderController;
use App\Http\Controllers\RiderApplicationController;




Route::get('/work',  [OtherController::class, 'create']);

Route::get('/', function () {
    return view('user.head_foot');
});



Route::get('/agent/payments', [AgentController::class, 'payments'])
    ->name('agent.payments');
Route::get('/agent/dashboard', [AgentController::class, 'dashboard'])
    ->name('agent.dashboard');

Route::get('/agent/dashboard/{status}', [AgentController::class, 'dashboard'])
    ->name('agent.dashboard.status');
Route::get('/admin/payments', [PaymentController::class, 'index']);
Route::get('/admin/agents', [AdminController::class, 'agents'])
    ->name('admin.agents');
   Route::post('/admin/agent/store',[AgentController::class,'storeAgent'])
    ->name('admin.agent.store');
Route::get('/admin/agent/customers/{id}',[AdminController::class,'agentCustomers'])->name('admin.agent.customers');

Route::get('/admin/agent/edit/{id}',[AdminController::class,'editAgent'])->name('admin.agent.edit');

Route::delete('/admin/agent/delete/{id}',[AdminController::class,'deleteAgent'])->name('admin.agent.delete');
Route::get('/admin/agent/delete/{id}',[AdminController::class,'deleteAgent'])->name('admin.agent.delete');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');
Route::get('/agent/parcels', [AgentController::class, 'parcels'])
    ->name('agent.parcels');

Route::get('/agent/parcel/{id}', [AgentController::class, 'show'])
    ->name('agent.parcel.show');

Route::get('/agent/parcel/{id}/excel', [AgentController::class, 'excel'])
    ->name('agent.parcel.excel');
 Route::get('/agent/customers', [AgentController::class, 'customers'])
    ->name('agent.customers');

Route::get('/agent/customer/{id}', [AgentController::class, 'customerDetails'])
    ->name('agent.customer.details');

Route::get('/customer/{id}/excel',
    [AgentController::class, 'customerExcel'])
    ->name('agent.customer.excel');




    Route::get('/agent/riders',
    [AgentController::class, 'riders'])
    ->name('agent.riders');
    Route::get('/agent/rider/{id}/assign',
    [AgentController::class, 'assignParcel'])
    ->name('agent.rider.assign');

Route::post('/agent/rider/{id}/assign',
    [AgentController::class, 'storeAssignParcel'])
    ->name('agent.rider.assign.store');

Route::get('/admin/riders', [AdminRiderController::class, 'riders'])
    ->name('admin.riders');

Route::get('/admin/rider/details/{id}', [AdminRiderController::class, 'details'])
    ->name('admin.rider.details');

Route::get('/admin/rider/assign/{id}', [AdminRiderController::class, 'assign'])
    ->name('admin.rider.assign');

Route::post('/admin/rider/assign/store', [AdminRiderController::class, 'assignStore'])
    ->name('agent.assign-parcel');

Route::get('/admin/rider/salary/{id}', [AdminRiderController::class, 'salary'])
    ->name('admin.rider.salary');




Route::get('/admin/customers', [CustomerController::class, 'customers'])
    ->name('admin.customers');
Route::get('/admin/customer/details/{id}',
    [CustomerController::class, 'details'])
    ->name('admin.customer.details');

Route::get('/admin/customer/history/{id}',
    [CustomerController::class, 'history'])
    ->name('admin.customer.history');
Route::get('/admin/parcels', [AdminParcelController::class, 'paracels'])
    ->name('admin.parcels');

Route::get('/admin/parcels/edit/{id}', [AdminParcelController::class, 'edit'])
    ->name('admin.parcels.edit');

Route::put('/admin/parcels/{id}', [AdminParcelController::class, 'update'])
    ->name('admin.parcels.update');


Route::get('/admin/payments', [AdminPaymentController::class, 'index']);

 Route::get('/rider/apply', [RiderController::class, 'create'])
    ->name('rider.apply');

Route::get('/track', [ParcelController::class, 'track'])->name('parcel.track');



Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
Route::get('/branches/{branch}', [BranchController::class, 'show'])->name('branches.show');
Route::post('/contact/send', [ContactController::class, 'send'])
    ->name('contact.send');

Route::middleware('guest')->group(function () {
    Route::get('/login',            [CourierLoginController::class, 'showForm'])->name('login');
    Route::post('/login',           [CourierLoginController::class, 'login']);
    Route::get('/register',         [CourierRegisterController::class, 'showForm'])->name('register');
    Route::post('/register',        [CourierRegisterController::class, 'register']);
});
Route::post('/logout', [CourierLoginController::class, 'logout'])->name('logout')->middleware('auth');// ══════════════════════════════════════════════════════════════════

Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
 
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
 
      Route::prefix('parcels')->name('parcels.')->group(function () {
        Route::get('/',              [ParcelController::class, 'index'])->name('index');    // Delivery history
        Route::get('/book',          [ParcelController::class, 'create'])->name('create');  // Booking form
        Route::post('/',             [ParcelController::class, 'store'])->name('store');    // Submit booking
        Route::get('/{parcel}',      [ParcelController::class, 'show'])->name('show');      // Parcel detail
        Route::post('/{parcel}/cancel', [ParcelController::class, 'cancel'])->name('cancel'); // Cancel
    });
 
      Route::post('/calculate-charges', [ParcelController::class, 'calculateCharges'])->name('calculate.charges');
 
     Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/{parcel}',          [PaymentController::class, 'show'])->name('show');
        Route::post('/{parcel}/cod',     [PaymentController::class, 'confirmCod'])->name('cod');
        Route::get('/{parcel}/success',  [PaymentController::class, 'onlineSuccess'])->name('success');
        Route::get('/{parcel}/failed',   [PaymentController::class, 'onlineFailed'])->name('failed');
    });
 
    Route::prefix('invoices')->name('invoices.')->group(function () {
        Route::get('/{parcel}',          [InvoiceController::class, 'show'])->name('show');
        Route::get('/{parcel}/download', [InvoiceController::class, 'download'])->name('download');
    });
 
     Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/',                       [NotificationController::class, 'index'])->name('index');
        Route::post('/mark-all-read',         [NotificationController::class, 'markAllRead'])->name('markAllRead');
        Route::post('/{notification}/read',   [NotificationController::class, 'markRead'])->name('markRead');
   Route::get('/recent', [NotificationController::class, 'recent'])
    ->name('recent');
        });
 
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/',                 [ProfileController::class, 'show'])->name('show');
        Route::put('/',                 [ProfileController::class, 'update'])->name('update');
        Route::put('/change-password',  [ProfileController::class, 'changePassword'])->name('password');
    });
});
Route::get('/become-a-rider',  [RiderApplicationController::class, 'apply'])->name('rider.apply');


Route::post('/become-a-rider', [RiderApplicationController::class, 'store'])->name('rider.store');

Route::get('/agent/dashboard', [AgentController::class, 'dashboard'])
    ->name('agent.dashboard');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/branches', [AdminBranchController::class, 'index'])
        ->name('branches.index');

    Route::get('/branches/create', [AdminBranchController::class, 'create'])
        ->name('branches.create');

    Route::post('/branches', [AdminBranchController::class, 'store'])
        ->name('branches.store');

    Route::get('/branches/{branch}/edit', [AdminBranchController::class, 'edit'])
        ->name('branches.edit');

    Route::put('/branches/{branch}', [AdminBranchController::class, 'update'])
        ->name('branches.update');

    Route::delete('/branches/{branch}', [AdminBranchController::class, 'destroy'])
        ->name('branches.destroy');
});
Route::get('/admin/parcels',           [AdminParcelController::class, 'paracels'])->name('admin.parcels');
Route::get('/admin/parcels/edit/{id}', [AdminParcelController::class, 'edit'])->name('admin.parcels.edit');
Route::put('/admin/parcels/{id}',      [AdminParcelController::class, 'update'])->name('admin.parcels.update');


