<?php
/**
 * Single Audio Product Template (WooCommerce-style Storefront Product Page)
 */
get_header();
$theme_img = get_template_directory_uri() . '/assets/images/';
if (have_posts()) : while (have_posts()) : the_post();
    $pid = get_the_ID();
    $img = velosound_meta($pid, '_vs_image', 'hero-headphones.jpg');
    $price = velosound_meta($pid, '_vs_price', '$299');
    $price_num = velosound_meta($pid, '_vs_price_num', '299');
    $compare_price = '$' . strval(intval($price_num) + 60);
    $sku = velosound_meta($pid, '_vs_sku', 'VS-AURA-PRO');
    $badge = velosound_meta($pid, '_vs_badge', 'Flagship');
    $title_en = velosound_meta($pid, '_vs_title_en', get_the_title());
    $desc_en = velosound_meta($pid, '_vs_desc_en', get_the_excerpt());
    $driver = velosound_meta($pid, '_vs_driver', '50mm 镀铍振膜动圈单元');
    $freq = velosound_meta($pid, '_vs_freq', '10Hz – 40kHz (Hi-Res Audio)');
    $chip = velosound_meta($pid, '_vs_chip', 'QCC5181 / ES9039Q2M');
    $io = velosound_meta($pid, '_vs_io', 'Bluetooth 5.4 / USB-C / 3.5mm');
    $power = velosound_meta($pid, '_vs_power', '65 小时续航 / 快充 10 分钟听歌 6 小时');
    $weight = velosound_meta($pid, '_vs_weight', '298g');
    $packing = velosound_meta($pid, '_vs_packing', '主机 x1、定制硬质收纳盒、USB-C 无损音频线、3.5mm 音频线、多语言说明书与质保卡');
?>
<section class="section">
  <div class="container">
    <div class="breadcrumbs">
      <a href="<?php echo esc_url(home_url('/')); ?>" data-zh="首页" data-en="Home">首页</a> /
      <a href="<?php echo esc_url(home_url('/products/')); ?>" data-zh="全部商品" data-en="Shop">全部商品</a> /
      <span><?php the_title(); ?></span>
    </div>

    <div class="single-hero">
      <div class="single-gallery">
        <img src="<?php echo esc_url($theme_img . $img); ?>" alt="<?php echo esc_attr(get_the_title()); ?> 商品高清主图">
      </div>
      <div>
        <span class="eyebrow"><?php echo esc_html($badge); ?> · SKU: <?php echo esc_html($sku); ?></span>
        <h1 style="margin:0 0 10px;font-size:2rem;" data-zh="<?php echo esc_attr(get_the_title()); ?>" data-en="<?php echo esc_attr($title_en); ?>"><?php the_title(); ?></h1>
        <div class="rating-row">
          <span class="stars">★★★★★</span>
          <span data-zh="4.9 分 (128 条买家实测评价)" data-en="4.9 (128 Verified Reviews)">4.9 分 (128 条买家实测评价)</span>
          <span class="stock-badge" data-zh="● 深圳仓现货直发" data-en="● In Stock · Ships in 24h">● 深圳仓现货直发</span>
        </div>
        <p style="color:var(--text-muted);font-size:0.98rem;margin:0 0 18px;" data-zh="<?php echo esc_attr(get_the_excerpt()); ?>" data-en="<?php echo esc_attr($desc_en); ?>"><?php echo esc_html(get_the_excerpt()); ?></p>

        <div style="display:flex;align-items:baseline;gap:12px;margin-bottom:20px;">
          <span style="font-size:1.95rem;font-weight:800;color:#111827;"><?php echo esc_html($price); ?></span>
          <span style="font-size:1rem;color:#9ca3af;text-decoration:line-through;"><?php echo esc_html($compare_price); ?></span>
          <span style="font-size:0.8rem;font-weight:700;color:#16a34a;background:#f0fdf4;padding:3px 9px;border-radius:999px;" data-zh="结算码 WELCOME10 再享 9 折" data-en="Use WELCOME10 for 10% Off">结算码 WELCOME10 再享 9 折</span>
        </div>

        <div style="font-size:0.83rem;font-weight:600;color:#374151;margin-bottom:8px;" data-zh="选择外观配色 / 版本" data-en="Select Finish / Edition">选择外观配色 / 版本</div>
        <div class="variant-row">
          <button type="button" class="variant-pill active">曜石黑 Obsidian Black</button>
          <button type="button" class="variant-pill">星耀银 Studio Silver</button>
          <button type="button" class="variant-pill">专业监听版 Pro Edition</button>
        </div>

        <div class="buy-bar">
          <div class="qty-box" aria-label="Quantity">
            <button type="button" id="vs-qty-dec">−</button>
            <input type="text" id="vs-qty-val" value="1" readonly>
            <button type="button" id="vs-qty-inc">+</button>
          </div>
          <button type="button" class="btn btn-primary" data-add-cart data-use-variant="1" data-use-qty="1" data-name="<?php echo esc_attr(get_the_title()); ?>" data-price="<?php echo esc_attr($price_num); ?>" data-zh="加入购物袋" data-en="Add to Cart">加入购物袋</button>
          <button type="button" class="btn btn-dark" data-buy-now data-use-variant="1" data-use-qty="1" data-name="<?php echo esc_attr(get_the_title()); ?>" data-price="<?php echo esc_attr($price_num); ?>" data-zh="立即购买" data-en="Buy Now">立即购买</button>
        </div>

        <div class="trust-strip">
          <div data-zh="🚚 全球满 $99 包邮" data-en="🚚 Free Global Shipping $99+">🚚 全球满 $99 包邮</div>
          <div data-zh="🛡️ 2 年官方硬件质保" data-en="🛡️ 2-Year Official Warranty">🛡️ 2 年官方硬件质保</div>
          <div data-zh="↩️ 30 天无理由退换" data-en="↩️ 30-Day Hassle-Free Return">↩️ 30 天无理由退换</div>
        </div>
      </div>
    </div>

    <div class="tabs-wrap">
      <div class="tab-nav">
        <button type="button" class="tab-btn active" data-tab="overview" data-zh="产品亮点 (Overview)" data-en="Overview">产品亮点 (Overview)</button>
        <button type="button" class="tab-btn" data-tab="specs" data-zh="技术规格 (Specifications)" data-en="Specifications">技术规格 (Specifications)</button>
        <button type="button" class="tab-btn" data-tab="packing" data-zh="包装清单 (In The Box)" data-en="In The Box">包装清单 (In The Box)</button>
        <button type="button" class="tab-btn" data-tab="reviews" data-zh="用户评价 (3)" data-en="Reviews (3)">用户评价 (3)</button>
      </div>

      <div class="tab-panel active" id="tab-overview">
        <div class="info-card">
          <h3 data-zh="声学设计与工程亮点" data-en="Acoustic Engineering Highlights">声学设计与工程亮点</h3>
          <div style="color:var(--text-muted);font-size:0.95rem;"><?php the_content(); ?></div>
        </div>
      </div>

      <div class="tab-panel" id="tab-specs">
        <table class="spec-table">
          <tbody>
            <tr><th data-zh="声学单元 / 架构" data-en="Acoustic Driver">声学单元 / 架构</th><td><?php echo esc_html($driver); ?></td></tr>
            <tr><th data-zh="频率响应范围" data-en="Frequency Response">频率响应范围</th><td><?php echo esc_html($freq); ?></td></tr>
            <tr><th data-zh="核心解码芯片" data-en="DAC / Chipset">核心解码芯片</th><td><?php echo esc_html($chip); ?></td></tr>
            <tr><th data-zh="接口与连接方式" data-en="Connectivity">接口与连接方式</th><td><?php echo esc_html($io); ?></td></tr>
            <tr><th data-zh="供电与续航" data-en="Power / Battery">供电与续航</th><td><?php echo esc_html($power); ?></td></tr>
            <tr><th data-zh="产品净重" data-en="Weight">产品净重</th><td><?php echo esc_html($weight); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div class="tab-panel" id="tab-packing">
        <div class="info-card">
          <h3 data-zh="标准出厂包装清单" data-en="Standard Packing List">标准出厂包装清单</h3>
          <p style="margin-bottom:14px;"><?php echo esc_html($packing); ?></p>
          <a href="<?php echo esc_url(home_url('/support/')); ?>" class="link-arrow" data-zh="前往支持中心下载驱动与英文说明书 →" data-en="Download Drivers & Manuals →">前往支持中心下载驱动与英文说明书 →</a>
        </div>
      </div>

      <div class="tab-panel" id="tab-reviews">
        <div class="info-grid">
          <div class="info-card">
            <div class="stars" style="margin-bottom:6px;">★★★★★</div>
            <h4>Marcus L. · Berlin</h4>
            <p>"Clean neutral soundstage and rock-solid CNC build quality. Arrived via DHL Express in 4 days."</p>
          </div>
          <div class="info-card">
            <div class="stars" style="margin-bottom:6px;">★★★★★</div>
            <h4>Kenji T. · Tokyo</h4>
            <p>"USB-C lossless mode works out of the box on macOS. Easily rivals studio gear twice the price."</p>
          </div>
          <div class="info-card">
            <div class="stars" style="margin-bottom:6px;">★★★★★</div>
            <h4>陈先生 · 深圳音频剪辑师</h4>
            <p>声场定位非常准，连续佩戴剪片 4 小时也不夹头，官网直接查参数和下固件体验很顺畅。</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endwhile; endif; get_footer(); ?>
