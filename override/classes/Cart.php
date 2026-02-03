<?php

class Cart extends CartCore
{
	public function getTotalShippingCost($delivery_option = null, $use_tax = true, Country $default_country = null)
	{
		$total_shipping = parent::getTotalShippingCost($delivery_option, $use_tax, $default_country);
		
		if(!Tools::getIsset('noPaymentFee'))
		{
			$paymentmodulefee = Module::getInstanceByName('paymentmodulefee');
			$total_shipping += $paymentmodulefee->getFeesByCart($use_tax, $this->id);
		}
		else
			unset($_POST['noPaymentFee']);

		return $total_shipping;
	}
}