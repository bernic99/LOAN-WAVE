const loanAmountInput = document.getElementById('loanAmount');
loanAmountInput.addEventListener('input', () => {
    let value = loanAmountInput.value.replace(/[^0-9.]/g, "");
    if (value) {
        value = parseFloat(value).toFixed(2);
        loanAmountInput.value = "$" + Number(value).toLocaleString();
    } else {
        loanAmountInput.value = "";
    }
});
const loanAmountInput2 = document.getElementById('Amount');
loanAmountInput2.addEventListener('input', () => {
    let value = loanAmountInput2.value.replace(/[^0-9.]/g, "");
    if (value) {
        value = parseFloat(value).toFixed(2);
        loanAmountInput2.value = "$" + Number(value).toLocaleString();
    } else {
        loanAmountInput2.value = "";
    }
});














