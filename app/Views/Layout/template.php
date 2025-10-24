<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?= $this->include("Layout/css") ?>
</head>
<body>
    
<?= $this->include("Layout/navbar") ?>
<?= $this->renderSection("content") ?>
</div>
<?= $this->include("Layout/js") ?>
<?= $this->include("Layout/carousel") ?>
</body>
</html>