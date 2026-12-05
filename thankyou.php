<?php
session_start();

/* If arrived without placing an order, redirect */
if(!isset($_SESSION['order_placed'])){
    header("Location: index.php");
    exit();
}

$order = $_SESSION['order_placed'];

$pm_icons = [
    'Cash On Delivery' => '💵',
    'UPI'              => '📱',
];
$pm_icon = $pm_icons[$order['payment']] ?? '💳';

/* Clear session after reading */
unset($_SESSION['order_placed']);
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Placed | Fashion Fiesta</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#fff0f5;
}

nav{
background:#e91e63;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}

nav h2{
color:white;
font-size:24px;
font-weight:600;
}

nav a{
color:white;
text-decoration:none;
font-size:15px;
}

/* STEPS */
.steps{
display:flex;
justify-content:center;
align-items:center;
gap:0;
background:white;
padding:18px;
border-bottom:1px solid #f0e0e8;
}

.step{
display:flex;
align-items:center;
gap:7px;
font-size:13px;
color:#28a745;
font-weight:600;
}

.step-num{
width:24px;
height:24px;
border-radius:50%;
border:2px solid currentColor;
display:flex;
align-items:center;
justify-content:center;
font-size:11px;
font-weight:700;
}

.step-line{
width:50px;
height:2px;
background:#28a745;
margin:0 6px;
}

/* SUCCESS CARD */
.page{
max-width:620px;
margin:40px auto;
padding:0 20px;
}

.success-banner{
background:linear-gradient(135deg,#e91e63 0%,#f06292 100%);
color:white;
border-radius:18px;
text-align:center;
padding:50px 30px;
margin-bottom:25px;
box-shadow:0 8px 30px rgba(233,30,99,0.3);
}

.success-banner .icon{
font-size:56px;
margin-bottom:14px;
}

.success-banner h1{
font-size:26px;
margin-bottom:8px;
}

.success-banner p{
opacity:0.92;
font-size:15px;
margin-bottom:6px;
}

.order-badge{
display:inline-block;
background:rgba(255,255,255,0.25);
padding:6px 22px;
border-radius:20px;
font-weight:700;
font-size:16px;
letter-spacing:1px;
margin-top:12px;
}

/* DETAILS CARD */
.card{
background:white;
border-radius:15px;
padding:24px 26px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
margin-bottom:18px;
}

.card h3{
color:#e91e63;
font-size:15px;
margin-bottom:16px;
display:flex;
align-items:center;
gap:8px;
}

.info-row{
display:flex;
justify-content:space-between;
margin-bottom:10px;
font-size:14px;
}

.info-row span:first-child{ color:#888; }
.info-row span:last-child{ font-weight:600; text-align:right; max-width:60%; }

.total-highlight{
font-size:17px;
font-weight:700;
color:#e91e63;
border-top:1px solid #f0e0e8;
padding-top:12px;
margin-top:6px;
display:flex;
justify-content:space-between;
}

/* BUTTONS */
.actions{
display:flex;
gap:12px;
margin-top:6px;
}

.btn{
flex:1;
padding:13px;
border-radius:30px;
font-size:14px;
font-weight:700;
cursor:pointer;
border:none;
text-align:center;
text-decoration:none;
display:block;
}

.btn-pink{
background:#e91e63;
color:white;
}

.btn-pink:hover{ background:#c2185b; }

.btn-outline{
background:white;
color:#e91e63;
border:2px solid #e91e63;
}

.btn-outline:hover{ background:#fff0f5; }

/* CONFETTI */
@keyframes fall{
0%{ transform:translateY(-20px) rotate(0deg);opacity:1; }
100%{ transform:translateY(110vh) rotate(720deg);opacity:0; }
}

.confetti{
position:fixed;
top:-10px;
width:9px;
height:9px;
border-radius:2px;
animation:fall linear forwards;
pointer-events:none;
z-index:9999;
}

footer{
background:#e91e63;
color:white;
text-align:center;
padding:15px;
margin-top:50px;
}

</style>
</head>
<body>

<!-- NAV -->
<nav>
  <h2>Fashion Fiesta 💖</h2>
  <a href="index.php">Home</a>
</nav>

<!-- STEPS - all done -->
<div class="steps">
  <div class="step"><span class="step-num">✓</span> Cart</div>
  <div class="step-line"></div>
  <div class="step"><span class="step-num">✓</span> Checkout</div>
  <div class="step-line"></div>
  <div class="step"><span class="step-num">✓</span> Confirmation</div>
</div>

<div class="page">

  <!-- SUCCESS BANNER -->
  <div class="success-banner">
    <div class="icon">🎉</div>
    <h1>Order Placed Successfully!</h1>
    <p>Thank you, <strong><?= htmlspecialchars($order['name']) ?></strong>! Your fashion is on the way.</p>
    <p>We'll contact you at <strong><?= htmlspecialchars($order['mobile']) ?></strong></p>
    <div class="order-badge">Order #<?= str_pad($order['order_id'], 5, '0', STR_PAD_LEFT) ?></div>
  </div>

  <!-- ORDER DETAILS -->
  <div class="card">
    <h3><i class="fas fa-receipt"></i> Order Details</h3>

    <div class="info-row">
      <span>Items Ordered</span>
      <span><?= htmlspecialchars($order['product']) ?></span>
    </div>
    <div class="info-row">
      <span>Deliver To</span>
      <span><?= htmlspecialchars($order['address']) ?></span>
    </div>
    <div class="info-row">
      <span>Payment</span>
      <span><?= $pm_icon ?> <?= htmlspecialchars($order['payment']) ?></span>
    </div>
    <div class="info-row">
      <span>Estimated Delivery</span>
      <span>3–5 Business Days</span>
    </div>

    <div class="total-highlight">
      <span>Total Paid</span>
      <span>₹<?= number_format($order['total'], 2) ?></span>
    </div>
  </div>

  <!-- ACTIONS -->
  <div class="actions">
    <a href="my_orders.php" class="btn btn-outline">📦 My Orders</a>
    <a href="collection.php" class="btn btn-pink">🛍️ Shop More</a>
  </div>

</div>

<footer>© <?php echo date("Y"); ?> Fashion Fiesta Boutique</footer>

<script>
/* Confetti */
const colors = ['#e91e63','#f06292','#ffd700','#4caf50','#2196f3','#ff9800'];
for(let i = 0; i < 65; i++){
  const el = document.createElement('div');
  el.className = 'confetti';
  el.style.cssText = `
    left:${Math.random()*100}vw;
    background:${colors[Math.floor(Math.random()*colors.length)]};
    width:${6+Math.random()*7}px;
    height:${6+Math.random()*7}px;
    animation-duration:${2+Math.random()*2.5}s;
    animation-delay:${Math.random()*0.8}s;
    border-radius:${Math.random()>.5?'50%':'3px'};
  `;
  document.body.appendChild(el);
  el.addEventListener('animationend', () => el.remove());
}
</script>

</body>
</html>
