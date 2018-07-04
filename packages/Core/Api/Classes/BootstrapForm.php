<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 29/01/18
 * Time: 2:06 PM
 */

namespace Czone\Core\Api\Classes;


use Czone\Theme\ThemeHelper;
use Illuminate\Support\Collection;

class BootstrapForm extends \Watson\BootstrapForm\BootstrapForm
{
    static $used = [];

	public function dateTimePicker($name, $label = null, $value = null, array $options = [])
	{
		$jsIncludes = view()->shared('jsIncludes');
		$jsIncludes['datetimepicker'] = asset('js/datetimepicker/datetimepicker.js');
		view()->share('jsIncludes', $jsIncludes);
		$cssIncludes = view()->shared('cssIncludes');
		$cssIncludes['datetimepicker'] = asset('js/datetimepicker/datetimepicker.css');
		view()->share('cssIncludes', $cssIncludes);
		$output = $this->text($name, $label, $value, $options);
		$output .= view('theme::elements.datetimepicker', ['id' => $options['id']]);
		return $output;
	}

	public function datePicker($name, $label = null, $value = null, array $options = [])
	{
		$output = $this->text($name, $label, $value, $options);
		$output .= view('theme::elements.datepicker', ['id' => $options['id']]);
		return $output;
	}

    /**
     * @author https://github.com/blueimp/jQuery-File-Upload
     *
     */
    public function fileupload($name, $label = null, $value = null, array $options = [], $uploadUrl, $deleteUrl, $formData = NULL, array $galleryOptions = []){

    	if($value && !is_array($value) && !($value instanceof Collection)){
    		$value = [$value];
	    }
        $galleryOptions = array_merge([
            'columns' => (isset($options['multiple']) && $options['multiple'] !== false)? 6: 1,
            'margin' => 15
        ], $galleryOptions);

        $jsIncludes = view()->shared('jsIncludes');
        $jsIncludes['fileupload'] = [
            asset('js/jquery.fileupload.js')
        ];

        view()->share('jsIncludes', $jsIncludes);


        $label = $this->getLabelTitle($label, $name);

        $options = array_merge([
        	'class' => 'filestyle',
	        'data-buttonBefore' => 'true',
	        'initiateVue' => true,
            'used' => isset(static::$used['fileupload'])?true: false
        ], $options);

        $options = $this->getFieldOptions($options, $name);
        $inputElement = $this->form->input('file', 'file[]', null, $options);

        $wrapperOptions = $this->isHorizontal() ? ['class' => $this->getRightColumnClass()] : [];
        $wrapperElement = '<div' . $this->html->attributes($wrapperOptions) . '>' . $inputElement . $this->getFieldError($name) . $this->getHelpText($name, $options);
        $wrapperElement .= '
        <div class="upload-status help-block"></div>
        <div class="progress">
            <div class="bar" style="width: 0%;"></div>
        </div>';
        $wrapperElement .= '</div>';
        $output = $this->getFormGroup($name, $label, $wrapperElement);
        $output .= view('theme::elements.fileupload', compact('name', 'label', 'value', 'options', 'uploadUrl', 'deleteUrl', 'formData', 'galleryOptions'));
        $output .= ThemeHelper::enableLightbox();
        static::$used['fileupload'] = true;
        return $output;
    }



    public function autocomplete($name, $label = null, $value = null, $dataSource, $options = []){
        $options = array_merge($options, [
            'data-source' => $dataSource,
            'id' => $options['identifier']
        ]);

        $output = $this->text($name, $label, $value, $options);
        $output .= view('theme::elements.autocomplete', ['id' => $options['identifier']]);
        return $output;
    }

    public function editableSelect($name, $list = [], $selected = null, $url, array $options = []){

        $options = array_merge($options, [
            'data-url' => $url
        ]);

        $output = '<div class="editable-select-wrapper" id="'.$options['identifier'].'">';
        $output .= '<span class="text" data-toggle="tooltip" style="border-bottom: 1px dashed;cursor: pointer" title="Click to Edit">'.$selected.'</span>';
        $output .= '<span class="select-wrapper dis-none">' . $this->form->select($name, $list, $selected, $options);
        $output .= '<button type="button" class="btn cancel-btn"><i class="fa fa-close"></i></button>';
        $output .= '<button type="button" class="btn ok-btn"><i class="fa fa-check-circle-o"></i></button>';
        $output .= '</span>';
        $output .= '</div>';

        $output .= view('theme::elements.editable_select', ['id' => $options['identifier']]);

        return $output;
    }

    /**
     * Create an addon text element.
     *
     * @param  string  $text
     * @param  array  $options
     * @return string
     */
    public function addonSelect($name, $list = [], $selected = null, array $options = [])
    {
        $output = $this->form->select($name, $list, $selected, array_merge(['class' => 'custom-select'], $options));
	    return $output;
    }

    public function range($name, $label = null, $value = null, array $options = []){
        $optionsField = $this->getFieldOptions(array_except($options, ['suffix', 'prefix']), $name);

        $inputElement = $this->form->input($options['type'], $name.'[min]', $value['min'], array_merge(['placeholder' => 'From'], $optionsField));
        $inputElement .= $this->form->input($options['type'],$name.'[max]', $value['max'], array_merge(['placeholder' => 'To'], $optionsField));
        $wrapperOptions = $this->isHorizontal() ? ['class' => $this->getRightColumnClass()] : [];
        $wrapperElement = '<div' . $this->html->attributes($wrapperOptions) . '>' . $inputElement . $this->getFieldError($name) . $this->getHelpText($name, $options) . '</div>';
        return $this->getFormGroup($name, $label, $wrapperElement);
    }

    public function numericStepper($name, $value = 1, $min = 1, $max = 10, array $options = []){
        $output = '<div class="input-group numeric-stepper" id="'.$options['identifier'].'">
          <span class="input-group-btn">
              <button type="button" class="btn btn-default btn-number" '.(($value <= $min)?'disabled="disabled"':'').' data-type="minus" data-field="'.$options['identifier'].'">
                  <span class="fa fa-minus"></span>
              </button>
          </span>'.
            $this->form->text($name, $value, array_merge($options, ['min' => $min, 'max' => $max, 'class' => 'form-control input-number']))
                .
          '<span class="input-group-btn">
              <button type="button" class="btn btn-default btn-number" '.(($value >= $max)?'disabled="disabled"':'').' data-type="plus" data-field="'.$options['identifier'].'">
                  <span class="fa fa-plus"></span>
              </button>
          </span>
      </div>';
	  $output .= view('theme::elements.numeric_stepper', ['id' => $options['identifier']]);
	  return $output;
    }

    public function editor($name, $label = null, $value = null, $options = array()){

	    $jsIncludes = view()->shared('jsIncludes');
		$jsIncludes['editor'] = asset('js/tinymce/tinymce.min.js');
		view()->share('jsIncludes', $jsIncludes);

	    $options = $this->getFieldOptions($options, $name);

        $inputElement = $this->form->textarea($name, $value, $options);
        $wrapperOptions = $this->isHorizontal() ? ['class' => $this->getRightColumnClass()] : [];
        $wrapperElement = '<div' . $this->html->attributes($wrapperOptions) . '>' . $inputElement . $this->getFieldError($name) . $this->getHelpText($name, $options) . '</div>';
	    $label = $this->getLabelTitle($label, $name);

        $output = $this->getFormGroup($name, $label, $wrapperElement);
        $output .= view('theme::elements.editor', ['id' => $options['id']]);
        return $output;
    }

    public function morphableSelect()
    {
	    /*$jsIncludes = view()->shared('jsIncludes');
	    $jsIncludes['morphableSelect'] = asset('js/morphable-select.js');
	    view()->share('jsIncludes', $jsIncludes);*/
	    return view('theme::elements.morphable_select');
    }

	public function select2($name, $label = null, $list = [], $selected = null, array $optionAttributes, array $select2Attributes = []){
		$jsIncludes = view()->shared('jsIncludes');
		$jsIncludes['select2'] = 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js';
		view()->share('jsIncludes', $jsIncludes);
		$cssIncludes = view()->shared('cssIncludes');
		$cssIncludes['select2'] = 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css';
		view()->share('cssIncludes', $cssIncludes);

		$element = parent::select($name, $label, $list, $selected, $optionAttributes);
		$element    .=  view('theme::elements.select2', ['id' => $optionAttributes['id'], 'select2Attributes' => $select2Attributes]);
		return $element;
	}

    /**
     * Create a select box field.
     *
     * @param  string  $name
     * @param  string  $label
     * @param  array   $list
     * @param  string  $selected
     * @param  array   $options
     * @return string
     */
    public function select($name, $label = null, $list = [], $selected = null, array $selectAttributes = [], array $optionAttributes = [])
    {
        $label = $this->getLabelTitle($label, $name);

        $selectAttributes = $this->getFieldOptions($selectAttributes, $name);
        $inputElement = $this->form->select($name, $list, $selected, $selectAttributes, $optionAttributes);

        $wrapperOptions = $this->isHorizontal() ? ['class' => $this->getRightColumnClass()] : [];
        $wrapperElement = '<div' . $this->html->attributes($wrapperOptions) . '>' . $inputElement . $this->getFieldError($name) . $this->getHelpText($name, $selectAttributes) . '</div>';

        return $this->getFormGroup($name, $label, $wrapperElement);
    }

    /**
     * Create a collection of Bootstrap checkboxes with label and checkbox as siblings
     *
     * @param  string  $name
     * @param  string  $label
     * @param  array   $choices
     * @param  array   $checkedValues
     * @param  bool    $inline
     * @param  array   $options
     * @return string
     */
    public function checkboxes2($name, $label = null, $choices = [], $checkedValues = [], $inline = false, array $options = [], array $labelOptions = [])
    {
        $elements = '';

        $i = 0;
        foreach ($choices as $value => $choiceLabel) {
            $checked = in_array($value, (array) $checkedValues);
            //$options['id'] = str_replace('[', '', str_replace(']', '', $name)).'_'.$i++;
            $options['id'] = $name.'_'.$i++;
            $labelClass = isset($labelOptions['class'])? $labelOptions['class'].' '.str_replace('[]', '', $name).'-'.str_slug($choiceLabel):str_replace('[]', '', $name).'-'.str_slug($choiceLabel);
            $elements .= $this->checkboxElement2($name, $choiceLabel, $value, $checked, $inline, $options, array_merge(['title' => $choiceLabel], $labelOptions, ['class' => $labelClass]));
        }

        $wrapperOptions = $this->isHorizontal() ? ['class' => $this->getRightColumnClass()] : [];
        $wrapperElement = '<div' . $this->html->attributes($wrapperOptions) . '>' . $elements . $this->getFieldError($name) . $this->getHelpText($name, $options) . '</div>';

        return $this->getFormGroup($name, $label, $wrapperElement);
    }

    /**
     * Create a single Bootstrap checkbox element.
     *
     * @param  string   $name
     * @param  string   $label
     * @param  string   $value
     * @param  bool     $checked
     * @param  bool     $inline
     * @param  array    $options
     * @return string
     */
    public function checkboxElement2($name, $label = null, $value = 1, $checked = null, $inline = false, array $options = [], array  $labelOptions = [])
    {
        $label = $label === false ? null : $this->getLabelTitle($label, $name);

        $labelOptions = $inline ? array_merge($labelOptions, ['class' => 'checkbox-inline']) : $labelOptions;
        $inputElement = $this->form->checkbox($name, $value, $checked, $options);
        $labelElement = '<label for="'.$options['id'].'"' . $this->html->attributes($labelOptions) . '><span>' . $label . '</span></label>';

        return $inline ? $labelElement : '<div class="checkbox">' . $inputElement . $labelElement . '</div>';
    }

	public function checkbox($name, $label = null, $value = 1, $checked = null, array $options = [])
	{
		$output = $this->hidden($name, 0);
		$output .= parent::checkbox($name, $label, $value, $checked, array_merge(['id' => $name], $options));
		return $output;
	}

	public function address($prefix = null, $label = null){
        $name = $prefix?$prefix.'_address1':'address1';

        $output = '<fieldset class="address-sub-wrapper">';
        $output .= '<legend>'.$label.'</legend>';

        $output .= $this->text('address1', false,null, ['placeholder' => 'address1', 'maxlength' => 190, 'class' => 'form-control']).$this->getFieldError('address1') . $this->getHelpText('address1');
        $output .= $this->text('address2', false, null, ['placeholder' => 'address2', 'maxlength' => 190, 'class' => 'form-control']).$this->getFieldError('address2') . $this->getHelpText('address2');

        $output .= '<div class="row">';
        $output .= '<div class="col-md-4">'. $this->text('city', false,null, ['placeholder' => 'city', 'maxlength' => 190, 'class' => 'form-control city-control']).'</div>';
        $output .= '<div class="col-md-4">'.$this->text('state', false,null, ['placeholder' => 'state', 'maxlength' => 190, 'class' => 'form-control state-control']).'</div>';
        $output .= '<div class="col-md-4">'.$this->text('zip', false,null, ['placeholder' => 'zip', 'maxlength' => 190, 'class' => 'form-control zip-control']).'</div>';
        $output.= $this->getFieldError('city') . $this->getHelpText('city');
        $output.= $this->getFieldError('state') . $this->getHelpText('state');
        $output.= $this->getFieldError('zip') . $this->getHelpText('zip');
        $output .= '</div>';

        $output .= $this->select('country_code', false, \Czone\Core\Countries\Models\Country::pluck('title', 'country_code'), null, ['class' => 'form-control', 'placeholder' => 'Country']). $this->getFieldError('country_code') . $this->getHelpText('country_code');


        $output .= '</fieldset>';

        $wrapperOptions = $this->isHorizontal() ? ['class' => $this->getRightColumnClass().' address-fields'] : ['class' => 'form-group address-fields'];
        $wrapperElement = '<div ' . $this->html->attributes($wrapperOptions) . '>' . $output . '</div>';
        return $wrapperElement;

    }

    /**
     * Get the help text for the given field.
     *
     * @param  string  $field
     * @param  array   $options
     * @return string
     */
    protected function getHelpText($field, array $options = [])
    {
        if (array_key_exists('help_text', $options)) {
            return '<span class="form-text">' . e($options['help_text']) . '</span>';
        }

        return '';
    }

    /**
     * Get the first error for a given field, using the provided
     * format, defaulting to the normal Bootstrap 3 format.
     *
     * @param  string  $field
     * @param  string  $format
     * @return mixed
     */
    public function getFieldError($field, $format = '<span class="invalid-feedback text-danger">:message</span>')
    {
        $field = $this->flattenFieldName($field);

        if ($this->getErrors()) {
            $allErrors = $this->config->get('bootstrap_form.show_all_errors');

            $errorBag = $this->getErrors()->{$this->getErrorBag()};

            if ($allErrors) {
                return implode('', $errorBag->get($field, $format));
            }

            return $errorBag->first($field, $format);
        }
    }


    public function getFieldClass($name, $class = ''){
	    $class = trim('form-control ' . $class);

	    if ($this->getErrors()) {
		    $errorBag = $this->getErrors()->{$this->getErrorBag()};
		    $field = $this->flattenFieldName($name);
		    if($errorBag->has($field)){
			    $class .= ' is-invalid';
		    }
	    }
	    return $class;
    }

    /**
     * Merge the options provided for a field with the default options
     * required for Bootstrap styling.
     *
     * @param  array  $options
     * @param  string $name
     * @return array
     */
    protected function getFieldOptions(array $options = [], $name = null)
    {
        $options['class'] = trim('form-control ' . $this->getFieldOptionsClass($options));

        if ($this->getErrors()) {
            $errorBag = $this->getErrors()->{$this->getErrorBag()};
            $field = $this->flattenFieldName($name);
            if($errorBag->has($field)){
                $options['class'] .= ' is-invalid';
            }
        }

        // If we've been provided the input name and the ID has not been set in the options,
        // we'll use the name as the ID to hook it up with the label.
        if ($name && ! array_key_exists('id', $options)) {
            $options['id'] = $name;
        }

        return $options;
    }


	public function getValueAttribute($name, $value = null){
		return $this->form->getValueAttribute($name, $value);
	}

}