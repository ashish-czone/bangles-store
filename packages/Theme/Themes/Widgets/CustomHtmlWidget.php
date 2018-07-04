<?php

namespace Czone\Theme\Themes\Widgets;

use Czone\Theme\Widgets\WidgetContract;

class CustomHtmlWidget extends WidgetContract
{

    public function getId()
    {
        return 'themes::custom_html';
    }

    public function display($options = [], $position = NULL, $id)
    {
        return view('themes::themes.custom-html-widget', compact('options', 'position', 'id'));
    }

    public function settingsForm($edit = false, $options = [])
    {
        $fields = [];
        $fields[] = \BsForm::editor('options[content]', 'Content', null, ['id' => 'custom-html-widget-editor']);
        return $fields;
    }
}