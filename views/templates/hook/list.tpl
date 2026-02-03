{*
* 2007-2014 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2014 PrestaShop SA
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}
<div class="panel"><h3><i class="icon-list-ul"></i> {l s='Fees list' mod='paymentmodulefee'}
	<span class="panel-heading-action">
		<a id="desc-product-new" class="list-toolbar-btn" href="{$link->getAdminLink('AdminModules')}&configure=paymentmodulefee&addFee=1">
			<span title="" data-toggle="tooltip" class="label-tooltip" data-original-title="{l s='Add new' mod='paymentmodulefee'}" data-html="true">
				<i class="process-icon-new "></i>
			</span>
		</a>
	</span>
	</h3>
	<div id="feesContent">
		<div id="fees">
		{if $fees_list|count>0}
			{foreach from=$fees_list item=fee}
				<div id="fees_{$fee.id_paymentmodulefee}" class="panel">
					<div class="row">
						<div class="col-xs-2 col-md-1">
							#{$fee.id_paymentmodulefee}
						</div>
						<div class="col-xs-5 col-md-2">
							{$fee.module}
						</div>
						<div class="col-xs-5 col-md-3">
							{if $fee.percent>0}
									+ {$fee.percent} %
								{else}
									+ {$fee.fixed} (fixed amount)
								{/if}
						</div>
						<div class="col-xs-12 col-md-6">
							<div class="btn-group-action pull-right">
								{$fee.status}
								<a class="btn btn-default"
									href="{$link->getAdminLink('AdminModules')}&configure=paymentmodulefee&id_paymentmodulefee={$fee.id_paymentmodulefee}">
									<i class="icon-edit"></i>
									{l s='Edit' mod='paymentmodulefee'}
								</a>
								<a class="btn btn-default"
									href="{$link->getAdminLink('AdminModules')}&configure=paymentmodulefee&delete_id_paymentmodulefee={$fee.id_paymentmodulefee}">
									<i class="icon-trash"></i>
									{l s='Delete' mod='paymentmodulefee'}
								</a>
							</div>
						</div>
					</div>
				</div>
			{/foreach}
		{else}
			<div class="row">
				<div class="col-xs-12">{l s='You have not added any fees yet.' mod='paymentmodulefee'}</div>
			</div>
		{/if}
		</div>
	</div>
</div>