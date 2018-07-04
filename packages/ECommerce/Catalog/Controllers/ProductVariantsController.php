<?php

namespace Czone\ECommerce\Catalog\Controllers;

use Czone\Attributes\Models\Attribute;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Media\Models\Media;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Catalog\Models\ProductImage;
use Czone\ECommerce\Catalog\Models\ProductVariant;
use Czone\Tax\Models\TaxClass;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductVariantsController extends Controller
{
    use CrudControllerTrait;

    protected function getViewNamespace():string {
        return 'catalog::product_variants.';
    }

    protected function setimage($productVariantId, $imageId)
    {
    	$image = Media::findOrFail($imageId);
    	$model = ProductVariant::findOrFail($productVariantId);
	    $model->product_image_id = $image->id;
	    $model->save();

	    return $image;
    }

	protected function save()
	{
		/**
		 * @var $model \Eloquent
		 */
		$modelClass = self::getModelClass();
		$model = app($modelClass);
		$model->fill(\Request::all());
		$request = app(Request::class);
		$rules = $model->getValidationRules();

		$rules['title'] = is_string($rules['title'])? $rules['title'].'|required': $rules['title'][] = 'required';
		$rules['attributeValuesRef.*.attribute_value_id'] = 'required';

		if(\Request::input('compare_at_price'))
		{
			$rules['price'] =   $rules['price'].'|max:'.\Request::input('compare_at_price');
		}

		$this->validate($request, $rules, [
            'attributeValuesRef.*.attribute_value_id.required' => 'This value is required'
        ]);

		if(!$request->input('product_id'))
		{
			redirect()->back()->with('failure', 'Product id is required');
		}

		/**
		 *  make sure all product variants stays unique
		 */
		$this->uniqueVariants($request->input('product_id'), $request->input('attributeValuesRef'));

		$model = app($modelClass)->saveRelated(\Request::all(), ['attributeValuesRef']);

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Added');
		}
	}

	protected function add(){
		$product = Product::with(['image', 'variants'])->findOrFail(\Request::input('product_id'));
		$attributes = Attribute::with('attributeValues')->get();
		$taxClasses = TaxClass::all();
		return response()->view($this->getViewNamespace().'.edit', compact('product', 'attributes', 'taxClasses'));
	}

    protected function edit($productVariantId)
    {
	    $model = ProductVariant::with(['product' => function($query){
	    	            $query->with(['images', 'image', 'variants.attributeValues']);
	                },
		    'attributeValuesRef',
		    'productImage'
	    ])

		            ->findOrFail($productVariantId)
	            ;

		$model->attributeValues = $model->attributeValues->keyBy('attribute_id');
	    $attributes = Attribute::with('attributeValues')->get();

	    //dd($model->toArray());

	    $taxClasses = TaxClass::all();
    	return view($this->getViewNamespace().'.edit', compact('model', 'attributes', 'taxClasses'));
    }

    public function delete($productVariantId)
    {

        $model = ProductVariant::findOrFail($productVariantId);
        $model->delete();
        if(\Request::ajax() || \Request::wantsJson()){
            return $model;
        }else{
            return \Redirect::back()->with('success', 'Record was deleted');
        }
    }

	/**
	 * @param int $product
	 * @param array $attributes
	 * @param null $variant
	 *
	 * @throws \Illuminate\Validation\ValidationException
	 */

    public function uniqueVariants(int $product_id, array $attributes = [], $variant_id=null)
    {
	    /**
	     *  make sure all product variants stays unique
	     */

	    $query = ProductVariant::where('product_id', $product_id);
	    if($variant_id)
	    {
		    $query->where('id', '<>', $variant_id);
	    }

	    foreach ($attributes as $attributeValueRef){
		    $query->whereHas('attributeValuesRef', function ($query) use($attributeValueRef){
			    $query->where('attribute_value_id', $attributeValueRef['attribute_value_id']);
		    });
	    }
	    //dd($query->toSql());

	    if($query->first() && !empty($attributes)){
		    throw \Illuminate\Validation\ValidationException::withMessages(['attributeValuesRef.0.attribute_value_id' => 'Product Variant already exits with these values']);
	    }
	    /**
	     *  make sure all product variants stays unique
	     */
    }

    protected function update($productVariantId){
	    $productVariant = ProductVariant::findOrFail($productVariantId);

	    $rules = $productVariant->getRules();
        $rules['title'] = is_string($rules['title'])? $rules['title'].'|required': $rules['title'][] = 'required';
        $rules['attributeValuesRef.*.attribute_value_id'] = 'required';
	    if(\Request::input('compare_at_price'))
	    {
		    $rules['price'] =   $rules['price'].'|max:'.\Request::input('compare_at_price');
	    }
	    $this->validate(app(Request::class), $rules, [
            'attributeValuesRef.*.attribute_value_id.required' => 'This value is required'
        ]);

	    /**
	     *  make sure all product variants stays unique
	     */

		$this->uniqueVariants($productVariant->product->id, \Request::input('attributeValuesRef'), $productVariant->id);
	    /**
	     *  make sure all product variants stays unique
	     */

	    $productVariant->saveRelated(\Request::all(), ['attributeValuesRef']);

	    return redirect()->back()->with(['success' => 'Updated successfully']);
    }
}