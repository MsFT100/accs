document.addEventListener('DOMContentLoaded', function () {
	var select = document.querySelector('#contact-form select[name="service"]');
	if (!select || !select.options.length) {
		return;
	}

	var placeholder = select.options[0];
	if (placeholder && placeholder.value === '' && placeholder.textContent.trim() === '---') {
		placeholder.textContent = 'Select a service...';
	}
});
