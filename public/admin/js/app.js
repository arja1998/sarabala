document.addEventListener("DOMContentLoaded", function () {

    const toggle = document.querySelector(".toggle-sidebar");
    const sidebar = document.querySelector(".sidebar");
    const main = document.querySelector(".main");

    if (toggle) {

        toggle.addEventListener("click", function () {

            if (window.innerWidth <= 991) {

                sidebar.classList.toggle("active");

            } else {

                sidebar.classList.toggle("collapsed");
                main.classList.toggle("expanded");

            }

        });

    }

});