<?php
/**
 * Product Archive Template (/products/)
 */
get_header();
$theme_img = get_template_directory_uri() . '/assets/images/';
?>
<section class="section">
  <div class="container">
    <div class="breadcrumbs">
      <a href="<?php echo esc_url(home_url('/')); ?>" data-zh="首页" data-en="Home">首页</a> / <span data-zh="全部产品" data-en="Shop">全部产品</span>
    </div>
    <div class="section-head" style="margin-bottom:24px;">
      <div>
        <h1 style="margin:0 0 8px;font-size:2rem;" data-zh="声学硬件产品目录" data-en="VeloSound Product Catalog">声学硬件产品目录</h1>
        <p data-zh="支持按品类筛选、关键词搜索与一键加入购物袋，点击商品进入完整声学参数页。" data-en="Filter by category, search by specs, or add directly to cart.">支持按品类筛选、关键词搜索与一键加入购物袋，点击商品进入完整声学参数页。</p>
      </div>
    </div>

    <div class="filter-bar">
      <div class="filter-pills">
        <button type="button" class="filter-pill active" data-filter="all" data-zh="全部商品" data-en="All">全部商品</button>
        <button type="button" class="filter-pill" data-filter="headphones" data-zh="降噪与监听耳机" data-en="Headphones">降噪与监听耳机</button>
        <button type="button" class="filter-pill" data-filter="monitors" data-zh="桌面监听音箱" data-en="Monitors">桌面监听音箱</button>
        <button type="button" class="filter-pill" data-filter="dac-amps" data-zh="解码与耳放" data-en="DAC & Amps">解码与耳放</button>
        <button type="button" class="filter-pill" data-filter="microphones" data-zh="专业麦克风" data-en="Microphones">专业麦克风</button>
      </div>
      <input type="search" id="vs-product-search" class="search-input" placeholder="搜索型号、芯片或参数..." data-zh="搜索型号、芯片或参数..." data-en="Search model, DAC, or specs...">
    </div>

    <div class="product-grid">
      <?php
      $all_products = new WP_Query(array(
          'post_type'      => 'audio_product',
          'posts_per_page' => 20,
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
      ));
      if ($all_products->have_posts()) :
          while ($all_products->have_posts()) : $all_products->the_post();
              $pid = get_the_ID();
              $terms = get_the_terms($pid, 'audio_category');
              $cat_slug = ($terms && !is_wp_error($terms)) ? $terms[0]->slug : 'headphones';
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
      <article class="product-card" data-cat="<?php echo esc_attr($cat_slug); ?>">
        <a href="<?php the_permalink(); ?>" class="product-thumb">
          <img src="<?php echo esc_url($theme_img . $img); ?>" alt="<?php echo esc_attr(get_the_title()); ?> 产品图" loading="lazy">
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
<?php get_footer(); ?>
