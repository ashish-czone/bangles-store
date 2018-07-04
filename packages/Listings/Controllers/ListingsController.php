<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 5/10/17
 * Time: 4:40 PM
 */

namespace Czone\Listings\Controllers;


use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Listings\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ListingsController extends Controller
{
    use CrudControllerTrait;

    public static $_modelClass = Listing::class;

    public function userSearch(Request $request){
        $results = Listing
            ::applyFilters(\Request::input('filters', []))
            ->paginate();
        return response()->json($results);
    }

    protected function userView(\Eloquent $model)
    {
        $model->load(['watches' => function ($query) use($model){
            $query->where('user_id', \Auth::id());
        }]);
        return response()->json($model);
    }

    protected function getViewNamespace():string{
        return 'listings';
    }
}