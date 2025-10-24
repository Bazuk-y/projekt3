<?= $this->extend("Layout/template"); ?>

<?= $this->section("content"); ?>

<?php

?>
 <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <div class="row g-0">
          <div class="col-6">
            <img src="<?= base_url("Images/Swords.jpg");?>" class="d-block w-100 h-100 object-fit-cover" alt="foto1">
          </div>
          <div class="col-6 bg-primary text-white d-flex flex-column justify-content-center p-4">
            <h3>Swords & Souls: Neverseen</h3>
            <p>Swords & Souls: Neverseen je unikátní RPG hra, která ke zvyšování úrovně vyžaduje dovednosti! Vytvářejte, cvičte a vylepšujte svou postavu dle libosti, objevte Neverseen a místní výstřední postavy, a bojujte napříč zeměmi s cílem zmařit plány zlé čarodějnice!</p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row g-0">
          <div class="col-6">
            <img src="<?= base_url("Images/hollow.jpg");?>" class="d-block w-100 h-100 object-fit-cover" alt="foto2">
          </div>
          <div class="col-6 bg-primary text-white d-flex flex-column justify-content-center p-4">
            <h3>Hollow Knight</h3>
            <p>Vybuduj si vlastní cestu v Hollow Knight! Epické akční dobrodružství napříč rozlehlým zničeným královstvím hmyzu a hrdinů. Prozkoumejte klikaté jeskyně, bojujte s napadenými tvory a spřátelte se s bizarními hmyzem, to vše v klasickém, ručně kresleném 2D stylu.</p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row g-0">
          <div class="col-6">
            <img src="<?= base_url("Images/devil.jpg");?>" class="d-block w-100 h-100 object-fit-cover" alt="foto3">
          </div>
          <div class="col-6 bg-primary text-white d-flex flex-column justify-content-center p-4">
            <h3>Devil May Cry 5</h3>
            <p>Ultimátní lovec démonů se vrací ve velkém stylu, v akční hře, na kterou fanoušci čekali.</p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row g-0">
          <div class="col-6">
            <img src="<?= base_url("Images/isaac.jpg");?>" class="d-block w-100 h-100 object-fit-cover" alt="foto4">
          </div>
          <div class="col-6 bg-primary text-white d-flex flex-column justify-content-center p-4">
            <h3>The Binding of Isaac</h3>
            <p>The Binding of Isaac: Rebirth je náhodně generovaná akční RPG střílečka s těžkými prvky Rogue-like. Hráči na Isaacově cestě najdou bizarní poklady, které změní jeho podobu a dají mu nadlidské schopnosti, umožní mu bojovat proti davům záhadných tvorů, odhalovat tajemství a probojovat se do bezpečí.</p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row g-0">
          <div class="col-6">
            <img src="<?= base_url("Images/sall.jpg");?>" class="d-block w-100 h-100 object-fit-cover" alt="foto5">
          </div>
          <div class="col-6 bg-primary text-white d-flex flex-column justify-content-center p-4">
            <h3>Sally Face</h3>
            <p>Vydejte se do temného dobrodružství a sledujte chlapce s prostetickou tváří a tragickou minulostí. Odhalte zlověstná tajemství Sallyina světa a najděte pravdu, která se skrývá pod stíny.</p>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row g-0">
          <div class="col-6">
            <img src="<?= base_url("Images/sub.jpg");?>" class="d-block w-100 h-100 object-fit-cover" alt="foto6">
          </div>
          <div class="col-6 bg-primary text-white d-flex flex-column justify-content-center p-4">
            <h3>Subnautica</h3>
            <p>Ponořte se do hlubin mimozemského podvodního světa plného zázraků i nebezpečí. Vyrábějte vybavení, pilotujte ponorky a přechytračte divokou zvěř, abyste prozkoumali bujné korálové útesy, sopky, jeskynní systémy a další – to vše při snaze přežít.</p>
          </div>
        </div>
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>

    <div class="carousel-indicators">
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="3"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="4"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="5"></button>
    </div>
  </div>
<?= $this->endSection(); ?>