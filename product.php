<?php
require_once 'php/header.php';
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL.'/products.php');
$s = $db->prepare("SELECT p.*, c.name as cname, c.id as cid FROM products p JOIN categories c ON p.category_id=c.id WHERE p.id=?");
$s->execute([$id]); $prod = $s->fetch();
if (!$prod) redirect(SITE_URL.'/products.php');
$pageTitle = $prod['name'];
$reviews = $db->prepare("SELECT r.*, u.name as uname FROM reviews r JOIN users u ON r.user_id=u.id WHERE r.product_id=? ORDER BY r.created_at DESC");
$reviews->execute([$id]); $reviews = $reviews->fetchAll();
$avg = $db->prepare("SELECT AVG(rating), COUNT(*) FROM reviews WHERE product_id=?");
$avg->execute([$id]); [$avgR, $rcount] = $avg->fetch(PDO::FETCH_NUM);
$related = $db->prepare("SELECT p.*, c.id as cid FROM products p JOIN categories c ON p.category_id=c.id WHERE p.category_id=? AND p.id!=? LIMIT 4");
$related->execute([$prod['category_id'], $id]); $related = $related->fetchAll();
$disc = discPct($prod['price'], $prod['original_price']);
$mainImg = productImage($prod['cid'], $prod['id']);
$thumbImgs = [
  productImage($prod['cid'], $prod['id']),
  productImage($prod['cid'], $prod['id'] + 1),
  productImage($prod['cid'], $prod['id'] + 2),
  productImage($prod['cid'], $prod['id'] + 3),
];
?>
<div class="breadcrumb">
  <a href="index.php">Home</a> › <a href="products.php">Products</a> › <a href="products.php?cat=<?=$prod['category_id']?>"><?=htmlspecialchars($prod['cname'])?></a> › <?=htmlspecialchars(mb_substr($prod['name'],0,35))?>...
</div>

<div class="product-detail">
  <!-- GALLERY -->
  <div class="detail-gallery">
    <div class="detail-main-img">
      <img src="<?=$mainImg?>" alt="<?=htmlspecialchars($prod['name'])?>" id="mainImg">
    </div>
    <div class="detail-thumb-row">
      <?php foreach($thumbImgs as $i => $ti): ?>
      <div class="detail-thumb <?=$i===0?'active':''?>" onclick="switchImg('<?=$ti?>', this)">
        <img src="<?=$ti?>" alt="view <?=$i+1?>">
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- INFO -->
  <div class="detail-info">
    <div class="detail-brand"><?=htmlspecialchars($prod['brand']??'')?> › <?=htmlspecialchars($prod['cname'])?></div>
    <h1 class="detail-name"><?=htmlspecialchars($prod['name'])?></h1>
    <div class="detail-rating">
      <span class="stars" style="font-size:1.1rem"><?=stars($avgR??0)?></span>
      <span class="rating-num"><?=number_format($avgR??0,1)?></span>
      <a href="#reviews" class="review-count"><?=$rcount?> ratings</a>
      <span style="color:var(--muted)">|</span>
      <span style="color:var(--success);font-size:.85rem;font-weight:600">✓ Verified Product</span>
    </div>

    <div class="detail-price-box">
      <div class="dp-label">M.R.P.:</div>
      <div class="dp-main">
        <span class="dp-symbol">₹</span>
        <span class="dp-amount"><?=number_format($prod['price'],0)?></span>
        <?php if($prod['original_price']): ?>
        <span class="dp-original">₹<?=number_format($prod['original_price'],0)?></span>
        <?php endif; ?>
        <?php if($disc > 0): ?>
        <span class="dp-off">(<?=$disc?>% off)</span>
        <?php endif; ?>
      </div>
      <?php if($prod['price'] > 5000): ?>
      <div class="dp-emi">🏦 No-cost EMI from ₹<?=number_format($prod['price']/12,0)?>/month. <a href="#" style="color:var(--info)">See options</a></div>
      <?php endif; ?>
    </div>

    <p class="detail-desc"><?=nl2br(htmlspecialchars($prod['description']??''))?></p>

    <ul class="feature-list">
      <li>🚚 <strong>Free Delivery</strong> on orders above ₹499</li>
      <li>🔒 <strong>Secure</strong> — 100% Authentic Product</li>
      <li>↩️ <strong>30-Day Returns</strong> — No questions asked</li>
      <li>✅ <strong>Brand</strong>: <?=htmlspecialchars($prod['brand']??'Generic')?></li>
      <?php if($prod['stock'] > 0): ?>
      <li>📦 Only <strong><?=$prod['stock']?> left</strong> in stock — order soon!</li>
      <?php endif; ?>
    </ul>
  </div>

  <!-- BUY BOX -->
  <div>
    <div class="buy-box">
      <div class="buy-box-price">₹<?=number_format($prod['price'],0)?></div>
      <?php if($disc > 0): ?><div style="color:var(--success);font-size:.85rem;margin-bottom:.5rem">You save: ₹<?=number_format($prod['original_price']-$prod['price'],0)?> (<?=$disc?>%)</div><?php endif; ?>
      <div class="delivery-info">FREE Delivery by <span>Tomorrow</span></div>
      <?php if($prod['stock'] > 0): ?>
      <div class="in-stock-label">✓ In Stock</div>
      <div class="qty-selector">
        <label style="font-size:.85rem;font-weight:600;color:var(--muted);margin-right:.5rem">Qty:</label>
        <button type="button" class="qty-btn" onclick="chQty(-1)">−</button>
        <span class="qty-val" id="qv">1</span>
        <input type="hidden" id="qi" value="1">
        <button type="button" class="qty-btn" onclick="chQty(1)">+</button>
      </div>
      <form method="POST" action="php/cart_action.php" id="cartForm">
        <input type="hidden" name="product_id" value="<?=$prod['id']?>">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="quantity" id="cartQty" value="1">
        <button type="submit" class="btn-add-cart">🛒 Add to Cart</button>
      </form>
      <a href="cart.php" class="btn-buy-now">⚡ Buy Now</a>
      <?php else: ?>
      <div style="color:var(--danger);font-weight:700;margin-bottom:1rem">✗ Currently Out of Stock</div>
      <?php endif; ?>
      <form method="POST" action="php/wishlist_action.php">
        <input type="hidden" name="product_id" value="<?=$prod['id']?>">
        <button type="submit" class="btn-wishlist">❤️ Add to Wish List</button>
      </form>
      <div class="secure-badge">🔒 <span>Secure transaction</span></div>
      <hr class="divider">
      <div style="font-size:.8rem;color:var(--muted);line-height:1.8">
        <div><strong>Ships from:</strong> ShopSphere Warehouse</div>
        <div><strong>Sold by:</strong> ShopSphere India</div>
        <div><strong>Return:</strong> Eligible within 30 days</div>
      </div>
    </div>

    <!-- COUPON BOX -->
    <div class="buy-box" style="margin-top:1rem">
      <div style="font-weight:700;font-size:.9rem;margin-bottom:.75rem">🎁 Available Coupons</div>
      <?php foreach(['WELCOME10'=>'10% off','FLAT200'=>'₹200 off','SAVE20'=>'20% off'] as $c=>$d): ?>
      <div style="border:1px dashed var(--primary);border-radius:6px;padding:.4rem .65rem;display:flex;justify-content:space-between;align-items:center;margin-bottom:.4rem;font-size:.8rem">
        <span style="font-weight:700;color:var(--primary)"><?=$c?></span>
        <span style="color:var(--muted)"><?=$d?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- REVIEWS -->
<div class="section" id="reviews" style="max-width:1400px">
  <div class="section-box">
    <div class="section-head"><div class="section-title">⭐ Customer Reviews</div></div>

    <!-- REVIEW FORM -->
    <?php if(isLoggedIn()): ?>
    <div style="background:var(--card2);border-radius:var(--radius);padding:1.25rem;margin-bottom:1.5rem;border:1px solid var(--border)">
      <h3 style="font-family:Outfit,sans-serif;font-weight:700;margin-bottom:1rem">Write a Review</h3>
      <form method="POST" action="php/review_action.php">
        <input type="hidden" name="product_id" value="<?=$prod['id']?>">
        <div style="margin-bottom:1rem">
          <div style="font-size:.82rem;font-weight:700;color:var(--muted);text-transform:uppercase;margin-bottom:.5rem">Your Rating</div>
          <div class="star-select" id="ss"><?php for($i=1;$i<=5;$i++): ?><span onclick="setR(<?=$i?>)" style="cursor:pointer;font-size:1.8rem;color:#ddd">★</span><?php endfor; ?></div>
          <input type="hidden" name="rating" id="ri" value="5">
        </div>
        <div class="form-group"><label>Your Review</label><textarea name="comment" rows="3" placeholder="What did you like or dislike?"></textarea></div>
        <button type="submit" class="btn btn-orange" style="margin-top:1rem">Submit Review</button>
      </form>
    </div>
    <?php else: ?>
    <p style="color:var(--muted);margin-bottom:1.5rem"><a href="login.php" style="color:var(--primary);font-weight:600">Sign in</a> to write a review</p>
    <?php endif; ?>

    <?php if(empty($reviews)): ?>
    <div class="empty-state" style="padding:2rem"><div class="icon">💬</div><h3>No reviews yet</h3><p>Be the first to review this product</p></div>
    <?php else: ?>
    <?php foreach($reviews as $r): ?>
    <div class="review-card">
      <div class="review-header">
        <div class="review-avatar"><?=strtoupper(substr($r['uname'],0,1))?></div>
        <div class="review-meta">
          <div class="reviewer-name"><?=htmlspecialchars($r['uname'])?></div>
          <div class="review-date"><?=date('d M Y', strtotime($r['created_at']))?></div>
        </div>
        <div class="stars" style="margin-left:auto"><?=stars($r['rating'])?></div>
      </div>
      <p style="color:var(--text);font-size:.9rem;line-height:1.7;margin-top:.5rem"><?=nl2br(htmlspecialchars($r['comment']))?></p>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- RELATED -->
<?php if(!empty($related)): ?>
<div class="section" style="max-width:1400px">
  <div class="section-box">
    <div class="section-head"><div class="section-title">🔗 Customers Also Bought</div></div>
    <div class="products-grid">
      <?php foreach($related as $rp):
        $ri = productImage($rp['cid'], $rp['id'] + 1);
        $rd = discPct($rp['price'], $rp['original_price']);
      ?>
      <div class="product-card">
        <?php if($rd>0): ?><span class="product-badge">-<?=$rd?>%</span><?php endif; ?>
        <a href="product.php?id=<?=$rp['id']?>">
          <div class="product-img"><img src="<?=$ri?>" alt="<?=htmlspecialchars($rp['name'])?>" loading="lazy"></div>
        </a>
        <div class="product-info">
          <a href="product.php?id=<?=$rp['id']?>"><div class="product-name"><?=htmlspecialchars($rp['name'])?></div></a>
          <div class="price-row">
            <span class="price-symbol">₹</span>
            <span class="price-main"><?=number_format($rp['price'],0)?></span>
            <?php if($rp['original_price']): ?><span class="price-original">₹<?=number_format($rp['original_price'],0)?></span><?php endif; ?>
          </div>
          <form method="POST" action="php/cart_action.php">
            <input type="hidden" name="product_id" value="<?=$rp['id']?>">
            <input type="hidden" name="action" value="add">
            <button type="submit" class="add-cart-btn">🛒 Add to Cart</button>
          </form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
function chQty(d) {
  var v = parseInt(document.getElementById('qv').textContent) + d;
  if(v < 1) v = 1; if(v > 10) v = 10;
  document.getElementById('qv').textContent = v;
  document.getElementById('qi').value = v;
  document.getElementById('cartQty').value = v;
}
function switchImg(url, el) {
  document.getElementById('mainImg').src = url;
  document.querySelectorAll('.detail-thumb').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
}
function setR(v) {
  document.getElementById('ri').value = v;
  document.querySelectorAll('#ss span').forEach((s,i) => {
    s.textContent = '★';
    s.style.color = i < v ? '#f59400' : '#ddd';
  });
}
setR(5);
</script>
<?php require_once 'php/footer.php'; ?>
