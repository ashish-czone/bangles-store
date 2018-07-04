<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 21/05/18
 * Time: 2:26 PM
 */

namespace Czone\Core\Generator\Api;


class Schema
{

    /**
     * @var Table[]
     */
    protected $tables = [];

    public function addTable($tablename){
        $table = new Table($tablename);
        $this->tables[] = $table;
        return $table;
    }

    public function getTables(){
        return $this->tables;
    }
}