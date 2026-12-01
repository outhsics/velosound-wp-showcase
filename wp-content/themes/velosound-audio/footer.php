<?php
/**
 * Footer template for VeloSound Acoustics Commerce
 */
?>
</main>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-col">
        <div class="brand-logo" style="margin-bottom:12px;">
          <span class="brand-mark">VS</span>
          <span>VELOSOUND <span class="brand-sub">ACOUSTICS</span></span>
        </div>
        <p data-zh="专注桌面 Hi-Fi 监听音箱、旗舰降噪耳机、DAC 解码耳放与专业录音麦克风的消费电子出海品牌电商官网。本项目由 Terre 基于 WordPress 7.1 + 自定义产品库 CPT + Elementor + Yoast SEO + Contact Form 7 独立搭建。" data-en="Hi-Fi audio & consumer electronics storefront built by Terre on WordPress 7.1 with custom product catalog CPT, Elementor, Yoast SEO, and Contact Form 7.">
          专注桌面 Hi-Fi 监听音箱、旗舰降噪耳机、DAC 解码耳放与专业录音麦克风的消费电子出海品牌电商官网。本项目由 Terre 基于 WordPress 7.1 + 自定义产品库 CPT + Elementor + Yoast SEO + Contact Form 7 独立搭建。
        </p>
      </div>
      <div class="footer-col">
        <h4 data-zh="产品系列" data-en="Shop">产品系列</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/products/?cat=headphones')); ?>" data-zh="旗舰降噪耳机" data-en="ANC Headphones">旗舰降噪耳机</a></li>
          <li><a href="<?php echo esc_url(home_url('/products/?cat=monitors')); ?>" data-zh="桌面监听音箱" data-en="Studio Monitors">桌面监听音箱</a></li>
          <li><a href="<?php echo esc_url(home_url('/products/?cat=dac-amps')); ?>" data-zh="Hi-Fi 解码耳放" data-en="DAC & Amps">Hi-Fi 解码耳放</a></li>
          <li><a href="<?php echo esc_url(home_url('/products/?cat=microphones')); ?>" data-zh="专业录音麦克风" data-en="Studio Microphones">专业录音麦克风</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4 data-zh="支持与站内 SEO" data-en="Support & SEO">支持与站内 SEO</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/support/')); ?>" data-zh="驱动固件与调音手册" data-en="Drivers & Firmware">驱动固件与调音手册</a></li>
          <li><a href="<?php echo esc_url(home_url('/case-study/')); ?>" data-zh="WordPress 后台实操复盘" data-en="WP Admin Case Study">WordPress 后台实操复盘</a></li>
          <li><a href="<?php echo esc_url(home_url('/wp-sitemap.xml')); ?>" data-zh="XML 网站地图 (Sitemap)" data-en="XML Sitemap">XML 网站地图 (Sitemap)</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>" data-zh="全球渠道与 B2B 询盘" data-en="Global B2B Inquiry">全球渠道与 B2B 询盘</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4 data-zh="源码与作品集" data-en="Portfolio & Repo">源码与作品集</h4>
        <ul>
          <li><a href="https://github.com/outhsics/velosound-wp-showcase" target="_blank" rel="noreferrer">GitHub 完整源码</a></li>
          <li>
            <a class="terre-workbench-link" href="https://terre-admin-identity.outhsics.workers.dev/apps" target="_blank" rel="noreferrer">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/terre-mark-inverse.svg'); ?>" alt="" aria-hidden="true">
              <span>Terre 作品工作台</span>
            </a>
          </li>
          <li><a href="https://voltpeak-gtm-studio.outhsics.workers.dev/" target="_blank" rel="noreferrer">VoltPeak Shopify 案例</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span data-zh="© 2026 VeloSound Acoustics · WordPress 消费电子电商建站作品（作者：Terre · 9 年全栈与独立站工程经验）" data-en="© 2026 VeloSound Acoustics · WordPress E-Commerce Showcase by Terre (9 yrs Full-Stack Experience)">© 2026 VeloSound Acoustics · WordPress 消费电子电商建站作品（作者：Terre · 9 年全栈与独立站工程经验）</span>
      <span>Powered by WordPress 7.1 · Elementor · Yoast SEO · CF7</span>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
