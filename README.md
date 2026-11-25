# VeloSound Acoustics — WordPress + WooCommerce 消费电子电商官网案例

> 作者：**Terre**（9 年全栈与独立站工程经验）
> 在线演示站：[https://velosound-wp-demo.outhsics.workers.dev/](https://velosound-wp-demo.outhsics.workers.dev/)
> 商品详情页示例（支持变体/数量/加购/立即购买）：[https://velosound-wp-demo.outhsics.workers.dev/products/aura-pro-anc-headphones/](https://velosound-wp-demo.outhsics.workers.dev/products/aura-pro-anc-headphones/)
> 完整结算页演示（优惠码 `WELCOME10`）：[https://velosound-wp-demo.outhsics.workers.dev/checkout/](https://velosound-wp-demo.outhsics.workers.dev/checkout/)
> WP 后台实操复盘页：[https://velosound-wp-demo.outhsics.workers.dev/case-study/](https://velosound-wp-demo.outhsics.workers.dev/case-study/)

## 项目定位

面向消费电子 / Hi-Fi 声学硬件出海品牌的 **WordPress 7.1 + WooCommerce 电商独立站案例**，涵盖 **选品浏览 → 规格/数量选择 → 侧滑购物袋 → 优惠码与运费计算 → 结算下单回执** 完整电商闭环，同时提供驱动固件中心、B2B 渠道询盘与中英文一键切换。

## 核心技术与负责内容

- **真实 WordPress 7.1 + MySQL 8.4 架构**：通过 Docker Compose 一键启动，WP-CLI 自动安装启用 **WooCommerce、Elementor、Yoast SEO、Contact Form 7**。
- **自定义主题与产品库 CPT**：编写 `wp-content/themes/velosound-audio/` 商业浅色电商主题，注册 `audio_product` 自定义产品库与 `audio_category` 分类法，后台可视化上新与维护规格参数。
- **WooCommerce 风格商品详情页**：包含买家评分、现货状态、划线价、版本/配色变体切换、数量步进器、加入购物袋/立即购买、以及「产品亮点 / 技术规格 / 包装清单 / 用户评价」多 Tab 结构。
- **完整站内 SEO 与双端适配**：规范固定链接（`/%postname%/`）、TDK、语义化图片 ALT、`Product` / `Organization` JSON-LD 结构化数据、XML Sitemap 与移动端自适应。

## 本地一键启动真实 WordPress

```bash
docker compose up -d
docker compose --profile cli run --rm wpcli sh /scripts/setup-wp.sh
```

- 前台：`http://localhost:8088/`
- 后台：`http://localhost:8088/wp-admin/`（账号：`terre_admin` / 密码：`VeloSound2026!Demo`）
