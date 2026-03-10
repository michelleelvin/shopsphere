<?php
$pageTitle = 'Products';
require_once 'php/header.php';
$db = getDB();
$q    = trim($_GET['q'] ?? '');
$cat  = (int)($_GET['cat'] ?? 0);
$maxP = (int)($_GET['max'] ?? 300000);
$sort = $_GET['sort'] ?? 'newest';
$where = ["p.price <= ?"]; $params = [$maxP];
if ($q)   { $where[] = "(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($cat) { $where[] = "p.category_id = ?"; $params[] = $cat; }
if (isset($_GET['featured'])) { $where[] = "p.featured = 1"; }
$om = ['newest'=>'p.id DESC','price_asc'=>'p.price ASC','price_desc'=>'p.price DESC','popular'=>'p.review_count DESC','rating'=>'p.rating DESC'];
$ob = $om[$sort] ?? 'p.id DESC';
$sql = "SELECT p.*, c.id as cid, c.name as cname FROM products p JOIN categories c ON p.category_id=c.id WHERE ".implode(' AND ',$where)." ORDER BY $ob";
$st = $db->prepare($sql); $st->execute($params); $prods = $st->fetchAll();
$cats = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$currentCat = $cat ? $db->prepare("SELECT * FROM categories WHERE id=?") : null;
if ($currentCat) { $currentCat->execute([$cat]); $currentCat = $currentCat->fetch(); }
?>
<div class="breadcrumb">
  <a href="index.php">Home</a> ›
  <?php if($currentCat): ?><a href="products.php?cat=<?=$currentCat['id']?>"><?=htmlspecialchars($currentCat['name'])?></a>
  <?php elseif($q): ?> Search: "<?=htmlspecialchars($q)?>"
  <?php else: ?> All Products<?php endif; ?>
</div>
<div class="page-layout">
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="filter-title">Refine Results</div>
    <form method="GET" id="filterForm">
      <?php if($q): ?><input type="hidden" name="q" value="<?=htmlspecialchars($q)?>"><?php endif; ?>
      <?php if(isset($_GET['featured'])): ?><input type="hidden" name="featured" value="1"><?php endif; ?>

      <div class="filter-group">
        <label>Category</label>
        <div class="filter-checkboxes">
          <label><input type="radio" name="cat" value="0" <?=!$cat?'checked':''?> onchange="document.getElementById('filterForm').submit()"> All Categories</label>
          <?php foreach($cats as $c): ?>
          <label><input type="radio" name="cat" value="<?=$c['id']?>" <?=$cat==$c['id']?'checked':''?> onchange="document.getElementById('filterForm').submit()">
            <?=$c['icon']?> <?=htmlspecialchars($c['name'])?></label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="filter-group">
        <label>Max Price</label>
        <input type="range" name="max" min="0" max="300000" step="1000" value="<?=$maxP?>"
          oninput="document.getElementById('pmaxLabel').textContent='₹'+parseInt(this.value).toLocaleString('en-IN')"
          onchange="document.getElementById('filterForm').submit()">
        <div class="price-range-display">
          <span>₹0</span>
          <span id="pmaxLabel">₹<?=number_format($maxP,0,'.',',')?></span>
        </div>
      </div>

      <div class="filter-group">
        <label>Sort By</label>
        <select name="sort" onchange="document.getElementById('filterForm').submit()">
          <option value="newest"   <?=$sort==='newest'  ?'selected':''?>>Newest First</option>
          <option value="popular"  <?=$sort==='popular' ?'selected':''?>>Most Popular</option>
          <option value="rating"   <?=$sort==='rating'  ?'selected':''?>>Top Rated</option>
          <option value="price_asc" <?=$sort==='price_asc'?'selected':''?>>Price: Low → High</option>
          <option value="price_desc" <?=$sort==='price_desc'?'selected':''?>>Price: High → Low</option>
        </select>
      </div>

      <a href="products.php" class="btn btn-outline btn-sm" style="width:100%;justify-content:center;margin-top:.25rem">Clear All Filters</a>
    </form>
  </aside>

  <!-- MAIN RESULTS -->
  <main>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;background:var(--card);padding:.75rem 1rem;border-radius:var(--radius);border:1px solid var(--border)">
      <div>
        <span style="font-family:Outfit,sans-serif;font-weight:700;font-size:1.1rem">
          <?= $q ? 'Results for "<em>'.htmlspecialchars($q).'</em>"' : ($currentCat ? htmlspecialchars($currentCat['name']) : (isset($_GET['featured']) ? "Today's Deals" : 'All Products')) ?>
        </span>
        <span style="color:var(--muted);font-size:.85rem;margin-left:.5rem"><?=count($prods)?> items</span>
      </div>
    </div>

    <?php if(empty($prods)): ?>
    <div class="empty-state section-box">
      <div class="icon">🔍</div>
      <h3>No products found</h3>
      <p>Try a different search or remove filters</p>
      <a href="products.php" class="btn btn-orange" style="margin-top:1.25rem">Browse All Products</a>
    </div>
    <?php else: ?>
    <div class="products-grid">
      <?php foreach($prods as $p):
        $disc = discPct($p['price'], $p['original_price']);
        $img  = productImage($p['cid'], $p['id']);
      ?>
      <div class="product-card">
        <?php if($disc > 0): ?><span class="product-badge">-<?=$disc?>% OFF</span><?php endif; ?>
        <form method="POST" action="php/wishlist_action.php">
          <input type="hidden" name="product_id" value="<?=$p['id']?>">
          <button type="submit" class="wish-btn" title="Wishlist">❤️</button>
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
            <span class="<?=$p['stock']>0?'stock-in':'stock-out'?>"><?=$p['stock']>0?'In Stock':'Out of Stock'?></span>
          </div>
          <div class="price-row">
            <span class="price-symbol">₹</span>
            <span class="price-main"><?=number_format($p['price'],0)?></span>
            <?php if($p['original_price']): ?><span class="price-original">₹<?=number_format($p['original_price'],0)?></span><?php endif; ?>
            <?php if($disc>0): ?><span class="price-off"><?=$disc?>% off</span><?php endif; ?>
          </div>
          <?php if($p['price']>5000): ?><div class="price-emi">EMI ₹<?=number_format($p['price']/12,0)?>/mo</div><?php endif; ?>
          <form method="POST" action="php/cart_action.php">
            <input type="hidden" name="product_id" value="<?=$p['id']?>">
            <input type="hidden" name="action" value="add">
            <button type="submit" class="add-cart-btn" <?=$p['stock']<=0?'disabled':''?>><?=$p['stock']>0?'🛒 Add to Cart':'Out of Stock'?></button>
          </form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </main>
</div>
<?php require_once 'php/footer.php'; ?>
