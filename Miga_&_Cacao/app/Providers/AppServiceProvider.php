<?php

namespace App\Providers;

use App\Livewire\Account\AddressBook;
use App\Livewire\Admin\PaymentMethodsManager;
use App\Livewire\Admin\StoreAddressForm;
use App\Livewire\Cart\CartIndicator;
use App\Livewire\Cart\CartPage;
use App\Livewire\Cart\CheckoutForm;
use App\Livewire\Cart\ProductPurchase;
use App\Livewire\Profile\UpdateProfileInformationForm;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Kaizerenrique\Consultabcv\Consultabcv;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(Consultabcv::class, fn () => new Consultabcv(
            url: (string) config('bcv.url', 'https://bcv.org.ve/'),
            verifySsl: (bool) config('bcv.verify_ssl', false),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Livewire::component('profile.update-profile-information-form', UpdateProfileInformationForm::class);
        Livewire::component('admin.store-address-form', StoreAddressForm::class);
        Livewire::component('admin.payment-methods-manager', PaymentMethodsManager::class);
        Livewire::component('cart.cart-indicator', CartIndicator::class);
        Livewire::component('cart.cart-page', CartPage::class);
        Livewire::component('cart.product-purchase', ProductPurchase::class);
        Livewire::component('cart.checkout-form', CheckoutForm::class);
        Livewire::component('account.address-book', AddressBook::class);

        View::composer('components.landing.footer', function ($view): void {
            $view->with('footerCategories', Category::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->take(4)
                ->get());
        });
    }
}
