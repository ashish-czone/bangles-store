<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Sms Service Config
    |--------------------------------------------------------------------------
    |   gateway = Log / Clickatell / Gupshup / MVaayoo / SmsAchariya / SmsCountry / SmsLane / Custom
    |   view    = File
    */

    'countryCode' => '+91',

    'from' => env('SMS_FROM'),

    'gateway' => 'nexmo',                     // Replace with the name of appropriate gateway

    'view'    => 'File',

    'clickatell' => [                       // Get it from http://clickatell.com
        'api_id'  => '',
        'user'  => '',
        'password' => '',
    ],

    'gupshup' => [
        'userid'  => '',                    // Get it from http://enterprise.gupshup.com
        'password' => '',
    ],

    'mvaayoo' => [
        'user'  => '',                      // Get it from http://mvaayoo.com
        'senderID'  => 'TEST SMS',
    ],


    'smsachariya' => [
        'domain'  => '',                    // Get it From http://smsachariya.com
        'uid'  => '',
        'pin'  => '',
    ],

    'smscountry' => [                       // Get it from http://www.smscountry.com/
        'user'  => '',
        'passwd'  => '',
        'sid'  => 'SMSCountry',
    ],

    'smslane' => [                          // Get it from http://smslane.com
        'user'  => '',
        'password'  => '',
        'sid'  => 'WebSMS',
        'gwid'  => '1',                     // 1 - Promotional & 2 - Transactional Route
    ],

    'custom' => [                           // Can be used for any gateway
        'url' => '',                        // Gateway Endpoint
        'params' => [                       // Parameters to be included in the request
            'send_to_name' => '',           // Name of the field of recipient number
            'msg_name' => '',               // Name of the field of Message Text
            'others' => [                   // Other Authentication params with their values
                'param1' => '',
                'param2' => '',
                'param3' => '',
                'param4' => '',
            ],
        ],
        'add_code' => true,                 // Append country code to the mobile numbers
    ],

    'msg91' => [
        'applicationKey' => 'WJOLSOKOMhea2y-H_QLU9hmHvi5ls5PqvcAK9I3T1oYmr-88uDKDTOpvJsSFyJzy66cS-E3cQnTobyg7TW7Ef7b9rGU6OadtrBIApiLMmFU0U_wBnz1AjOcjMay1VbI7jqTfU10EZkYz0kTib0acnw==',
        'authKey' => '134535AB5T9gTtX585a7611'
    ],

    'nexmo' => [

    ],

    /*
     * Example of Custom Gateway
     * Actual Url : http://example.com/api/sms.php?uid=737262316a&pin=YOURPIN&sender=your_sender_id&route=0&mobile=MOBILE&message=MESSAGE&pushid=1
     * 'custom' => [                           // Can be used for any gateway
            'url' => 'http://example.com/api/sms.php?',
            'params' => [
                'send_to_name' => 'mobile',
                'msg_name' => 'message',
                'others' => [
                    'uid' => '737262316a',
                    'pin' => 'YOURPIN',
                    'sender' => 'your_sender_id',
                    'route' => '0',
                    'pushid' => '1',
                ],
            ],
            'add_code' => true,
        ],
     */


];
