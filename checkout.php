<?php
$pageTitle='Checkout';
require_once 'php/header.php';
if(!isLoggedIn()) redirect(SITE_URL.'/login.php');
$db=getDB(); $uid=getCurrentUserId();
$items=$db->prepare("SELECT c.*,p.name,p.price,p.category_id as cat_id FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
$items->execute([$uid]); $items=$items->fetchAll();
if(empty($items)) redirect(SITE_URL.'/cart.php');
$couponCode=$_GET['coupon']??''; $discPct=0;
if($couponCode){
    $cp=$db->prepare("SELECT * FROM coupons WHERE code=? AND active=1"); $cp->execute([$couponCode]); $cp=$cp->fetch();
    if($cp) $discPct=$cp['discount_pct']??0;
}
$sub=array_sum(array_map(fn($i)=>$i['price']*$i['quantity'],$items));
$discAmt=round($sub*$discPct/100);
$del=($sub-$discAmt)>=499?0:49;
$total=$sub-$discAmt+$del;
$addrs=$db->prepare("SELECT * FROM addresses WHERE user_id=?"); $addrs->execute([$uid]); $addrs=$addrs->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['place_order'])){
    $aid=$_POST['address_id']??null;
    if(!$aid&&!empty($_POST['new_street'])){
        $db->prepare("INSERT INTO addresses (user_id,label,full_name,phone,street,city,state,pincode) VALUES (?,?,?,?,?,?,?,?)")
           ->execute([$uid,$_POST['label']??'Home',$_POST['full_name'],$_POST['phone'],$_POST['new_street'],$_POST['city'],$_POST['state'],$_POST['pincode']]);
        $aid=$db->lastInsertId();
    }
    $db->prepare("INSERT INTO orders (user_id,address_id,total,payment_method,coupon_code,discount) VALUES (?,?,?,?,?,?)")
       ->execute([$uid,$aid,$total,$_POST['payment']??'cod',$couponCode,$discAmt]);
    $oid=$db->lastInsertId();
    $ins=$db->prepare("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)");
    foreach($items as $it) $ins->execute([$oid,$it['product_id'],$it['quantity'],$it['price']]);
    $db->prepare("DELETE FROM cart WHERE user_id=?")->execute([$uid]);
    redirect(SITE_URL.'/orders.php?success='.$oid);
}
?>
<div class="section" style="max-width:1000px">
  <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:2rem;margin-bottom:2rem">Checkout</h1>
  <div style="display:grid;grid-template-columns:1fr 320px;gap:2rem">
    <div>
      <form method="POST">
        <div class="checkout-form">
          <h3 style="font-family:Syne,sans-serif;margin-bottom:1.2rem">Delivery Address</h3>
          <?php foreach($addrs as $addr):?>
          <label class="payment-option">
            <input type="radio" name="address_id" value="<?=$addr['id']?>" <?=$addr['is_default']?'checked':''?>>
            <div><div class="payment-label"><?=htmlspecialchars($addr['label'])?> - <?=htmlspecialchars($addr['full_name']??'')?></div>
            <div class="payment-sub"><?=htmlspecialchars(($addr['street']??'').', '.($addr['city']??'').', '.($addr['state']??''))?></div></div>
          </label>
          <?php endforeach;?>
          <p style="font-weight:600;margin:.75rem 0">+ New Address</p>
          <div class="form-grid">
            <div class="form-group"><label>Label</label><select name="label"><option>Home</option><option>Work</option><option>Other</option></select></div>
            <div class="form-group"><label>Full Name</label><input type="text" name="full_name"></div>
            <div class="form-group"><label>Phone</label><input type="tel" name="phone"></div>
            <div class="form-group full"><label>Street</label><input type="text" name="new_street"></div>
            <div class="form-group"><label>City</label><input type="text" name="city"></div>
            <div class="form-group"><label>State</label><input type="text" name="state"></div>
            <div class="form-group"><label>Pincode</label><input type="text" name="pincode" maxlength="6"></div>
          </div>
        </div>
        <div class="checkout-form">
          <h3 style="font-family:Syne,sans-serif;margin-bottom:1.2rem">Payment Method</h3>
          <label class="payment-option"><input type="radio" name="payment" value="card" required><div class="payment-icon">&#128179;</div><div><div class="payment-label">Card</div><div class="payment-sub">Visa, Mastercard, RuPay</div></div></label>
          <label class="payment-option"><input type="radio" name="payment" value="upi"><div class="payment-icon">&#128241;</div><div><div class="payment-label">UPI</div><div class="payment-sub">GPay, PhonePe, Paytm</div></div></label>
          <label class="payment-option"><input type="radio" name="payment" value="cod"><div class="payment-icon">&#128181;</div><div><div class="payment-label">Cash on Delivery</div><div class="payment-sub">Pay when order arrives</div></div></label>
        </div>
        <button type="submit" name="place_order" value="1" class="btn btn-primary" style="width:100%;justify-content:center;font-size:1.1rem;padding:1rem">Place Order</button>
      </form>
    </div>
    <div>
      <div class="order-summary" style="position:sticky;top:80px">
        <div style="font-family:Syne,sans-serif;font-weight:700;margin-bottom:1rem">Your Order</div>
        <?php foreach($items as $it):?>
        <div style="display:flex;justify-content:space-between;font-size:.85rem;padding:.4rem 0;border-bottom:1px solid var(--border)">
          <span><?=htmlspecialchars(mb_substr($it['name'],0,20))?>... x<?=$it['quantity']?></span>
          <span><?=formatPrice($it['price']*$it['quantity'])?></span>
        </div>
        <?php endforeach;?>
        <div class="summary-row" style="margin-top:.5rem"><span>Subtotal</span><span><?=formatPrice($sub)?></span></div>
        <?php if($discAmt>0):?><div class="summary-row"><span>Coupon</span><span style="color:var(--success)">-<?=formatPrice($discAmt)?></span></div><?php endif;?>
        <div class="summary-row"><span>Delivery</span><span style="color:var(--success)"><?=$del===0?'FREE':formatPrice($del)?></span></div>
        <div class="summary-row"><span style="font-weight:700">Total</span><span style="color:var(--primary);font-weight:700"><?=formatPrice($total)?></span></div>
      </div>
    </div>
  </div>
</div>
<?php require_once 'php/footer.php';?>
