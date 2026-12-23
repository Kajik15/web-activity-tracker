document.addEventListener("DOMContentLoaded", function () {
    var openLinks = document.querySelectorAll(".modal_open");
    var dialogs = document.querySelectorAll("dialog.modal");

    function isOutside(event, dialog) {
        var box = dialog.getBoundingClientRect();
        return event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom;
    }

    for (var i = 0; i < openLinks.length; i++) {
        openLinks[i].addEventListener("click", function (event) {
            event.preventDefault();
            var dialog = document.getElementById(this.getAttribute("href").substring(1));
            if (dialog == null) {
                return;
            }
            dialog.showModal();
            document.body.style.overflow = "hidden";
        });
    }

    for (var j = 0; j < dialogs.length; j++) {
        let startedOutside = false;

        dialogs[j].addEventListener("pointerdown", function (event) {
            startedOutside = isOutside(event, this);
        });
        dialogs[j].addEventListener("click", function (event) {
            if (startedOutside && isOutside(event, this)) {
                this.close();
            }
            startedOutside = false;
        });

        var links = dialogs[j].querySelectorAll("a");
        for (var k = 0; k < links.length; k++) {
            links[k].addEventListener("click", function (event) {
                if (this.getAttribute("href") == "#") {
                    event.preventDefault();
                }
                this.closest("dialog").close();
            });
        }

        dialogs[j].addEventListener("close", function () {
            document.body.style.overflow = "";
        });
    }
});