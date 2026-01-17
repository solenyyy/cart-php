document.addEventListener("DOMContentLoaded", () => {
    const theme = localStorage.getItem("theme");
    const language = localStorage.getItem("language");

    if (theme) document.body.dataset.theme = theme;
    if (language) document.documentElement.lang = language;
});

document.querySelectorAll("select").forEach(select => {
    select.addEventListener("change", () => {
        if (select.name === "theme") {
            localStorage.setItem("theme", select.value);
        }
        if (select.name === "language") {
            localStorage.setItem("language", select.value);
        }
    });
});

let cart = JSON.parse(sessionStorage.getItem("cart")) || [];
sessionStorage.setItem("cart", JSON.stringify(cart));
