<?php
$toplist = [
    ["name" => "Casino Alpha", "rating" => 4.9, "bonus" => "100% up to $500"],
    ["name" => "Casino Beta", "rating" => 4.7, "bonus" => "200 Free Spins"],
    ["name" => "Casino Gamma", "rating" => 4.5, "bonus" => "50% Cashback"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Demo Casino Toplist</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial; background:#f5f5f5; padding:40px; }
        h1 { color:#222; }
        .card {
            background:white;
            padding:20px;
            margin-bottom:15px;
            border-radius:8px;
            box-shadow:0 2px 6px rgba(0,0,0,0.1);
        }
        .rating { color:green; font-weight:bold; }
        .bonus { color:#555; }
    </style>
</head>
<body>

<h1>🔥 Top Online Casinos 2026</h1>

<?php foreach($toplist as $casino): ?>
    <div class="card">
        <h2><?php echo $casino["name"]; ?></h2>
        <p class="rating">Rating: <?php echo $casino["rating"]; ?>/5</p>
        <p class="bonus">Bonus: <?php echo $casino["bonus"]; ?></p>
    </div>
<?php endforeach; ?>

</body>
</html>