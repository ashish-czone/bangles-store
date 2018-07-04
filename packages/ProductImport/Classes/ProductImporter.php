<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 10/4/18
 * Time: 11:39 AM
 */

namespace Czone\ProductImport\Classes;


use Czone\Attributes\Models\Attribute;
use Czone\Attributes\Models\AttributeValue;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Catalog\Models\ProductCategory;
use Czone\Tax\Models\TaxClass;

class ProductImporter {

	private $dirs = [];

	public static function getPath()
	{
		return public_path('/product_imports/');
	}

	/**
	 * @param string $path
	 *
	 * @return int
	 */
	public function extractArchive($path = ''):int
	{
		if(!empty($path) && file_exists($path))
		{
			$zip = new \ZipArchive();

			if($zip->open(\Request::file('zip')->path()))
			{
				$zip->extractTo(self::getPath());
				for ($i = 0; $i < $zip->numFiles; $i++) {
					$this->dirs[] = self::getPath().$zip->getNameIndex($i);
				}
				$zip->close();
			}
		}
		// returns number of files in archive
		return count($this->dirs);
	}

	private function deleteDirectory($dir) {
		if (!file_exists($dir)) {
			return true;
		}

		if (!is_dir($dir)) {
			return unlink($dir);
		}

		foreach (scandir($dir) as $item) {
			if ($item == '.' || $item == '..') {
				continue;
			}

			if (!$this->deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
				return false;
			}

		}

		return rmdir($dir);
	}

	public function removeDirs()
	{
		foreach ($this->dirs as $dir)
		{
			$this->deleteDirectory($dir);
		}
	}

	public function save(array $data)
	{
		$product = Product::where('slug', trim($data['slug']))->first();
		if(!$product)
		{
			if(isset($data['variants']))
			{
				$data['variants']   =   $this->manageVariantAttributes($data['variants']);
			}

			if(isset($data['categories']))
			{
				$data['categoriesRef']   =   $this->manageCategories($data['categories']);
				unset($data['categories']);
			}

			if(isset($data['tax_class']))
			{
				$data['tax_class_id']   =   $this->manageTaxClass($data['tax_class']);
				unset($data['tax_class']);
			}


			$product = app(Product::class);
			$product->saveRelated($data, ['images', 'variants.attributeValuesRef', 'categoriesRef']);
			if(isset($data['tags'])){
				$product->syncTags($data['tags']);
			}
			return true;
		}
		return false;
	}

	/***
	 * @param string $className
	 * @return int
	 */
	private function manageTaxClass($className=''):int
	{
		$taxClass = TaxClass::where('title', $className)->orWhere('title', strtoupper($className))->orWhere('title', strtolower($className))->first();
		if($taxClass)
		{

		}
		else{
			$taxClass = app(TaxClass::class);
			$taxClass->title = $className;
			$taxClass->save();
		}

		return $taxClass->getKey();
	}

	private function manageCategories(array $categories)
	{
		$reff   =   [];
		foreach ($categories as $category)
		{
			if($categoryExists = ProductCategory::where('title', $category)->orWhere('title', strtoupper($category))->orWhere('title', strtolower($category))->first())
			{

			}else{
				$categoryExists = app(ProductCategory::class);
				$categoryExists->fill(['title' =>  $category]);
				$categoryExists->save();
			}

			$reff[]['product_category_id']  =   $categoryExists->getKey();
		}

		return $reff;
	}

	/**
	 * @param array $variants
	 *
	 * @return array
	 */
	private function manageVariantAttributes(array $variants): array
	{
		foreach ($variants as $index => $variant)
		{
			//  TAX CLASS
			if(isset($variant['tax_class']))
			{
				$variant['tax_class_id']    =   $this->manageTaxClass($variant['tax_class']);
			}

			//  ATTRIBUTES
			if(isset($variant['attributeValues']))
			{
				foreach ($variant['attributeValues'] as $attributeValue)
				{
					foreach ($attributeValue as $key=>$value)
					{
						if($attribute = Attribute::where('title', $key)->orWhere('title', strtoupper($key))->orWhere('title', strtolower($key))->first())
						{
							// IF ATTRIBUTE IS ALREADY PRESENT IN DB
							if($attrValue = AttributeValue::where('title', $value)->orWhere('title', strtoupper($value))->orWhere('title', strtolower($value))->first())
							{
								// IF ATTRIBUTE VALUE IS ALREADY PRESENT IN DB


							}else{

								$newValue = app(AttributeValue::class);
								$newValue->fill(['title'    =>  $value]);

								$attribute->attributeValues()->save($newValue);

								$attrValue = AttributeValue::where('title', $value)->first();
							}


						}else{
							// IF ATTRIBUTE IS NOT PRESENT IN DB

							$attribute = app(Attribute::class);
							$attribute->title   =   $key;
							$attribute->save();



							$newValue = app(AttributeValue::class);
							$newValue->fill(['title'    =>  $value]);

							$attribute->attributeValues()->save($newValue);

							$attrValue = AttributeValue::where('title', $value)->first();
						}

						$variants[$index]['attributeValuesRef'][]['attribute_value_id'] =   $attrValue->getKey();
					}
				}
			}

			//unset($variant['attributeValues']);
		}

		return $variants;
	}

}