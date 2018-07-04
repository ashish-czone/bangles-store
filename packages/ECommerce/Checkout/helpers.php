<?php

	function calculateTax($itemPrice = 0, $itemQty = 0, $taxRate = 0)
	{
		return (($itemPrice*$itemQty) * $taxRate)/100;
	}