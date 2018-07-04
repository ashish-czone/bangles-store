<?php

namespace Czone\Theme\Widgets\Models;

use Czone\Core\Position\Traits\PositionTrait;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

class Widget extends \Eloquent
{
	use PositionTrait;

    var $rules = [
        'widget' => 'required|max:255',
        'theme_position' => 'required|max:255',
	    'title' =>  'max:1000',
	    'options'   =>  'max:10000'

    ];

    var $casts = [
        'options' => 'array'
    ];

	public $positionGroup = ['theme', 'theme_position'];

	protected $fillable = ['title', 'published', 'widget', 'position', 'theme_position', 'theme', 'options'];

	protected $attributes = [
		'published' =>  1
	];

}