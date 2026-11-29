<!DOCTYPE html>
<html lang="en-AU">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Successful | MedexHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f6fa;color:#17263b;font-family:system-ui,-apple-system,Segoe UI,sans-serif;min-height:100vh}.brand{font-size:25px;font-weight:750;letter-spacing:-1px;color:#173b65;text-decoration:none}.brand span{color:#078a91}.shell{max-width:560px;margin:0 auto;padding:32px 16px}.payment-card{background:#fff;border:1px solid #e1e8ef;border-radius:24px;padding:36px;box-shadow:0 16px 50px #173b6510}.success-icon{width:84px;height:84px;background:#e4f6ed;border-radius:50%;display:grid;place-items:center;margin:0 auto 22px;color:#16834d}.details{background:#f7f9fc;border:1px solid #e6ebf1;border-radius:14px;padding:6px 18px;margin:26px 0}.detail{display:flex;justify-content:space-between;gap:16px;padding:14px 0;border-bottom:1px solid #e6ebf1;font-size:14px}.detail:last-child{border:0}.detail dt{font-weight:400;color:#64748b}.detail dd{margin:0;font-weight:650;text-align:right;overflow-wrap:anywhere}.btn-brand{background:#173b65;color:white;border:0;border-radius:10px;padding:13px;font-weight:600}.btn-brand:hover,.btn-brand:focus{background:#102c4d;color:#fff}.btn-print{border:1px solid #dbe2eb;border-radius:10px;padding:12px;color:#334155;font-weight:600}.muted{color:#64748b}.demo{font-size:12px;color:#64748b;text-align:center;margin:0 0 16px}@media(max-width:480px){.payment-card{padding:26px 20px}.shell{padding-top:20px}}@media print{body{background:#fff}.payment-card{box-shadow:none}.actions,.demo,footer{display:none!important}}
</style>
</head>
<body>
<main class="shell">
<header class="text-center mb-4"><a class="brand" href="https://medextech.com.au/">Medex<span>Tech</span></a></header>
<section class="payment-card" aria-labelledby="heading">
<p class="demo">Preview — sample transaction details</p>
<div class="success-icon" aria-hidden="true"><svg width="46" height="46" viewBox="0 0 48 48" fill="none"><path d="M12 24l8 8 17-18" stroke="currentColor" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
<div class="text-center"><h1 id="heading" class="h2 fw-bold mb-2">Payment Successful!</h1><p class="muted mb-0">Thank you for your purchase. Your payment has been received successfully.</p></div>
<dl class="details">
<div class="detail"><dt>Payment status</dt><dd style="color:#16834d">Completed</dd></div>
<div class="detail"><dt>Amount paid</dt><dd>AUD $35.00</dd></div>
<div class="detail"><dt>Payment method</dt><dd>PayPal</dd></div>
<div class="detail"><dt>Invoice number</dt><dd>INV-000123</dd></div>
<div class="detail"><dt>Transaction ID</dt><dd>EXAMPLE-123456</dd></div>
</dl>
<div class="actions d-grid gap-2"><a href="https://medextech.com.au/" class="btn btn-brand">Continue to MedexHub <span aria-hidden="true">→</span></a><button type="button" class="btn btn-print" onclick="window.print()">Print receipt</button></div>
<p class="text-center small muted mt-4 mb-0">Thank you for choosing MedexHub.</p>
</section>
<footer class="text-center small muted mt-4">&copy; <span id="year">2026</span> MedexHub. All rights reserved.</footer>
</main>
<script>document.getElementById('year').textContent=new Date().getFullYear();</script>
</body>
</html>


<h2>Payment Successful</h2>
<p>Your PayPal payment has been confirmedaaaa.</p>
<a href="{{ url('/dashboard') }}">Go to Dashboard</a>