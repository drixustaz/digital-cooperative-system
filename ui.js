document.addEventListener("DOMContentLoaded", function () {
    var sidebar = document.querySelector(".sidebar");
    var topbar = document.querySelector(".topbar");

    if (!sidebar || !topbar) {
        return;
    }

    var button = document.createElement("button");
    button.type = "button";
    button.className = "nav-toggle";
    button.setAttribute("aria-label", "Open menu");
    button.innerHTML = "<span></span><span></span><span></span>";
    topbar.prepend(button);

    function closeMenu() {
        document.body.classList.remove("nav-open");
        button.setAttribute("aria-label", "Open menu");
    }

    button.addEventListener("click", function () {
        var open = document.body.classList.toggle("nav-open");
        button.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    });

    sidebar.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", closeMenu);
    });

    document.addEventListener("click", function (event) {
        if (!document.body.classList.contains("nav-open")) {
            return;
        }

        if (sidebar.contains(event.target) || button.contains(event.target)) {
            return;
        }

        closeMenu();
    });
});
