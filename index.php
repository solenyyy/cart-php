<?php
session_start();

$language = $_COOKIE['language'] ?? 'es';
$theme = $_COOKIE['theme'] ?? 'light';

$translations = require 'lang.php';
$t = $translations[$language] ?? $translations['es'];

$cart = $_SESSION['cart'] ?? [];

$cartCount = array_sum($cart);

$products = [
    ["id" => 1, "key" => "nuts", "price" => 4.50, "desc" => ""],
    ["id" => 2, "key" => "oat_drink", "price" => 2.30, "desc" => ""],
    ["id" => 3, "key" => "anchovies", "price" => 5.90, "desc" => ""],
    ["id" => 4, "key" => "kinder", "price" => 1.80, "desc" => ""],
    ["id" => 5, "key" => "eggs", "price" => 3.20, "desc" => ""],
    ["id" => 6, "key" => "sourdough", "price" => 4.00, "desc" => ""],
    ["id" => 7, "key" => "coffee_caps", "price" => 6.50, "desc" => ""],
];
?>

<!DOCTYPE html>
<html lang="<?= $language ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $t['title'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold"><?= $t['title'] ?></h1>
        <span class="badge bg-primary fs-6">🛒 <?= $cartCount ?> <?= $t['product'] ?></span>
    </div>

    <form action="utils.php" method="post" class="row g-2 mb-5">
        <div class="col-md-4">
            <select name="language" class="form-select">
                <option value=""><?= $t['select_language'] ?></option>
                <option value="es" <?= $language==='es'?'selected':'' ?>>Español</option>
                <option value="en" <?= $language==='en'?'selected':'' ?>>English</option>
            </select>
        </div>

        <div class="col-md-4">
            <select name="theme" class="form-select">
                <option value=""><?= $t['select_theme'] ?></option>
                <option value="light" <?= $theme==='light'?'selected':'' ?>><?= $t['light'] ?></option>
                <option value="dark" <?= $theme==='dark'?'selected':'' ?>><?= $t['dark'] ?></option>
            </select>
        </div>

        <div class="col-md-4">
            <button class="btn btn-outline-primary w-100">
                <i class="bi bi-save"></i> <?= $t['save_prefs'] ?>
            </button>
        </div>
    </form>

    <h3 class="mb-3 fw-semibold"><?= $t['featured'] ?></h3>
    <div class="row g-4">
        <?php foreach($products as $product): ?>
            <?php $qty = $cart[$product['id']] ?? 0; ?>
            <div class="col-sm-6 col-md-4">
                <div class="card product-card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= $t['products'][$product['key']] ?></h5>
                        <?php if(!empty($product['desc'])): ?>
                            <p class="card-text text-muted"><?= $product['desc'] ?></p>
                        <?php endif; ?>

                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fs-4 fw-bold text-primary"><?= $product['price'] ?> €</span>
                                <span class="badge bg-secondary">IVA incl.</span>
                            </div>

                            <?php if($qty>0): ?>
                                <span class="badge bg-success mb-2"><?= $qty ?> <?= $t['added'] ?></span>
                            <?php endif; ?>

                            <form action="cart.php" method="post">
                                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                <button class="btn btn-success w-100">
                                    <i class="bi bi-cart-plus"></i>  <?= $t['add'] ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h3 class="mt-5 mb-3 fw-semibold"> <?= $t['cart'] ?></h3>
    <ul class="list-group shadow-sm">
        <?php if(empty($cart)): ?>
            <li class="list-group-item text-center text-muted"><?= $t['empty_cart'] ?></li>
        <?php else: ?>
            <?php foreach($cart as $id => $qty):
                $productArr = array_filter($products, fn($p)=>$p['id']==$id);
                $productArr = array_values($productArr)[0];
            ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= $t['products'][$productArr['key']] ?>
                <span class="badge bg-primary rounded-pill">x<?= $qty ?></span>
            </li>
            <?php endforeach; ?>

        <?php endif; ?>
    </ul>

</div>

<script src="assets/cart.js"></script>
</body>
</html>
