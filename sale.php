<?php

if(!$_POST) {
 //echo "error 405 method not allowed";die;
 header('location:index.html');die;

}


switch ($_POST['city'] ?? '') {
  case 'cairo':
    $delivery = 40;
    break;
  case 'alex':
    $delivery = 60;
    break;
  case 'giza':
    $delivery = 80;
    break;
  case 'mansoura':
    $delivery = 100;
    break;
  default:
    $delivery = 200;
    break;
}

switch ($_POST['product'] ?? '') {
  case 'tablet':
    $priceProduct = 12000;
    $discount = 0.2;
    break;
  case 'smart-watch':
    $priceProduct = 8000;
    $discount = 0.1;
    break;
  case 'tv':
    $priceProduct = 20000;
    $discount = 0.4;
    break;
  case 'mobile':
    $priceProduct = 10000;
    $discount = 0.1;
    break;
  default:
    $priceProduct = 250;
    $discount = 0;
    break;
}

$vat = $priceProduct * 0.14;
$priceProductAfterVat = $priceProduct + $vat;
$discountValue = $priceProductAfterVat * $discount;
$priceProductAfterDiscount = $priceProductAfterVat - $discountValue;
$totalPrice = $priceProductAfterDiscount + $delivery;


?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order Receipt</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", Tahoma, Arial, sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #eef2f8;
      padding: 20px;
    }

    .card {
      width: 100%;
      max-width: 400px;
      background-color: #ffffff;
      border-radius: 28px;
      padding: 36px 28px 30px;
      box-shadow: 0 20px 50px rgba(15, 23, 55, 0.07);
      text-align: center;
    }

    .icon-wrapper {
      width: 74px;
      height: 74px;
      margin: 0 auto 20px;
      border-radius: 50%;
      background-color: #edf1fe;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .icon-circle {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      background: linear-gradient(135deg, #2740be, #556ee6);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
    }

    .card h1 {
      font-size: 22px;
      font-weight: 700;
      color: #111827;
      margin-bottom: 8px;
    }

    .card p.subtitle {
      font-size: 13px;
      color: #8b92a5;
      line-height: 1.6;
      margin-bottom: 24px;
    }

    .receipt-box {
      background-color: #f7f8fc;
      border-radius: 18px;
      padding: 18px 18px;
      margin-bottom: 20px;
      text-align: left;
    }

    .receipt-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 7px 0;
      font-size: 13px;
      gap: 12px;
    }

    .receipt-row .label {
      color: #7c8498;
      font-weight: 500;
    }

    .receipt-row .value {
      color: #172645;
      font-weight: 600;
      text-align: right;
    }

    .divider {
      border: none;
      border-top: 1px dashed #dce1ee;
      margin: 10px 0;
    }

    .receipt-row.total {
      padding-top: 10px;
      font-size: 15px;
    }

    .receipt-row.total .label {
      color: #111827;
      font-weight: 700;
    }

    .receipt-row.total .value {
      color: #2740be;
      font-weight: 700;
      font-size: 16px;
    }

    .footer-note {
      font-size: 12px;
      color: #8b92a5;
      margin-bottom: 20px;
      line-height: 1.5;
    }

    .btn {
      width: 100%;
      padding: 13px 16px;
      border-radius: 999px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.15s, opacity 0.2s;
      background-color: #070b2b;
      color: #ffffff;
      border: none;
      display: block;
      text-decoration: none;
    }

    .btn:hover {
      opacity: 0.92;
    }

    .btn:active {
      transform: scale(0.98);
    }
  </style>
</head>

<body>

  <div class="card">
    <div class="icon-wrapper">
      <div class="icon-circle">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
      </div>
    </div>

    <h1>Order Confirmed!</h1>
    <p class="subtitle">Thank you for your order! We truly appreciate your trust and hope you enjoy your purchase.</p>

    <div class="receipt-box">
      <div class="receipt-row">
        <span class="label">Name</span>
        <span class="value"><?= htmlspecialchars($_POST['name'] ?? '') ?></span>
      </div>
      <div class="receipt-row">
        <span class="label">Phone Number</span>
        <span class="value"><?= htmlspecialchars($_POST['phone'] ?? '') ?></span>
      </div>
      <div class="receipt-row">
        <span class="label">City</span>
        <span class="value"><?= htmlspecialchars($_POST['city'] ?? '') ?></span>
      </div>

      <hr class="divider" />

      <div class="receipt-row">
        <span class="label">Product Price</span>
        <span class="value"><?= $priceProduct ?> Eg</span>
      </div>
      <div class="receipt-row">
        <span class="label">Shipping Fee</span>
        <span class="value"><?= $delivery ?> Eg</span>
      </div>
      <div class="receipt-row">
        <span class="label">Vat</span>
        <span class="value"><?= $vat ?> Eg</span>
      </div>
      <div class="receipt-row">
        <span class="label">Price After Vat</span>
        <span class="value"><?= $priceProductAfterVat ?> Eg</span>
      </div>
      <div class="receipt-row">
        <span class="label">Discount</span>
        <span class="value"><?= $discountValue ?> Eg</span>
      </div>
      <div class="receipt-row">
        <span class="label">Price After Discount</span>
        <span class="value"><?= $priceProductAfterDiscount ?> Eg</span>
      </div>

      <hr class="divider" />

      <div class="receipt-row total">
        <span class="label">Final Total</span>
        <span class="value"><?= $totalPrice ?> Eg</span>
      </div>
    </div>

    <p class="footer-note">We'll get your order ready right away. Have a wonderful day!</p>

    <a href="index.html" class="btn">Back to Home</a>
  </div>

</body>

</html>