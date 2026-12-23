document.addEventListener("DOMContentLoaded", function () {
    var toggle = document.getElementsByClassName("dropdown_toggle")[0];
    var menu = document.getElementsByClassName("dropdown")[0];
    if (toggle == null || menu == null) {
        return;
    }
    toggle.onclick = function (event) {
        event.preventDefault();
        event.stopPropagation();
        if (menu.style.display == "block") {
            menu.style.display = "none";
        } else {
            menu.style.display = "block";
        }
    };
    menu.onclick = function (event) {
        event.stopPropagation();
    };
    document.onclick = function () {
        menu.style.display = "none";
    };
});