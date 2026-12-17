document.addEventListener("DOMContentLoaded", () => {
    const links = document.querySelectorAll("header nav ul li a");
    const items = document.querySelectorAll("header nav ul li");
    links.forEach((link) => {
        link.addEventListener("click", (event) => {
            const clickedItem = link.closest("li");
            if (!clickedItem) return;
            items.forEach((item) => item.classList.remove("selected"));
            clickedItem.classList.add("selected");
        });
    });
});