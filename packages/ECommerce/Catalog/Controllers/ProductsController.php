<?php

namespace Czone\ECommerce\Catalog\Controllers;

use Czone\Attributes\Models\Attribute;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Tags\Models\Tag;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Catalog\Models\ProductCategory;
use Czone\ECommerce\Catalog\Models\ProductVariant;
use Czone\Tax\Models\TaxClass;
use DaveJamesMiller\Breadcrumbs\BreadcrumbsManager;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductsController extends Controller
{
    use CrudControllerTrait;

	public function shortView(Product $product){

		$product->published();
		$product->load(['variant.attributeValues', 'image', 'images', 'variants', 'tags']);
        $product->images->prepend($product->image);
		$attributes = Attribute::with(['attributeValues' => function($query) use($product){
			$query
				->whereHas('variants', function ($query) use($product){
					$query->where('product_id', $product->id);
				})
				->with(['variants' => function ($query) use($product){
					$query->where('product_id', $product->id);
				}]);
		}])

		                       ->get();

		$product->attrs = $attributes;


		return view('catalog::products.preview', ['product' => $product]);
	}

    protected function index()
    {
        $modelClass = self::getModelClass();
        $query = $modelClass
            ::applyFilters(\Request::input('filters', []))
            ->withCount('variants')
            ;
        if(\Request::input('keyword')){
            $query->whereMatch(
                Product::$fulltextColumns,
                \Request::input('keyword'),
                'ALL_WORDS'
                );
        }
        $results = $query
            ->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
            ->paginate();
        if(\Request::ajax() || \Request::wantsJson()){
            return $results;
        }else{

            return response()->view($this->getViewNamespace().'table', [
                'schema' => [
                    'title' => [
                        'ui:widget' => 'text'
                    ],
	                'status'    =>  [
	                	'ui:widget' =>  'select',
		                'list'  =>  Product::getStatusOptions()
	                ],
                    'id' => [
                        'ui:widget' => 'range'
                    ]
                ],
                'data' => $results
            ]);
        }

    }

    protected function suggestions(){
        $products = Product
            ::whereMatch(
                Product::$fulltextColumns,
                \Request::input('term'),
                'ALL_WORDS'
            )
            ->orWhere('title', 'LIKE', \Request::input('term').'%')
            ->with(['image', 'variants'])
            ->limit(10)
            ->get()
        ;
        return $products;
    }

    protected function userSearch(){
        $term = \Request::input('term');

        $sortBy = \Request::input('sortBy', 'created_at');
        $sortDir = \Request::input('sortDir', 'DESC');

        if($term){
            $products = Product
                ::whereMatch(
                    Product::$fulltextColumns,
                    $term,
                    'ALL_WORDS'
                )
	            ->published()
                ->orWhere('title', 'LIKE', $term.'%')
                ->with(['image', 'variants'])
                ->orderBy($sortBy, $sortDir)
                ->paginate()
            ;
        }else{
            $products = collect();
        }

        if(\Request::ajax() || \Request::wantsJson()){
            return $products;
        }else{
            return view('catalog::products.search_results', compact('products'));
        }
    }

    protected function add(){
        $modelClass = self::getModelClass();
        $model =  app($modelClass);
        $categories = ProductCategory::getNodeList();
        $attributes = Attribute::with('attributeValues')->get();
	    $taxClasses = TaxClass::all();
	    $tags   =   Tag::all();
        return response()->view($this->getViewNamespace().'form', ['schema' => $model->getFormSchema([]), 'categories' => $categories, 'attributes' => $attributes, 'taxClasses' => $taxClasses, 'tags'  =>  $tags, 'status' =>  Product::getStatusOptions()]);
    }

    protected function edit($modelId)
    {
        $modelClass = self::getModelClass();
        $model = $modelClass::with(['variants.attributeValuesRef.attributeValue', 'images', 'categoriesRef', 'tags'])
                    ->findOrFail($modelId);
        $model->variants->transform(function ($v){
            $v->values = $v->attributeValuesRef->pluck('attribute_value_id');
            return $v;
        });
        //dd($model->toArray());
        $categories = ProductCategory::getNodeList();
        /*$attributes = Attribute::with('attributeValues')->get()->keyBy('id')->transform(function ($item){
            return $item->attributeValues->keyBy('id');
        });*/

	    $taxClasses = TaxClass::all();
	    $tags       = Tag::all();

        $attributes = Attribute::with('attributeValues')->get();
        return response()->view($this->getViewNamespace().'form', ['schema' => $model->getFormSchema([]), 'model' => $model, 'categories' => $categories, 'attributes' => $attributes, 'taxClasses' => $taxClasses, 'tags'  =>  $tags, 'status' =>  Product::getStatusOptions()]);
    }

    protected function getViewNamespace():string {
        return 'catalog::products.';
    }

    protected function save()
    {
        $product = \Request::all();
        $modelClass = self::getModelClass();
        $model = app($modelClass);
        $model->fill($product);

	    $rules = $model->getValidationRules(['variants']);

	    if(\Request::input('compare_at_price'))
	    {
		    $rules['price'] =   $rules['price'].'|max:'.\Request::input('compare_at_price');
	    }

        $this->validate(app(Request::class), $rules);

        $this->_save(app($modelClass));
        if(\Request::ajax() || \Request::wantsJson()){
            return $model;
        }else{
            return \Redirect::back()->with('success', 'Record was added');
        }

    }

    protected function update($model)
    {
        if(!$model instanceof \Eloquent){
            $modelClass = self::getModelClass();
            $model = $modelClass::findOrFail($model);
        }
	    $rules = $model->getValidationRules(['variants']);

	    if(\Request::input('compare_at_price'))
	    {
	    	$rules['price'] =   $rules['price'].'|max:'.\Request::input('compare_at_price');
	    }

	    $data = \Request::all();
        $this->validate(app(Request::class), $rules);
        $this->_save($model);
        if(\Request::ajax() || \Request::wantsJson()){
            return $model;
        }else{
        	//dd(\Request::all());
            return \Redirect::back()->with('success', 'Record was updated');
        }
    }

    protected function _save($model){
        $product = array_except(\Request::all(), ['attributes', 'tag']);


        if(isset($product['variants'])){
        	$_setDefault = true;
            //If user added any variants, copy all the default variant properties onto each variant array
            foreach ($product['variants'] as $index => $variant){
                if(!isset($variant['save']) && !$variant['id']){
                    unset($product['variants'][$index]);
                    continue;
                }
                unset($product['variants'][$index]['save']);

	            if(isset($product['variants'][$index]['type']) && $product['variants'][$index]['type']==ProductVariant::VARIANT_TYPE_DEFAULT)
	            {
	            	// this code will help system to set default product variant
	            	$_setDefault = false;
	            }

                $variantDefaults = array_only($product, ['quantity', 'position', 'price','compare_at_price', 'product_id', 'requires_shipping', 'sku', 'taxable', 'weight', 'weight_unit']);
                foreach ($variantDefaults as $key => $value){
                    if(is_array($value) || isset($product['variants'][$index][$key])){continue;}
                    $product['variants'][$index][$key] = $value;
                }

            }

            if($_setDefault)
            {
	            $product['variants'][0]['type'] = ProductVariant::VARIANT_TYPE_DEFAULT;
            }
        }
        if(isset($product['categoriesRef'])){
            $categoriesRef = $product['categoriesRef'];
            $product['categoriesRef'] = [];
            foreach ($categoriesRef as $key => $value){
                $product['categoriesRef'][$key]['product_category_id'] = $value;
            }
        }
        //dd(\Request::input('tag'));
        $model->saveRelated($product, ['variants.attributeValuesRef', 'images', 'image', 'categoriesRef']);
        if(\Request::input('tag')){
        	$model->syncTags(\Request::input('tag'));
        }

        return $model;
    }

    public function duplicate($productId){
        $product = Product::findOrFail($productId);
        $product->duplicate();
        if(\Request::ajax() || \Request::wantsJson()){
            return $product;
        }else{
            return \Redirect::back()->with('success', 'Record was added');
        }
    }

    public function latestProducts(){
        $latestProducts = Product::with('image','variant')->orderBy('created_at', 'DESC')
	        ->published()
            ->limit(10)
            ->get();
        return view('catalog::blocks.products_latest', ['products' => $latestProducts]);
    }

    public function relatedProducts(Product $product){

        $products = Product::where(function ($query) use($product){
                $query
                    ->withAnyTags($product->tags)
                    ->orWhereHas('categories', function ($query) use($product){
                        $query->whereIn('product_category_id', $product->categories->pluck('id'));
                    })

                ;
            })

	    ->published()
        ->where('products.id', '<>', $product->id)
        ->orderByRaw('RAND()')
        ->limit(10)
        ->get()
        ;

	    if($products && $products->isEmpty())
	    {
		    return NULL;
	    }
	    else{
		    return view('catalog::blocks.products_featured', ['products' => $products, 'title' => 'YOU MAY ALSO LIKE THE RELATED PRODUCTS']);
	    }

    }

    public function userView(Product $product, BreadcrumbsManager $breadcrumbsManager){
    	$product->published();
        $product->load(['variant.attributeValues', 'image', 'images', 'variants', 'tags', 'categories']);

	    if($product->image)
	    {
		    $product->images->prepend($product->image);
	    }

        $attributes = Attribute::with(['attributeValues' => function($query) use($product){
            $query
                ->whereHas('variants', function ($query) use($product){
                $query->where('product_id', $product->id);
            })
                ->with(['variants' => function ($query) use($product){
                $query->where('product_id', $product->id);
            }]);
        }])

	        ->get();

        $product->attrs = $attributes;
        $breadcrumbsManager->register('product', function ($breadcrumbs) use($product) {
            $breadcrumbs->parent('home');
            $breadcrumbs->push($product->title, route('product.view', $product->slug));
        });

	    if(\Request::wantsJson() || \Request::ajax()){
	    	return $product;
	    }else{
		    return view('catalog::products.view', ['product' => $product]);
	    }

    }

    public function userCategoryView(ProductCategory $category, BreadcrumbsManager $breadcrumbsManager){
        $sortBy = \Request::input('sortBy', 'created_at');
        $sortDir = \Request::input('sortDir', 'DESC');

        $query = Product::with(['image', 'variant'])
	        ->published()
            ->orderBy($sortBy, $sortDir)
            ;

        $query = $this->applyFilters($query, $category);

        $products = $query->paginate();
        $breadcrumbsManager->register('category', function ($breadcrumbs) use($category) {
            $breadcrumbs->parent('home');
            foreach ($category->getParents() as $ancestor) {
                $breadcrumbs->push($ancestor->title, route('category.view', $ancestor->slug));
            }
            $breadcrumbs->push($category->title, route('category.view', $category->slug));
        });

	    $productTypes = Product::distinct()->whereNotNull('product_type')->get(['product_type']);
	    $vendors      = Product::distinct()->whereNotNull('vendor')->get(['vendor']);

        $attributes = Attribute::with('attributeValues')->get();

        return view('catalog::products.list', [
									            'category' => $category,
										        'products' => $products,
										        'attributes' => $attributes,
	                                            'productTypes'=>$productTypes,
	                                            'vendors'   => $vendors
									        ]);
    }

    protected function getPriceCounts($category){

        $query = $this->applyFilters(Product::select('*'), $category)

        ;
    }

    protected function applyFilters($query, $category = null){
	    if($category){
            $query->whereHas('categoriesRef', function ($query) use($category){
                $query->where('product_category_id', $category->id);
            });
        }

        //Apply size, color filters on the variants
        $query->whereHas('variants', function ($query){
            $query->applyAttributeFilter(\Request::all());

        });

        //Apply price filter on the main product table.
        //Even though the variants have price as well, we can't use price filter on the variants
        //Because if we do that, it would cause issue for products that do not have any variant
        $query->where(function ($query){
            $priceRanges = \Request::input('price_range', []);
            foreach ($priceRanges as $priceRange) {
                list($price_min, $price_max) = explode('-', $priceRange);
                $query->orWhere(function ($query) use($price_min, $price_max){
                    $query->where('price', '>', $price_min)
                        ->where('price', '<', $price_max)
                    ;
                });
            }
        });

	    // vendor filter
	    $vendors = \Request::input('vendor');
	    if($vendors)
	    {
	    	$query->where(function($query) use ($vendors){
	    		foreach($vendors as $vendor)
			    {
			    	$query->orWhere(function($query) use ($vendor){
			    		$query->where('vendor', $vendor);
				    });
			    }
		    });
	    }

	    // product type filter
	    $productTypes = \Request::input('product_type');
	    if($productTypes)
	    {
		    $query->where(function($query) use ($productTypes){
			    foreach($productTypes as $productType)
			    {
				    $query->orWhere(function($query) use ($productType){
					    $query->where('product_type', $productType);
				    });
			    }
		    });
	    }

        return $query;
    }

    protected function beginRegenerateThumbnails()
    {
		return response()->view('catalog::products.begin_regenerate_thumbnails');
    }

    protected function regenerateThumbnails(){

	    $count = 0;
	    $products = \Request::input('slug')?collect(Product::with('images')->where('slug', '=', \Request::input('slug'))->get()):Product::with('images')->get();

	    foreach ($products as $product){
	    	if($product->image)
		    {
			    $product->image->regenerateThumbnails();
		    }

            foreach ($product->images as $image){
            	if(!$image)
	            {
	            	continue;
	            }
            	$image->regenerateThumbnails();
            }
            $count++;
        }

        return response()->redirectTo(url('admin/catalog/products/regenerated_thumbnails?slug='.\Request::input('slug'), ['count'=>$count]));
    }

    protected function regenerated_thumbnails($count)
    {
	    $products = \Request::input('slug')?collect(Product::where('slug', '=', \Request::input('slug'))->get()):Product::all();

	    return view("catalog::products.regenerated_thumbnails", compact('count', 'products'));
    }
}