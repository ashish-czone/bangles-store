<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 11/12/17
 * Time: 4:59 PM
 */

namespace Czone\Sales\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Sales\Models\Order;
use Czone\Sales\Models\Transaction;

class TransactionsController extends Controller
{
    use CrudControllerTrait;

    public static $_modelClass = Transaction::class;

    public function adminIndex(){
        $results =  Transaction::select("transaction_id","order_id","userable_id", "userable_type","created_at","updated_at","payment_method","raw_data")
            ->applyFilters(\Request::input('filters', []))
            ->with('user:name,id')
            ->paginateSelect(["transaction_id","order_id","userable.name","created_at","updated_at","payment_method","raw_data"])
        ;

        $model = app(Transaction::class);
        $formSchema = $model->getFormSchema(["order_id","userable_id", "userable_type","payment_method","raw_data"], 'Add');
        $searchFormSchema = $model->getFormSchema(["order_id","created_at","updated_at","payment_method"], 'Search');
        return response()->json([
            'formSchema' => $formSchema,
            'searchFormSchema' => $searchFormSchema,
            'results' => $results
        ]);
    }


}