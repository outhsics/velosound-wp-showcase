<?php
/**
 * Template Name: Contact & Inquiry
 */
get_header();
?>
<section class="section">
  <div class="container">
    <div class="breadcrumbs">
      <a href="<?php echo esc_url(home_url('/')); ?>" data-zh="首页" data-en="Home">首页</a> / <span data-zh="渠道合作与询盘" data-en="Contact">渠道合作与询盘</span>
    </div>
    <div class="section-head">
      <div>
        <h1 style="margin:0 0 8px;font-size:2rem;" data-zh="联系我们 · 全球经销商与品牌合作" data-en="Contact Us · Global Distribution & OEM">联系我们 · 全球经销商与品牌合作</h1>
        <p data-zh="集成 WordPress Contact Form 7 插件兼容表单与前端即时校验，服务海外代理商采购与媒体评测合作。" data-en="Built with WordPress Contact Form 7 compatibility and instant validation for global buyers and press.">集成 WordPress Contact Form 7 插件兼容表单与前端即时校验，服务海外代理商采购与媒体评测合作。</p>
      </div>
    </div>

    <div class="contact-grid">
      <div class="form-panel">
        <h3 style="margin:0 0 18px;" data-zh="提交渠道采购 / 评测合作需求" data-en="Submit Distributor or Media Inquiry">提交渠道采购 / 评测合作需求</h3>
        <form id="vs-inquiry-form">
          <div class="form-row">
            <div class="field">
              <label data-zh="您的姓名 *" data-en="Your Name *">您的姓名 *</label>
              <input type="text" required placeholder="例如：林经理 / David Kim" data-zh="例如：林经理 / David Kim" data-en="e.g. David Kim">
            </div>
            <div class="field">
              <label data-zh="企业邮箱 *" data-en="Business Email *">企业邮箱 *</label>
              <input type="email" required placeholder="buyer@audiostore.com" data-zh="buyer@audiostore.com" data-en="buyer@audiostore.com">
            </div>
          </div>
          <div class="form-row">
            <div class="field">
              <label data-zh="合作类型" data-en="Inquiry Type">合作类型</label>
              <select>
                <option value="distributor" data-zh="海外区域经销 / 实体店代理" data-en="Regional Distributor / Retail">海外区域经销 / 实体店代理</option>
                <option value="oem" data-zh="企业团购 / 品牌联名定制" data-en="Corporate Gifting / OEM">企业团购 / 品牌联名定制</option>
                <option value="media" data-zh="YouTube / 音频媒体评测" data-en="YouTube / Audio Press Review">YouTube / 音频媒体评测</option>
              </select>
            </div>
            <div class="field">
              <label data-zh="意向型号" data-en="Interested Model">意向型号</label>
              <input type="text" placeholder="Aura Pro / StudioMon M5 / PulseDAC D90" data-zh="Aura Pro / StudioMon M5 / PulseDAC D90" data-en="Aura Pro / StudioMon M5">
            </div>
          </div>
          <div class="field">
            <label data-zh="合作与采购说明 *" data-en="Inquiry Details *">合作与采购说明 *</label>
            <textarea required placeholder="请告知您的目标国家、预计首批采购数量或合作形式..." data-zh="请告知您的目标国家、预计首批采购数量或合作形式..." data-en="Share your target country, estimated quantity, or collaboration details..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary" data-zh="发送合作询盘" data-en="Send Inquiry">发送合作询盘</button>
          <div class="form-feedback" id="vs-form-feedback"></div>
        </form>
      </div>

      <div style="display:grid;gap:18px;align-content:start;">
        <div class="info-card">
          <h3 data-zh="深圳声学研发与运营总部" data-en="Shenzhen Acoustic R&D HQ">深圳声学研发与运营总部</h3>
          <p data-zh="中国广东省深圳市南山区科技园（拥有独立半消声测试室与海外仓发运中心）" data-en="Nanshan Tech Park, Shenzhen, China (In-house anechoic lab & global fulfillment hub)">中国广东省深圳市南山区科技园（拥有独立半消声测试室与海外仓发运中心）</p>
        </div>
        <div class="info-card">
          <h3 data-zh="查看 WordPress 电商建站复盘" data-en="Inspect WordPress E-Commerce Setup">查看 WordPress 电商建站复盘</h3>
          <p style="margin-bottom:12px;" data-zh="包含真实 WordPress 7.1 + WooCommerce + Elementor + Yoast SEO 后台截图与本人负责页面说明。" data-en="Includes real wp-admin screenshots of WooCommerce, Elementor, Yoast SEO, and custom product CPT.">包含真实 WordPress 7.1 + WooCommerce + Elementor + Yoast SEO 后台截图与本人负责页面说明。</p>
          <a href="<?php echo esc_url(home_url('/case-study/')); ?>" class="link-arrow" data-zh="打开 WP 后台实操复盘 →" data-en="Open WP Case Study →">打开 WP 后台实操复盘 →</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
