<?php
/**
 * Template Name: WP Case Study
 */
get_header();
$shot_base = get_template_directory_uri() . '/assets/admin-shots/';
?>
<section class="section">
  <div class="container">
    <div class="breadcrumbs">
      <a href="<?php echo esc_url(home_url('/')); ?>" data-zh="首页" data-en="Home">首页</a> / <span data-zh="WP 后台与建站复盘" data-en="WP Case Study">WP 后台与建站复盘</span>
    </div>

    <div class="section-head">
      <div>
        <span class="eyebrow" data-zh="面试官专属说明 · WORDPRESS 7.1 + WOOCOMMERCE 电商独立站案例" data-en="FOR INTERVIEWERS · REAL WORDPRESS 7.1 + WOOCOMMERCE CASE STUDY">面试官专属说明 · WORDPRESS 7.1 + WOOCOMMERCE 电商独立站案例</span>
        <h1 style="margin:0 0 8px;font-size:2rem;" data-zh="VeloSound 声学消费电子电商官网 — 建站架构与本人职责" data-en="VeloSound Audio Storefront — Architecture & Responsibilities">VeloSound 声学消费电子电商官网 — 建站架构与本人职责</h1>
        <p data-zh="本项目由 ourship（9 年研发与独立站工程经验）独立完成从栏目架构规划、WordPress + WooCommerce 搭建、自定义主题开发、页面视觉制作、站内 SEO 优化到线上部署的全流程。" data-en="Built end-to-end by ourship (9 yrs experience): IA planning, WordPress 7.1 + WooCommerce + Elementor + Yoast SEO + CF7 setup, custom storefront theme, SEO, and edge deployment.">
          本项目由 ourship（9 年研发与独立站工程经验）独立完成从栏目架构规划、WordPress + WooCommerce 搭建、自定义主题开发、页面视觉制作、站内 SEO 优化到线上部署的全流程。
        </p>
      </div>
    </div>

    <div class="info-grid" style="margin-bottom:44px;">
      <div class="info-card">
        <h3 data-zh="1. 负责的页面与电商闭环" data-en="1. Pages & E-Commerce Loop">1. 负责的页面与电商闭环</h3>
        <p data-zh="独立设计并搭建 6 大页面：品牌首页、产品分类筛选与搜索页、WooCommerce 风格商品详情页（变体选择/数量步进/规格 Tabs/评价）、侧滑购物袋抽屉、完整结算页（优惠码 WELCOME10 + 运费计算 + 订单回执）以及驱动支持与 B2B 询盘页。" data-en="Built 6 core pages: Homepage, filterable Shop Archive, Product Detail with variants/qty/tabs/reviews, Cart Drawer, full Checkout with promo code & order receipt, plus Support and B2B Inquiry pages.">
          独立设计并搭建 6 大页面：品牌首页、产品分类筛选与搜索页、WooCommerce 风格商品详情页（变体选择/数量步进/规格 Tabs/评价）、侧滑购物袋抽屉、完整结算页（优惠码 WELCOME10 + 运费计算 + 订单回执）以及驱动支持与 B2B 询盘页。
        </p>
      </div>
      <div class="info-card">
        <h3 data-zh="2. WordPress 后台与核心插件栈" data-en="2. WP Backend & Plugin Stack">2. WordPress 后台与核心插件栈</h3>
        <p data-zh="基于 WordPress 7.1 + MySQL 8.4 搭建，安装启用 WooCommerce、Elementor、Yoast SEO 与 Contact Form 7；同时开发自定义产品库（CPT: audio_product）与分类法（audio_category），运营人员可在后台直接上下架商品与维护参数。" data-en="Powered by WordPress 7.1 + MySQL 8.4 with WooCommerce, Elementor, Yoast SEO, Contact Form 7, and custom product CPT for no-code catalog management.">
          基于 WordPress 7.1 + MySQL 8.4 搭建，安装启用 WooCommerce、Elementor、Yoast SEO 与 Contact Form 7；同时开发自定义产品库（CPT: audio_product）与分类法（audio_category），运营人员可在后台直接上下架商品与维护参数。
        </p>
      </div>
      <div class="info-card">
        <h3 data-zh="3. 站内 SEO、双端适配与运维" data-en="3. SEO, Responsive UX & Maintenance">3. 站内 SEO、双端适配与运维</h3>
        <p data-zh="配置固定链接（/%postname%/）、TDK、图片语义化 ALT、Product/Organization JSON-LD 结构化数据、XML Sitemap（/wp-sitemap.xml）与 robots.txt；全站 PC/移动端自适应并内置中英文一键切换，提供 Docker Compose 一键复现与备份脚本。" data-en="Configured clean permalinks, TDK, semantic ALT tags, Product JSON-LD, XML Sitemap, robots.txt, mobile-first layout, CN/EN toggle, and Docker Compose reproducible workflow.">
          配置固定链接（/%postname%/）、TDK、图片语义化 ALT、Product/Organization JSON-LD 结构化数据、XML Sitemap（/wp-sitemap.xml）与 robots.txt；全站 PC/移动端自适应并内置中英文一键切换，提供 Docker Compose 一键复现与备份脚本。
        </p>
      </div>
    </div>

    <div class="section-head" style="margin-bottom:24px;">
      <div>
        <h2 data-zh="真实 WordPress 后台实操截图（wp-admin）" data-en="Real WordPress Admin Screenshots">真实 WordPress 后台实操截图（wp-admin）</h2>
        <p data-zh="截图直接采自本项目的真实 WordPress 7.1 运行环境，完整源码与 Docker 一键启动脚本已托管在 GitHub。" data-en="Captured directly from the live WordPress 7.1 Docker instance; full source and setup scripts on GitHub.">截图直接采自本项目的真实 WordPress 7.1 运行环境，完整源码与 Docker 一键启动脚本已托管在 GitHub。</p>
      </div>
      <a href="https://github.com/outhsics/velosound-wp-showcase" target="_blank" rel="noreferrer" class="btn btn-primary" data-zh="查看 GitHub 完整源码" data-en="View GitHub Repo">查看 GitHub 完整源码</a>
    </div>

    <div class="shot-grid">
      <div class="shot-card">
        <img src="<?php echo esc_url($shot_base . 'wp-admin-products.png'); ?>" alt="WordPress 后台声学产品库管理界面">
        <div class="shot-caption">
          <h4 data-zh="WordPress 后台 · 产品中心与商品发布管理" data-en="WP Admin · Product Catalog Management">WordPress 后台 · 产品中心与商品发布管理</h4>
          <p data-zh="后台直接管理 6 款声学硬件商品的标题、分类、发布状态与 Yoast SEO 评分，运营零代码维护。" data-en="Manage 6 audio products, categories, publish status, and Yoast SEO scores directly in wp-admin.">后台直接管理 6 款声学硬件商品的标题、分类、发布状态与 Yoast SEO 评分，运营零代码维护。</p>
        </div>
      </div>
      <div class="shot-card">
        <img src="<?php echo esc_url($shot_base . 'wp-admin-plugins.png'); ?>" alt="WordPress 后台已启用插件：WooCommerce、Elementor、Yoast SEO、Contact Form 7">
        <div class="shot-caption">
          <h4 data-zh="WordPress 后台 · 电商与建站插件栈（WooCommerce / Elementor / Yoast / CF7）" data-en="WP Admin · Active Plugins (WooCommerce / Elementor / Yoast / CF7)">WordPress 后台 · 电商与建站插件栈（WooCommerce / Elementor / Yoast / CF7）</h4>
          <p data-zh="真实安装并启用 WooCommerce 电商核心、Elementor 编辑器、Yoast SEO 与 Contact Form 7。" data-en="Active WooCommerce, Elementor, Yoast SEO, and Contact Form 7 in live WordPress 7.1.">真实安装并启用 WooCommerce 电商核心、Elementor 编辑器、Yoast SEO 与 Contact Form 7。</p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
