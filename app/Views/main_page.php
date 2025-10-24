<?= $this->extend("Layout/template"); ?>
<?= $this->section("content"); ?>
<table>
<div class="table-responsive">
  <table class="table table-striped table-bordered table-hover table-dark pt-3">
<thead>
      <tr>
        <th>Název hry</th>
        <th>Autorské studio</th>
        <th>Cena hry na Steamu</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>Swords & Souls: Neverseen</td><td> <span class="fi fi-fr me-2"></span>SoulGame Studio</span></td><td>14,79 €</td></tr>
      <tr><td>Hollow Knight</td><td><span class="fi fi-au me-2"></span>Team Cherry</span></td><td>14,79 € </td></tr>
      <tr><td>Devil May Cry 5</td><td><span class="fi fi-jp me-2"></span>CAPCOM Co., Ltd.</span></td><td>29,99 € </td></tr>
      <tr><td>The Binding of Isaac</td><td><span class="fi fi-us me-2"></span>Nicalis, Inc. </span></td><td>14,99 € </td></tr>
      <tr><td>Sally Face</td><td> <span class="fi fi-us me-2"></span>Portable Moose</span></td><td>14,78 €</td></tr>
      <tr><td>Subnautica</td><td><span class="fi fi-us me-2"></span>Unknown Worlds Entertainment </span></td><td>29,99 € </td></tr>
    </tbody>
  </table>
</div>
<div class="container">
  <div class="row ms-2 pb-3">
    <div class="col-12 col-md-6 mb-3">
      <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
        <div class="position-absolute top-1 start-1 w-100 h-100" style="background-size: cover;background-position:center;background-image: url(<?= base_url("Images/hornet.jpg");?>) "></div>
        <div class="position-absolute top-1 start-1 w-100 h-100 bg-dark bg-opacity-50 d-flex flex-column justify-content-center align-items-start text-white text-left p-3">
          <a class="mt-auto fw-bold fs-2 text-white text-decoration-none" href="https://www.youtube.com/watch?v=1AYKHIN-l8c&list=RD1AYKHIN-l8c&start_radio=1" target="_blank">Hráči si stěžují že Hollow Knight: Silksong je až moc složité</a>
          <div class=" mt-3 fs-4 text-white">6.9.2025</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6">
      <div class="row me-2 pb-3">
        <div class="col-12 col-sm-6 mb-3">
          <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
            <div class="position-absolute top-1 start-1 w-100 h-100" style="background-size: cover;background-position:center;background-image: url(<?= base_url("Images/2.jpg");?>) "></div>
            <div class="position-absolute top-1 start-1 w-100 h-100 bg-dark bg-opacity-50 d-flex flex-column justify-content-center align-items-start text-white text-left p-3">
              <a class="mt-auto fw-bold fs-2 text-white text-decoration-none" href="https://www.youtube.com/watch?v=mIyQ435gIQ4&list=PLGDZcu1YfdJVa8qKCnpPqpUKbdSRnArTX" target="_blank">Byla oznámena hra Sally face 2</a>
              <div class=" mt-3 fs-4 text-white">7.9.2025</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 mb-3">
          <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
            <div class="position-absolute top-1 start-1 w-100 h-100" style="background-size: cover;background-position:center;background-image: url(<?= base_url("Images/is.jpg");?>) "></div>
            <div class="position-absolute top-1 start-1 w-100 h-100 bg-dark bg-opacity-50 d-flex flex-column justify-content-center align-items-start text-white text-left p-3">
              <a class="mt-auto fw-bold fs-2 text-white text-decoration-none" href="https://www.youtube.com/watch?v=2NbBi5I7DB8" target="_blank">Stále brečí</a>
              <div class=" mt-3 fs-4 text-white">9.9.2025</div>
            </div>
          </div>
        </div>
      </div>
      <div class="row me-2 pt-3">
        <div class="col-12 col-sm-6 mb-3">
          <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
            <div class="position-absolute top-1 start-1 w-100 h-100" style="background-size: cover;background-position:center;background-image: url(<?= base_url("Images/peper.jpg");?>) "></div>
            <div class="position-absolute top-1 start-1 w-100 h-100 bg-dark bg-opacity-50 d-flex flex-column justify-content-center align-items-start text-white text-left p-3">
              <a class="mt-auto fw-bold fs-2 text-white text-decoration-none" href="https://www.youtube.com/watch?v=KcVrQL0Y9yc" target="_blank">Eeeeeeeh to tam napiš</a>
              <div class=" mt-3 fs-4 text-white">10.9.2025</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 mb-3">
          <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
            <div class="position-absolute top-1 start-1 w-100 h-100" style="background-size: cover;background-position:center;background-image: url(<?= base_url("Images/sed.jpg");?>) "></div>
            <div class="position-absolute top-1 start-1 w-100 h-100 bg-dark bg-opacity-50 d-flex flex-column justify-content-center align-items-start text-white text-left p-3">
              <a class="mt-auto fw-bold fs-2 text-white text-decoration-none" href="https://www.youtube.com/watch?v=NGbuZ-65Qz8" target="_blank">Sezóna 2 anime Devil may cry má vyjít v roce 2026</a>
              <div class=" mt-3 fs-4 text-white">11.9.2025</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>



