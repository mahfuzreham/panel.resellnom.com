<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\Admin\PaymentReviewController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ClientPortalAdminController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\CompanySettingsController;
use App\Http\Controllers\Admin\EmailMarketingController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\ServerController;
use App\Http\Controllers\Admin\ServerGroupController;
use App\Http\Controllers\Admin\ApiProviderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientPortalController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShurjoPayController;
use Illuminate\Support\Facades\Route;

Route::get('/install', [InstallerController::class, 'index'])->name('install.index');
Route::post('/install', [InstallerController::class, 'install'])->middleware('throttle:3,10')->name('install.run');

Route::get('/', DashboardController::class)->middleware('auth')->name('dashboard');
Route::middleware('auth')->group(function (): void {
    Route::get('/client/services', [ClientPortalController::class, 'services'])->name('client.services.index');
    Route::get('/client/invoices', [ClientPortalController::class, 'invoices'])->name('client.invoices.index');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,10');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/email/unsubscribe/{token}', [\App\Http\Controllers\Admin\EmailMarketingController::class, 'unsubscribe'])->name('email.unsubscribe');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function (): void {
    Route::get('/settings/company', [CompanySettingsController::class, 'index'])->name('settings.company');
    Route::post('/settings/company', [CompanySettingsController::class, 'update'])->name('settings.company.update');
    Route::post('/settings/company/test-mail', [CompanySettingsController::class, 'testMail'])->name('settings.company.test-mail');
    Route::get('/email-marketing', [EmailMarketingController::class, 'index'])->name('email-marketing.index');
    Route::post('/email-marketing', [EmailMarketingController::class, 'store'])->name('email-marketing.store');
    Route::post('/email-marketing/{campaign}/test', [EmailMarketingController::class, 'test'])->name('email-marketing.test');
    Route::post('/email-marketing/{campaign}/send', [EmailMarketingController::class, 'send'])->name('email-marketing.send');
    Route::get('/currencies', [CurrencyController::class, 'index'])->name('currencies.index');
    Route::post('/currencies', [CurrencyController::class, 'update'])->name('currencies.update');
    Route::get('/orders', [OperationsController::class, 'orders'])->name('orders.index');
    Route::get('/invoices', [OperationsController::class, 'invoices'])->name('invoices.index');
    Route::get('/transactions', [OperationsController::class, 'transactions'])->name('transactions.index');
    Route::get('/services', [OperationsController::class, 'services'])->name('services.index');
    Route::get('/reports', [OperationsController::class, 'reports'])->name('reports.index');
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::post('/clients/{client}/status', [ClientController::class, 'updateStatus'])->name('clients.status');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/payments', [PaymentReviewController::class, 'index'])->name('payments.index');
    Route::get('/payments/{submission}/proof', [PaymentReviewController::class, 'downloadProof'])->name('payments.proof');
    Route::post('/payments/{submission}/review', [PaymentReviewController::class, 'review'])->name('payments.review');
    Route::get('/api-providers', [ApiProviderController::class, 'index'])->name('api-providers.index');
    Route::post('/api-providers', [ApiProviderController::class, 'store'])->name('api-providers.store');
    Route::post('/api-providers/{apiProvider}/test', [ApiProviderController::class, 'test'])->name('api-providers.test');
    Route::post('/api-providers/{apiProvider}/toggle', [ApiProviderController::class, 'toggle'])->name('api-providers.toggle');
    Route::delete('/api-providers/{apiProvider}', [ApiProviderController::class, 'destroy'])->name('api-providers.destroy');
    Route::get('/servers', [ServerController::class, 'index'])->name('servers.index');
    Route::get('/server-groups', [ServerGroupController::class, 'index'])->name('server-groups.index');
    Route::post('/server-groups', [ServerGroupController::class, 'store'])->name('server-groups.store');
    Route::put('/server-groups/{serverGroup}', [ServerGroupController::class, 'update'])->name('server-groups.update');
    Route::delete('/server-groups/{serverGroup}', [ServerGroupController::class, 'destroy'])->name('server-groups.destroy');
    Route::post('/servers', [ServerController::class, 'store'])->name('servers.store');
    Route::get('/servers/{server}/edit', [ServerController::class, 'edit'])->name('servers.edit');
    Route::put('/servers/{server}', [ServerController::class, 'update'])->name('servers.update');
    Route::post('/servers/{server}/test', [ServerController::class, 'test'])->name('servers.test');
    Route::post('/servers/{server}/toggle', [ServerController::class, 'toggle'])->name('servers.toggle');
    Route::delete('/servers/{server}', [ServerController::class, 'destroy'])->name('servers.destroy');
    Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('payment-methods.index');
    Route::post('/payment-methods', [PaymentMethodController::class, 'store'])->name('payment-methods.store');
    Route::post('/payment-methods/{paymentMethod}/toggle', [PaymentMethodController::class, 'toggle'])->name('payment-methods.toggle');
});

\nRoute::middleware('auth')->prefix('client')->name('client.')->group(function (): void {
 Route::get('/domains',[ClientPortalController::class,'domains'])->name('domains.index');
 Route::post('/domains',[ClientPortalController::class,'addDomain'])->name('domains.store');
 Route::put('/domains/{domain}',[ClientPortalController::class,'updateDomain'])->name('domains.update');
 Route::get('/tickets',[ClientPortalController::class,'tickets'])->name('tickets.index');
 Route::get('/tickets/create',[ClientPortalController::class,'newTicket'])->name('tickets.create');
 Route::post('/tickets',[ClientPortalController::class,'createTicket'])->name('tickets.store');
 Route::get('/tickets/{ticket}',[ClientPortalController::class,'showTicket'])->name('tickets.show');
 Route::post('/tickets/{ticket}/reply',[ClientPortalController::class,'replyTicket'])->name('tickets.reply');
 Route::get('/affiliate',[ClientPortalController::class,'affiliate'])->name('affiliate');
 Route::post('/affiliate/join',[ClientPortalController::class,'joinAffiliate'])->name('affiliate.join');
 Route::get('/wallet',[ClientPortalController::class,'wallet'])->name('wallet');
 Route::post('/wallet/deposit',[ClientPortalController::class,'deposit'])->name('wallet.deposit');\n Route::post('/wallet/pay/{invoice}',[ClientPortalController::class,'payInvoice'])->name('wallet.pay');
 Route::get('/services',[ClientPortalController::class,'services'])->name('services.index');
 Route::get('/invoices',[ClientPortalController::class,'invoices'])->name('invoices.index');
});
Route::prefix('admin/portal')->name('admin.portal.')->middleware('auth')->group(function (): void {
 Route::get('/tickets',[ClientPortalAdminController::class,'tickets'])->name('tickets');
 Route::post('/tickets/{ticket}/reply',[ClientPortalAdminController::class,'reply'])->name('tickets.reply');
 Route::get('/deposits',[ClientPortalAdminController::class,'deposits'])->name('deposits');
 Route::post('/deposits/{deposit}/review',[ClientPortalAdminController::class,'reviewDeposit'])->name('deposits.review');
 Route::get('/affiliates',[ClientPortalAdminController::class,'affiliates'])->name('affiliates');
 Route::post('/affiliates/{affiliate}/status',[ClientPortalAdminController::class,'affiliateStatus'])->name('affiliates.status');
 Route::get('/commissions',[ClientPortalAdminController::class,'commissions'])->name('commissions');
 Route::post('/commissions/{commission}/approve',[ClientPortalAdminController::class,'approveCommission'])->name('commissions.approve');\n Route::post('/commissions/{commission}/pay',[ClientPortalAdminController::class,'payCommission'])->name('commissions.pay');
});
\nRoute::middleware('auth')->prefix('client')->name('client.')->group(function (): void {
 Route::get('/domains',[ClientPortalController::class,'domains'])->name('domains.index');
 Route::post('/domains',[ClientPortalController::class,'addDomain'])->name('domains.store');
 Route::put('/domains/{domain}',[ClientPortalController::class,'updateDomain'])->name('domains.update');
 Route::get('/tickets',[ClientPortalController::class,'tickets'])->name('tickets.index');
 Route::get('/tickets/create',[ClientPortalController::class,'newTicket'])->name('tickets.create');
 Route::post('/tickets',[ClientPortalController::class,'createTicket'])->name('tickets.store');
 Route::get('/tickets/{ticket}',[ClientPortalController::class,'showTicket'])->name('tickets.show');
 Route::post('/tickets/{ticket}/reply',[ClientPortalController::class,'replyTicket'])->name('tickets.reply');
 Route::get('/affiliate',[ClientPortalController::class,'affiliate'])->name('affiliate');
 Route::post('/affiliate/join',[ClientPortalController::class,'joinAffiliate'])->name('affiliate.join');
 Route::get('/wallet',[ClientPortalController::class,'wallet'])->name('wallet');
 Route::post('/wallet/deposit',[ClientPortalController::class,'deposit'])->name('wallet.deposit');
 Route::get('/services',[ClientPortalController::class,'services'])->name('services.index');
 Route::get('/invoices',[ClientPortalController::class,'invoices'])->name('invoices.index');
});
Route::prefix('admin/portal')->name('admin.portal.')->middleware('auth')->group(function (): void {
 Route::get('/tickets',[ClientPortalAdminController::class,'tickets'])->name('tickets');
 Route::post('/tickets/{ticket}/reply',[ClientPortalAdminController::class,'reply'])->name('tickets.reply');
 Route::get('/deposits',[ClientPortalAdminController::class,'deposits'])->name('deposits');
 Route::post('/deposits/{deposit}/review',[ClientPortalAdminController::class,'reviewDeposit'])->name('deposits.review');
 Route::get('/affiliates',[ClientPortalAdminController::class,'affiliates'])->name('affiliates');
 Route::post('/affiliates/{affiliate}/status',[ClientPortalAdminController::class,'affiliateStatus'])->name('affiliates.status');
 Route::get('/commissions',[ClientPortalAdminController::class,'commissions'])->name('commissions');
 Route::post('/commissions/{commission}/pay',[ClientPortalAdminController::class,'payCommission'])->name('commissions.pay');
});

Route::get('/payments/shurjopay/return', [ShurjoPayController::class, 'callback'])->name('payments.shurjopay.callback');
Route::post('/payments/shurjopay/ipn', [ShurjoPayController::class, 'ipn'])->name('payments.shurjopay.ipn');

Route::middleware('auth')->group(function (): void {
    Route::get('/products/{product}/order', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/products/{product}/order', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/invoices/{invoice}/pay', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/invoices/{invoice}/pay', [PaymentController::class, 'store'])->name('payments.store');
    Route::post('/invoices/{invoice}/shurjopay/{paymentMethod}', [ShurjoPayController::class, 'checkout'])->name('payments.shurjopay.checkout');
});
