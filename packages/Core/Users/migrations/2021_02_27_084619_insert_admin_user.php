<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertAdminUser extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    	$data = [
		    'name' => 'Admin'
	    ];

        $user = app(\Czone\Core\Users\Models\User::class);
	    $user->status = \Czone\Core\Users\Models\User::STATUS_ACTIVE;
	    $user->is_super_admin = 1;
        $user->fill($data);
        $user->save();

        $registration = app(\Czone\Core\Registrations\Models\Registration::class);
        $registration->email = 'admin@admin.com';
        $registration->password = 'admin';
        $user->registration()->save($registration);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('users')->truncate();
    }
}
