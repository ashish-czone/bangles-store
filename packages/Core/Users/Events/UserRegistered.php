<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 20/03/18
 * Time: 11:12 AM
 */

namespace Czone\Core\Users\Events;


use Illuminate\Queue\SerializesModels;

class UserRegistered
{

    use SerializesModels;

    /**
     * The authenticated user.
     *
     * @var \Illuminate\Contracts\Auth\Authenticatable
     */
    public $user;

    /**
     * Create a new event instance.
     *
     * @param  \Illuminate\Contracts\Auth\Authenticatable  $user
     * @return void
     */
    public function __construct($user)
    {
        $this->user = $user;
    }
}