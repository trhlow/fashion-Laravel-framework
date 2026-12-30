import './bootstrap';

const authDialog = document.querySelector('[data-auth-dialog]');
if (authDialog?.showModal) {
    // HTML vẫn hiển thị form khi JavaScript bị tắt.
    authDialog.removeAttribute('open');
    authDialog.showModal();
    const closeLink = authDialog.querySelector('[data-auth-close]');
    authDialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeLink.click();
    });
    authDialog.addEventListener('click', (event) => {
        if (event.target === authDialog) closeLink.click();
    });
}

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const field = document.getElementById(button.getAttribute('aria-controls'));
    button.hidden = false;
    button.addEventListener('click', () => {
        const show = field.type === 'password';
        field.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
    });
});

// Đóng menu trên header khi bấm ra ngoài hoặc nhấn Esc.
const closeDropdowns = (except = null) => {
    document.querySelectorAll('details[data-dropdown][open]').forEach((menu) => {
        if (menu !== except) menu.open = false;
    });
};

document.addEventListener('click', (event) => closeDropdowns(event.target.closest('details[data-dropdown]')));
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeDropdowns();
});

import './shop';
