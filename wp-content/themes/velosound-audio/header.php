<?php
/**
 * Header template for VeloSound Acoustics Commerce
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> data-lang="zh">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="VeloSound Acoustics 声澜声学 — 专注桌面 Hi-Fi 监听音箱、旗舰主动降噪耳机、DAC 解码耳放与专业录音麦克风的消费电子出海电商官网（WordPress 独立建站案例）。">
  <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_template_directory_uri() . '/assets/images/terre-mark.svg'); ?>">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="top-promo" data-zh="全站满 $99 全球免邮 · 新客结算输入优惠码 WELCOME10 立享 9 折 · 2 年官方声学质保" data-en="Free Global Express Shipping over $99 · Use code WELCOME10 for 10% Off · 2-Year Warranty">
  全站满 $99 全球免邮 · 新客结算输入优惠码 <strong>WELCOME10</strong> 立享 9 折 · 2 年官方声学质保
</div>
<header class="site-header">
  <div class="container header-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="brand-logo" aria-label="VeloSound Acoustics Home">
      <span class="brand-mark">VS</span>
      <span>VELOSOUND <span class="brand-sub">ACOUSTICS</span></span>
    </a>

    <nav class="main-nav" id="vs-main-nav" aria-label="Main Navigation">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo is_front_page() ? 'active' : ''; ?>" data-zh="首页" data-en="Home">首页</a>
      <a href="<?php echo esc_url(home_url('/products/')); ?>" class="<?php echo (is_post_type_archive('audio_product') || is_singular('audio_product')) ? 'active' : ''; ?>" data-zh="全部产品" data-en="Shop">全部产品</a>
      <a href="<?php echo esc_url(home_url('/support/')); ?>" class="<?php echo is_page('support') ? 'active' : ''; ?>" data-zh="驱动与固件支持" data-en="Support">驱动与固件支持</a>
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="<?php echo is_page('contact') ? 'active' : ''; ?>" data-zh="渠道合作与询盘" data-en="Contact">渠道合作与询盘</a>
      <a href="<?php echo esc_url(home_url('/case-study/')); ?>" class="<?php echo is_page('case-study') ? 'active' : ''; ?>" style="color:#d4a359;font-weight:700;" data-zh="WP 后台与建站复盘" data-en="WP Case Study">WP 后台与建站复盘</a>
      <a class="github-repo-link" href="https://github.com/outhsics/velosound-wp-showcase" target="_blank" rel="noopener noreferrer" aria-label="VeloSound GitHub repository (opens in a new tab)" title="VeloSound GitHub repository">
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
          <path fill="currentColor" d="M12 .7a11.5 11.5 0 0 0-3.64 22.41c.58.11.79-.25.79-.56v-2.23c-3.22.7-3.9-1.37-3.9-1.37-.52-1.34-1.28-1.69-1.28-1.69-1.05-.72.08-.7.08-.7 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.7 1.26 3.36.96.1-.75.4-1.26.73-1.55-2.57-.29-5.27-1.29-5.27-5.68 0-1.26.45-2.28 1.18-3.08-.12-.29-.51-1.46.11-3.04 0 0 .96-.31 3.16 1.18A10.9 10.9 0 0 1 12 6.15c.98 0 1.95.13 2.87.39 2.2-1.49 3.16-1.18 3.16-1.18.62 1.58.23 2.75.11 3.04.74.8 1.18 1.82 1.18 3.08 0 4.4-2.71 5.38-5.29 5.67.42.36.79 1.06.79 2.14v3.26c0 .31.21.68.8.56A11.5 11.5 0 0 0 12 .7Z"/>
        </svg>
        <span class="github-repo-label" data-zh="GitHub 源码" data-en="GitHub Source">GitHub 源码</span>
      </a>
    </nav>

    <div class="header-actions">
      <button type="button" class="lang-toggle" id="vs-lang-toggle">中文 / EN</button>
      <button type="button" class="cart-btn" id="vs-cart-open" aria-label="Shopping Cart">
        <span data-zh="购物袋" data-en="Cart">购物袋</span>
        <span class="cart-badge" id="vs-cart-count">0</span>
      </button>
      <button type="button" class="mobile-menu-btn" id="vs-mobile-menu" aria-label="Menu">☰</button>
    </div>
  </div>
</header>

<div class="cart-backdrop" id="vs-cart-backdrop"></div>
<aside class="cart-drawer" id="vs-cart-drawer" aria-label="Cart Drawer">
  <div class="cart-head">
    <strong style="font-size:1.05rem;" data-zh="购物袋 (WordPress 电商演示)" data-en="Shopping Cart (WP Store Demo)">购物袋 (WordPress 电商演示)</strong>
    <button type="button" id="vs-cart-close" style="background:none;border:none;color:#9c9ca8;font-size:1.2rem;cursor:pointer;">✕</button>
  </div>
  <div class="cart-items" id="vs-cart-items"></div>
  <div class="cart-foot">
    <div style="display:flex;justify-content:space-between;font-weight:800;font-size:1.05rem;">
      <span data-zh="合计金额" data-en="Subtotal">合计金额</span>
      <span id="vs-cart-total">$0</span>
    </div>
    <button type="button" class="btn btn-primary" id="vs-checkout-btn" data-zh="立即结算（演示）" data-en="Demo Checkout">立即结算（演示）</button>
    <div class="form-feedback" id="vs-checkout-msg" style="margin-top:0;"></div>
  </div>
</aside>
<main>
