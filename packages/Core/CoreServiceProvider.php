<?php

namespace Czone\Core;

use Carbon\Carbon;
use Collective\Html\FormBuilder;
use Collective\Html\HtmlBuilder;
use Czone\Core\Addresses\AddressesServiceProvider;
use Czone\Core\Admin\AdminServiceProvider;
use Czone\Core\Api\Classes\BootstrapForm;
use Czone\Core\Api\Classes\PDFHelper;
use Czone\Core\Api\Events\DayStartedEvent;
use Czone\Core\Api\Middleware\PdfMiddleware;
use Czone\Core\Comments\CommentServiceProvider;
use Czone\Core\Contact\ContactServiceProvider;
use Czone\Core\Contact\ContactSubmissionsServiceProvider;
use Czone\Core\Countries\CountriesServiceProvider;
use Czone\Core\Crud\CrudServiceProvider;
use Czone\Core\Api\Exceptions\Handler;
use Czone\Core\Authorization\AuthorizationServiceProvider;
use Czone\Core\Masters\MastersServiceProvider;
use Czone\Core\Tickets\TicketsServiceProvider;
use Czone\ECommerce\Customers\CustomerServiceProvider;
use Czone\Core\Generator\GeneratorServiceProvider;
use Czone\Core\Loggable\LoggableServiceProvider;
use Czone\Core\Media\MediaServiceProvider;
use Czone\Core\Newsletters\NewslettersServiceProvider;
use Czone\Core\Notifications\NotificationServiceProvider;
use Czone\Core\Registrations\RegistrationsServiceProvider;
use Czone\Core\Roles\RolesServiceProvider;
use Czone\Core\Settings\SettingServiceProvider;
use Czone\Core\Settings\SettingsServiceProvider;
use Czone\Core\Tags\TagsServiceProvider;
use Czone\Core\Tasks\TaskServiceProvider;
use Czone\Core\TokenAuth\TokenAuthServiceProvider;
use Czone\Core\Users\Models\User;
use Czone\Core\Users\UsersServiceProvider;
use Czone\Core\Watches\WatchServiceProvider;
use Czone\Subscriptions\SubscriptionServiceProvider;
use Czone\Core\ValidationTokens\ValidationTokenServiceProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\ServiceProvider;
use SebastianBergmann\Environment\Console;

class CoreServiceProvider extends ServiceProvider
{

    protected $pushSections = [];

    protected $pushExpression = '';

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        require __DIR__.'/helpers.php';
        $this->loadRoutesFrom(__DIR__.'/routes.php');

        $this->app->register(AddressesServiceProvider::class);
        $this->app->register(AdminServiceProvider::class);
        $this->app->register(CrudServiceProvider::class);
        $this->app->register(AuthorizationServiceProvider::class);
        $this->app->register(MediaServiceProvider::class);
        $this->app->register(NotificationServiceProvider::class);
        $this->app->register(UsersServiceProvider::class);
        $this->app->register(ValidationTokenServiceProvider::class);
        $this->app->register(WatchServiceProvider::class);
        $this->app->register(NewslettersServiceProvider::class);
        $this->app->register(LoggableServiceProvider::class);
        $this->app->register(SettingsServiceProvider::class);
	    $this->app->register(ContactServiceProvider::class);
	    $this->app->register(TaskServiceProvider::class);
	    $this->app->register(TagsServiceProvider::class);
	    $this->app->register(RolesServiceProvider::class);
	    $this->app->register(RegistrationsServiceProvider::class);
	    $this->app->register(RegistrationsServiceProvider::class);
        $this->app->register(GeneratorServiceProvider::class);
        $this->app->register(CountriesServiceProvider::class);
	    //$this->app->register(TicketsServiceProvider::class);
	    //$this->app->register(CommentServiceProvider::class);
	    $this->app->register(MastersServiceProvider::class);

        $this->app->singleton( \Illuminate\Contracts\Debug\ExceptionHandler::class, Handler::class );

	    \Response::macro('attachment', function ($content, $type, $name) {

		    $headers = [
			    'Content-type'        => $type,
			    'Content-Disposition' => 'attachment; filename="'.$name.'"',
		    ];

		    return \Response::make($content, 200, $headers);

	    });

        \Blade::directive('date', function ($expression) {
            return "<?php echo \Carbon\Carbon::parse($expression)->format(config('app.date_format', 'Y-m-d H:i:s')); ?>";
        });

        \Blade::directive('singlePush', function ($expression) {
            $this->pushExpression = $expression;
            // Strip Open and Close Parenthesis
            $expression = substr(substr($expression, 0, -1), 1);

            // Split variable and its value
            list($section, $name) = explode('\',', $expression, 2);

            $name = substr(trim($name), 1);

                $output = '<?php 
                if(!isset($GLOBALS[\''.$section.'_'.$name.'\'])){
                $__env->startPush(\''.$section.'\'); 
                }else{
                $__env->startPush(\'discard\'); 
                }
                ?>';
                return $output;


        });

        \Blade::directive('endSinglePush', function () {
            $expression = $this->pushExpression;
            // Strip Open and Close Parenthesis
            $expression = substr(substr($expression, 0, -1), 1);

            // Split variable and its value
            list($section, $name) = explode('\',', $expression, 2);

            $name = substr(trim($name), 1);

                $output = '<?php 
                if(!isset($GLOBALS[\''.$section.'_'.$name.'\'])){
                $GLOBALS[\''.$section.'_'.$name.'\'] = true;
                }
                $__env->stopPush(); 
                ?>';
            return $output;

        });

        \Response::macro('pdf', function ($content, $name = 'file.pdf', $inline = 1) {

            $headers = [
                'Content-type'        => 'application/pdf',
                'Content-Disposition' => ($inline?'inline':'attachment').'; filename="'.$name.'"',
            ];

            $pdf = PDFHelper::fromHtmlToPDF($content, $name);
            return \Response::make($pdf, 200, $headers);

        });


	    FormBuilder::macro('month', function($name, $value = null, $options = [])
        {
            return $this->input('month', $name, $value, $options);
        });


        \App::booted(function () {
            $schedule = app(Schedule::class);
            $schedule->call(function (){
                \Event::fire(new DayStartedEvent(Carbon::now()));
            })
                //->timezone(config('app.timezone'))
                ->dailyAt('1:00')
                ;


        });

        \Schema::defaultStringLength(191);

        $this->app['router']->aliasMiddleware('pdf', PdfMiddleware::class);

    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

        $this->app->singleton('extended_bootstrap_form', function($app) {
            return new BootstrapForm($app['html'], $app['form'], $app['config']);
        });
    }
}
