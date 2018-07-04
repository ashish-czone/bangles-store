<?php

namespace DummyNamespace\Models;

use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Czone\Core\Users\Models\AbstractUser;
use Czone\Sales\Models\Order;

class DummyModelClass extends AbstractUser
{
    protected $attributes = [
        'status' => self::STATUS_PENDING,
    ];
}