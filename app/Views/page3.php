<?= $this->extend("Layout/template"); ?>

<?= $this->section("content"); ?>

<?php

?>


<div class="container mt-3">
  <div class="row g-4">

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <img src="<?= base_url("Images/sword.png");?>" class="card-img-top" alt="Player">
        <div class="card-body">
          <h4 class="card-title"><b>Swords & Souls: Neverseen</b></h4>
          <h5 class="card-text">Player</h5>
          <p class="card-text">Moc toho nenapovídá.</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <img src="<?= base_url("Images/Chrob.png");?>" class="card-img-top" alt="The Knight">
        <div class="card-body">
          <br>
          <h4 class="card-title"><b>Hollow Knight</b></h4>
          <h5 class="card-text">The Knight</h5>
          <p class="card-text">Malučký chrobáček.</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <br>
        <br>
          <br>

        <img src="<?= base_url("Images/dante.png");?>" class="card-img-top" alt="Dante">
        <div class="card-body">
          <br>
          <br>
          <br>
          <br>
          
          <h4 class="card-title"><b>Devil may cry 5</b></h4>
          <h5 class="card-text">Dante</h5>
          <p class="card-text">Ne ten kdo napsal Božskou komedii.</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <img src="<?= base_url("Images/isa.png");?>" class="card-img-top" alt="Isaac">
        <div class="card-body">
          <h4 class="card-title"><b>The Binding of Isaac</b></h4>
          <h5 class="card-text">Isaac</h5>
          <p class="card-text">Legenda praví že brečí až doteď</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <br>
        <img src="<?= base_url("Images/Sally.png");?>" class="card-img-top" alt="Sal Fisher">
        <div class="card-body">
          <br>
          <br>
          <h4 class="card-title"><b>Sally face</b></h4>
          <h5 class="card-text">Sal Fisher</h5>
          <p class="card-text">Jeho oblíbený nástroj hned po jeho elektrické kytaře bude asi nůž.</p>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <br>
        <img src="<?= base_url("Images/Nautica.png");?>" class="card-img-top" alt="Ryley Robinson">
        <div class="card-body">
          <br>
          <br>
          <br>
          
                      <h4 class="card-title"><b>Subnautica</b></h4>
          <h5 class="card-text">Ryley Robinson</h5>
          <p class="card-text">Možná je hlavní postava ale Čumík bude vždy lepší.</p>
        </div>
      </div>
    </div>

  </div>
</div>


<?= $this->endSection(); ?>