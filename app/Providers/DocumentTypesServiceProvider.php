<?php

namespace App\Providers;

use App\Helpers\TypesDocumentsPrinting;

use illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;

class DocumentTypesServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('document', function(){
            return new TypesDocumentsPrinting();
        });
    }
}
