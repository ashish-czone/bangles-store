<?php
namespace Czone\Core\Media\Services;

use Czone\Core\Media\Models\Media;
use Czone\ProductImport\Classes\ProductImporter;
use Czone\ProductImport\Classes\ShopifyAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class MediaService{

    const UPLOADS_FOLDER = 'storage'.DIRECTORY_SEPARATOR.'uploads';

    public function save($file){

        if($file instanceof UploadedFile){
	        $name = Storage::putFile(static::UPLOADS_FOLDER, $file);

        }else{
            $name = $this->saveFromString($file);
        }


	    $metaData = [
		    'mimetype' => Storage::mimeType($name),
		    'filesize' => Storage::size($name)
	    ];

        return [asset($name), $metaData];
    }

    public function saveFromString($string){
        $imgData = str_replace(' ','+',$string);
        $imgData =  substr($imgData,strpos($imgData,",")+1);
        $imgData = base64_decode($imgData);
        $name = static::UPLOADS_FOLDER.DIRECTORY_SEPARATOR.mt_rand().time().'.jpg';
        file_put_contents($name, $imgData);

        return $name;

    }

    public function generateThumbnails($path, array $thumbnailConfigs){
        $path = substr($path, strrpos($path, DIRECTORY_SEPARATOR));
        $pos = strrpos($path, '.');
        $thumbnails = [];

        foreach($thumbnailConfigs as $key => $config){
	        $image = Image::make(public_path(self::UPLOADS_FOLDER.$path));


	        //If we provide only width for the thumbnail, height is calculated as per the aspect ratio
	        if(!$config['height']){
	        	$imageWidth = $image->width();
		        $imageHeight = $image->height();
		        if($config['width'] > $imageWidth){
			        $config['width'] = $imageWidth;
		        }
		        $ratio = $config['width']/$imageWidth;
		        $config['height'] = (int)($imageHeight*$ratio);
	        }

            $thumbnail = substr($path,0, $pos).'_'.$config['width'].'_'.$config['height'].substr($path, $pos);

	        $image
                ->orientate()
                ->fit($config['width'], $config['height'], function ($constraint) {
                    //Prevent from upsizing
                    $constraint->upsize();
                })
                ->save(public_path(self::UPLOADS_FOLDER.$thumbnail))
            ;
            $thumbnails[$key] = asset(self::UPLOADS_FOLDER.$thumbnail);
        }
        return $thumbnails;
    }




    public function delete($files = []){
        if(!$files){
            return false;
        }
        if(is_string($files)){
            $files = [$files];
        }
       foreach($files as $file){
       	$file = str_replace(asset('/'), '', $file);
            if(file_exists(public_path($file))){
                unlink(public_path($file));
            }
        }
    }


}

