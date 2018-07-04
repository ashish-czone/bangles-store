<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 17/2/18
 * Time: 6:45 PM
 */

namespace Czone\Shipments\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Sales\Models\Order;
use Czone\Shipments\Events\shipmentDeliveredEvent;
use Czone\Shipments\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentsController extends Controller {

	use CrudControllerTrait;

	public static $_modelClass = Shipment::class;

	protected function save()
	{

	}

	private function getModel($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}

		return $model;
	}

	protected function updateStatus(Request $request, $shipment)
	{
		$status = $request->input('status');

		if($status && array_key_exists($status, Shipment::shipmentStatusOptions()))
		{
			$shipment   =   $this->getModel($shipment);
			$shipment->status   =   $status;

			if($status==Shipment::STATUS_SHIPMENT_CANCELED)
			{
				$shipment->order->fulfillment_status    =   Order::STATUS_FULFILLMENT_UNFULFILLED;
			}

			if($status==Shipment::STATUS_SHIPMENT_DELIVERED)
			{
				\Event::fire(new shipmentDeliveredEvent($shipment));
			}

			$shipment->push();
		}

		if(\Request::ajax()){
			return $shipment;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}
	}

	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}
		$this->validate(app(Request::class), $model->getValidationRules());
		$model = $model->saveRelated(\Request::all());
		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}

	}
}