<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 14/3/18
 * Time: 1:11 PM
 */

namespace Czone\ECommerce\Dashboard\Controllers;


use Carbon\Carbon;
use Czone\Sales\Models\Order;

class AdminController {

	public function index()
	{
		$lastMonthTotalSale  =   Order::where('created_at', '>=', Carbon::now()->subMonth(1))->where('status', Order::STATUS_PAID)->sum('total_amount');
		$lastThreeMonthTotalSale  =   Order::where('created_at', '>=', Carbon::now()->subMonth(3))->where('status', Order::STATUS_PAID)->sum('total_amount');
		$lastSixMonthTotalSale  =   Order::where('created_at', '>=', Carbon::now()->subMonth(6))->where('status', Order::STATUS_PAID)->sum('total_amount');

		return view('dashboard::admin.index', compact('lastMonthTotalSale', 'lastThreeMonthTotalSale', 'lastSixMonthTotalSale'));
	}
}