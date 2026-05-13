document.addEventListener("DOMContentLoaded", function() {
    var modal = document.querySelector(".form-auth");
    var btn = document.querySelector(".reg");

    if (btn && modal) {
        btn.addEventListener('click', function() {
            modal.style.display = "block";
        });

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        };
    }
});