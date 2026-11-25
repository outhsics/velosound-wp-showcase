<?php
/**
 * Front Page Template - VeloSound Acoustics Commerce
 */
get_header();
$theme_img = get_template_directory_uri() . '/assets/images/';
?>

<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow" data-zh="WORDPRESS 7.1 消费电子电商官网案例 · Hi-Fi 声学硬件出海" data-en="WORDPRESS 7.1 E-COMMERCE SHOWCASE · HI-FI AUDIO HARDWARE">WORDPRESS 7.1 消费电子电商官网案例 · Hi-Fi 声学硬件出海</span>
      <h1 data-zh="还原录音室级原声，重塑桌面声学美学" data-en="Studio-Grade Precision, Crafted for Modern Listening">还原录音室级原声，重塑桌面声学美学</h1>
      <p class="hero-desc" data-zh="面向欧美日发烧友与内容创作者的声学硬件独立站，涵盖品牌首页、多品类产品筛选、技术规格详情页、购物袋加购流程、固件驱动下载及渠道询盘，原生集成站内 SEO 与中英文切换。" data-en="Direct-to-consumer and B2B WordPress storefront for flagship ANC headphones, studio monitors, desktop DACs, and broadcast microphones with cart drawer, spec tables, firmware hub, and technical SEO.">
        面向欧美日发烧友与内容创作者的声学硬件独立站，涵盖品牌首页、多品类产品筛选、技术规格详情页、购物袋加购流程、固件驱动下载及渠道询盘，原生集成站内 SEO 与中英文切换。
      </p>
      <div class="hero-ctas">
        <a href="<?php echo esc_url(home_url('/products/')); ?>" class="btn btn-primary" data-zh="选购全部声学产品" data-en="Shop All Audio">选购全部声学产品</a>
        <a href="<?php echo esc_url(home_url('/case-study/')); ?>" class="btn btn-outline" data-zh="查看 WP 后台与建站说明" data-en="View WP Admin Case Study">查看 WP 后台与建站说明</a>
      </div>
      <div class="hero-metrics">
        <div>
          <div class="metric-val">-48 dB</div>
          <div class="metric-label" data-zh="旗舰自适应混合主动降噪" data-en="Hybrid Adaptive ANC">旗舰自适应混合主动降噪</div>
        </div>
        <div>
          <div class="metric-val">32bit / 768kHz</div>
          <div class="metric-label" data-zh="Hi-Res 金标无损音频解码" data-en="Hi-Res Lossless Decoding">Hi-Res 金标无损音频解码</div>
        </div>
        <div>
          <div class="metric-val">40+</div>
          <div class="metric-label" data-zh="欧美日线下声学体验渠道" data-en="Global Retail Partners">欧美日线下声学体验渠道</div>
        </div>
      </div>
    </div>

    <div class="hero-visual">
      <img src="<?php echo esc_url($theme_img . 'hero-headphones.jpg'); ?>" alt="VeloSound Aura Pro 旗舰主动降噪头戴式 Hi-Fi 耳机主视觉展示图" width="1200" height="750" fetchpriority="high">
      <div class="hero-badge">
        <div>
          <strong data-zh="Aura Pro 旗舰自适应降噪耳机" data-en="Aura Pro Flagship ANC Headphones">Aura Pro 旗舰自适应降噪耳机</strong>
          <div style="color:#9c9ca8;font-size:0.78rem;" data-zh="50mm 镀铍振膜 · LDAC 无损 · 65h 长续航" data-en="50mm Beryllium Driver · LDAC · 65h Battery">50mm 镀铍振膜 · LDAC 无损 · 65h 长续航</div>
        </div>
        <a href="<?php echo esc_url(home_url('/products/aura-pro-anc-headphones/')); ?>" class="link-arrow" data-zh="立即查看 →" data-en="Explore →">立即查看 →</a>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 data-zh="声学产品分类" data-en="Shop by Category">声学产品分类</h2>
        <p data-zh="四大核心声学硬件产品线，支持前台即时筛选与 WordPress 后台自定义分类法统一维护。" data-en="Four core audio hardware lines managed via WordPress custom taxonomy for seamless merchandising.">四大核心声学硬件产品线，支持前台即时筛选与 WordPress 后台自定义分类法统一维护。</p>
      </div>
      <a href="<?php echo esc_url(home_url('/products/')); ?>" class="btn btn-outline" data-zh="进入全部产品页" data-en="View Catalog">进入全部产品页</a>
    </div>

    <div class="cat-grid">
      <a class="cat-card" href="<?php echo esc_url(home_url('/products/?cat=headphones')); ?>">
        <span class="cat-tag">01 / HEADPHONES</span>
        <h3 data-zh="旗舰降噪与监听耳机" data-en="ANC & Studio Headphones">旗舰降噪与监听耳机</h3>
        <p data-zh="大尺寸镀铍动圈单元与高通骁龙畅听，兼顾通勤降噪与母带级解析力。" data-en="50mm beryllium drivers with adaptive ANC for studio clarity and silent travel.">大尺寸镀铍动圈单元与高通骁龙畅听，兼顾通勤降噪与母带级解析力。</p>
      </a>
      <a class="cat-card" href="<?php echo esc_url(home_url('/products/?cat=monitors')); ?>">
        <span class="cat-tag">02 / MONITORS</span>
        <h3 data-zh="桌面有源监听音箱" data-en="Desktop Studio Monitors">桌面有源监听音箱</h3>
        <p data-zh="双功放声学分频与 DSP 房间声学校准，为剪辑师与桌面玩家提供平直频响。" data-en="Bi-amped nearfield monitors with DSP room EQ for creators and audiophiles.">双功放声学分频与 DSP 房间声学校准，为剪辑师与桌面玩家提供平直频响。</p>
      </a>
      <a class="cat-card" href="<?php echo esc_url(home_url('/products/?cat=dac-amps')); ?>">
        <span class="cat-tag">03 / DAC & AMPS</span>
        <h3 data-zh="桌面解码与平衡耳放" data-en="Desktop DAC & Amps">桌面解码与平衡耳放</h3>
        <p data-zh="双旗舰 DAC 芯片搭配 4.4mm 全平衡大推力输出，CNC 铝合金一体化机身。" data-en="Dual flagship DACs with 4.4mm balanced output in CNC anodized aluminum.">双旗舰 DAC 芯片搭配 4.4mm 全平衡大推力输出，CNC 铝合金一体化机身。</p>
      </a>
      <a class="cat-card" href="<?php echo esc_url(home_url('/products/?cat=microphones')); ?>">
        <span class="cat-tag">04 / MICROPHONES</span>
        <h3 data-zh="播客与录音电容麦" data-en="Broadcast Microphones">播客与录音电容麦</h3>
        <p data-zh="XLR + USB-C 双模输出，内置低噪话放与实时零延迟耳返监听。" data-en="Dual XLR/USB-C broadcast mics with ultra-clean preamp and zero-latency monitoring.">XLR + USB-C 双模输出，内置低噪话放与实时零延迟耳返监听。</p>
      </a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 data-zh="热销旗舰产品" data-en="Bestselling Hardware">热销旗舰产品</h2>
        <p data-zh="所有商品数据均由 WordPress 后台自定义产品库（CPT: audio_product）动态渲染，支持一键加购与参数对比。" data-en="Dynamically rendered from WordPress CPT (audio_product) with instant cart drawer and full specs.">所有商品数据均由 WordPress 后台自定义产品库（CPT: audio_product）动态渲染，支持一键加购与参数对比。</p>
      </div>
      <a href="<?php echo esc_url(home_url('/products/')); ?>" class="link-arrow" data-zh="查看全部 6 款商品 →" data-en="Browse all 6 products →">查看全部 6 款商品 →</a>
    </div>

    <div class="product-grid">
      <?php
      $products = new WP_Query(array(
          'post_type'      => 'audio_product',
          'posts_per_page' => 6,
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
      ));
      if ($products->have_posts()) :
          while ($products->have_posts()) : $products->the_post();
              $pid = get_the_ID();
              $img = velosound_meta($pid, '_vs_image', 'hero-headphones.jpg');
              $price = velosound_meta($pid, '_vs_price', '$299');
              $price_num = velosound_meta($pid, '_vs_price_num', '299');
              $badge = velosound_meta($pid, '_vs_badge', 'Hi-Res');
              $spec1 = velosound_meta($pid, '_vs_spec1', 'Hi-Res');
              $spec2 = velosound_meta($pid, '_vs_spec2', 'CNC');
              $spec3 = velosound_meta($pid, '_vs_spec3', 'USB-C');
              $title_en = velosound_meta($pid, '_vs_title_en', get_the_title());
              $desc_en = velosound_meta($pid, '_vs_desc_en', get_the_excerpt());
      ?>
      <article class="product-card">
        <a href="<?php the_permalink(); ?>" class="product-thumb">
          <img src="<?php echo esc_url($theme_img . $img); ?>" alt="<?php echo esc_attr(get_the_title()); ?> 产品实拍图" loading="lazy">
          <span class="product-pill"><?php echo esc_html($badge); ?></span>
        </a>
        <div class="product-body">
          <h3><a href="<?php the_permalink(); ?>" data-zh="<?php echo esc_attr(get_the_title()); ?>" data-en="<?php echo esc_attr($title_en); ?>"><?php the_title(); ?></a></h3>
          <p class="product-summary" data-zh="<?php echo esc_attr(get_the_excerpt()); ?>" data-en="<?php echo esc_attr($desc_en); ?>"><?php echo esc_html(get_the_excerpt()); ?></p>
          <div class="spec-chips">
            <span class="spec-chip"><?php echo esc_html($spec1); ?></span>
            <span class="spec-chip"><?php echo esc_html($spec2); ?></span>
            <span class="spec-chip"><?php echo esc_html($spec3); ?></span>
          </div>
          <div class="product-foot">
            <span class="price"><?php echo esc_html($price); ?></span>
            <div style="display:flex;align-items:center;gap:10px;">
              <button type="button" class="btn-add-mini" data-add-cart data-name="<?php echo esc_attr(get_the_title()); ?>" data-price="<?php echo esc_attr($price_num); ?>" data-zh="+ 购物袋" data-en="+ Cart">+ 购物袋</button>
              <a href="<?php the_permalink(); ?>" class="link-arrow" data-zh="详情 →" data-en="Specs →">详情 →</a>
            </div>
          </div>
        </div>
      </article>
      <?php
          endwhile;
          wp_reset_postdata();
      endif;
      ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 data-zh="声学实验室标准与品牌服务" data-en="Acoustic Lab Quality & Brand Support">声学实验室标准与品牌服务</h2>
        <p data-zh="兼顾 C 端零售转化体验与 B 端海外经销商选品效率，完整沉淀驱动支持与 SEO 结构。" data-en="Engineered for both DTC conversion and global distributor onboarding with technical SEO built in.">兼顾 C 端零售转化体验与 B 端海外经销商选品效率，完整沉淀驱动支持与 SEO 结构。</p>
      </div>
    </div>
    <div class="info-grid">
      <div class="info-card">
        <h3 data-zh="逐台消声室频响校准" data-en="Anechoic Chamber Calibration">逐台消声室频响校准</h3>
        <p data-zh="每台出厂设备均通过双声道一致性扫描与总谐波失真测试，确保左右声场精准平衡。" data-en="Every unit passes dual-channel frequency sweep and THD verification before leaving Shenzhen.">每台出厂设备均通过双声道一致性扫描与总谐波失真测试，确保左右声场精准平衡。</p>
      </div>
      <div class="info-card">
        <h3 data-zh="ASIO 驱动与 EQ 固件中心" data-en="ASIO Drivers & EQ Firmware Hub">ASIO 驱动与 EQ 固件中心</h3>
        <p data-zh="提供 Windows/macOS 驱动、PEQ 调音预设及多语言说明书下载，显著降低海外售后工单。" data-en="Centralized Windows/macOS ASIO drivers, PEQ presets, and multilingual manuals for global users.">提供 Windows/macOS 驱动、PEQ 调音预设及多语言说明书下载，显著降低海外售后工单。</p>
      </div>
      <div class="info-card">
        <h3 data-zh="独立站 SEO 与全球性能" data-en="Technical SEO & Fast Edge Delivery">独立站 SEO 与全球性能</h3>
        <p data-zh="内置 Product JSON-LD 结构化数据、规范化 URL、图片 ALT 及 XML Sitemap，PC/移动端流畅秒开。" data-en="Product JSON-LD schema, clean permalinks, semantic ALT tags, XML Sitemap, and responsive mobile UX.">内置 Product JSON-LD 结构化数据、规范化 URL、图片 ALT 及 XML Sitemap，PC/移动端流畅秒开。</p>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
