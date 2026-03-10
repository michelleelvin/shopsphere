<?php
$pageTitle='Wishlist';
require_once 'php/header.php';
if(!isLoggedIn()) redirect(SITE_URL.'/login.php');
$db=getDB(); $uid=getCurrentUserId();
$items=$db->prepare("SELECT w.*,p.name,p.price,p.original_price,p.stock,p.category_id as cat_id,p.brand FROM wishlist w JOIN products p ON w.product_id=p.id WHERE w.user_id=? ORDER BY w.added_at DESC");
$items->execute([$uid]); $items=$items->fetchAll();
?>
<div class="section" style="max-width:1200px">
  <h1 style="font-family:Syne,sans-serif;font-weight:800;font-size:2rem;margin-bottom:1.5rem">My Wishlist (<?=count($items)?> items)</h1>
  <?php if(empty($items)):?>
  <div class="empty-state"><div class="icon">&#10084;</div><h3>Your wishlist is empty</h3><a href="products.php" class="btn btn-primary" style="margin-top:1rem">Browse Products</a></div>
  <?php else:?>
  <div class="products-grid">
    <?php foreach($items as $item):
      $disc=$item['original_price']?round(($item['original_price']-$item['price'])/$item['original_price']*100):0;
    ?>
    <div class="product-card">
      <a href="product.php?id=<?=$item['product_id']?>">
        <div class="product-img">
          <?php if($disc>0):?><span class="product-badge">-<?=$disc?>%</span><?php endif;?>
          <span style="font-size:4rem"><?=productEmoji($item['cat_id'])?></span>
        </div>
      </a>
      <div class="product-info">
        <div class="product-brand"><?=htmlspecialchars($item['brand']??'')?></div>
        <a href="product.php?id=<?=$item['product_id']?>"><div class="product-name"><?=htmlspecialchars($item['name'])?></div></a>
        <div class="product-price"><span class="price-current"><?=formatPrice($item['price'])?></span>
          <?php if($item['original_price']):?><span class="price-original"><?=formatPrice($item['original_price'])?></span><?php endif;?>
        </div>
        <div class="product-actions">
          <form method="POST" action="php/cart_action.php" style="flex:1">
            <input type="hidden" name="product_id" value="<?=$item['product_id']?>">
            <input type="hidden" name="action" value="add">
            <button type="submit" class="btn-cart">Add to Cart</button>
          </form>
          <form method="POST" action="php/wishlist_action.php">
            <input type="hidden" name="product_id" value="<?=$item['product_id']?>">
            <button type="submit" style="background:none;color:var(--danger);font-size:1.2rem;border:none;cursor:pointer;padding:.4rem">&#128465;</button>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
  <?php endif;?>
</div>
<?php require_once 'php/footer.php';?>
