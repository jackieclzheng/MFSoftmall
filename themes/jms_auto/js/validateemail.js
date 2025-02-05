// 校验函数
function validateContact(value) {
    if (!value || value.trim().length === 0) {
        return false;
    }
    var emailPattern = new RegExp("^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}$");
    return emailPattern.test(value);
}

function clearErrorStyle(input) {
    input.css({
        'border': '1px solid #ddd',
        'box-shadow': 'none'
    });
}

function highlightError(input) {
    input.css({
        'border': '1px solid #ff4d4f',
        'box-shadow': '0 0 3px rgba(255,77,79,0.3)'
    });
}

// $('#quantity_' + productId).on('input', function() {
//     // ...existing code...
// });

// var quantity = $('#quantity_' + productId).val();
// var hiddenQuantity = $('#hiddenQuantity_' + productId);
// var hiddenTotalPrice = $('#hiddenTotalPrice_' + productId);

