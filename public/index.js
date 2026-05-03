const registerBtn = document.getElementById("registerBtn");
const dropdownMenu = document.getElementById("dropdownMenu");

if (registerBtn && dropdownMenu) {
    registerBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        dropdownMenu.classList.toggle("show");
    });

    document.addEventListener("click", function (e) {
        if (!dropdownMenu.contains(e.target) && e.target !== registerBtn) {
            dropdownMenu.classList.remove("show");
        }
    });
}