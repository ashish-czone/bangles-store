<?php

namespace Czone\Core\Generator;

use Czone\Core\Generator\Api\Schema;
use Czone\Core\Generator\Api\Type;
use Czone\Core\Generator\Commands\MakePackageCommand;
use Illuminate\Support\ServiceProvider;

class GeneratorServiceProvider extends ServiceProvider
{

    public function boot(){
        $schema = new Schema();
        $schema->addTable('outlets')
            ->addField('title', Type::TYPE_STRING)
            ->addField('desc', Type::TYPE_HTML)
            ;

    }

    public function register(){

        $this->commands([
            MakePackageCommand::class
        ]);
    }
}