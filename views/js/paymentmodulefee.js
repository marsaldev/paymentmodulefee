$(function () {
	// Get Ajax
	$(document).ajaxComplete(function(event, jqxhr, settings) {
		//console.log(event);
		//console.log(jqxhr);
		//console.log(settings);
		setFees();
	});

	setFees();
});

function setFees() {
	$('#appliedfees .fee').each(function () {
		var payment = $(this).attr('name').replace('f_', '');
		var fee = $(this).val();
		$('#HOOK_PAYMENT p.payment_module').each(function () {
			var href = $(this).find('a').attr('href');
			//console.log(href);
			if (href.search(payment) != -1) {
				if (!($(this).find('b.paymentmodulefee').length))
					$(this).find('a').append('- <b class="paymentmodulefee">' + feeText + ' : ' + fee + '</b>');
				return false;
			}
			// Check Img
			var src = $(this).find('a img').attr('src');
			if (typeof(src) !== 'undefined')
				if (src.search(payment) != -1) {
					if (!($(this).find('b.paymentmodulefee').length))
						$(this).find('a').append('- <b class="paymentmodulefee">' + feeText + ' : ' + fee + '</b>');
					return false;
				}

			var payclass = $(this).attr('class');
			//console.log(payclass);
			if (payclass.search(payment) != -1) {
				if (!($(this).find('b.paymentmodulefee').length))
					$(this).find('a').append('- <b class="paymentmodulefee">' + feeText + ' : ' + fee + '</b>');
				return false;
			}

		});
	});
}