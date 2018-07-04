<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStatesTableOnlyForIndia extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('states', function (Blueprint $table) {
            $table->increments('id');
	        $table->string('state_name');
	        $table->string('country_code');
            $table->timestamps();
        });

	    DB::table('states')->insert(array(
		    array('id' => '1','state_name' => 'Andaman & Nicobar Islands','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '2','state_name' => 'Andhra Pradesh','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '3','state_name' => 'Arunachal Pradesh','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '4','state_name' => 'Assam','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '5','state_name' => 'Bihar','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '6','state_name' => 'Chandigarh','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '7','state_name' => 'Chattisgarh','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '8','state_name' => 'Dadra & Nagar Haveli','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '9','state_name' => 'Daman & Diu','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '10','state_name' => 'Delhi','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '11','state_name' => 'Goa','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '12','state_name' => 'Gujarat','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '13','state_name' => 'Haryana','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '14','state_name' => 'Himachal Pradesh','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '15','state_name' => 'Jammu & Kashmir','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '16','state_name' => 'Jharkhand','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '17','state_name' => 'Karnataka','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '18','state_name' => 'Kerala','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '19','state_name' => 'Lakshadweep','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '20','state_name' => 'Madhya Pradesh','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '21','state_name' => 'Maharashtra','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '22','state_name' => 'Manipur','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '23','state_name' => 'Meghalaya','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '24','state_name' => 'Mizoram','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '25','state_name' => 'Nagaland','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '26','state_name' => 'Odisha','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '27','state_name' => 'Poducherry','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '28','state_name' => 'Punjab','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '29','state_name' => 'Rajasthan','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '30','state_name' => 'Sikkim','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '31','state_name' => 'Tamil Nadu','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '32','state_name' => 'Telangana','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '33','state_name' => 'Tripura','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '34','state_name' => 'Uttar Pradesh','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '35','state_name' => 'Uttarakhand','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL),
		    array('id' => '36','state_name' => 'West Bengal','country_code' => 'IN','created_at' => NULL,'updated_at' => NULL)
	    ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('states');
    }
}
