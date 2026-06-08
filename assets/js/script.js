function togglePassword(){

    const password =
    document.getElementById("password");

    if(password.type === "password"){
        password.type = "text";
    }else{
        password.type = "password";
    }

}

function toggleRegisterPassword(){

    const password =
    document.getElementById("registerPassword");

    if(password.type === "password"){
        password.type = "text";
    }else{
        password.type = "password";
    }

}

document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("searchInput");
    const cards = document.querySelectorAll(".product-card");

    searchInput.addEventListener("keyup", function () {

        let value = searchInput.value.toLowerCase();

        cards.forEach(card => {

            let title = card.querySelector(".product-title").innerText.toLowerCase();

            if (title.includes(value)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }

        });

    });

});

document.getElementById("imageInput").addEventListener("change", function (event) {

    const file = event.target.files[0];
    const preview = document.getElementById("preview");

    if (file) {

        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";

    }

});

function showLoader() {
    const loader = document.getElementById("globalLoader");
    if (loader) {
        loader.classList.add("show");
    }
}

window.addEventListener("load", function () {
    const loader = document.getElementById("globalLoader");

    if (loader) {
        setTimeout(() => {
            loader.classList.remove("show");
        }, 1000);
    }
});