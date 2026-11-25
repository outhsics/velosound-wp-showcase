#!/bin/sh
set -e

echo "Waiting for WordPress files..."
until [ -f /var/www/html/wp-config.php ]; do
  sleep 2
done

if ! wp core is-installed --allow-root 2>/dev/null; then
  echo "Installing WordPress core..."
  wp core install \
    --url="http://localhost:8088" \
    --title="VeloSound Acoustics — 专业声学与消费电子出海官网" \
    --admin_user="terre_admin" \
    --admin_password="VeloSound2026!Demo" \
    --admin_email="terre@velosound-audio.demo" \
    --skip-email
fi

echo "Updating WordPress core for latest plugin compatibility..."
wp core update || true
wp core update-db || true

echo "Configuring site options and permalinks..."
wp option update blogdescription "桌面 Hi-Fi 监听音箱、旗舰降噪耳机、DAC 解码耳放与录音麦克风独立电商官网"
wp rewrite structure '/%postname%/' --hard

echo "Activating custom theme velosound-audio..."
wp theme activate velosound-audio

echo "Installing & activating WooCommerce, Elementor, Yoast SEO, Contact Form 7..."
wp plugin install woocommerce elementor wordpress-seo --activate || true
wp plugin install contact-form-7 --version=6.0.6 --activate || true

echo "Creating core pages..."
create_or_get_page() {
  TITLE="$1"
  SLUG="$2"
  TEMPLATE="$3"
  ID=$(wp post list --post_type=page --name="$SLUG" --field=ID)
  if [ -z "$ID" ]; then
    ID=$(wp post create --post_type=page --post_title="$TITLE" --post_name="$SLUG" --post_status=publish --porcelain)
  fi
  if [ -n "$TEMPLATE" ]; then
    wp post meta update "$ID" _wp_page_template "$TEMPLATE" >/dev/null
  fi
  echo "$ID"
}

HOME_ID=$(create_or_get_page "首页" "home" "")
create_or_get_page "安全结算" "checkout" "page-checkout.php" >/dev/null
create_or_get_page "驱动与固件支持" "support" "page-support.php" >/dev/null
create_or_get_page "渠道合作与询盘" "contact" "page-contact.php" >/dev/null
create_or_get_page "WP 后台与建站复盘" "case-study" "page-case-study.php" >/dev/null

wp option update show_on_front page
wp option update page_on_front "$HOME_ID"

echo "Creating audio categories..."
for slug in headphones monitors dac-amps microphones; do
  wp term create audio_category "$slug" --slug="$slug" 2>/dev/null || true
done

echo "Seeding 6 Hi-Fi audio hardware products..."
seed_product() {
  SLUG="$1"
  TITLE="$2"
  TITLE_EN="$3"
  EXCERPT="$4"
  DESC_EN="$5"
  CONTENT="$6"
  CAT="$7"
  IMG="$8"
  PRICE="$9"
  PRICE_NUM="${10}"
  SKU="${11}"
  BADGE="${12}"
  SPEC1="${13}"
  SPEC2="${14}"
  SPEC3="${15}"
  DRIVER="${16}"
  FREQ="${17}"
  CHIP="${18}"
  IO="${19}"
  POWER="${20}"
  WT="${21}"
  ORDER="${22}"

  PID=$(wp post list --post_type=audio_product --name="$SLUG" --field=ID)
  if [ -z "$PID" ]; then
    PID=$(wp post create \
      --post_type=audio_product \
      --post_title="$TITLE" \
      --post_name="$SLUG" \
      --post_excerpt="$EXCERPT" \
      --post_content="$CONTENT" \
      --post_status=publish \
      --menu_order="$ORDER" \
      --porcelain)
  fi
  wp post term set "$PID" audio_category "$CAT" >/dev/null
  wp post meta update "$PID" _vs_title_en "$TITLE_EN" >/dev/null
  wp post meta update "$PID" _vs_desc_en "$DESC_EN" >/dev/null
  wp post meta update "$PID" _vs_image "$IMG" >/dev/null
  wp post meta update "$PID" _vs_price "$PRICE" >/dev/null
  wp post meta update "$PID" _vs_price_num "$PRICE_NUM" >/dev/null
  wp post meta update "$PID" _vs_sku "$SKU" >/dev/null
  wp post meta update "$PID" _vs_badge "$BADGE" >/dev/null
  wp post meta update "$PID" _vs_spec1 "$SPEC1" >/dev/null
  wp post meta update "$PID" _vs_spec2 "$SPEC2" >/dev/null
  wp post meta update "$PID" _vs_spec3 "$SPEC3" >/dev/null
  wp post meta update "$PID" _vs_driver "$DRIVER" >/dev/null
  wp post meta update "$PID" _vs_freq "$FREQ" >/dev/null
  wp post meta update "$PID" _vs_chip "$CHIP" >/dev/null
  wp post meta update "$PID" _vs_io "$IO" >/dev/null
  wp post meta update "$PID" _vs_power "$POWER" >/dev/null
  wp post meta update "$PID" _vs_weight "$WT" >/dev/null
}

seed_product \
  "aura-pro-anc-headphones" \
  "Aura Pro 旗舰自适应降噪耳机" \
  "Aura Pro Flagship ANC Headphones" \
  "50mm 镀铍振膜动圈 + -48dB 混合自适应降噪，支持 LDAC 与 USB-C 有线无损直连，65 小时超长续航。" \
  "50mm beryllium drivers with -48dB hybrid ANC, LDAC wireless + USB-C lossless audio, and 65-hour battery." \
  "<p>Aura Pro 采用 CNC 阳极氧化铝合金头梁与记忆蛋白皮耳罩，兼顾全天候佩戴舒适度与录音室级瞬态解析。内置六麦克风阵列，支持环境自适应降噪与通透人声模式。</p><p>插上附赠 USB-C 线缆即可直通内置 24bit/192kHz DAC，满足发烧友移动与桌面双场景需求。</p>" \
  "headphones" "hero-headphones.jpg" "\$299" "299" "VS-AURA-PRO" "旗舰热销" \
  "-48dB ANC" "50mm 镀铍单元" "65h 续航" \
  "50mm 镀铍振膜动圈单元" "10Hz – 40kHz (Hi-Res Audio)" "Qualcomm QCC5181 + 独立耳放" "Bluetooth 5.4 / USB-C / 3.5mm" "65 小时（关闭降噪）/ 快充 10 分钟听歌 6 小时" "298g" "1"

seed_product \
  "studiomon-m5-active" \
  "StudioMon M5 桌面有源监听音箱（一对）" \
  "StudioMon M5 Active Studio Monitors (Pair)" \
  "5 寸芳纶纤维低音 + 丝膜球顶高音，100W 双功放独立驱动，内置桌面声学边界 DSP 校准。" \
  "5-inch woven Kevlar woofer + silk dome tweeter, 100W bi-amped power with desktop boundary DSP EQ." \
  "<p>StudioMon M5 专为视频剪辑师、音乐制作人与高阶桌面玩家打造。前后倒相管精密声学仿真，即使贴墙摆放也能保持干脆利落的低频下潜与开阔声场。</p><p>背板标配 TRS 平衡、RCA 与 USB-C 数字输入，桌面一线直连电脑即享纯净监听。</p>" \
  "monitors" "product-monitor.jpg" "\$349" "349" "VS-MON-M5" "监听推荐" \
  "100W 双功放" "5寸芳纶低音" "DSP 声学校准" \
  "5 寸芳纶纤维低音 + 1 寸丝膜高音" "42Hz – 24kHz (±2.5dB)" "24bit/96kHz 内置 DSP 分频" "TRS 平衡 / RCA / USB-C / BT 5.3" "AC 100-240V 宽压内置电源" "6.8kg (一对)" "2"

seed_product \
  "pulsedac-d90-balanced" \
  "PulseDAC D90 全平衡桌面解码耳放" \
  "PulseDAC D90 Balanced Desktop DAC & Amp" \
  "双 ES9039Q2M 旗舰解码芯片，3200mW 全平衡 4.4mm 大推力输出，CNC 铝合金旋钮与 OLED 采样率屏。" \
  "Dual ES9039Q2M flagship DACs, 3200mW balanced 4.4mm output, CNC volume wheel and crisp OLED display." \
  "<p>PulseDAC D90 采用完全独立的左右声道平衡放大架构，轻松驱动 300Ω 高阻平板与动圈大耳。支持三档硬件增益切换与纯解码前级模式，可无缝衔接桌面有源音箱。</p>" \
  "dac-amps" "product-dac.jpg" "\$269" "269" "VS-DAC-D90" "Hi-Fi 旗舰" \
  "双 ES9039Q2M" "3200mW 推力" "4.4mm 全平衡" \
  "全分立甲乙类平衡耳放架构" "20Hz – 50kHz (-0.1dB)" "Dual ESS ES9039Q2M + XMOS XU316" "USB-C / 光纤 / 同轴 / 4.4mm / 6.35mm / XLR" "12V 2A 低纹波线性供电" "620g" "3"

seed_product \
  "castmic-x1-pro" \
  "CastMic X1 播客与人声动圈麦克风" \
  "CastMic X1 Broadcast Dynamic Microphone" \
  "XLR + USB-C 双模输出，内置 60dB 超低底噪话放与防喷内衬，专为播客、直播与配音打造。" \
  "Dual XLR & USB-C broadcast dynamic mic with built-in 60dB ultra-clean preamp and zero-latency monitoring." \
  "<p>CastMic X1 针对近场人声频段优化心形指向拾音，有效隔绝机械键盘敲击与房间回声。顶部配备电容式一键静音环与实时增益监听旋钮，开箱即录广播级人声。</p>" \
  "microphones" "product-mic.jpg" "\$159" "159" "VS-MIC-X1" "创作者必备" \
  "XLR + USB-C" "心形指向降噪" "零延迟耳返" \
  "定制大振膜动圈拾音头" "50Hz – 16kHz" "24bit/96kHz 内置 ADC 声卡" "XLR 卡农口 / USB-C / 3.5mm 监听孔" "USB-C 5V 总线供电 / 无需幻象电源" "540g (全金属机身)" "4"

seed_product \
  "studio-ref-open-back" \
  "Reference S7 开放式混音监听耳机" \
  "Reference S7 Open-Back Mixing Headphones" \
  "专为混音与母带校对调校的开放式头戴监听，极低失真 45mm 复合振膜与可换丝绒耳罩。" \
  "Open-back studio reference headphones engineered for mixing and mastering with 45mm composite drivers." \
  "<p>Reference S7 以自然通透的横向声场与近乎平直的中高频响应著称，255g 轻量化机身设计让你在连续数小时的编曲与混音中依然零压迫感。</p>" \
  "headphones" "hero-headphones.jpg" "\$229" "229" "VS-REF-S7" "专业监听" \
  "开放式声场" "255g 轻量化" "丝绒可换耳罩" \
  "45mm 高刚性复合动圈" "12Hz – 38kHz" "纯模拟 120Ω 阻抗设计" "双边 3.5mm 可换线 + 6.35mm 转接头" "纯无源驱动" "255g" "5"

seed_product \
  "minimoni-m3-bt" \
  "MiniMon M3 紧凑型桌面蓝牙监听音箱" \
  "MiniMon M3 Compact Desktop Monitors" \
  "专为小桌面设计的 3.5 寸精致监听箱体，支持 LDAC 高清蓝牙与 USB 声卡直连，小体积大动态。" \
  "Compact 3.5-inch studio monitors with LDAC Bluetooth and USB audio interface for minimalist desks." \
  "<p>MiniMon M3 占地面积比一张 A5 纸更小，却内置 60W D 类功放与精密声学波导面板，完美适配笔记本、显示器支架与紧凑型工位桌面。</p>" \
  "monitors" "product-monitor.jpg" "\$189" "189" "VS-MON-M3" "桌面高颜值" \
  "3.5寸紧凑箱体" "60W 输出" "LDAC 蓝牙" \
  "3.5 寸玻纤低音 + 0.75 寸丝膜高音" "55Hz – 22kHz" "Ti TPA3118 功放芯片" "USB-C / RCA / 3.5mm / Bluetooth 5.3" "DC 24V 外置适配器" "3.4kg (一对)" "6"

wp rewrite flush --hard
echo "VeloSound WordPress E-Commerce setup complete!"
