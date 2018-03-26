<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertCustomerDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('customers')->insert(array(
	        array('id' => '1','name' => 'Customer Testing','email' => 'customer@customer.com','password' => '$2y$10$9aR6rKNZxvIUvW5PhzntuetHfxtNi.gHEY8iNE10HEnNgnWztIr5u','status' => 'active','email_verified_at' => NULL,'last_logged_in' => '2018-03-19 11:46:41','remember_token' => 'U5RSmmd9QZyj8N8mgjedxok6Wvh0iR9aZKXZB1DKe7RMCxScJhkEqYm7KIhw','created_at' => '2018-03-19 11:46:41','updated_at' => '2018-03-19 11:46:41')
        ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('customers')->truncate();
    }
}
