<?php
$categorias = [
  [
    "icon" => "arte-diseno",
    "text" => "Arte y Diseño",
    "id" => "1"
  ],
  [
    "icon" => "bazar",
    "text" => "Bazar",
    "id" => "2"
  ],
  [
    "icon" => "manualidades",
    "text" => "Manualidades",
    "id" => "5"
  ],
  [
    "icon" => "papeleria",
    "text" => "Papelería",
    "id" => "8"
  ],
  [
    "icon" => "tecnologia",
    "text" => "Tecnología",
    "id" => "10"
  ],
  [
    "icon" => "utiles",
    "text" => "Útiles",
    "id" => "11"
  ],
];

$icon_extension = '.svg';
$url_base = "./img/icons/";
?>

<style>
    /* ----- Título -----  */
    .banner-cat__titulo {
        text-align: center;
        margin-bottom: 30px;
        padding-top: 20px;
    }
    .banner-cat__titulo h2 {
        padding-bottom: 10px;
    }   

    .banner-cat__titulo h2::after {
        content: "";
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        bottom: 0;
        width: 80px;
        height: 4px;
        background: #cc1f24;
    }
    /* ----- Item del carrusel ----- */
    .cat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        padding: 10px 6px 20px;
        text-decoration: none;
        cursor: pointer;
    }
    .cat-item__circle {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cat-item:hover .cat-item__circle {
        transform: scale(1.06);
        box-shadow: 0 6px 18px rgba(204, 31, 36, 0.35);
    }
    .cat-item__circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .cat-item__label {
        font-size: 0.9rem;
        font-weight: 700;
        color: #111;
        text-align: center;
    }

    /* ----- Wrapper del slider con espacio para flechas ----- */
    .banner-cat__slider-wrap {
        position: relative;
        padding: 0 40px;
    }

    /* ----- Flechas ----- */
    /* Forzar visibilidad aunque owl marque nav como disabled (pasa cuando todos los items caben en pantalla) */
    .banner-cat__slider-wrap #categorias-slider.owl-carousel .owl-nav.disabled {
        display: block !important;
    }
    .banner-cat__slider-wrap #categorias-slider.owl-carousel .owl-nav .owl-prev,
    .banner-cat__slider-wrap #categorias-slider.owl-carousel .owl-nav .owl-next {
        position: absolute;
        top: 50%;
        transform: translateY(-80%);
        background-color: rgba(180, 180, 180, 0.85) !important;
        color: #ffffff !important;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        line-height: 36px;
        text-align: center;
        font-size: 1.2rem;
        z-index: 10;
        display: block !important;
    }
    .banner-cat__slider-wrap #categorias-slider.owl-carousel .owl-nav .owl-prev {
        left: 0;
    }
    .banner-cat__slider-wrap #categorias-slider.owl-carousel .owl-nav .owl-next {
        right: 0;
    }
    .banner-cat__slider-wrap #categorias-slider.owl-carousel .owl-nav .owl-prev:hover,
    .banner-cat__slider-wrap #categorias-slider.owl-carousel .owl-nav .owl-next:hover {
        background-color: #cc1f24 !important;
    }
    .banner-cat__slider-wrap #categorias-slider.owl-carousel .owl-nav .owl-prev.disabled,
    .banner-cat__slider-wrap #categorias-slider.owl-carousel .owl-nav .owl-next.disabled {
        opacity: 0.3;
        cursor: default;
    }

    @media (max-width: 575px) {
        .cat-item__circle { width: 78px; height: 78px; }
        .cat-item__circle img { width: 40px; height: 40px; }
        .cat-item__label { font-size: 0.78rem; }
    }
</style>

<!-- Título centrado -->
<div class="banner-cat__titulo">
    <h2 class="banner-title">Categorías</h2>
</div>

<!-- Wrapper con padding para que las flechas no queden cortadas -->
<div class="banner-cat__slider-wrap">
    <div class="owl-carousel" id="categorias-slider">
        <?php foreach ($categorias as $cat): ?>
        <div class="item">
            <a class="cat-item" href="./shop">
                <div class="cat-item__circle">
                    <img
                        src="<?= htmlspecialchars($url_base . $cat['icon'] . $icon_extension) ?>"
                        alt="<?= htmlspecialchars($cat['text']) ?>"
                    >
                </div>
                <span class="cat-item__label"><?= htmlspecialchars($cat['text']) ?></span>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>


