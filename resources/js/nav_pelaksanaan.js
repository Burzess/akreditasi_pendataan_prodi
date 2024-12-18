document.addEventListener("DOMContentLoaded", function () {
    const navLinks = document.querySelectorAll("#nav-tabs .nav-link");
    const contentDiv = document.getElementById("dynamic-content");

    navLinks.forEach((link) => {
        link.addEventListener("click", function (e) {
            e.preventDefault();

            navLinks.forEach((nav) => nav.classList.remove("active"));

            this.classList.add("active");

            const target = this.getAttribute("data-target");

            fetch(`/Pelaksanaan Penyusunan/${target}`)
                .then((response) => response.text())
                .then((html) => {
                    contentDiv.style.opacity = "0";
                    setTimeout(() => {
                        contentDiv.innerHTML = html;
                        contentDiv.style.opacity = "1";
                    }, 300);
                })
                .catch((error) =>
                    console.error("Error loading content:", error)
                );
        });
    });
});
