document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const inputs = form.querySelectorAll('input[required]');
            let valid = true;
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.border = '1px solid red';
                } else {
                    input.style.border = '';
                }
            });
            if (!valid) e.preventDefault();
        });
    });

    const couponInput = document.getElementById('coupon');
    if (couponInput) {
        couponInput.addEventListener('blur', () => {
            alert('Kupon kontrol ediliyor...');
        });
    }
});