<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 26/10/17
 * Time: 5:35 PM
 */

namespace Czone\Core\Media\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\BaseModel;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Media\Models\Media;
use Czone\Core\Media\Services\MediaService;
use Czone\Listings\Models\Listing;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class MediaController extends Controller
{
    use CrudControllerTrait;

	public static $_modelClass = Media::class;



    /**
     * @return \Eloquent|\Illuminate\Foundation\Application|\Illuminate\Http\RedirectResponse|mixed
     *
     *
     */
    protected function upload($uploadable_type, $uploadable_id)
    {
        //Need to validate file against rules

        $ids = [];

	    $files = \Request::file('file')? \Request::file('file'): \Request::input('file');
        if($files instanceof UploadedFile){
            $files = [$files];
        }

	    $rules = [];
	    $msg = [];

        if(\Request::input('media_type') == BaseModel::MEDIA_TYPE_IMAGE){
	        $rules = [
	        	'*' => 'mimes:jpg,jpeg,png'
		        ];
	        $msg = ['*.mimes' => 'File must be of type JPG, PNG, JPEG'];
        }

	    if(\Request::input('media_type') == BaseModel::MEDIA_TYPE_VIDEO){
		    $rules = [
			    '*' => 'mimes:mp4'
		    ];

		    $msg = ['*.mimes' => 'File must be of type MP4'];
	    }

	    if(\Request::input('media_type') == BaseModel::MEDIA_TYPE_AUDIO){
		    $rules = [
			    '*' => 'mimes:mp3'
		    ];

		    $msg = ['*.mimes' => 'File must be of type MP3'];
	    }

	    if(\Request::input('media_type') == BaseModel::MEDIA_TYPE_DOCUMENT){
		    $rules = [

		    ];
	    }


	    \Validator::make($files, $rules, $msg)->validate();

	    $existing = false;

        if(\Request::input('multiple') == 'false' && $uploadable_type && $uploadable_id){
        	$existing = Media::where('uploadable_type', $uploadable_type)
		        ->where('uploadable_id', $uploadable_id)
		        ->first();
        }
	    $data = \Request::all();
        if(is_array($files)){

            foreach ($files as $key => $file){
                $request = \Request::except('file');
                $media = $existing?$existing: app(Media::class);
                $media->fill($request);
                $media->uploadable_type = $uploadable_type;
                $media->uploadable_id = $uploadable_id;
                $media->file = $file;
                $media->save();
                $ids[] = $media->id;
            }
        }

        if(\Request::ajax() || \Request::wantsJson()){
            return Media::whereIn('id', $ids)->get();
        }else{
            return redirect()->back()->with('success', 'Files uploaded');
        }
    }

    public function delete($model)
    {
	    if(!$model instanceof \Eloquent){
		    $modelClass = self::getModelClass();
		    $model = $modelClass::findOrFail($model);
	    }

	    $resp = $model->delete();
	    if(\Request::ajax() || \Request::wantsJson()){
		    return json_encode($resp);
	    }else{
		    return redirect()->back()->with('success', 'Deleted');
	    }
    }
}