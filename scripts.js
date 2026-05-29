const mobileNav = document.querySelector('.mobile-nav');
const closeIcon = document.querySelector('.close-icon');
const burgerBtn = document.querySelector('.burger-btn');
    

    burgerBtn.addEventListener("click", function(){
     const downEffect = mobileNav.classList.toggle("down");
     if (downEffect) {
        closeIcon.classList.toggle("show");
        burgerBtn.replaceWith(closeIcon);
     } else closeIcon.replaceWith(burgerBtn);
});
   closeIcon.addEventListener("click", function(){
     const downEffect = mobileNav.classList.toggle("down");
     closeIcon.classList.toggle("show");
        closeIcon.replaceWith(burgerBtn);
});