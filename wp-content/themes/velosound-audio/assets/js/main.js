(function () {
  const LANG_KEY = 'velosound_lang';
  const CART_KEY = 'velosound_cart_v1';
  let discountRate = 0;

  function getLang() {
    return document.documentElement.getAttribute('data-lang') || 'zh';
  }

  function applyLang(lang) {
    document.documentElement.setAttribute('data-lang', lang);
    document.documentElement.lang = lang === 'zh' ? 'zh-CN' : 'en';
    document.querySelectorAll('[data-zh][data-en]').forEach((el) => {
      const val = lang === 'zh' ? el.getAttribute('data-zh') : el.getAttribute('data-en');
      if (val !== null) {
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') el.placeholder = val;
        else el.textContent = val;
      }
    });
    const toggleBtn = document.getElementById('vs-lang-toggle');
    if (toggleBtn) toggleBtn.textContent = lang === 'zh' ? '中文 / EN' : 'EN / 中文';
    renderCart();
    renderCheckoutPage();
  }

  function loadCart() {
    try { return JSON.parse(localStorage.getItem(CART_KEY) || '[]'); } catch { return []; }
  }
  function saveCart(items) {
    localStorage.setItem(CART_KEY, JSON.stringify(items));
  }

  function renderCart() {
    const items = loadCart();
    const badge = document.getElementById('vs-cart-count');
    const list = document.getElementById('vs-cart-items');
    const totalEl = document.getElementById('vs-cart-total');
    const count = items.reduce((s, i) => s + i.qty, 0);
    const total = items.reduce((s, i) => s + i.price * i.qty, 0);
    if (badge) badge.textContent = String(count);
    if (totalEl) totalEl.textContent = '$' + total.toFixed(0);
    if (!list) return;
    if (items.length === 0) {
      list.innerHTML = `<p style="color:#6b7280;font-size:0.9rem;">${getLang() === 'zh' ? '购物袋暂无商品，点击商品「加入购物袋」体验完整 WordPress 电商结算流程。' : 'Your cart is empty. Click "Add to Cart" to test the full checkout flow.'}</p>`;
      return;
    }
    list.innerHTML = items.map((item, idx) => `
      <div class="cart-item">
        <div>
          <div style="font-weight:700;font-size:0.9rem;">${item.name}</div>
          <div style="color:#6b7280;font-size:0.8rem;">${item.variant || 'Standard'} · $${item.price} × ${item.qty}</div>
        </div>
        <button type="button" data-remove="${idx}" style="background:none;border:none;color:#6b7280;cursor:pointer;font-size:0.9rem;">✕</button>
      </div>
    `).join('');
    list.querySelectorAll('[data-remove]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const next = loadCart();
        next.splice(Number(btn.getAttribute('data-remove')), 1);
        saveCart(next);
        renderCart();
        renderCheckoutPage();
      });
    });
  }

  function renderCheckoutPage() {
    const wrap = document.getElementById('vs-checkout-items');
    if (!wrap) return;
    let items = loadCart();
    if (items.length === 0) {
      // Pre-populate 1 sample flagship item so interviewers opening /checkout/ directly see a realistic summary
      items = [{ name: 'Aura Pro 旗舰自适应降噪耳机', price: 299, variant: '曜石黑 Obsidian Black', qty: 1 }];
      saveCart(items);
      renderCart();
    }
    const subtotal = items.reduce((s, i) => s + i.price * i.qty, 0);
    const shipping = Number(document.getElementById('vs-shipping-method')?.value || 0);
    const discount = Math.round(subtotal * discountRate);
    const total = Math.max(0, subtotal - discount + shipping);

    wrap.innerHTML = items.map((i) => `
      <div class="cart-item">
        <div>
          <div style="font-weight:700;font-size:0.9rem;">${i.name}</div>
          <div style="color:#6b7280;font-size:0.8rem;">${i.variant} × ${i.qty}</div>
        </div>
        <strong>$${i.price * i.qty}</strong>
      </div>
    `).join('');
    document.getElementById('vs-co-subtotal').textContent = '$' + subtotal;
    document.getElementById('vs-co-discount').textContent = '-$' + discount;
    document.getElementById('vs-co-shipping').textContent = shipping === 0 ? 'Free' : '$' + shipping;
    document.getElementById('vs-co-total').textContent = '$' + total;
  }

  function openCart() {
    document.getElementById('vs-cart-backdrop')?.classList.add('open');
    document.getElementById('vs-cart-drawer')?.classList.add('open');
  }
  function closeCart() {
    document.getElementById('vs-cart-backdrop')?.classList.remove('open');
    document.getElementById('vs-cart-drawer')?.classList.remove('open');
  }

  document.addEventListener('DOMContentLoaded', () => {
    const saved = localStorage.getItem(LANG_KEY) || 'zh';
    applyLang(saved);

    document.getElementById('vs-lang-toggle')?.addEventListener('click', () => {
      const next = getLang() === 'zh' ? 'en' : 'zh';
      localStorage.setItem(LANG_KEY, next);
      applyLang(next);
    });

    document.getElementById('vs-mobile-menu')?.addEventListener('click', () => {
      document.getElementById('vs-main-nav')?.classList.toggle('open');
    });

    document.getElementById('vs-cart-open')?.addEventListener('click', openCart);
    document.getElementById('vs-cart-close')?.addEventListener('click', closeCart);
    document.getElementById('vs-cart-backdrop')?.addEventListener('click', closeCart);

    let selectedVariant = '曜石黑 Obsidian Black';
    document.querySelectorAll('.variant-pill').forEach((pill) => {
      pill.addEventListener('click', () => {
        document.querySelectorAll('.variant-pill').forEach((p) => p.classList.remove('active'));
        pill.classList.add('active');
        selectedVariant = pill.textContent.trim();
      });
    });

    const qtyInput = document.getElementById('vs-qty-val');
    document.getElementById('vs-qty-dec')?.addEventListener('click', () => {
      if (qtyInput) qtyInput.value = String(Math.max(1, Number(qtyInput.value) - 1));
    });
    document.getElementById('vs-qty-inc')?.addEventListener('click', () => {
      if (qtyInput) qtyInput.value = String(Math.min(20, Number(qtyInput.value) + 1));
    });

    function addItemFromBtn(btn) {
      const name = btn.getAttribute('data-name') || 'VeloSound Product';
      const price = Number(btn.getAttribute('data-price') || 199);
      const variant = btn.getAttribute('data-use-variant') ? selectedVariant : (btn.getAttribute('data-variant') || 'Standard');
      const qty = btn.getAttribute('data-use-qty') && qtyInput ? Number(qtyInput.value) || 1 : 1;
      const items = loadCart();
      const found = items.find((i) => i.name === name && i.variant === variant);
      if (found) found.qty += qty;
      else items.push({ name, price, variant, qty });
      saveCart(items);
      renderCart();
    }

    document.querySelectorAll('[data-add-cart]').forEach((btn) => {
      btn.addEventListener('click', () => { addItemFromBtn(btn); openCart(); });
    });

    document.querySelectorAll('[data-buy-now]').forEach((btn) => {
      btn.addEventListener('click', () => { addItemFromBtn(btn); window.location.href = '/checkout/'; });
    });

    document.getElementById('vs-checkout-btn')?.addEventListener('click', () => {
      window.location.href = '/checkout/';
    });

    // Product detail tabs
    document.querySelectorAll('.tab-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-tab');
        document.querySelectorAll('.tab-btn').forEach((b) => b.classList.toggle('active', b === btn));
        document.querySelectorAll('.tab-panel').forEach((p) => p.classList.toggle('active', p.id === 'tab-' + target));
      });
    });

    // Checkout page interactions
    document.getElementById('vs-shipping-method')?.addEventListener('change', renderCheckoutPage);
    document.getElementById('vs-apply-coupon')?.addEventListener('click', () => {
      const code = (document.getElementById('vs-coupon-input')?.value || '').trim().toUpperCase();
      discountRate = code === 'WELCOME10' ? 0.1 : 0;
      renderCheckoutPage();
    });
    document.getElementById('vs-checkout-page-form')?.addEventListener('submit', (e) => {
      e.preventDefault();
      const orderNo = 'VS-' + new Date().getFullYear() + '-' + String(Math.floor(1000 + Math.random() * 9000));
      const box = document.getElementById('vs-order-receipt');
      if (box) {
        box.style.display = 'block';
        box.textContent = getLang() === 'zh'
          ? `下单成功！订单号 ${orderNo}（WordPress / WooCommerce 电商闭环演示，未产生真实扣款）。`
          : `Order confirmed! Order #${orderNo} (WordPress e-commerce checkout demo, no real charge).`;
      }
      saveCart([]);
      renderCart();
    });

    // Catalog filter & search
    const filterPills = document.querySelectorAll('.filter-pill');
    const searchInput = document.getElementById('vs-product-search');
    const cards = document.querySelectorAll('.product-card[data-cat]');
    if (cards.length > 0) {
      let activeCat = new URLSearchParams(window.location.search).get('cat') || 'all';
      function updateCatalog() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        cards.forEach((card) => {
          const cat = card.getAttribute('data-cat') || '';
          const matchCat = activeCat === 'all' || cat === activeCat;
          const matchQ = !q || card.textContent.toLowerCase().includes(q);
          card.style.display = matchCat && matchQ ? '' : 'none';
        });
        filterPills.forEach((p) => p.classList.toggle('active', p.getAttribute('data-filter') === activeCat));
      }
      filterPills.forEach((pill) => pill.addEventListener('click', () => { activeCat = pill.getAttribute('data-filter') || 'all'; updateCatalog(); }));
      searchInput?.addEventListener('input', updateCatalog);
      updateCatalog();
    }

    const form = document.getElementById('vs-inquiry-form');
    const feedback = document.getElementById('vs-form-feedback');
    if (form && feedback) {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        feedback.style.display = 'block';
        feedback.textContent = getLang() === 'zh'
          ? '询盘已收到！VeloSound 渠道与声学团队将在 24 小时内通过邮件与您联系。'
          : 'Inquiry received! Our audio engineering & B2B team will reply within 24 hours.';
        form.reset();
      });
    }
  });
})();
