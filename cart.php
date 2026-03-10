<?php
$pageTitle = 'Shopping Cart';
require_once 'php/header.php';
if(!isLoggedIn()) redirect(SITE_URL.'/login.php');
$db = getDB(); $uid = getCurrentUserId();
$items = $db->prepare("SELECT c.*, p.name, p.price, p.original_price, p.stock, p.category_id as cid, p.brand FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
$items->execute([$uid]); $items = $items->fetchAll();
$sub = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
$origSub = array_sum(array_map(fn($i) => ($i['original_price'] ?: $i['price']) * $i['quantity'], $items));
$savedAmt = $origSub - $sub;
$delivery = $sub >= 499 ? 0 : 49;
$total = $sub + $delivery;
?>
<div class="section" style="max-width:1200px">
  <h1 style="font-family:Outfit,sans-serif;font-weight:800;font-size:1.8rem;margin-bottom:1.5rem">
    🛒 Shopping Cart <span style="color:var(--muted);font-size:1rem;font-weight:400">(<?=count($items)?> items)</span>
  </h1>
  <?php if(empty($items)): ?>
  <div class="empty-state section-box">
    <div class="icon">🛒</div><h3>Your cart is empty</h3><p>Add some products to get started!</p>
    <a href="products.php" class="btn btn-orange" style="margin-top:1.25rem">Start Shopping</a>
  </div>
  <?php else: ?>
  <div class="cart-layout">
    <div>
      <?php if($sub >= 499): ?>
      <div style="background:rgba(6,125,98,.1);color:var(--success);padding:.65rem 1rem;border-radius:var(--radius);margin-bottom:1rem;font-size:.88rem;font-weight:600;border:1px solid rgba(6,125,98,.2)">
        ✓ Your order qualifies for FREE delivery!
      </div>
      <?php else: ?>
      <div style="background:rgba(255,111,0,.08);color:var(--primary);padding:.65rem 1rem;border-radius:var(--radius);margin-bottom:1rem;font-size:.88rem;font-weight:600;border:1px solid rgba(255,111,0,.2)">
        Add ₹<?=number_format(499-$sub,0)?> more to get FREE delivery!
      </div>
      <?php endif; ?>

      <div class="cart-box">
        <?php foreach($items as $item):
          $img = productImage($item['cid'], $item['id']);
          $itemDisc = discPct($item['price'], $item['original_price']);
        ?>
        <div class="cart-item">
          <div class="cart-item-img">
            <img src="<?=$img?>" alt="<?=htmlspecialchars($item['name'])?>">
          </div>
          <div>
            <div class="cart-item-name"><a href="product.php?id=<?=$item['product_id']?>"><?=htmlspecialchars($item['name'])?></a></div>
            <div style="font-size:.78rem;color:var(--muted);margin-bottom:.35rem"><?=htmlspecialchars($item['brand']??'')?></div>
            <?php if($itemDisc > 0): ?><div style="font-size:.78rem;color:var(--success);font-weight:600">You save <?=$itemDisc?>% on this item</div><?php endif; ?>
            <div class="cart-item-price">₹<?=number_format($item['price'],0)?></div>
            <?php if($item['original_price']): ?><div style="font-size:.8rem;color:var(--muted);text-decoration:line-through">₹<?=number_format($item['original_price'],0)?></div><?php endif; ?>
            <div class="cart-actions">
              <div class="cart-qty">
                <form method="POST" action="php/cart_action.php" style="display:contents">
                  <input type="hidden" name="product_id" value="<?=$item['product_id']?>">
                  <input type="hidden" name="action" value="update">
                  <button type="submit" name="quantity" value="<?=max(1,$item['quantity']-1)?>">−</button>
                  <span><?=$item['quantity']?></span>
                  <button type="submit" name="quantity" value="<?=$item['quantity']+1?>">+</button>
                </form>
              </div>
              <span style="color:var(--primary);font-weight:700">₹<?=number_format($item['price']*$item['quantity'],0)?></span>
              <form method="POST" action="php/cart_action.php">
                <input type="hidden" name="product_id" value="<?=$item['product_id']?>">
                <input type="hidden" name="action" value="remove">
                <button type="submit" class="cart-remove">Delete</button>
              </form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="text-align:right;font-size:1.1rem;font-weight:600;background:var(--card);padding:1rem;border-radius:var(--radius);border:1px solid var(--border)">
        Subtotal (<?=count($items)?> items): <span style="color:var(--primary)">₹<?=number_format($sub,0)?></span>
      </div>
    </div>

    <!-- ORDER SUMMARY -->
    <div>
      <div class="order-summary">
        <div class="summary-title">Order Summary</div>
        <?php if($savedAmt > 0): ?>
        <div class="savings-badge">🎉 You're saving ₹<?=number_format($savedAmt,0)?> on this order!</div>
        <?php endif; ?>

        <div class="coupon-row">
          <input type="text" id="ci" placeholder="Enter coupon code">
          <button onclick="applyC()" class="btn btn-orange btn-sm">Apply</button>
        </div>
        <div id="cmsg" style="font-size:.82rem;margin-bottom:.5rem"></div>

        <div class="summary-row"><span>Price (<?=count($items)?> items)</span><span>₹<?=number_format($origSub,0)?></span></div>
        <?php if($savedAmt > 0): ?><div class="summary-row"><span style="color:var(--success)">Discount</span><span style="color:var(--success)">−₹<?=number_format($savedAmt,0)?></span></div><?php endif; ?>
        <div class="summary-row" id="discRow" style="display:none"><span style="color:var(--success)">Coupon Discount</span><span style="color:var(--success)" id="discAmt">−₹0</span></div>
        <div class="summary-row"><span>Delivery Charges</span><span style="color:var(--success)"><?=$delivery===0?'FREE':'₹'.$delivery?></span></div>
        <div class="summary-row total"><span>Total Amount</span><span id="totalAmt">₹<?=number_format($total,0)?></span></div>

        <a href="checkout.php" id="checkoutBtn" class="btn btn-orange" style="width:100%;justify-content:center;padding:.85rem;font-size:1rem;border-radius:25px;margin-top:1rem">Place Order →</a>
        <div class="secure-badge" style="justify-content:center;margin-top:.75rem">🔒 Safe and Secure Payments</div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<script>
var sub=<?=$sub?>, del=<?=$delivery?>;
function applyC(){
  var code=document.getElementById('ci').value.trim().toUpperCase();
  if(!code){return;}
  fetch('php/coupon_check.php?code='+encodeURIComponent(code)).then(r=>r.json()).then(d=>{
    var msg=document.getElementById('cmsg');
    if(d.valid){
      var disc=d.type==='percent'?Math.round(sub*d.value/100):Math.min(d.value,sub);
      document.getElementById('discRow').style.display='flex';
      document.getElementById('discAmt').textContent='-₹'+disc.toLocaleString('en-IN');
      document.getElementById('totalAmt').textContent='₹'+(sub-disc+del).toLocaleString('en-IN');
      document.getElementById('checkoutBtn').href='checkout.php?coupon='+code;
      msg.innerHTML='<span style="color:var(--success)">✓ Coupon <strong>'+code+'</strong> applied successfully!</span>';
    } else { msg.innerHTML='<span style="color:var(--danger)">✗ Invalid or expired coupon code</span>'; }
  });
}
</script>
<?php require_once 'php/footer.php'; ?>
