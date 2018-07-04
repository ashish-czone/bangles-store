<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 28/3/18
 * Time: 5:39 PM
 */

namespace Czone\ProductImport\Classes;

use Czone\Attributes\Models\Attribute;
use Czone\Attributes\Models\AttributeValue;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Catalog\Models\ProductVariant;

class ShopifyAdapter extends CsvAdapter {

	const ADAPTER   =   'shopify';

	private $products    =   [];

	public function import(array $data) {

		//below is a code togather product and variants and other attributes

		/**
		 * @var  $importer ProductImporter
		 */
		$importer  = app(ProductImporter::class);

		if(\Request::hasFile('zip'))
		{
			$importer->extractArchive(\Request::file('zip')->path());
		}

		foreach ($data as $row)
		{
			if(array_key_exists($row['Handle'], $this->products))
			{
				$this->fillVariant($row);

			}else{

				$this->products[$row['Handle']] = $this->fillProduct($row);
				$this->products[$row['Handle']]['tags']  =   $this->manageTags($row['Tags']);
				$this->products[$row['Handle']]['categories']   =   $this->manageCategories($row['Categories']);

				// inserting main product as variant
				$this->fillVariant($row);
			}

			$this->manageImages($row);

		}
		//below this line csv reading complete and we will get all products in array including other attributes/relations




		$count = 0;

		foreach ($this->products as $product)
		{
			// this line save products one by one
			if($importer->save($product))
			{
				$count++;
			}
		}

		$importer->removeDirs();

		return $count;
	}

	private function manageCategories($categories = '')
	{
		$cats = [];
		if(!empty($categories) && !empty($categories = explode(',', $categories)))
		{
			foreach ($categories as $category)
			{
				$cats[] =   trim($category);
			}
		}
		return $cats;
	}

	private function fillVariant(array $row)
	{
		$attributes = $this->manageAttributes($row);

		if(!empty($attributes))
		{
			$variant = $this->fillProduct($row);
			$variant['attributeValues'] = $attributes;
			$this->products[$row['Handle']]['variants'][]    =   $variant;
		}
	}

	private function manageImages($row)
	{
		if(isset($row['Image Src']) && !empty($row['Image Src']))
		{
			\Storage::get(ProductImporter::getPath().$row['Image Src']);
			$this->products[$row['Handle']]['images'][]  =   [
																'file' => new \Illuminate\Http\UploadedFile(ProductImporter::getPath().$row['Image Src'],  '_product_importer'),
																'position' => $row['Image Position']
															];
		}
	}

	private function manageTags($tags = '')
	{
		$tgs = [];
		if(!empty($tags) && !empty($tags = explode(',', $tags)))
		{
			foreach ($tags as $tag)
			{
				$tgs[] =   trim($tag);
			}
		}
		return $tgs;
	}

	private function manageAttributes(array $row)
	{
		$attributes = ['Option1', 'Option2', 'Option3'];
		$attributeValues = [];

		foreach($attributes as $index => $attribute)
		{
			if(isset($row[$attribute.' Name']) && !empty($row[$attribute.' Name']))
			{
				if(isset($row[$attribute.' Value']) && !empty($row[$attribute.' Value']))
				{
					$attributeValues[$attribute.' Name'][$row[$attribute.' Name']] = $row[$attribute.' Value'];
				}

			}
			else{

				if((isset($this->products[$row['Handle']]) && isset($this->products[$row['Handle']]['variants'][0]['attributeValues'])))
				{
					if(isset($row[$attribute.' Value']) && !empty($row[$attribute.' Value']))
					{
						$key = array_keys($this->products[$row['Handle']]['variants'][0]['attributeValues'][$attribute.' Name']);
						$attributeValues[$attribute.' Name'][$key[0]] = $row[$attribute.' Value'];
					}
				}
			}
		} // end of foreach

		return $attributeValues;
	}

	private function fillProduct(array $row)
	{
		return [
			'title'             =>  $row['Title']?:'',
			'tax_class'         =>  $row['Tax Class']?:NULL,
			'product_type'      =>  $row['Type']?:NULL,
			'slug'              =>  $row['Handle']?:NULL,
			'description'       =>  $row['Body (HTML)']?:NULL,
			'status'            =>  $row['Published']?Product::STATUS_ENABLED:Product::STATUS_DISABLED,
			'quantity'          =>  $row['Variant Inventory Qty']?:NULL,
			'price'             =>  $row['Variant Price']?:0,
			'metafields_description'=>$row['SEO Description']?:NULL,
			'metafields_title'  =>  $row['SEO Title']?:NULL,
			'compare_at_price'  =>  $row['Variant Compare At Price']?:NULL,
			'requires_shipping' =>  $row['Variant Requires Shipping']?1:0,
			'sku'               =>  $row['Variant SKU']?:NULL,
			'weight'            =>  $row['Variant Weight']?:NULL,
			'weight_unit'       =>  $row['Variant Weight Unit']?:NULL
		];
	}
}