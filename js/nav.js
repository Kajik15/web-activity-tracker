document.addEventListener("DOMContentLoaded", () => {
    const links = document.querySelectorAll("header nav ul li a");
    const items = document.querySelectorAll("header nav ul li");
    const dropdown = document.querySelector(".login_dropdown");
    const dropdownItem = dropdown ? dropdown.closest("li") : null;
    links.forEach((link) => {
        link.addEventListener("click", (event) => {
            const clickedItem = link.closest("li");
            if (!clickedItem) return;
            if (dropdown && dropdown.contains(link)) return;
            if (clickedItem === dropdownItem) {
                if (clickedItem.classList.contains("selected")) {
                    clickedItem.classList.remove("selected");
                } else {
                    clickedItem.classList.add("selected");
                }
                return;
            }
            items.forEach((item) => item.classList.remove("selected"));
            clickedItem.classList.add("selected");
        });
    });
    document.addEventListener("click", (event) => {
        if (dropdownItem && !dropdownItem.contains(event.target)) {
            dropdownItem.classList.remove("selected");
        }
    });
    var openLinks = document.querySelectorAll(".modal_open");
    var dialogs = document.querySelectorAll("dialog.modal");
    for (var i = 0; i < openLinks.length; i++) {
        openLinks[i].addEventListener("click", function (event) {
            event.preventDefault();
            var id = this.getAttribute("href").substring(1);
            var dialog = document.getElementById(id);
            if (dialog == null) {
                return;
            }
            dialog.showModal();
            document.body.style.overflow = "hidden";
        });
    }
});