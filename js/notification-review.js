jQuery(document).ready(function($) {
	$('#reset-filters').on('click', function() {
		var $form = $('#notification-review-form');
		$form.find('input[name="s"]').val('');
		$form.find('select[name="status"]').val('active');
		$form.find('select[name="notif_status"]').val('all');
		$form.find('select[name="form_id"]').val('all');
		$form.submit();
	});
});