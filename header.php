<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>
<nav class="first-little-nav-bar">
    <div class="mobile-nav-bar" style="position: fixed;
    top: 0px;padding:20px 5px; background: white;width:100%; height:30px;z-index:999999">
    <svg class="close-icon" width="25px" height="25px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier"> 
                <path d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z" fill="#0F0F0F">
                </path> 
            </g>
        </svg>
    <svg class="burger-btn" width="30px" height="30px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M5 12H20" stroke="#000000" stroke-width="2" stroke-linecap="round"></path> <path d="M5 17H20" stroke="#000000" stroke-width="2" stroke-linecap="round"></path> <path d="M5 7H20" stroke="#000000" stroke-width="2" stroke-linecap="round"></path> </g></svg>
    </div>
    <div class="mobile-nav">
        <div class="background-relative mobile-background-nav">
            <img src="http://fabien-portefolio.local/wp-content/uploads/2026/05/ChatGPT-Image-22-mai-2026-16_46_00.png" alt="">
            <?php
            wp_nav_menu([
                'theme_location' => 'Main nav',
                'container' => false
            ]);
            ?>
        </div>
        <div class="hero-background hero-mobile-background">
            <img src="http://fabien-portefolio.local/wp-content/uploads/2026/05/ChatGPT-Image-25-mai-2026-14_18_02.png" alt="">
        </div>
    </div>
</nav>
<nav class="main-nav">
<img src="http://fabien-portefolio.local/wp-content/uploads/2026/05/ChatGPT-Image-22-mai-2026-16_46_00.png" alt="">
    <?php
    wp_nav_menu([
        'theme_location' => 'Main nav',
        'container' => false
    ]);
    ?>
<span></span>
</nav>


<body <?php body_class(); ?>>
    
<script>
// CAROUSEL
document.addEventListener('DOMContentLoaded', function () {

    const carousel = document.querySelector('.carousel-container-images');
    // if (!track) return;

    const slides = document.querySelectorAll('.slide');
    const nextBtn = document.querySelector('.next');
    const prevBtn = document.querySelector('.prev');

    let index = 0; // INIT A 0
    let interval; //une variable pour gérer le timer

    function updateCarousel() {
        carousel.style.transform = 'translateX(-' + (index * 100) + '%)'; // fonction qui déplace vers la gauche de -100% (largeur d'une image);
    }

    function nextSlide() {
        index = (index + 1) % slides.length; //   1 - 2 - 0 index peut valoir soit 0 soit 1 soit 2   index = ()  --> (1) % 3 = 1; (2) % 3 = 2; (3) % 3 = 0
        updateCarousel(); // -(0*100) ; -(1*100) ; -(2*100) ; -(0*100) etc...
    }

    function prevSlide() { 
        index = (index - 1 + slides.length) % slides.length; // 2 - 1 - 0
        updateCarousel();
    }

    // CLICS
    if (nextBtn) {
        nextBtn.addEventListener('click', nextSlide);
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', prevSlide);
    }

    // FONCTIONAUTO SLIDE
    function startAutoSlide() {
        interval = setInterval(nextSlide, 4000);
    }

    function stopAutoSlide() {
        clearInterval(interval);
    }

    // démarre auto slide
    startAutoSlide();
});
</script>

<style>
    .main-nav {
        width:100%;
        display: none;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        position:relative;
        padding:20px 0px;
        z-index: 99999;
    }
    .main-nav > img, .mobile-nav > img {
        width:200px;
        position:absolute;
        left:20px;
        top:-2px;
        z-index: 9;

    }
    .main-nav ul {
        max-width:1200px;
        list-style:none;
    }
    .main-nav #menu-main-nav-1 {
        margin: 0px;
        padding: 20px 0px;
        padding-top: 50px;
        display: flex;
        justify-content:center;
        gap: 30px;
        background: transparent;
        list-style: none;
        text-transform: uppercase;
        
    }
    #menu-main-nav-1 li a {
        color:white;
    }
    .main-nav > span {
        display: block;
    width: 100%;
    height: 3px;
    background: linear-gradient(
        90deg,
        #00baff 0%,
        #0066ff 25%,
        #562afe 50%,
        #8500ff 75%,
        #d600ff 100%
    );
    }
    @media(min-width: 768px) {
    .main-nav {
        display:flex;
    }
}
</style>

<script>
   
</script>