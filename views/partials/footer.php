<footer
    style="background:var(--primary-dark);color:rgba(255,255,255,0.6);padding:100px 0 250px;margin-top:100px;position:relative;overflow:hidden;">
    <div
        style="position:absolute; top:0; left:0; right:0; height:1px; background:linear-gradient(to right, transparent, var(--accent), transparent); opacity:0.3;">
    </div>
    <div class="container">
        <div class="grid-4" style="margin-bottom:60px; position:relative; z-index:5;">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="navbar-brand-icon"
                        style="width:40px; height:40px; font-size:1.3rem; border-radius:10px;">G</div>
                    <div class="navbar-brand"
                        style="border:none; background:none; padding:0; height:auto; position:static;">
                    </div>
                </div>
                <p class="text-sm" style="color:rgba(255,255,255,0.5); line-height:1.6;">
                    <?= $t['app_name_full'] ?? 'Gondar Agricultural Marketplace System' ?>
                </p>
                <p class="text-sm mt-4" style="color:var(--accent); opacity:0.8; font-weight:600;">Central Gondar
                    Zone<br>Agriculture Office</p>
            </div>
            <div>
                <h4
                    style="color:#fff;font-size:.9rem;margin-bottom:24px;text-transform:uppercase;letter-spacing:1px;font-weight:800;">
                    <?= $t['features'] ?? 'Features' ?>
                </h4>
                <a href="<?= $appUrl ?>/products"
                    style="display:block;color:rgba(255,255,255,0.7);font-size:.95rem;margin-bottom:14px;"><?= $t['products'] ?></a>
                <a href="<?= $appUrl ?>/daily-prices"
                    style="display:block;color:rgba(255,255,255,0.7);font-size:.95rem;margin-bottom:14px;"><?= $t['daily_prices'] ?></a>
                <a href="<?= $appUrl ?>/about"
                    style="display:block;color:rgba(255,255,255,0.7);font-size:.95rem;margin-bottom:14px;"><?= $t['about'] ?></a>
            </div>
            <div>
                <h4
                    style="color:#fff;font-size:.9rem;margin-bottom:24px;text-transform:uppercase;letter-spacing:1px;font-weight:800;">
                    <?= $t['get_started'] ?>
                </h4>
                <a href="<?= $appUrl ?>/register/farmer"
                    style="display:block;color:rgba(255,255,255,0.7);font-size:.95rem;margin-bottom:14px;"><?= $t['register_as_farmer'] ?></a>
                <a href="<?= $appUrl ?>/register/buyer"
                    style="display:block;color:rgba(255,255,255,0.7);font-size:.95rem;margin-bottom:14px;"><?= $t['register_as_buyer'] ?></a>
                <a href="<?= $appUrl ?>/login"
                    style="display:block;color:rgba(255,255,255,0.7);font-size:.95rem;margin-bottom:14px;"><?= $t['login'] ?></a>
            </div>
            <div>
                <h4
                    style="color:#fff;font-size:.9rem;margin-bottom:24px;text-transform:uppercase;letter-spacing:1px;font-weight:800;">
                    <?= $t['contact'] ?>
                </h4>
                <p style="color:rgba(255,255,255,0.7);font-size:.95rem;margin-bottom:14px;">Gondar, Ethiopia</p>
                <p style="color:rgba(255,255,255,0.7);font-size:.95rem;margin-bottom:14px;">info@gams.gov.et</p>
                <p style="color:var(--accent);font-size:1.1rem;font-weight:800;">+251 58 111 0000</p>
            </div>
        </div>



        <!-- Huge GAMS Background Title (Foundation) -->
        <div
            style="position: absolute; bottom: -30px; left: 50%; transform: translateX(-50%); width: 100%; z-index: 1; pointer-events: none; text-align: center; opacity: 0.12;">
            <h1
                style="font-size: 28vw; font-weight: 900; line-height: 0.8; letter-spacing: -15px; margin: 0; color: white; background: linear-gradient(to bottom, white 20%, transparent 90%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                GAMS
            </h1>
        </div>
    </div>
</footer>
</body>

</html>