<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 19/12/17
 * Time: 11:44 AM
 */

namespace Czone\Banners\Models;


use Czone\Core\Users\Models\User;

class Advertiser extends \Eloquent
{
    protected $primaryKey = 'advertiser_id';
    protected $table = 'advertisers';

    protected $fillable = ['advertiser_name'];

    public $timestamps = false;

    protected $saveRelations = ['user'];

    public function user(){
        return $this->morphOne(User::class, 'userable');
    }
}