<?php

namespace Czone\ProductImport\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ProductImport\Classes\ShopifyAdapter;
use Illuminate\Http\Request;

class ImportController extends Controller {


	public function index()
	{
		return view('product_import::index');
	}

	public function import(Request $request){

		$resp = 0;

		$this->validate($request, [
			'file'  =>  'required',
			'adapter'   =>  'required'
		]);


		if($request->hasFile('file')) {
			$path = $request->file( 'file' )->getRealPath();

			$data = $this->csvToArray($path);

			if($request->input('adapter') == ShopifyAdapter::ADAPTER){
				$adapter = app(ShopifyAdapter::class);
				$resp = $adapter->import($data, $request);
			}
		}

		return redirect()->back()->with($resp?['success'=> $resp.' Products imported']:['failure'=> $resp.' Products could not imported']);

	}

	protected function csvToArray($filename = '', $delimiter = ',')
	{
		if (!file_exists($filename) || !is_readable($filename))
			return false;

		$header = null;
		$data = array();
		if (($handle = fopen($filename, 'r')) !== false)
		{
			while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
			{
				if (!$header)
					$header = $row;
				else
					$data[] = array_combine($header, $row);
			}
			fclose($handle);
		}

		return $data;
	}
}