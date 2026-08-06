import 'bootstrap/dist/js/bootstrap.bundle.min.js';

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.quantity-input').forEach(function (input) {
        input.addEventListener('change', function () {
            this.form.submit();
        });
    });

    const cardNumber = document.getElementById('card_number');
    if (cardNumber) {
        cardNumber.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 16).replace(/(\d{4})(?=\d)/g, '$1 ');
        });
    }
});

window.vexiaCart = {
    updateQuantity(productId, value) {
        const form = document.getElementById('quantity-form-' + productId);
        if (form) {
            form.querySelector('input[name="quantity"]').value = value;
            form.submit();
        }
    },
};
