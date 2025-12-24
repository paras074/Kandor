<?php



namespace App\Providers;

use App\Services\OpenAI;

use Illuminate\Support\ServiceProvider;



class AppServiceProvider extends ServiceProvider

{

    /**

     * Register any application services.

     *

     * @return void

     */

    public function register()

    {

        //
        
        
        // $this->app->bind(OpenAI::class, function ($app) {
        //     $apiKey = config('services.openai.api_key'); // Fetch API key from configuration
        //     return new OpenAI($apiKey);
        // });
        

    }



    /**

     * Bootstrap any application services.

     *

     * @return void

     */

    public function boot()

    {

        //

    }

}

