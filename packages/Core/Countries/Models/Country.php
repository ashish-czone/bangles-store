<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 8/12/17
 * Time: 3:59 PM
 */

namespace Czone\Core\Countries\Models;


class Country extends \Eloquent
{
    public $displayField = 'title';

    protected     $fillable =   ["country_code", "title"];

    protected     $adminFillable = ["country_code", "title"];
}