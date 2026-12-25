<?php

namespace App\Providers;

use App\Livewire\Admin\PaymentMethodsManager;
use App\Livewire\Admin\StoreAddressForm;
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
