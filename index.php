<?php
$pageTitle = 'Online Shopping — Best Deals in India';
require_once 'php/header.php';
$db = getDB();
$cats     = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$featured = $db->query("SELECT p.*,c.id as cid FROM products p JOIN categories c ON p.category_id=c.id WHERE p.featured=1 LIMIT 8")->fetchAll();
$newest   = $db->query("SELECT p.*,c.id as cid FROM products p JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC LIMIT 4")->fetchAll();
$topSell  = $db->query("SELECT p.*,c.id as cid FROM products p JOIN categories c ON p.category_id=c.id ORDER BY p.review_count DESC LIMIT 4")->fetchAll();
?>

<!-- DEALS TICKER -->
<div class="deals-strip">
  <div class="deals-strip-inner">
    <?php
    $tickers = ['📱 iPhone 15 Pro — Save ₹15,000','👗 Min 50% Off on Fashion','📚 Books from ₹149','🎧 Sony WH-1000XM5 — ₹4,000 Off','🏠 Home Decor Sale Up to 60%','⚽ Sports Equipment — Extra 10% Off','💄 Beauty Essentials — Buy 2 Get 1','💻 MacBook Air M3 — ₹10,000 Off','🛒 Free Delivery on orders above ₹499'];
    $out = '';
    foreach($tickers as $t) $out .= '<div class="deal-chip"><span class="dc-off">DEAL</span><span>'.$t.'</span></div>';
    echo $out.$out; // duplicate for seamless loop
    ?>
  </div>
</div>

<!-- HERO BANNER -->
<div class="hero-banner">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-tag">India's Favourite Store</div>
    <h1>Shop What<br>You <span>Love</span></h1>
    <p>Millions of products. Unbeatable prices. Fast delivery across India.</p>
    <div class="hero-btns">
      <a href="products.php" class="btn-hero btn-hero-primary">🛍️ Shop Now</a>
      <a href="products.php?featured=1" class="btn-hero btn-hero-outline">⭐ Today's Deals</a>
    </div>
  </div>
</div>

<!-- PROMO CARDS -->
<div class="section">
<div class="promo-grid">
  <a href="products.php?cat=1" class="promo-card">
    <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=600&q=80" alt="Electronics">
    <div class="pc-body"><div class="pc-title">Electronics Sale</div><div class="pc-sub">Up to 40% off → Shop Now</div></div>
  </a>
  <a href="products.php?cat=2" class="promo-card">
    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=600&q=80" alt="Fashion">
    <div class="pc-body"><div class="pc-title">Fashion Trends</div><div class="pc-sub">New arrivals weekly → Explore</div></div>
  </a>
  <a href="products.php?cat=3" class="promo-card">
    <img src="https://images.unsplash.com/photo-1526243741027-444d633d7365?w=600&q=80" alt="Books">
    <div class="pc-body"><div class="pc-title">Book Bonanza</div><div class="pc-sub">Top reads from ₹149 → Browse</div></div>
  </a>
  <a href="products.php?cat=4" class="promo-card">
    <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&q=80" alt="Home">
    <div class="pc-body"><div class="pc-title">Home & Kitchen</div><div class="pc-sub">Refresh your space → Discover</div></div>
  </a>
</div>
</div>

<!-- CATEGORIES -->
<div class="section">
<div class="section-box">
  <div class="section-head">
    <div class="section-title">🛍️ Shop by Category</div>
    <a href="products.php" class="see-more">See all categories →</a>
  </div>
  <div class="cat-grid">
    <a href="products.php" class="cat-card"><span class="cat-img">🌟</span><span class="cat-name">All</span></a>
    <?php foreach($cats as $c): ?>
    <a href="products.php?cat=<?=$c['id']?>" class="cat-card">
      <span class="cat-img"><?=$c['icon']?></span>
      <span class="cat-name"><?=htmlspecialchars($c['name'])?></span>
    </a>
    <?php endforeach; ?>
  </div>
</div>
</div>

<!-- FEATURED PRODUCTS -->
<div class="section">
<div class="section-box">
  <div class="section-head">
    <div class="section-title">⭐ Featured Deals</div>
    <a href="products.php?featured=1" class="see-more">View all deals →</a>
  </div>
  <div class="products-grid">
    <?php foreach($featured as $p):
      $disc = discPct($p['price'], $p['original_price']);
      $img  = productImage($p['cid'], $p['id']);
    ?>
    <div class="product-card">
      <?php if($disc>0): ?><span class="product-badge">-<?=$disc?>% OFF</span><?php endif; ?>
      <form method="POST" action="php/wishlist_action.php">
        <input type="hidden" name="product_id" value="<?=$p['id']?>">
        <button type="submit" class="wish-btn" title="Add to Wishlist">❤️</button>
      </form>
      <a href="product.php?id=<?=$p['id']?>">
        <div class="product-img">
          <img src="<?=$img?>" alt="<?=htmlspecialchars($p['name'])?>" loading="lazy">
        </div>
      </a>
      <div class="product-info">
        <div class="product-brand"><?=htmlspecialchars($p['brand']??'')?></div>
        <a href="product.php?id=<?=$p['id']?>"><div class="product-name"><?=htmlspecialchars($p['name'])?></div></a>
        <div class="rating-row">
          <span class="stars"><?=stars($p['rating']??0)?></span>
          <span class="rating-count">(<?=$p['review_count']??0?>)</span>
        </div>
        <div class="price-row">
          <span class="price-symbol">₹</span>
          <span class="price-main"><?=number_format($p['price'],0)?></span>
          <?php if($p['original_price']): ?><span class="price-original">₹<?=number_format($p['original_price'],0)?></span><?php endif; ?>
          <?php if($disc>0): ?><span class="price-off"><?=$disc?>% off</span><?php endif; ?>
        </div>
        <?php if($p['price'] > 5000): ?>
        <div class="price-emi">EMI from ₹<?=number_format($p['price']/12,0)?>/month</div>
        <?php endif; ?>
        <form method="POST" action="php/cart_action.php">
          <input type="hidden" name="product_id" value="<?=$p['id']?>">
          <input type="hidden" name="action" value="add">
          <button type="submit" class="add-cart-btn" <?=$p['stock']<=0?'disabled':''?>><?=$p['stock']>0?'🛒 Add to Cart':'Out of Stock'?></button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</div>

<!-- BANNER ROW -->
<div class="section">
<div class="banner-row">
  <a href="products.php?cat=1" class="banner-item">
    <img src="https://images.unsplash.com/photo-1468495244123-6c6c332eeece?w=800&q=80" alt="Electronics">
    <div class="bi-overlay">
      <div class="bi-tag">⚡ Lightning Deal</div>
      <div class="bi-title">Electronics Mega Sale</div>
      <div class="bi-sub">Up to 40% off on top brands</div>
    </div>
  </a>
  <a href="products.php?cat=5" class="banner-item">
    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=500&q=80" alt="Sports">
    <div class="bi-overlay">
      <div class="bi-tag">🏋️ Sports</div>
      <div class="bi-title">Fitness Gear</div>
      <div class="bi-sub">Start your journey</div>
    </div>
  </a>
  <a href="products.php?cat=6" class="banner-item">
    <img src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=500&q=80" alt="Beauty">
    <div class="bi-overlay">
      <div class="bi-tag">💆 Beauty</div>
      <div class="bi-title">Skincare Edit</div>
      <div class="bi-sub">Top beauty brands</div>
    </div>
  </a>
</div>
</div>

<!-- NEW ARRIVALS -->
<div class="section">
<div class="section-box">
  <div class="section-head">
    <div class="section-title">🆕 New Arrivals</div>
    <a href="products.php" class="see-more">Browse all →</a>
  </div>
  <div class="products-grid">
    <?php foreach($newest as $p):
      $disc = discPct($p['price'], $p['original_price']);
      $img  = productImage($p['cid'], $p['id'] + 2);
    ?>
    <div class="product-card">
      <a href="product.php?id=<?=$p['id']?>">
        <div class="product-img">
          <img src="<?=$img?>" alt="<?=htmlspecialchars($p['name'])?>" loading="lazy">
        </div>
      </a>
      <div class="product-info">
        <div class="product-brand"><?=htmlspecialchars($p['brand']??'')?></div>
        <a href="product.php?id=<?=$p['id']?>"><div class="product-name"><?=htmlspecialchars($p['name'])?></div></a>
        <div class="price-row">
          <span class="price-symbol">₹</span>
          <span class="price-main"><?=number_format($p['price'],0)?></span>
          <?php if($p['original_price']): ?><span class="price-original">₹<?=number_format($p['original_price'],0)?></span><?php endif; ?>
        </div>
        <form method="POST" action="php/cart_action.php">
          <input type="hidden" name="product_id" value="<?=$p['id']?>">
          <input type="hidden" name="action" value="add">
          <button type="submit" class="add-cart-btn">🛒 Add to Cart</button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</div>

<!-- BEST SELLERS -->
<div class="section">
<div class="section-box">
  <div class="section-head">
    <div class="section-title">🔥 Best Sellers</div>
    <a href="products.php?sort=popular" class="see-more">See all →</a>
  </div>
  <div class="products-grid">
    <?php foreach($topSell as $p):
      $disc = discPct($p['price'], $p['original_price']);
      $img  = productImage($p['cid'], $p['id'] + 3);
    ?>
    <div class="product-card">
      <?php if($disc>0): ?><span class="product-badge">-<?=$disc?>% OFF</span><?php endif; ?>
      <a href="product.php?id=<?=$p['id']?>">
        <div class="product-img">
          <img src="<?=$img?>" alt="<?=htmlspecialchars($p['name'])?>" loading="lazy">
        </div>
      </a>
      <div class="product-info">
        <div class="product-brand"><?=htmlspecialchars($p['brand']??'')?></div>
        <a href="product.php?id=<?=$p['id']?>"><div class="product-name"><?=htmlspecialchars($p['name'])?></div></a>
        <div class="rating-row">
          <span class="stars"><?=stars($p['rating']??0)?></span>
          <span class="rating-count">(<?=$p['review_count']??0?>)</span>
        </div>
        <div class="price-row">
          <span class="price-symbol">₹</span>
          <span class="price-main"><?=number_format($p['price'],0)?></span>
          <?php if($p['original_price']): ?><span class="price-original">₹<?=number_format($p['original_price'],0)?></span><?php endif; ?>
          <?php if($disc>0): ?><span class="price-off"><?=$disc?>% off</span><?php endif; ?>
        </div>
        <form method="POST" action="php/cart_action.php">
          <input type="hidden" name="product_id" value="<?=$p['id']?>">
          <input type="hidden" name="action" value="add">
          <button type="submit" class="add-cart-btn">🛒 Add to Cart</button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</div>

<?php require_once 'php/footer.php'; ?>
