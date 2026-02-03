<script type="text/javascript">
{literal}
var fee_html = '<tr class="item"><td colspan="1"><strong>{/literal}{l s='Total fee' mod='paymentmodulefee'} {if $use_tax}{l s='(tax incl.)' mod='paymentmodulefee'}{literal}</strong></td><td colspan="{/literal}{if $return_allowed || $order->hasProductReturned()}{if $order->hasProductReturned() && $return_allowed}{literal}6{/literal}{else}{literal}5{/literal}{/if}{else}{literal}4{/literal}{/if}{literal}">{/literal}{literal} <span class="price">{/literal}{displayWtPriceWithCurrency price=$total_fee_tax_incl currency=$currency}{literal}</span> {/literal}{else}{literal} <span class="price">{/literal}{displayWtPriceWithCurrency price=$total_fee_tax_excl currency=$currency}{literal}</span> {/literal}{/if}{literal}</td>></tr>';
$(document).ready(function() {
	$('#order-detail-content table tfoot tr:last').before(fee_html);
});
{/literal}
</script>