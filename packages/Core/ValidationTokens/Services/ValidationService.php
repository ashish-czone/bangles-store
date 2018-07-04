<?php

namespace Czone\Core\ValidationTokens\Services;

use Carbon\Carbon;
use Czone\Core\ValidationTokens\Models\ValidationToken;

class ValidationService
{

    public function createToken($userable, $purpose, Carbon $tokenExpiry = null) {
        $validationToken = app(ValidationToken::class);
        $validationToken->userable_id = $userable->getKey();
        $validationToken->userable_type = $userable->getTable();
        $validationToken->purpose = $purpose;
        $validationToken->token_expiry = $tokenExpiry;
        $validationToken->save();
        return $validationToken;
    }

    public function validateToken($token, $purpose, Carbon $forTime = null){
        if(!$forTime){ $forTime = Carbon::now(); }
        $query = ValidationToken::where('token_expiry', '>', $forTime->toDateTimeString())
            ->where('token', $token)
            ->where('purpose', $purpose)
            ;

        return $query->first();
    }
}