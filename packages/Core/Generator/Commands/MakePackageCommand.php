<?php

namespace Czone\Core\Generator\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakePackageCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     *
     * Ex. php artisan make:package --path=mystery/Categories --namespace=Mystery\\Categories --table=categories
     * php artisan make:package --path=mystery/Clients --namespace=Mystery\\Clients --table=clients --type=user
     */
    protected $signature = 'make:package {--path=} {--namespace=} {--table=} {--type=default}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        $path = $this->option('path');
        $this->info('Path:'.$path);


        $destinationDir = base_path('packages/'.$path);




        $parts = explode('/', $this->option('path'));
        $packageName = end($parts);
        if(!$packageName){
            $this->error('Package name not found!');
        }else{
            $this->info('Package name:'.$packageName);
        }
        $replacements = [
            'DummyNamespace' => $this->option('namespace'),
            'DummyTableName' => $this->option('table'),
            'DummyPluralClassName' => Str::studly($this->option('table')),
            'DummyClassName' => Str::studly(Str::singular($this->option('table'))),
            'DummyPluralVariableName' => Str::camel($this->option('table')),
            'DummyVariableName' => Str::camel(Str::singular($this->option('table'))),
            'DUMMYTABLENAME' => strtoupper($this->option('table')),
            'DummyControllerClass' => Str::studly($this->option('table')).'Controller',
            'DummyPolicyClass' => Str::studly(Str::singular($this->option('table'))).'Policy',
            'DummyModelClass' => Str::studly(Str::singular($this->option('table'))),
            'DummyConstantsClass' => Str::studly($packageName).'Constants',
            'DummyServiceProviderClass' => Str::studly($packageName).'ServiceProvider',
            'DummyNotificationSubscriberClass' => Str::studly(Str::singular($this->option('table'))).'NotificationSubscriber',
            'DummySubscriberClass' => Str::studly(Str::singular($this->option('table'))).'Subscriber',
            'Y_m_d_his' => date('Y_m_d_his'),
            '.stub' => '.php'

        ];

        if($this->option('type') == 'user'){
            $replacements = array_merge($replacements, [
                'DummyUserType' => Str::singular($this->option('table'))
            ]);
            $sourceDir = __DIR__.'/../UserPackage';
        }else{
            $sourceDir = __DIR__.'/../Package';
        }

        $files = \File::allFiles($sourceDir);

        foreach ($files as $file){
            $string = $this->replacePlaceholders($file->getContents(), $replacements);
            $destination = $this->replacePlaceholders($destinationDir.'/'.$file->getRelativePathname(), $replacements);
            $destinationParts = explode('/', $destination);
            array_pop($destinationParts);
            $directory = implode('/', $destinationParts);
            $this->info($directory);
            if(!\File::isDirectory($directory)){
                \File::makeDirectory($directory, 0755, true, true);
            }
            \File::put($destination, $string);
        }
    }

    protected function replacePlaceholders($subject, $replacements){

        $pattern = str_replace('.', '\.', implode('|', array_keys($replacements)));
        return preg_replace_callback('/'.$pattern.'/', function ($matches) use ($replacements) {
            foreach ($matches as $key => $value) {
                return $replacements[$value];
            }
        }, $subject);
    }
}
