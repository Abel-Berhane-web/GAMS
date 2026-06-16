<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['cart']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <?php if(empty($items)):?>
            <div class="empty-state"><div class="icon">&#128722;</div><p><?=$t['empty_cart']?></p><a href="<?=$appUrl?>/buyer/browse" class="btn btn-primary"><?=$t['browse_products']?></a></div>
            <?php else:?>
            <?php $total=0; ?>
            <div class="card mb-3">
                <div class="table-wrapper"><table>
                    <thead><tr><th><?=$t['product_name']?></th><th><?=$t['farmer']?></th><th><?=$t['price']?></th><th>Qty</th><th>Line Total</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach($items as $item): $line=$item['price']*$item['cart_qty']; $total+=$line; ?>
                    <tr>
                        <td class="font-semibold"><?=htmlspecialchars($item['name'])?></td>
                        <td><?=htmlspecialchars($item['farmer_name'])?></td>
                        <td><?=number_format($item['price'],2)?></td>
                        <td><form method="POST" action="<?=$appUrl?>/buyer/cart/update" class="flex items-center gap-1"><?=$csrf?><input type="hidden" name="product_id" value="<?=$item['id']?>"><input type="number" name="quantity" value="<?=$item['cart_qty']?>" min="0" class="form-control" style="width:80px;padding:6px;"><button class="btn btn-secondary btn-sm">Update</button></form></td>
                        <td class="font-bold"><?=number_format($line,2)?> ETB</td>
                        <td><form method="POST" action="<?=$appUrl?>/buyer/cart/remove"><?=$csrf?><input type="hidden" name="product_id" value="<?=$item['id']?>"><button class="btn btn-danger btn-sm">&times;</button></form></td>
                    </tr>
                    <?php endforeach;?>
                    </tbody>
                </table></div>
                <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center; padding: 20px;">
                    <a href="<?=$appUrl?>/buyer/browse" class="btn btn-secondary btn-lg" style="border-radius:12px;">&larr; <?= $t['browse_products'] ?></a>
                    <div style="text-align: right;">
                        <div class="font-bold mb-2" style="font-size:1.2rem;"><?=$t['subtotal']?>: <?=number_format($total,2)?> ETB</div>
                        <a href="<?=$appUrl?>/buyer/checkout" class="btn btn-primary btn-lg" style="border-radius:12px; padding: 12px 32px; box-shadow: 0 4px 10px rgba(45, 106, 79, 0.2);">
                            <span style="margin-right: 8px;">🛒</span> <?= $t['proceed_to_payment'] ?? 'Proceed to Payment' ?> &rarr;
                        </a>
                    </div>
                </div>
            </div>
            <?php endif;?>
        </div>
    </div>
</div>
</body></html>
