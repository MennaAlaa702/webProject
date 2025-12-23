
function onlyNumbers(evt) {
   var charCode = evt.which ? evt.which : evt.keyCode;

    if (charCode >= 48 && charCode <= 57) {
        return true;
    } else {
        return false;
    }
}

function numbersOnly(input) {
    input.value = input.value.replace(/[^0-9]/g, "");

    if (input.value === "") {
        input.style.border = "2px solid gray";
    } else {
        input.style.border = "2px solid green";
    }
}
