<?php
/**
 * Template Name: Support Center
 */
get_header();
?>
<section class="section">
  <div class="container">
    <div class="breadcrumbs">
      <a href="<?php echo esc_url(home_url('/')); ?>" data-zh="首页" data-en="Home">首页</a> / <span data-zh="驱动与固件支持" data-en="Support">驱动与固件支持</span>
    </div>
    <div class="section-head">
      <div>
        <h1 style="margin:0 0 8px;font-size:2rem;" data-zh="驱动下载、固件更新与声学手册" data-en="Drivers, Firmware & Acoustic Manuals">驱动下载、固件更新与声学手册</h1>
        <p data-zh="提供 Windows/macOS USB ASIO 驱动、DSP 房间声学校准预设与多语言用户手册下载。" data-en="Official Windows/macOS USB ASIO drivers, DSP room EQ presets, and multilingual user manuals.">提供 Windows/macOS USB ASIO 驱动、DSP 房间声学校准预设与多语言用户手册下载。</p>
      </div>
    </div>

    <table class="spec-table" style="margin-bottom:40px;">
      <thead>
        <tr>
          <th data-zh="适用产品型号" data-en="Product Model">适用产品型号</th>
          <th data-zh="当前版本" data-en="Version">当前版本</th>
          <th data-zh="文件说明" data-en="Description">文件说明</th>
          <th data-zh="更新日期" data-en="Updated">更新日期</th>
        </tr>
      </thead>
      <tbody>
        <tr><td><strong>Aura Pro ANC Headphones</strong></td><td>Firmware v2.4.1</td><td data-zh="优化多点蓝牙无缝切换 + 新增 10 段自定义 PEQ 曲线" data-en="Improved multipoint BT switching + 10-band custom PEQ">优化多点蓝牙无缝切换 + 新增 10 段自定义 PEQ 曲线</td><td>2026-11-16</td></tr>
        <tr><td><strong>StudioMon M5 Active</strong></td><td>DSP Suite v1.8</td><td data-zh="桌面近场边界补偿 EQ 预设 + 英文快速安装指南 PDF" data-en="Nearfield boundary EQ presets + EN Quickstart PDF">桌面近场边界补偿 EQ 预设 + 英文快速安装指南 PDF</td><td>2026-11-08</td></tr>
        <tr><td><strong>PulseDAC D90 Balanced</strong></td><td>ASIO Driver v5.68</td><td data-zh="Windows 11 原生 DSD512 驱动 + 固件刷写工具" data-en="Windows 11 native DSD512 ASIO driver + flasher">Windows 11 原生 DSD512 驱动 + 固件刷写工具</td><td>2026-10-29</td></tr>
        <tr><td><strong>CastMic X1 USB/XLR</strong></td><td>Control App v2.1</td><td data-zh="实时低切滤波、人声压缩器与零延迟监听控制面板" data-en="Real-time high-pass filter, compressor & monitoring app">实时低切滤波、人声压缩器与零延迟监听控制面板</td><td>2026-10-19</td></tr>
      </tbody>
    </table>

    <div class="info-grid">
      <div class="info-card">
        <h3 data-zh="Q1：支持哪些海外支付与物流方式？" data-en="Q1: Shipping & payment methods?">Q1：支持哪些海外支付与物流方式？</h3>
        <p data-zh="支持 Stripe 国际信用卡、PayPal 与 Apple Pay 结算；欧美日地区提供标准包邮与 DHL Express 3–5 日特快。" data-en="Stripe, PayPal, and Apple Pay supported. Free standard shipping over $99 or 3-5 day DHL Express.">支持 Stripe 国际信用卡、PayPal 与 Apple Pay 结算；欧美日地区提供标准包邮与 DHL Express 3–5 日特快。</p>
      </div>
      <div class="info-card">
        <h3 data-zh="Q2：是否提供海外经销商试听样机？" data-en="Q2: Demo units for retail dealers?">Q2：是否提供海外经销商试听样机？</h3>
        <p data-zh="支持欧美日线下音响店申请陈列试听样机与品牌展架物料，可在联系页提交 B2B 合作申请。" data-en="Yes, retail demo units and POS displays are available for qualified audio dealers via our B2B form.">支持欧美日线下音响店申请陈列试听样机与品牌展架物料，可在联系页提交 B2B 合作申请。</p>
      </div>
      <div class="info-card">
        <h3 data-zh="Q3：2 年质保与 30 天试听退换如何申请？" data-en="Q3: 2-year warranty & 30-day return?">Q3：2 年质保与 30 天试听退换如何申请？</h3>
        <p data-zh="凭官网订单号即可申请欧美日本地仓直退换新，所有声学主机享 24 个月硬件质保。" data-en="Use your order ID for local US/EU/JP warehouse return or 24-month hardware replacement.">凭官网订单号即可申请欧美日本地仓直退换新，所有声学主机享 24 个月硬件质保。</p>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
