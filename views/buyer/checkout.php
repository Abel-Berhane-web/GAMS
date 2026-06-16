<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['checkout']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="grid-2" style="gap:32px;align-items:start;">
                <!-- LEFT: Order Summary -->
                <div>
                    <div class="card mb-3">
                        <div class="card-header"><h2 class="card-title">Order Summary</h2></div>
                        <div class="card-body">
                            <?php foreach($items as $item):?>
                            <div class="flex justify-between items-center mb-2" style="padding-bottom:12px;border-bottom:1px solid var(--gray-100); flex-wrap: wrap; gap: 8px;">
                                <div style="flex: 1; min-width: 200px;">
                                    <div class="font-semibold"><?=htmlspecialchars($item['name'])?></div>
                                    <div class="text-sm text-muted" style="margin-bottom: 6px;"><?=number_format($item['price'],2)?> ETB</div>
                                    
                                    <!-- Dynamic Quantity Form -->
                                    <form method="POST" action="<?=$appUrl?>/buyer/cart/update" style="display: flex; align-items: center; gap: 6px;">
                                        <?=$csrf?>
                                        <input type="hidden" name="product_id" value="<?=$item['id']?>">
                                        <input type="hidden" name="redirect" value="/buyer/checkout">
                                        <input type="number" name="quantity" value="<?=$item['cart_qty']?>" min="1" class="form-control" style="width: 70px; padding: 4px 8px; font-size: 13px; height: 32px; border-radius: 8px;">
                                        <button class="btn btn-secondary btn-sm" style="padding: 4px 10px; font-size: 12px; height: 32px; border-radius: 8px;">Update</button>
                                    </form>
                                </div>
                                <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 6px;">
                                    <div class="font-bold" style="font-size: 1rem;"><?=number_format($item['line_total'],2)?> ETB</div>
                                    
                                    <!-- Remove Form -->
                                    <form method="POST" action="<?=$appUrl?>/buyer/cart/remove">
                                        <?=$csrf?>
                                        <input type="hidden" name="product_id" value="<?=$item['id']?>">
                                        <input type="hidden" name="redirect" value="/buyer/checkout">
                                        <button class="btn btn-sm btn-outline" style="color:var(--red-500); border-color:var(--red-100); padding: 2px 6px; font-size: 11px; border-radius: 6px;" title="Remove item">
                                            <?= icon('x', 12) ?> Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endforeach;?>
                        </div>
                    </div>

                    <!-- DELIVERY METHOD SELECTOR -->
                    <div class="card">
                        <div class="card-header"><h2 class="card-title" style="display:flex;align-items:center;gap:8px;"><?= icon('truck', 20) ?> <?= $t['delivery_method'] ?? 'Delivery Method' ?></h2></div>
                        <div class="card-body">
                            <div style="display:flex;gap:12px;margin-bottom:16px;" id="deliveryOptions">
                                <label class="delivery-option active" data-method="self_pickup">
                                    <input type="radio" name="delivery_method_display" value="self_pickup" checked style="display:none;">
                                    <div style="text-align:center;">
                                        <div style="color:var(--primary);margin-bottom:6px;display:flex;justify-content:center;"><?= icon('store', 28) ?></div>
                                        <div class="font-semibold" style="font-size:13px;">Self-Pickup</div>
                                        <div class="text-muted" style="font-size:11px;">Free</div>
                                    </div>
                                </label>
                                <label class="delivery-option" data-method="platform_delivery">
                                    <input type="radio" name="delivery_method_display" value="platform_delivery" style="display:none;">
                                    <div style="text-align:center;">
                                        <div style="color:var(--primary);margin-bottom:6px;display:flex;justify-content:center;"><?= icon('truck', 28) ?></div>
                                        <div class="font-semibold" style="font-size:13px;">Platform Delivery</div>
                                        <div class="text-muted" style="font-size:11px;">Zone-based fee</div>
                                    </div>
                                </label>
                            </div>

                            <!-- Platform Delivery Details (shown when platform_delivery selected) -->
                            <div id="platformDeliveryDetails" style="display:none;">
                                <!-- Auto Location -->
                                <div style="margin-bottom:16px;">
                                    <button type="button" id="detectLocationBtn" class="btn btn-secondary" style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;">
                                        <?= icon('gps', 18) ?> Detect My Location Automatically
                                    </button>
                                    <div id="locationStatus" class="text-sm text-muted" style="margin-top:6px;text-align:center;"></div>
                                </div>

                                <!-- Shipping Zone Selector -->
                                <label class="font-semibold text-sm" style="margin-bottom:6px;display:block;">Shipping Zone</label>
                                <select id="shippingZoneSelect" style="width:100%;padding:10px 12px;border-radius:var(--radius);border:1px solid var(--gray-200);font-size:14px;margin-bottom:16px;">
                                    <option value="0" data-fee="0">-- Select zone --</option>
                                    <?php foreach($shippingZones as $zone): if ($zone['min_distance_km'] == 0 && $zone['max_distance_km'] == 0) continue; ?>
                                    <option value="<?=$zone['id']?>" data-fee="<?=$zone['flat_fee']?>" <?= ($zone['zone_name'] === $detectedZone) ? 'selected' : '' ?>>
                                        <?=htmlspecialchars($zone['zone_name'])?> — <?=number_format($zone['flat_fee'],2)?> ETB
                                    </option>
                                    <?php endforeach; ?>
                                </select>

                                <!-- Delivery Address -->
                                <label class="font-semibold text-sm" style="margin-bottom:6px;display:block;">Delivery Address</label>
                                <textarea id="deliveryAddressInput" rows="2" placeholder="Enter your delivery address or area name..." style="width:100%;padding:10px 12px;border-radius:var(--radius);border:1px solid var(--gray-200);font-size:14px;resize:vertical;"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Payment Summary -->
                <div>
                    <div class="card mb-3">
                        <div class="card-header"><h2 class="card-title">Payment</h2></div>
                        <div class="card-body">
                            <div class="flex justify-between mb-1"><span><?=$t['subtotal']?></span><span class="font-semibold"><?=number_format($subtotal,2)?> ETB</span></div>
                            <div class="flex justify-between mb-1"><span><?=$t['commission_fee']?> (<?=$buyerRate?>%)</span><span class="font-semibold"><?=number_format($buyerComm,2)?> ETB</span></div>
                            <div class="flex justify-between mb-1" id="shippingFeeRow">
                                <span style="display:flex;align-items:center;gap:6px;"><?= icon('truck', 16) ?> Shipping Fee</span>
                                <span class="font-semibold" id="shippingFeeDisplay"><?=number_format($defaultShippingFee,2)?> ETB</span>
                            </div>
                            <div style="border-top:2px solid var(--gray-200);margin:12px 0;padding-top:12px;" class="flex justify-between">
                                <span class="font-bold"><?=$t['total']?></span>
                                <span class="font-bold text-green" style="font-size:1.25rem;" id="totalDisplay"><?=number_format($total,2)?> ETB</span>
                            </div>
                            <div style="background:var(--gray-50);padding:14px;border-radius:var(--radius);margin-top:16px;">
                                <div class="flex justify-between"><span><?=$t['wallet']?> <?=$t['balance']?></span><span class="font-bold <?=($wallet['balance']??0)>=$total?'text-green':'text-red'?>"><?=number_format($wallet['balance']??0,2)?> ETB</span></div>
                            </div>
                            <?php if(($wallet['balance']??0) < $total):?>
                            <div class="alert alert-danger mt-3" style="display: flex; align-items: center; justify-content: space-between;">
                                <div><strong>Insufficient balance.</strong> You need <?=number_format($total - ($wallet['balance']??0),2)?> ETB more.</div>
                                <a href="<?=$appUrl?>/wallet/deposit" class="btn btn-primary bg-white text-green font-bold px-4 py-2" style="border-radius: 8px;">Deposit Money</a>
                            </div>
                            <?php else: ?>
                            <form method="POST" action="<?=$appUrl?>/buyer/checkout" class="mt-3" id="checkoutForm">
                                <?=$csrf?>
                                <input type="hidden" name="delivery_method" id="hiddenDeliveryMethod" value="self_pickup">
                                <input type="hidden" name="shipping_zone_id" id="hiddenShippingZoneId" value="0">
                                <input type="hidden" name="delivery_address" id="hiddenDeliveryAddress" value="">
                                <input type="hidden" name="buyer_lat" id="hiddenBuyerLat" value="">
                                <input type="hidden" name="buyer_lng" id="hiddenBuyerLng" value="">
                                <button type="submit" class="btn btn-primary btn-lg btn-block" onclick="return confirmOrder()"><?= $t['proceed_to_payment'] ?? 'Proceed to Payment' ?></button>
                            </form>
                            <?php endif;?>
                        </div>
                    </div>
                    <a href="<?=$appUrl?>/buyer/cart" class="btn btn-secondary btn-block">&larr; <?=$t['back']?> to <?=$t['cart']?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .delivery-option {
        flex: 1;
        padding: 16px 12px;
        border: 2px solid var(--gray-200);
        border-radius: var(--radius);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .delivery-option:hover {
        border-color: var(--primary);
        background: var(--green-50, #f0fdf4);
    }
    .delivery-option.active {
        border-color: var(--primary);
        background: var(--green-50, #f0fdf4);
        box-shadow: 0 0 0 3px rgba(22,163,74,0.15);
    }
</style>

<script>
    const subtotal = <?=$subtotal?>;
    const buyerComm = <?=$buyerComm?>;
    const walletBalance = <?=$wallet['balance'] ?? 0?>;
    let currentShippingFee = <?=$defaultShippingFee?>;
    
    const farmerLat = <?= json_encode($items[0]['farmer_lat'] ?? null) ?>;
    const farmerLng = <?= json_encode($items[0]['farmer_lng'] ?? null) ?>;
    const shippingZones = <?= json_encode($shippingZones) ?>;

    function haversineDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Earth's radius in km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    // Delivery method toggle
    document.querySelectorAll('.delivery-option').forEach(opt => {
        opt.addEventListener('click', function() {
            document.querySelectorAll('.delivery-option').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
            this.querySelector('input').checked = true;
            
            const method = this.dataset.method;
            document.getElementById('hiddenDeliveryMethod').value = method;
            document.getElementById('platformDeliveryDetails').style.display = method === 'platform_delivery' ? 'block' : 'none';

            if (method === 'self_pickup') {
                currentShippingFee = 0;
                document.getElementById('hiddenShippingZoneId').value = '0';
            } else {
                const sel = document.getElementById('shippingZoneSelect');
                currentShippingFee = parseFloat(sel.options[sel.selectedIndex]?.dataset.fee || 0);
                document.getElementById('hiddenShippingZoneId').value = sel.value;
            }
            updateTotal();
        });
    });

    // Shipping zone change
    document.getElementById('shippingZoneSelect').addEventListener('change', function() {
        currentShippingFee = parseFloat(this.options[this.selectedIndex].dataset.fee || 0);
        document.getElementById('hiddenShippingZoneId').value = this.value;
        updateTotal();
    });

    function updateTotal() {
        const total = subtotal + buyerComm + currentShippingFee;
        document.getElementById('shippingFeeDisplay').textContent = currentShippingFee.toFixed(2) + ' ETB';
        document.getElementById('totalDisplay').textContent = total.toLocaleString('en', {minimumFractionDigits:2, maximumFractionDigits:2}) + ' ETB';
        document.getElementById('shippingFeeRow').style.display = currentShippingFee > 0 ? 'flex' : 'flex';
    }

    // Auto-detect location via Browser Geolocation API
    document.getElementById('detectLocationBtn').addEventListener('click', function() {
        const statusEl = document.getElementById('locationStatus');
        if (!navigator.geolocation) {
            statusEl.textContent = '❌ Geolocation is not supported by your browser.';
            return;
        }
        statusEl.textContent = '⏳ Detecting your location...';
        this.disabled = true;

        navigator.geolocation.getCurrentPosition(
            function(pos) {
                const lat = parseFloat(pos.coords.latitude.toFixed(7));
                const lng = parseFloat(pos.coords.longitude.toFixed(7));
                document.getElementById('hiddenBuyerLat').value = lat;
                document.getElementById('hiddenBuyerLng').value = lng;
                statusEl.innerHTML = '✅ Location detected: <strong>' + lat + ', ' + lng + '</strong>';
                
                if (farmerLat && farmerLng) {
                    const distance = haversineDistance(lat, lng, parseFloat(farmerLat), parseFloat(farmerLng));
                    let matchedZone = null;
                    for (const zone of shippingZones) {
                        // Skip self-pickup zone in auto-matching
                        if (parseFloat(zone.min_distance_km) === 0 && parseFloat(zone.max_distance_km) === 0) continue;
                        if (distance >= parseFloat(zone.min_distance_km) && distance < parseFloat(zone.max_distance_km)) {
                            matchedZone = zone;
                            break;
                        }
                    }
                    if (matchedZone) {
                        const selectEl = document.getElementById('shippingZoneSelect');
                        selectEl.value = matchedZone.id;
                        currentShippingFee = parseFloat(matchedZone.flat_fee);
                        document.getElementById('hiddenShippingZoneId').value = matchedZone.id;
                        updateTotal();
                        statusEl.innerHTML += `<br>📏 Distance to Farmer: <strong>${distance.toFixed(2)} km</strong> (Matched Zone: <strong>${matchedZone.zone_name}</strong>)`;
                    } else {
                        statusEl.innerHTML += `<br>📏 Distance to Farmer: <strong>${distance.toFixed(2)} km</strong> (No matching active zone found)`;
                    }
                }
                
                document.getElementById('detectLocationBtn').disabled = false;
            },
            function(err) {
                statusEl.textContent = '❌ Could not detect location. Please select zone manually.';
                document.getElementById('detectLocationBtn').disabled = false;
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    function confirmOrder() {
        const method = document.getElementById('hiddenDeliveryMethod').value;
        if (method === 'platform_delivery') {
            const addr = document.getElementById('deliveryAddressInput').value.trim();
            document.getElementById('hiddenDeliveryAddress').value = addr;
            if (!addr) { alert('Please enter a delivery address.'); return false; }
            const zoneId = document.getElementById('hiddenShippingZoneId').value;
            if (zoneId === '0') { alert('Please select a shipping zone.'); return false; }
        }

        const total = subtotal + buyerComm + currentShippingFee;
        return confirm('Confirm order for ' + total.toFixed(2) + ' ETB?');
    }
</script>
</body></html>
