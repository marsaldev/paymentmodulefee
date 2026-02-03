<?php
/**
 *  Payment Fee
 *
 * @author marsaldev <hi@marcosalvatore.dev>
 * @copyright 2015-2016 Marco Salvatore
 * @version  Release: 1.0.1
 **/

if ( !defined('_CAN_LOAD_FILES_') ) {
    exit;
}

class PaymentModuleFee extends PaymentModule {
    private $_html;

    public function __construct() {
        $this->name    = 'paymentmodulefee';
        $this->tab     = 'administration';
        $this->version = '1.0.2';
        $this->author  = 'Marco Salvatore';

//		Since 1.6
        if ( version_compare(_PS_VERSION_, '1.6', '>=') ) {
            $this->bootstrap = true;
        }

        parent::__construct();

        $this->displayName = $this->l('Payment methods fee');
        $this->description = $this->l('Add fee to your payments methods');

        // Load core Class
        $this->autoload();
    }

    public function install() {
        if ( !parent::install()
             || !$this->registerHook('displayTop')
             || !$this->registerHook('displayHeader')
             || !$this->registerHook('displayPaymentTop')
             || !$this->registerHook('actionValidateOrder')
             || !$this->registerHook('displayOrderDetail')
             || !$this->registerHook('displayAdminOrder')
             || !$this->registerHook('displayPDFInvoice')
             || !$this->registerHook('displayPDFOrderSlip')
             || !$this->_installDB()
             || !$this->_installOverride()
        ) {
            return false;
        }

        return true;
    }

    public function uninstall() {
        if ( !parent::uninstall()
             || !$this->_uninstallDB()
             || !$this->_uninstallOverride()
        ) {
            return false;
        }

        return true;
    }

    protected function _installDB() {
        include( dirname(__FILE__) . DIRECTORY_SEPARATOR . 'sql' . DIRECTORY_SEPARATOR . 'sql-install.php' );
        foreach ( $sql as $s ) {
            if ( !Db::getInstance()->execute($s) ) {
                self::_addlog('DATABASE: Installation error', 'install');

                return false;
            }
        }

        return true;
    }

    protected function _uninstallDB() {
        Db::getInstance()->execute('DROP TABLE `' . _DB_PREFIX_ . 'paymentmodulefee`');

        return true;
    }

    protected function _installOverride() {
        //Override TPL invoice.tpl
        if ( !is_writable(_PS_ROOT_DIR_ . '/pdf/invoice.tpl') ) {
            throw new Exception(sprintf(Tools::displayError('file (%s) not writable'), 'pdf/invoice.tpl'));
        }

        if ( !$this->installInvoice() ) {
            return false;
        }

        //Override TPL order-slip.tpl
        if ( !is_writable(_PS_ROOT_DIR_ . '/pdf/order-slip.tpl') ) {
            throw new Exception(sprintf(Tools::displayError('file (%s) not writable'), 'pdf/order-slip.tpl'));
        }

        if ( !$this->installOrderSlip() ) {
            return false;
        }

        return true;
    }

    protected function _uninstallOverride() {
        //Override TPL invoice.tpl
        if ( !is_writable(_PS_ROOT_DIR_ . '/pdf/invoice.tpl') ) {
            throw new Exception(sprintf(Tools::displayError('file (%s) not writable'), 'pdf/invoice.tpl'));
        }

        if ( !$this->uninstallInvoice() ) {
            return false;
        }

        //Override TPL order-slip.tpl
        if ( !is_writable(_PS_ROOT_DIR_ . '/pdf/order-slip.tpl') ) {
            throw new Exception(sprintf(Tools::displayError('file (%s) not writable'), 'pdf/order-slip.tpl'));
        }

        if ( !$this->uninstallOrderSlip() ) {
            return false;
        }

        return true;
    }

    protected function installInvoice() {
        $ret = false;

        $current_content = file(_PS_ROOT_DIR_ . '/pdf/invoice.tpl');
        $new_content     = '';
        /* Check that the settings file has not been modified already */
        foreach ( $current_content as $line ) {
            if ( strstr($line, '<!-- PaymentModuleFee Override -->') !== false ) {
                return true;
            }
        }

        foreach ( $current_content as $line ) {
            if ( strstr($line, '{if ($order_invoice->total_paid_tax_incl - $order_invoice->total_paid_tax_excl) > 0}') !== false ) {
                $new_content .= '<!-- PaymentModuleFee Override -->{if isset($order_invoice->total_fee_tax_incl) AND $order_invoice->total_fee_tax_incl > 0}<tr style="line-height:5px;"><td style="text-align: right; font-weight: bold">{l s=\'Fee Cost\' pdf=\'true\'}</td><td style="width: 17%; text-align: right;">{if $tax_excluded_display}{displayPrice currency=$order->id_currency price=$order_invoice->total_fee_tax_excl}{else}{displayPrice currency=$order->id_currency price=$order_invoice->total_fee_tax_incl}{/if}</td></tr>{/if}' . "\n";
            }
            $new_content .= $line;
        }

        $ret = (bool)file_put_contents(_PS_ROOT_DIR_ . '/pdf/invoice.tpl', $new_content);

        return $ret;
    }

    protected function uninstallInvoice() {
        $current_content = file(_PS_ROOT_DIR_ . '/pdf/invoice.tpl');
        $new_content     = '';

        foreach ( $current_content as $line ) {
            if ( strstr($line, '<!-- PaymentModuleFee Override -->') === false ) {
                $new_content .= $line;
            }
        }

        $ret = (bool)file_put_contents(_PS_ROOT_DIR_ . '/pdf/invoice.tpl', $new_content);

        return $ret;
    }

    protected function installOrderSlip() {
        $current_content = file(_PS_ROOT_DIR_ . '/pdf/order-slip.tpl');
        $new_content     = '';
        /* Check that the settings file has not been modified already */
        foreach ( $current_content as $line ) {
            if ( strstr($line, '<!-- PaymentModuleFee Override -->') !== false ) {
                return true;
            }
        }

        foreach ( $current_content as $line ) {
            if ( strstr($line, '{if ($order->total_paid_tax_incl - $order->total_paid_tax_excl) > 0}') !== false ) {
                $new_content .= '<!-- PaymentModuleFee Override -->{if isset($order_slip->total_fee_tax_incl) AND $order_slip->total_fee_tax_incl > 0}<tr style="line-height:5px;"><td style="width: 85%; text-align: right; font-weight: bold">{l s=\'Fee Cost\' pdf=\'true\'}</td><td style="width: 15%; text-align: right;">- {displayPrice currency=$order->id_currency price=$order_slip->total_fee_tax_incl}</td></tr>{/if}' . "\n";
            }
            $new_content .= $line;
        }

        $ret = (bool)file_put_contents(_PS_ROOT_DIR_ . '/pdf/order-slip.tpl', $new_content);

        return $ret;
    }

    public function uninstallOrderSlip() {
        $current_content = file(_PS_ROOT_DIR_ . '/pdf/order-slip.tpl');
        $new_content     = '';

        foreach ( $current_content as $line ) {
            if ( strstr($line, '<!-- PaymentModuleFee Override -->') === false ) {
                $new_content .= $line;
            }
        }

        $ret = (bool)file_put_contents(_PS_ROOT_DIR_ . '/pdf/order-slip.tpl', $new_content);

        return $ret;
    }

    public function getContent() {
        $this->_html = '<h2>' . $this->displayName . '</h2>';

        /* Validate & process */
        if ( Tools::isSubmit('submitModuleFee') || Tools::isSubmit('delete_id_paymentmodulefee') ||
             Tools::isSubmit('changeStatus')
        ) {
            if ( $this->_postValidation() ) {
                $this->_postProcess();
            }
            $this->_html .= $this->renderList();
        } elseif ( Tools::isSubmit('addFee') || ( Tools::isSubmit('id_paymentmodulefee') && $this->paymentFeeExists((int)Tools::getValue('id_paymentmodulefee')) ) ) {
            $this->_html .= $this->renderAddForm();
        } else {
            $this->_html .= $this->renderList();
        }

        return $this->_html;
    }

    public function renderAddForm() {
        $fields_form = array(
            'form' => array(
                'legend' => array(
                    'title' => $this->l('Configure your fee'),
                    'icon'  => 'icon-cogs'
                ),
                'input'  => array(
                    array(
                        'type'    => 'select',
                        'label'   => $this->l('Select Payment Module') . ': ',
                        'name'    => 'module',
                        'options' => array(
                            'query' => $this->_getPaymentModules(),
                            'id'    => 'name',
                            'name'  => 'displayName'
                        ),
                    ),
                    array(
                        'type'   => 'text',
                        'label'  => $this->l('Fee Percent') . ': ',
                        'name'   => 'percent',
                        'suffix' => '%'
                    ),
                    array(
                        'type'   => 'text',
                        'label'  => $this->l('Fee Fixed') . ': ',
                        'name'   => 'fixed',
                        'suffix' => ''
                    ),
                    array(
                        'type'  => 'text',
                        'label' => $this->l('Extra fixed fee'),
                        'name'  => 'extra_fixed_fee',
                    ),
                    array(
                        'type'  => 'text',
                        'label' => $this->l('Cart minimum'),
                        'name'  => 'cart_minimum',
                    ),
                    array(
                        'type'   => 'switch',
                        'label'  => $this->l('Active') . ': ',
                        'name'   => 'active_fee',
                        'values' => array(
                            array(
                                'id'    => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled')
                            ),
                            array(
                                'id'    => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled')
                            )
                        ),
                    )
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                )
            ),
        );

        if ( Tools::isSubmit('id_paymentmodulefee') && $this->paymentFeeExists((int)Tools::getValue('id_paymentmodulefee')) ) {
            $fields_form['form']['input'][] = array( 'type' => 'hidden', 'name' => 'id_paymentmodulefee' );
        }

        $helper                           = new HelperForm();
        $helper->show_toolbar             = false;
        $helper->table                    = $this->table;
        $lang                             = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
        $helper->default_form_language    = $lang->id;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $this->fields_form                = array();

        $helper->identifier    = $this->identifier;
        $helper->submit_action = 'submitModuleFee';
        $helper->currentIndex  = $this->context->link->getAdminLink('AdminModules', false) . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $helper->token         = Tools::getAdminTokenLite('AdminModules');
        $helper->tpl_vars      = array(
            'fields_value' => $this->getAddFieldsValues(),
            'languages'    => $this->context->controller->getLanguages(),
            'id_language'  => $this->context->language->id
        );

        return $helper->generateForm(array( $fields_form ));
    }

    public function getAddFieldsValues() {
        $fields = array();

        if ( Tools::isSubmit('id_paymentmodulefee') && $this->paymentFeeExists((int)Tools::getValue('id_paymentmodulefee')) ) {
            $fee                           = new paymentModuleFeeModel((int)Tools::getValue('id_paymentmodulefee'));
            $fields['module']              = $fee->module;
            $fields['id_paymentmodulefee'] = (int)Tools::getValue('id_paymentmodulefee', $fee->id);
            $fields['percent']             = Tools::getValue('percent', $fee->percent);
            $fields['fixed']               = Tools::getValue('fixed', $fee->fixed);
            $fields['cart_minimum']        = Tools::getValue('cart_minimum', $fee->cart_minimum);
            $fields['active_fee']          = Tools::getValue('active', $fee->active);
            $fields['extra_fixed_fee']     = Tools::getValue('extra_fixed_fee', $fee->extra_fixed_fee);
        } else {
            $fields['module']          = $this->_getPaymentModules();
            $fields['percent']         = '';
            $fields['fixed']           = '';
            $fields['extra_fixed_fee'] = 0;
            $fields['cart_minimum']    = 0;
            $fields['active_fee']      = 1;
        }

        return $fields;
    }

    public function renderList() {
        $fees_list = $this->getFees(false);
        foreach ( $fees_list as $key => $fee ) {
            $fees_list[ $key ]['status'] = $this->displayStatus($fee['id_paymentmodulefee'], $fee['active']);
        }
        $this->context->smarty->assign(
            array(
                'link'      => $this->context->link,
                'fees_list' => $fees_list
            )
        );

        return $this->display(__FILE__, 'list.tpl');
    }

    private function _displayAddForm() {
        // Get Payment Module
        $payments = $this->_getPaymentModules();

        $fee = null;
        if ( Tools::isSubmit('id_paymentmodulefee') && $this->paymentFeeExists((int)Tools::getValue('id_paymentmodulefee')) ) {
            $fee = new paymentModuleFeeModel((int)Tools::getValue('id_paymentmodulefee'));
        }

        $this->_html .= '
		<form action="' . Tools::safeOutput($_SERVER['REQUEST_URI']) . '" method="post">
		<fieldset class="width3">';
        if ( Tools::isSubmit('addFee') ) /* Configure legend */ {
            $this->_html .= '<legend><img src="' . _PS_ADMIN_IMG_ . 'add.gif" alt="" />' . $this->l('Configure your fee') . '</legend>';
        } elseif ( Tools::isSubmit('id_paymentmodulefee') ) /* Edit legend */ {
            $this->_html .= '<legend><img src="' . _PS_BASE_URL_ . __PS_BASE_URI__ . 'modules/' . $this->name . '/logo.gif" alt="" />' . $this->l('Edit your fee') . '</legend>';
        }
        /* Sets id fee as hidden */
        if ( $fee && Tools::getValue('id_paymentmodulefee') ) {
            $this->_html .= '<input type="hidden" name="id_slide" value="' . $fee->id . '" id="id_paymentmodulefee" />';
        }

        $this->_html .= '
		<label for="module">' . $this->l('Select Payment Module') . ' <sup>*</sup></label>
		<div class="margin-form">
			<select id="module" name="module">';
        foreach ( $payments as $payment ) {
            $this->_html .= '<option value="' . $payment['name'] . '"' . ( isset( $fee->module ) ? ( $fee->module == $payment['name'] ? ' selected="selected"' : '' ) : '' ) . '>' . $payment['displayName'] . '</option>';
        }
        $this->_html .= '</select>
		</div>
		<label for="percent">' . $this->l('Fee Percent') . '</label>
		<div class="margin-form">
			<input type="text" id="percent" name="percent" value="' . ( isset( $fee->percent ) ? $fee->percent : '' ) . '" />
		</div>
		<label for="fixed">' . $this->l('Fee Fixed') . '</label>
		<div class="margin-form">
			<input type="text" id="fixed" name="fixed" value="' . ( isset( $fee->fixed ) ? $fee->fixed : '' ) . '" />
		</div>
		<label for="active_on">' . $this->l('Active:') . '</label>
		<div class="margin-form">
			<img src="../img/admin/enabled.gif" alt="Yes" title="Yes" />
			<input type="radio" name="active_fee" id="active_on" ' . ( ( $fee && ( isset( $fee->active ) && (int)$fee->active == 0 ) ) ? '' : 'checked="checked" ' ) . ' value="1" />
			<label class="t" for="active_on">' . $this->l('Yes') . '</label>
			<img src="../img/admin/disabled.gif" alt="No" title="No" style="margin-left: 10px;" />
			<input type="radio" name="active_fee" id="active_off" ' . ( ( $fee && ( isset( $fee->active ) && (int)$fee->active == 0 ) ) ? 'checked="checked" ' : '' ) . ' value="0" />
			<label class="t" for="active_off">' . $this->l('No') . '</label>
		</div>
		<p class="center">
			<input type="submit" class="button" name="submitModuleFee" value="' . $this->l('Save') . '" />
			<a class="button" style="position:relative; padding:3px 3px 4px 3px; top:1px" href="' . AdminController::$currentIndex . '&configure=' . $this->name . '&token=' . Tools::getAdminTokenLite('AdminModules') . '">' . $this->l('Cancel') . '</a>
		</p>';
        $this->_html .= '</fieldset>
		</form>
		';
    }

    private function _postValidation() {
        $errors = array();

        if ( Tools::isSubmit('submitModuleFee') ) {
            /* Checks state (active) */
            if ( !Validate::isInt(Tools::getValue('active_fee')) || ( Tools::getValue('active_fee') != 0 && Tools::getValue('active_fee') != 1 ) ) {
                $errors[] = $this->l('Invalid fee state');
            }
            /* If edit : checks id_slide */
            if ( Tools::isSubmit('id_paymentmodulefee') ) {
                if ( !Validate::isInt(Tools::getValue('id_paymentmodulefee')) && !$this->paymentFeeExists(Tools::getValue('id_paymentmodulefee')) ) {
                    $errors[] = $this->l('Invalid id_paymentmodulefee');
                }
            }

            if ( Tools::getValue('module') && !Validate::isModuleName(Tools::getValue('module')) ) {
                $errors[] = $this->l('Invalid Payment Method');
            }
            if ( Tools::getValue('percent') && !Validate::isFloat(Tools::getValue('percent')) ) {
                $errors[] = $this->l('Invalid Percent Fee');
            }
            if ( Tools::getValue('fixed') && !Validate::isPrice(Tools::getValue('fixed')) ) {
                $errors[] = $this->l('Invalid Fixed Fee');
            }
            if ( !Tools::getValue('percent') && !Tools::getValue('fixed') ) {
                $errors[] = $this->l('A percent or fixed value is required');
            }
            if ( Tools::getValue('percent') && Tools::getValue('fixed') ) {
                $errors[] = $this->l('Please specify or the percentual or the fixed value. Not both.');
            }
            if ( $this->checkFeesConflict(Tools::getValue('module')) && !Tools::isSubmit('id_paymentmodulefee') ) {
                $errors[] = $this->l('There is already a payment fee for this payment method.');
            }
        }

        /* Display errors if needed */
        if ( count($errors) ) {
            $this->_html .= $this->displayError(implode('<br />', $errors));

            return false;
        }

        /* Returns if validation is ok */

        return true;
    }

    private function _postProcess() {
        $errors = array();

        if ( Tools::isSubmit('changeStatus') && Tools::isSubmit('id_paymentmodulefee') ) {
            $fee = new paymentModuleFeeModel((int)Tools::getValue('id_paymentmodulefee'));
            if ( $fee->active == 0 ) {
                $fee->active = 1;
            } else {
                $fee->active = 0;
            }
            $res = $fee->update();
            $this->_html .= ( $res ? $this->displayConfirmation($this->l('Configuration updated')) : $errors[] = $this->l('Configuration could not be updated') );
        } /* Processes Fee */
        elseif ( Tools::isSubmit('submitModuleFee') ) {
            /* Sets ID if needed */
            if ( Tools::getValue('id_paymentmodulefee') ) {
                $fee = new paymentModuleFeeModel((int)Tools::getValue('id_paymentmodulefee'));
                if ( !Validate::isLoadedObject($fee) ) {
                    $this->_html .= $this->displayError($this->l('Invalid id_paymentmodulefee'));

                    return;
                }
            } else {
                $fee = new paymentModuleFeeModel();
            }

            /* Sets active */
            $fee->active          = (int)Tools::getValue('active_fee');
            $fee->percent         = (float)Tools::getValue('percent');
            $fee->fixed           = (float)Tools::getValue('fixed');
            $fee->extra_fixed_fee = (float)str_replace(',', '.', Tools::getValue('extra_fixed_fee'));
            $fee->cart_minimum    = (float)Tools::getValue('cart_minimum');
            $fee->module          = Tools::getValue('module');

            /* Adds */
            if ( !Tools::getValue('id_paymentmodulefee') ) {
                if ( !$fee->add() ) {
                    $errors[] = $this->displayError($this->l('Fee could not be added'));
                }
            } /* Update */
            elseif ( !$fee->update() ) {
                $errors[] = $this->displayError($this->l('Fee could not be updated'));
            }
        } elseif ( Tools::isSubmit('delete_id_paymentmodulefee') ) {
            $fee = new paymentModuleFeeModel((int)Tools::getValue('delete_id_paymentmodulefee'));
            $res = $fee->delete();
            if ( !$res ) {
                $this->_html .= $this->displayError('Could not delete.');
            } else {
                Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true) . '&conf=1&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name);
            }
        }
        $this->l('Fee deleted');

        if ( count($errors) ) {
            $this->_html .= $this->displayError(implode('<br />', $errors));
        } elseif ( Tools::isSubmit('submitModuleFee') && Tools::getValue('id_paymentmodulefee') ) {
            Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true) . '&conf=4&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name);
        } elseif ( Tools::isSubmit('submitModuleFee') ) {
            Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true) . '&conf=3&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name);
        }
    }

    public function displayStatus( $id_paymentmodulefee, $active ) {
        $title = ( (int)$active == 0 ? $this->l('Disabled') : $this->l('Enabled') );
        $icon  = ( (int)$active == 0 ? 'icon-remove' : 'icon-check' );
        $class = ( (int)$active == 0 ? 'btn-danger' : 'btn-success' );
        $html  = '<a class="btn ' . $class . '" href="' . AdminController::$currentIndex .
                 '&configure=' . $this->name . '
				&token=' . Tools::getAdminTokenLite('AdminModules') . '
				&changeStatus&id_paymentmodulefee=' . (int)$id_paymentmodulefee . '" title="' . $title . '"><i class="' . $icon . '"></i> ' . $title . '</a>';

        return $html;
    }

    public function hookDisplayHeader( $params ) {
        $order_process_type = (int)Configuration::get('PS_ORDER_PROCESS_TYPE');

        // Rapid checkout enabled
        if ( $order_process_type == 1 ) {
            $this->context->controller->addJS($this->_path . 'views/js/paymentmodulefee.js');
        }
    }

    public function hookdisplayPaymentTop( $params ) {
        if ( !$this->active ) {
            return;
        }

        $displayFees = array();

        // Get All fees
        $fees = $this->getFees(true);
        if ( count($fees) ) {
            $paymentmodules = Hook::getHookModuleExecList('displayPayment');
            $i              = 0;
            foreach ( $paymentmodules as $payment ) {
                $fee = $this->getFeesByModule($payment['module']);
                if ( ( (float)$fee['percent']>0 || (float)$fee['fixed']>0 ) ) {
                    if ( $this->context->cart->getOrderTotal()>=$fee['cart_minimum'] ) {
                        $surcharge = Tools::ps_round($this->getTotalFees($this->context->cart->getOrderTotal(), (float)$fee['percent'], (float)$fee['fixed'], (float)$fee['extra_fixed_fee']), 3, PS_ROUND_DOWN);
                        if ( $surcharge>0 ) {
                            $displayFees[ $i ]['surcharge'] = $surcharge;
                            $displayFees[ $i ]['name']      = $payment['module'];
                            $i ++;
                        }
                    }
                }
            }
        }

        if ( count($displayFees)>0 ) {
            $this->context->controller->addJS($this->_path . 'views/js/paymentmodulefee.js');

            $this->smarty->assign('fees', $displayFees);

            return $this->display($this->name, 'views/templates/hook/paymentmodulefee.tpl');
        }
    }

    public function hookActionValidateOrder( $params ) {
        if ( !$this->active OR (Tools::getIsset('nofee') AND Tools::getValue('nofee')==true)) {
            return;
        }

        $total_fee_tax_excl = 0;
        $total_fee_tax_incl = 0;

        $order = $params['order'];
        $fee   = $this->getFeesByModule($order->module);
        if ( ( (float)$fee['percent']>0 || (float)$fee['fixed']>0 ) ) {
            $cart = new Cart((int)( $order->id_cart ));
            if ( $cart->getOrderTotal()>=$fee['cart_minimum'] ) {
                $_POST['noPaymentFee'] = true;
                $surcharge             = Tools::ps_round($this->getTotalFees($cart->getOrderTotal(), (float)$fee['percent'], (float)$fee['fixed'], (float)$fee['extra_fixed_fee']), 2);

                /*echo 'total_paid_tax_excl : '.$order->total_paid_tax_excl.'<br />';
                echo 'total_paid_tax_incl : '.$order->total_paid_tax_incl.'<br />';
                echo 'total_shipping : '.$order->total_shipping.'<br />';
                echo 'total_paid : '.$order->total_paid.'<br />';
                echo 'total_products : '.$order->total_products.'<br />';
                echo 'total_products_wt : '.$order->total_products_wt.'<br />';
                echo 'surcharge : '.$surcharge;
                die();*/

                //FIX tax incl total order
                $order->total_paid += $surcharge;
                $order->total_paid_tax_incl += $surcharge;

                //FIX tax excl total order
                $order->total_paid_tax_excl = (float)Tools::ps_round(( $order->total_paid_tax_incl / ( ( $order->carrier_tax_rate / 100 ) + 1 ) ), 2);
                $order->update();

                $original_total_tax_incl = $order->total_paid_tax_incl;
                if ( $fee['fixed']>0 ) {
                    $original_total_tax_incl -= (float)$fee['fixed'];
                }
                if ( $fee['percent']>0 ) {
                    $original_total_tax_incl = (float)Tools::ps_round($original_total_tax_incl / ( ( $fee['percent'] / 100 ) + 1 ), 2);
                }
                if($fee['extra_fixed_fee']>0){
                    $original_total_tax_incl -= (float)$fee['extra_fixed_fee'];
                }

                $total_fee_tax_incl = $surcharge;
                $total_fee_tax_excl = (float)Tools::ps_round(( $total_fee_tax_incl / ( ( $order->carrier_tax_rate / 100 ) + 1 ) ), 2);
            }

            //Update Shipping
            //$order->total_shipping -= $total_fee_tax_incl;
            //$order->total_shipping_tax_incl -= $total_fee_tax_incl;
            //$order->total_shipping_tax_excl = (float)Tools::ps_round(($order->total_shipping_tax_incl / (($order->carrier_tax_rate / 100) + 1)) ,2);
            //$order->update();

            //Update Order Carrier Table
            //Db::getInstance()->execute('UPDATE `'._DB_PREFIX_.'order_carrier` SET `shipping_cost_tax_incl` = '.$order->total_shipping_tax_incl.' AND `shipping_cost_tax_excl` = '.$order->total_shipping_tax_excl.' WHERE `id_order` = '.$order->id);
        }

        if ( $total_fee_tax_incl>0 ) {
            Db::getInstance()->execute('INSERT INTO `' . _DB_PREFIX_ . 'paymentmodulefee_order` (`id_order`, `total_fee_tax_excl`, `total_fee_tax_incl`, `date_add`, `date_upd`) VALUES (' . $order->id . ', ' . $total_fee_tax_excl . ', ' . $total_fee_tax_incl . ', NOW(), NOW())');
        }
    }

    public function hookdisplayOrderDetail( $params ) {
        // Check if order have payment fees
        $row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT * 
		FROM `' . _DB_PREFIX_ . 'paymentmodulefee_order`
		WHERE `id_order` = ' . (int)( $params['order']->id ));

        if ( isset( $row['id_order'] ) ) {
            $this->smarty->assign(array(
                'total_fee_tax_excl' => $row['total_fee_tax_excl'],
                'total_fee_tax_incl' => $row['total_fee_tax_incl'],
                'return_allowed'     => (int)( $params['order']->isReturnable() ),
                'order'              => $params['order']
            ));

            return $this->display($this->name, 'views/templates/hook/orderDetailFee.tpl');
        }
    }

    public function hookdisplayAdminOrder( $params ) {
        $id_order = $params['id_order'];
        // Check if order have payment fees
        $row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT * 
		FROM `' . _DB_PREFIX_ . 'paymentmodulefee_order`
		WHERE `id_order` = ' . (int)( $id_order ));

        if ( isset( $row['id_order'] ) ) {
            echo '
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<div class="panel-heading"><i class="icon-money"></i> ' . $this->l('Payment fee') . '</div>
						<dl class="well list-detail">
							<dt>' . $this->l('Total fee (tax excl.)') . ':</dt>
							<dd>' . Tools::displayPrice($row['total_fee_tax_excl']) . '</dd>
							
							<dt>' . $this->l('Total fee (tax incl.)') . ':</dt>
							<dd>' . Tools::displayPrice($row['total_fee_tax_incl']) . '</dd>
						</dl>
					</div>
				</div>
			</div>';
        }
    }

    public function hookDisplayPDFInvoice( $params ) {
        $order_invoice = $params['object'];
        if ( !( $order_invoice instanceof OrderInvoice ) ) {
            return;
        }

        $order = new Order((int)$order_invoice->id_order);

        // Check if order have payment fees
        $row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT * 
		FROM `' . _DB_PREFIX_ . 'paymentmodulefee_order`
		WHERE `id_order` = ' . (int)( $order->id ));

        if ( isset( $row['id_order'] ) ) {
            $order_invoice->total_fee_tax_excl = $row['total_fee_tax_excl'];
            $order_invoice->total_fee_tax_incl = $row['total_fee_tax_incl'];

            // TAX TAB
            $html = '
			<table style="width: 100%;">
				<tr>
					<td style="width: 3%"></td>
					<td style="width: 97%">
						<table style="width: 70%" >
							<tr style="line-height:-4px;">
								<td style="width: 30%">' . $this->l('Fee') . '</td>
								<td style="width: 20%; text-align: right;">' . $order->carrier_tax_rate . ' %</td>
								<td style="width: 20%; text-align: right;">' . Tools::displayPrice($row['total_fee_tax_excl']) . '</td>
								<td style="width: 20%; text-align: right;">' . Tools::displayPrice($row['total_fee_tax_incl'] - $row['total_fee_tax_excl']) . '</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>';

            return $html;
        }
    }

    public function hookDisplayPDFOrderSlip( $params ) {
        $order_slip = $params['object'];
        if ( !( $order_slip instanceof OrderSlip ) ) {
            return;
        }

        $order = new Order((int)$order_slip->id_order);

        // Check if order have payment fees
        $row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT * 
		FROM `' . _DB_PREFIX_ . 'paymentmodulefee_order`
		WHERE `id_order` = ' . (int)( $order->id ));

        if ( isset( $row['id_order'] ) ) {
            $order_slip->total_fee_tax_excl = $row['total_fee_tax_excl'];
            $order_slip->total_fee_tax_incl = $row['total_fee_tax_incl'];

            // TAX TAB
            $html = '
			<table style="width: 100%;">
				<tr>
					<td style="width: 3%"></td>
					<td style="width: 97%">
						<table style="width: 70%" >
							<tr style="line-height:-4px;">
								<td style="width: 30%">' . $this->l('Fee') . '</td>
								<td style="width: 20%; text-align: right;">' . $order->carrier_tax_rate . ' %</td>
								<td style="width: 20%; text-align: right;">- ' . Tools::displayPrice($row['total_fee_tax_excl']) . '</td>
								<td style="width: 20%; text-align: right;">- ' . Tools::displayPrice($row['total_fee_tax_incl'] - $row['total_fee_tax_excl']) . '</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>';

            return $html;
        }
    }

    private function checkFeesConflict( $payment_module ) {
        $fees = $this->getFees(false);
        foreach ( $fees as $fee ) {
            if ( strcmp($fee['module'], $payment_module) == 0 ) {
                return true;
            }
        }

        return false;
    }

    public function getTotalFees( $amount, $percent, $fixed, $extra_fixed_fee ) {
        $fees = 0;
        if ( $amount>0 ) {
            if ( $percent>0 ) {
                $fees = $amount * ( $percent / 100 );
            }

            if ( $fixed>0 ) {
                $fees += $fixed;
            }

            if ( $extra_fixed_fee ) {
                $fees += $extra_fixed_fee;
            }
        }

        return $fees;
    }

    /*public function getFeesByCart($with_taxes = true, $order_total = 0, $type)
    {
        $fees = 0;

        if(!$this->active OR !$order_total)
            return $fees;

        $context = Context::getContext();
        $page_name = $context->smarty->tpl_vars['page_name']->value;
        $page_name = explode('-', $page_name);

        if(count($page_name) < 3)
            return;

        foreach($page_name as &$v)
            $v = "'".$v."'";

        //print_r($page_name);
        //die();

        // Get All fees
        $all_fees = $this->getFees(true);
        if(count($all_fees))
        {
            $page_name = implode(',', $page_name);
            $sqlFees = $this->getFeesByModules($page_name);
            if(((float)$sqlFees['percent'] > 0 || (float)$sqlFees['fixed'] > 0))
                $fees = Tools::ps_round($this->getTotalFees($order_total, (float)$sqlFees['percent'], (float)$sqlFees['fixed'], $sqlFees['extra_fixed_fee']), 2);
        }

        return $fees;
    }*/

    public function getFeesByCart( $use_tax = true, $id_cart ) {
        $fees = 0;

        if ( !$this->active ) {
            return $fees;
        }

        $context = Context::getContext();

        if ( $context->controller->controller_type == 'admin' ) {
            $order = Order::getOrderByCartId($id_cart);
            if ( $order ) {
                $taxes = PaymentModuleFeeModel::getTaxesByIdOrder($order);
                if ( $taxes ) {
                    if ( $use_tax ) {
                        $fees = $taxes['tax_incl'];
                    } else {
                        $fees = $taxes['tax_excl'];
                    }
                }
            }
        } else {
            if ( !isset( $context->smarty->tpl_vars['page_name'] ) ) {
                return $fees;
            }

            $page_name = $context->smarty->tpl_vars['page_name']->value;
            $page_name = explode('-', $page_name);

            if ( count($page_name)<3 ) {
                return $fees;
            }

            foreach ( $page_name as &$v ) {
                $v = "'" . $v . "'";
            }

//            print_r($page_name);
//            die();

            // Get All fees
            $all_fees = $this->getFees(true);
            if ( count($all_fees) ) {
                $page_name = implode(',', $page_name);
                $sqlFees   = $this->getFeesByModules($page_name);
                if ( ( (float)$sqlFees['percent']>0 || (float)$sqlFees['fixed']>0 ) ) {
                    $_POST['noPaymentFee'] = true;
                    $cart                  = new Cart($id_cart);
                    $orderTotal            = $cart->getOrderTotal($use_tax, Cart::BOTH);
                    if ( $orderTotal>=$sqlFees['cart_minimum'] ) {
                        $fees = Tools::ps_round($this->getTotalFees($orderTotal, (float)$sqlFees['percent'], (float)$sqlFees['fixed'], (float)$sqlFees['extra_fixed_fee']), 2);
                    }
                }
            }
        }

        return $fees;
    }

    public function getFeesByModule( $module ) {
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT * 
		FROM `' . _DB_PREFIX_ . 'paymentmodulefee`
		WHERE `active` = 1
		AND `module` = \'' . $module . '\'');
    }

    public function getFeesByModules( $modules ) {
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT * 
		FROM `' . _DB_PREFIX_ . 'paymentmodulefee`
		WHERE `active` = 1
		AND `module` IN (' . $modules . ')');
    }

    public function getFees( $active = null ) {
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
		SELECT *
		FROM ' . _DB_PREFIX_ . 'paymentmodulefee' .
                                                             ( $active ? ' WHERE `active` = 1' : ' ' ));
    }

    public function paymentFeeExists( $id_paymentmodulefee ) {
        $req = 'SELECT `id_paymentmodulefee`
				FROM `' . _DB_PREFIX_ . 'paymentmodulefee`
				WHERE `id_paymentmodulefee` = ' . (int)$id_paymentmodulefee;
        $row = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($req);

        return ( $row );
    }

    private function _getPaymentModules() {
        $payment_modules = array();
        $modules         = Module::getModulesOnDisk();
        $i               = 0;

        foreach ( $modules AS $module ) {
            if ( $module->tab == 'payments_gateways' ) {
                if ( $module->id ) {
                    $payment_modules[ $i ]['id']          = $module->id;
                    $payment_modules[ $i ]['name']        = $module->name;
                    $payment_modules[ $i ]['displayName'] = $module->displayName;
                    $i ++;
                }
            }
        }

        return $payment_modules;
    }

    private function autoload() {
        $classes = scandir(_PS_MODULE_DIR_ . DIRECTORY_SEPARATOR . $this->name . DIRECTORY_SEPARATOR . 'classes' . DIRECTORY_SEPARATOR);
        foreach ( $classes as $class ) {
            if ( $class != '.' && $class != '..' && $class != 'index.php' ) {
                require_once( _PS_MODULE_DIR_ . DIRECTORY_SEPARATOR . $this->name . DIRECTORY_SEPARATOR . 'classes' . DIRECTORY_SEPARATOR . $class );
            }
        }
    }
}