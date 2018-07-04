<?php

namespace Czone\ProductImport\Classes;

abstract class CsvAdapter {

	abstract public function import(array $data);
}