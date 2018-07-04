<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 14/3/18
 * Time: 1:11 PM
 */

namespace Czone\Dashboard\Controllers;


use Carbon\Carbon;
use Czone\Sales\Models\Order;

class AdminController {

	public function index()
	{

		return view('dashboard::admin.index');
	}
}