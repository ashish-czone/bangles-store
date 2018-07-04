<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 18/06/18
 * Time: 3:42 PM
 */

namespace Czone\Theme\Themes\Widgets;


use Czone\Cms\Models\Content;
use Czone\Cms\Models\ContentType;
use Czone\Core\Api\BaseModel;
use Czone\Theme\Widgets\WidgetContract;

class GridWidget extends WidgetContract
{

    public function getId()
    {
        return 'themes::grid';
    }

    public function display($options = [], $position = NULL, $id)
    {
    	$items = Content::with('image')->where('type', $options['type'])
		            ->where('status', BaseModel::STATUS_PUBLISHED)
                    ->get();

	    $options['items'] = $items?$items:[];

        return view('themes::themes.horizontal-grids-widget', compact('options', 'position', 'id'));
    }

    public function settingsForm($edit = false, $options = [])
    {
        $fields = [];

	    $fields[] = \BsForm::select('options[type]', 'Type', ContentType::pluck('title', 'id'));
	    $fields[] = \BsForm::text('options[columns]', 'Columns');
	    $fields[] = \BsForm::select('options[layout]', 'Layout', [
	    	'theme::layouts.card'  =>  'Card',
		    'theme::layouts.card-left-image-circle' => 'Circle Left Image',
		    'theme::layouts.card-top-image-circle'  => 'Circle Top Image',
            'theme::layouts.card-main-image'  => 'Main Image'
	    ]);

	    return $fields;
    }

	public function validationRules(){
		return [
			'type'  =>  'required'
		];
	}
}