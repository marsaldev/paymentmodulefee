<script type="text/javascript">
	// <![CDATA[
	var feeText = "{l s='Additional cost' mod='paymentmodulefee'}";
	//]]>
</script>
<p id="appliedfees" class="hidden">
{foreach from=$fees item=fee name=fees}
	<input class="fee" type="hidden" name="f_{$fee.name}" value="{convertPrice price=$fee.surcharge}" />
{/foreach}
</p>
{addJsDefL name=feeText}{l s='Additional cost' mod='paymentmodulefee'}{/addJsDefL}