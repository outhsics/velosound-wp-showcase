<?php
/**
 * Template Name: Checkout Page
 */
get_header();
?>
<section class="section">
  <div class="container">
    <div class="breadcrumbs">
      <a href="<?php echo esc_url(home_url('/')); ?>" data-zh="首页" data-en="Home">首页</a> /
      <a href="<?php echo esc_url(home_url('/products/')); ?>" data-zh="全部商品" data-en="Shop">全部商品</a> /
      <span data-zh="订单结算 (Checkout)" data-en="Checkout">订单结算 (Checkout)</span>
    </div>

    <div class="section-head" style="margin-bottom:24px;">
      <div>
        <h1 style="margin:0 0 6px;font-size:1.95rem;" data-zh="安全结算 · WordPress / WooCommerce 电商闭环演示" data-en="Secure Checkout · WordPress E-Commerce Flow">安全结算 · WordPress / WooCommerce 电商闭环演示</h1>
        <p data-zh="支持实时金额汇总、优惠码（输入 WELCOME10 享 9 折）、物流方式切换与下单回执生成。" data-en="Live cart summary, promo code (WELCOME10 for 10% off), shipping selection, and instant order receipt.">支持实时金额汇总、优惠码（输入 WELCOME10 享 9 折）、物流方式切换与下单回执生成。</p>
      </div>
    </div>

    <div class="contact-grid">
      <form class="form-panel" id="vs-checkout-page-form">
        <h3 style="margin:0 0 16px;" data-zh="1. 收货与联系信息" data-en="1. Shipping & Contact Details">1. 收货与联系信息</h3>
        <div class="form-row">
          <div class="field">
            <label data-zh="收件人姓名 *" data-en="Full Name *">收件人姓名 *</label>
            <input type="text" required value="Alex Chen">
          </div>
          <div class="field">
            <label data-zh="联系邮箱 *" data-en="Email Address *">联系邮箱 *</label>
            <input type="email" required value="alex.chen@example.com">
          </div>
        </div>
        <div class="field">
          <label data-zh="收货地址 *" data-en="Street Address *">收货地址 *</label>
          <input type="text" required value="1280 Market St, Suite 400, San Francisco, CA 94102">
        </div>
        <div class="form-row">
          <div class="field">
            <label data-zh="配送方式" data-en="Shipping Method">配送方式</label>
            <select id="vs-shipping-method">
              <option value="0" data-zh="标准国际物流（满 $99 免运费）" data-en="Standard Global Shipping (Free)">标准国际物流（满 $99 免运费）</option>
              <option value="18" data-zh="DHL Express 特快（3-5 天达，+$18）" data-en="DHL Express 3-5 Days (+$18)">DHL Express 特快（3-5 天达，+$18）</option>
            </select>
          </div>
          <div class="field">
            <label data-zh="支付方式（沙盒演示）" data-en="Payment Method (Demo)">支付方式（沙盒演示）</label>
            <select>
              <option value="card">Visa / Mastercard (Stripe Demo)</option>
              <option value="paypal">PayPal Express Checkout</option>
              <option value="applepay">Apple Pay</option>
            </select>
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;" data-zh="确认下单并生成订单回执" data-en="Place Demo Order">确认下单并生成订单回执</button>
        <div class="form-feedback" id="vs-order-receipt"></div>
      </form>

      <div class="form-panel" style="align-self:start;">
        <h3 style="margin:0 0 16px;" data-zh="2. 订单商品清单" data-en="2. Order Summary">2. 订单商品清单</h3>
        <div id="vs-checkout-items" style="display:grid;gap:10px;margin-bottom:16px;"></div>

        <div style="display:flex;gap:8px;margin-bottom:16px;">
          <input type="text" id="vs-coupon-input" placeholder="输入优惠码 WELCOME10" data-zh="输入优惠码 WELCOME10" data-en="Promo code: WELCOME10" style="flex:1;padding:9px 12px;border-radius:8px;border:1px solid var(--border-strong);">
          <button type="button" class="btn btn-outline" id="vs-apply-coupon" style="padding:8px 16px;" data-zh="使用" data-en="Apply">使用</button>
        </div>

        <div style="border-top:1px solid var(--border);padding-top:14px;display:grid;gap:8px;font-size:0.92rem;">
          <div style="display:flex;justify-content:space-between;"><span data-zh="商品小计" data-en="Subtotal">商品小计</span><strong id="vs-co-subtotal">$0</strong></div>
          <div style="display:flex;justify-content:space-between;"><span data-zh="优惠折扣" data-en="Discount">优惠折扣</span><strong id="vs-co-discount" style="color:#16a34a;">-$0</strong></div>
          <div style="display:flex;justify-content:space-between;"><span data-zh="运费" data-en="Shipping">运费</span><strong id="vs-co-shipping">$0</strong></div>
          <div style="display:flex;justify-content:space-between;font-size:1.15rem;padding-top:8px;border-top:1px solid var(--border);"><span data-zh="应付总额" data-en="Total">应付总额</span><strong id="vs-co-total">$0</strong></div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
