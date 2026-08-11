import './bootstrap';

const menuButton = document.querySelector('.mobile-menu');
const sidebar = document.querySelector('.sidebar');

menuButton?.addEventListener('click', () => {
	sidebar?.classList.toggle('open');
});

document.addEventListener('click', async (event) => {
	const button = event.target.closest('.copy-command-button');
	if (!button) {
		return;
	}

	const targetId = button.getAttribute('data-copy-target');
	const target = targetId ? document.getElementById(targetId) : null;
	if (!target) {
		return;
	}

	try {
		await navigator.clipboard.writeText(target.textContent || '');
		const originalText = button.textContent;
		button.textContent = 'Copied!';
		button.disabled = true;
		setTimeout(() => {
			button.textContent = originalText;
			button.disabled = false;
		}, 1400);
	} catch (error) {
		console.error('Clipboard copy failed:', error);
	}
});
