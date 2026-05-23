/* MOBILE NAV */

const toggle = document.querySelector(".mobile-toggle");
const navLinks = document.querySelector(".nav-links");

if(toggle){
    toggle.addEventListener("click", () => {
        navLinks.classList.toggle("active");
    });
}

/* SCROLL NAVBAR */

window.addEventListener("scroll", () => {

    const navbar = document.querySelector(".navbar");

    if(window.scrollY > 20){
        navbar.style.boxShadow = "0 10px 30px rgba(0,0,0,0.06)";
    }else{
        navbar.style.boxShadow = "none";
    }

});