window.onload = function() {
    var alertBox = document.getElementById('alert-box');
    if (alertBox) {
        setTimeout(function() {
            alertBox.style.display = 'none';
        }, 5000); 
    }
};