<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 21/05/18
 * Time: 1:46 PM
 */

namespace Czone\Core\Generator\Generators;


use Czone\Core\Generator\Api\Schema;
use Czone\Core\Generator\Api\Table;
use Czone\Core\Generator\Api\Type;

class MigrationGenerator
{

    protected $path;

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function create(Schema $schema){
        foreach ($schema->getTables() as $table){
            $output = $this->_create($table);
            $filename = date('Y_m_d_create_'.$table->getName().'_table.php');
            \File::put($this->path.DIRECTORY_SEPARATOR.$filename, $output);
        }
    }

    protected function _create(Table $table){
        $output = '<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Create'.$table->getCamelCased().'Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(\''.$table->getName().'\', function (Blueprint $table) {
            $table->increments(\'id\');
            $table->timestamps();
        ';

        foreach ($table->getFields() as $field){
            $method = Type::getBlueprintMethod($field->getType());
            $output .= '$table->'.$method.'()';
            if(!$field->isRequired()){
                $output .= '->nullable()';
            }

            $output .= ';';
        }

        $output .='
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      
        Schema::dropIfExists(\''.$table->getName().'\');
    }
}
';
        return $output;
    }
}