<?php
$page_title = "Home - Computer Store";
require_once "./includes/header.php";
?>

<!-- Hero Slideshow Section -->
<section class="hero-slideshow">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/Mac1.jpg" class="d-block w-100" alt="Laptop 1">
            </div>
            <div class="carousel-item">
                <img src="images/Mac2.jpg" class="d-block w-100" alt="Laptop 2">
            </div>
            <div class="carousel-item">
                <img src="images/Mac3.jpg" class="d-block w-100" alt="Laptop 3">
            </div>
        </div>
        
    </div>
</section>

<?php 
require_once "./includes/footer.php";
?>