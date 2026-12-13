/**
 * Samarqand turizm — JavaScript interaktivlik (10-talab) va AJAX (11-talab).
 *
 * JavaScript interaktiv elementlar:
 *   1. Tungi / kunduzgi rejim (localStorage)
 *   2. Mobil burger menyu va tepaga qaytish tugmasi
 *   3. Galereya Lightbox (modal ko'rish, klaviatura bilan boshqarish)
 *   4. Taomlar jadvalini ustun bo'yicha saralash va jonli filtrlash
 *   5. Real-vaqt forma validatsiyasi, parol kuchi indikatori, parolni ko'rsatish, belgilar hisoblagichi
 *   6. Yulduzcha reyting tanlash, statistika sanagich animatsiyasi, rasm oldindan ko'rish
 *
 * AJAX (fetch API) asinxron jarayonlar:
 *   1. api/joylar.php        — joylarni jonli qidirish, filtrlash va saralash
 *   2. api/like.php          — joyni yoqtirish (layk)
 *   3. api/sharh.php         — sharh qo'shish
 *   4. api/obuna.php         — yangiliklarga obuna bo'lish
 *   5. api/email_tekshir.php — ro'yxatdan o'tishda pochta bandligini tekshirish
 *   6. api/narx.php          — sayohat narxini serverda hisoblash
 *   7. api/buyurtma_bekor.php— shaxsiy kabinetda buyurtmani bekor qilish
 *   8. api/admin.php         — admin panelda holat/rol o'zgartirish, o'chirish, jonli statistika
 */
(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const root = document.querySelector('meta[name="root"]')?.content || '';

  const $ = (s, ctx = document) => ctx.querySelector(s);
  const $$ = (s, ctx = document) => Array.from(ctx.querySelectorAll(s));
  const som = (n) => Number(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + " so'm";

  /** Toast bildirishnoma */
  function toast(xabar, tur = 'ok') {
    const quti = $('#toastlar');
    if (!quti) return;
    const el = document.createElement('div');
    el.className = `toast toast-${tur}`;
    el.textContent = xabar;
    quti.appendChild(el);
    setTimeout(() => el.remove(), 4000);
  }

  /** AJAX yordamchisi (JSON) */
  async function api(url, metod = 'GET', data = null) {
    const opts = { method: metod, headers: { 'X-CSRF-Token': csrf } };
    if (data && metod !== 'GET') {
      const fd = new FormData();
      Object.entries(data).forEach(([k, v]) => fd.append(k, v));
      fd.append('csrf', csrf);
      opts.body = fd;
    }
    const r = await fetch(root + url, opts);
    return r.json();
  }

  /* ===================== JS #1: TUNGI / KUNDUZGI REJIM ===================== */
  const mavzuTugma = $('#mavzuTugma');
  if (mavzuTugma) {
    const yangila = () => {
      const tungi = document.documentElement.classList.contains('tungi');
      mavzuTugma.textContent = tungi ? '☀️' : '🌙';
    };
    yangila();
    mavzuTugma.addEventListener('click', () => {
      const tungi = document.documentElement.classList.toggle('tungi');
      localStorage.setItem('mavzu', tungi ? 'tungi' : 'kunduzgi');
      yangila();
    });
  }

  /* ===================== JS #2: BURGER MENYU, FLASH YOPISH, TEPAGA ===================== */
  const burger = $('#burger');
  const menyu = $('#asosiyMenyu');
  if (burger && menyu) {
    burger.addEventListener('click', () => {
      const ochiq = menyu.classList.toggle('ochiq');
      burger.setAttribute('aria-expanded', String(ochiq));
    });
  }
  $$('.flash-yop').forEach((b) => b.addEventListener('click', () => b.parentElement.remove()));

  const tepaga = $('#tepagaTugma');
  if (tepaga) {
    window.addEventListener('scroll', () => tepaga.classList.toggle('korinadi', window.scrollY > 300), { passive: true });
    tepaga.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ===================== JS #3: GALEREYA LIGHTBOX ===================== */
  const lb = $('#lightbox');
  const rasmlar = $$('.lightbox-rasm');
  if (lb && rasmlar.length) {
    let idx = 0;
    const lbRasm = $('#lbRasm');
    const lbIzoh = $('#lbIzoh');
    const korsat = (i) => {
      idx = (i + rasmlar.length) % rasmlar.length;
      lbRasm.src = rasmlar[idx].src;
      lbIzoh.textContent = `${rasmlar[idx].alt} (${idx + 1} / ${rasmlar.length})`;
      lb.hidden = false;
    };
    rasmlar.forEach((r, i) => r.addEventListener('click', () => korsat(i)));
    $('.lb-yop', lb)?.addEventListener('click', () => (lb.hidden = true));
    $('.lb-oldingi', lb)?.addEventListener('click', () => korsat(idx - 1));
    $('.lb-keyingi', lb)?.addEventListener('click', () => korsat(idx + 1));
    lb.addEventListener('click', (e) => { if (e.target === lb) lb.hidden = true; });
    document.addEventListener('keydown', (e) => {
      if (lb.hidden) return;
      if (e.key === 'Escape') lb.hidden = true;
      if (e.key === 'ArrowLeft') korsat(idx - 1);
      if (e.key === 'ArrowRight') korsat(idx + 1);
    });
  }

  /* ===================== JS #4: TAOMLAR JADVALINI SARALASH VA FILTRLASH ===================== */
  const taomJadval = $('#taomJadval');
  if (taomJadval) {
    const tbody = $('tbody', taomJadval);
    const filtr = $('#taomFiltr');
    const soniEl = $('#taomSoni');
    const qatorlar = () => $$('tr', tbody);

    const yangilaSoni = () => {
      const korinadigan = qatorlar().filter((tr) => tr.style.display !== 'none').length;
      if (soniEl) soniEl.textContent = `Ko'rsatilmoqda: ${korinadigan} / ${qatorlar().length} ta taom`;
    };
    yangilaSoni();

    filtr?.addEventListener('input', () => {
      const q = filtr.value.trim().toLowerCase();
      qatorlar().forEach((tr) => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
      yangilaSoni();
    });

    $$('th', taomJadval).forEach((th, ustun) => {
      let oshish = true;
      th.addEventListener('click', () => {
        $$('th', taomJadval).forEach((h) => h.classList.remove('asc', 'desc'));
        th.classList.add(oshish ? 'asc' : 'desc');
        const sonmi = th.dataset.tur === 'son';
        qatorlar()
          .sort((a, b) => {
            const A = a.children[ustun].dataset.qiymat ?? a.children[ustun].textContent.trim();
            const B = b.children[ustun].dataset.qiymat ?? b.children[ustun].textContent.trim();
            return (sonmi ? Number(A) - Number(B) : A.localeCompare(B, 'uz')) * (oshish ? 1 : -1);
          })
          .forEach((tr) => tbody.appendChild(tr));
        oshish = !oshish;
      });
    });
  }

  /* ===================== JS #5: REAL-VAQT VALIDATSIYA, PAROL KUCHI, HISOBLAGICH ===================== */
  function maydonTekshir(el) {
    const q = el.dataset.qoida;
    if (!q) return true;
    const v = el.value.trim();
    let ok = true;
    if (q === 'ism') ok = v.length >= 2 && /^[\p{L}\s'`ʻʼ\-]+$/u.test(v);
    else if (q === 'email') ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    else if (q === 'telefon') ok = /^\+998\d{9}$/.test(v.replace(/[\s\-()]/g, ''));
    else if (q === 'parol') ok = v.length >= 8 && /[A-Za-z]/.test(v) && /\d/.test(v);
    else if (q === 'parol2') ok = v !== '' && v === $('#parol')?.value;
    else if (q === 'sana') ok = v !== '' && v >= new Date().toISOString().slice(0, 10);
    else if (q === 'odam') ok = Number(v) >= 1 && Number(v) <= 50;
    else if (q === 'majburiy') ok = v !== '';
    el.classList.toggle('togri-maydon', ok);
    el.classList.toggle('xato-maydon', !ok);
    return ok;
  }
  $$('[data-qoida]').forEach((el) => {
    el.addEventListener('blur', () => maydonTekshir(el));
    el.addEventListener('input', () => { if (el.classList.contains('xato-maydon')) maydonTekshir(el); });
  });

  // Parolni ko'rsatish / yashirish
  $$('.parol-korsat').forEach((btn) => {
    btn.addEventListener('click', () => {
      const inp = $('#' + btn.dataset.maqsad);
      if (!inp) return;
      inp.type = inp.type === 'password' ? 'text' : 'password';
      btn.textContent = inp.type === 'password' ? '👁' : '🙈';
    });
  });

  // Parol kuchi indikatori
  const parolInp = $('#parol');
  const kuchChiziq = $('#kuchChiziq');
  const kuchMatn = $('#kuchMatn');
  if (parolInp && kuchChiziq && kuchMatn) {
    parolInp.addEventListener('input', () => {
      const v = parolInp.value;
      let ball = 0;
      if (v.length >= 8) ball++;
      if (/[a-z]/.test(v) && /[A-Z]/.test(v)) ball++;
      if (/\d/.test(v)) ball++;
      if (/[^A-Za-z0-9]/.test(v)) ball++;
      const holat = [
        ['0%', '#e2e8f0', 'Kamida 8 belgi, harf va raqam'],
        ['25%', '#dc2626', 'Juda zaif'],
        ['50%', '#f59e0b', "O'rtacha"],
        ['75%', '#1b9aaa', 'Yaxshi'],
        ['100%', '#16a34a', 'Kuchli parol'],
      ][ball];
      kuchChiziq.style.width = holat[0];
      kuchChiziq.style.background = holat[1];
      kuchMatn.textContent = holat[2];
    });
  }

  // Belgilar hisoblagichi (textarea)
  $$('[data-hisoblagich]').forEach((ta) => {
    const el = $('#' + ta.dataset.hisoblagich);
    const max = ta.getAttribute('maxlength') || 500;
    const yangila = () => { if (el) el.textContent = `${ta.value.length} / ${max}`; };
    yangila();
    ta.addEventListener('input', yangila);
  });

  // Yulduzcha reyting tanlash
  const yulduzlar = $('#yulduzlar');
  if (yulduzlar) {
    const inp = $('#sharhBaho');
    const spans = $$('span', yulduzlar);
    const chiz = (n) => spans.forEach((s) => s.classList.toggle('faol', Number(s.dataset.baho) <= n));
    chiz(Number(inp?.value || 5));
    spans.forEach((s) => {
      s.addEventListener('click', () => { inp.value = s.dataset.baho; chiz(Number(s.dataset.baho)); });
      s.addEventListener('mouseenter', () => chiz(Number(s.dataset.baho)));
    });
    yulduzlar.addEventListener('mouseleave', () => chiz(Number(inp.value)));
  }

  // Statistika sanagich animatsiyasi (IntersectionObserver)
  const sanagichlar = $$('.sanagich');
  if (sanagichlar.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (!en.isIntersecting) return;
        const el = en.target;
        const maqsad = Number(el.dataset.son || 0);
        let hozir = 0;
        const qadam = Math.max(1, Math.ceil(maqsad / 25));
        const t = setInterval(() => {
          hozir = Math.min(maqsad, hozir + qadam);
          el.textContent = hozir;
          if (hozir >= maqsad) clearInterval(t);
        }, 25);
        io.unobserve(el);
      });
    }, { threshold: 0.3 });
    sanagichlar.forEach((el) => io.observe(el));
  }

  // Admin: rasm oldindan ko'rish va o'chirish tasdiqlash
  $$('[data-korinish]').forEach((sel) => {
    const img = $('#' + sel.dataset.korinish);
    sel.addEventListener('change', () => {
      if (!img) return;
      if (sel.value) { img.src = `${root}images/${sel.value}`; img.hidden = false; }
      else img.hidden = true;
    });
  });
  $$('form[data-tasdiq]').forEach((f) => {
    f.addEventListener('submit', (e) => { if (!confirm(f.dataset.tasdiq)) e.preventDefault(); });
  });

  /* ===================== AJAX #1: JOYLARNI JONLI QIDIRISH VA FILTRLASH ===================== */
  const joyFiltr = $('#joyFiltr');
  if (joyFiltr) {
    const qInp = $('#joyQidiruv');
    const sarSel = $('#joySaralash');
    const katInp = $('#joyKategoriya');
    const kartalar = $('#joyKartalar');
    const soni = $('#joySoni');
    let timer;

    const yukla = async () => {
      const p = new URLSearchParams({ q: qInp.value.trim(), kategoriya: katInp.value, saralash: sarSel.value });
      try {
        const res = await api('api/joylar.php?' + p.toString());
        if (res.ok) {
          kartalar.innerHTML = res.html || '<p class="bosh">Hech narsa topilmadi.</p>';
          soni.innerHTML = `Topildi: <b>${res.soni}</b> ta joy`;
        }
      } catch { toast("Server bilan aloqa uzildi.", 'xato'); }
    };
    qInp.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(yukla, 250); });
    sarSel.addEventListener('change', yukla);
    $$('.kategoriya-tugmalar button', joyFiltr).forEach((btn) => {
      btn.addEventListener('click', () => {
        $$('.kategoriya-tugmalar button', joyFiltr).forEach((b) => b.classList.remove('faol'));
        btn.classList.add('faol');
        katInp.value = btn.dataset.kat;
        yukla();
      });
    });
    joyFiltr.addEventListener('submit', (e) => { e.preventDefault(); yukla(); });
  }

  /* ===================== AJAX #2: JOYNI YOQTIRISH (LAYK) ===================== */
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.layk-tugma');
    if (!btn) return;
    try {
      const res = await api('api/like.php', 'POST', { id: btn.dataset.id });
      if (res.ok) {
        btn.classList.toggle('yoqdi', res.yoqdi);
        const sp = $('span', btn);
        if (sp) sp.textContent = res.layklar;
      } else toast(res.xabar || 'Xatolik', 'xato');
    } catch { toast("Aloqa xatoligi.", 'xato'); }
  });

  /* ===================== AJAX #3: SHARH QO'SHISH ===================== */
  const sharhForma = $('#sharhForma');
  if (sharhForma) {
    sharhForma.addEventListener('submit', async (e) => {
      e.preventDefault();
      const matn = $('#sharhMatn').value.trim();
      const baho = $('#sharhBaho').value;
      const res = await api('api/sharh.php', 'POST', { joy_id: sharhForma.dataset.joy, baho, matn });
      if (res.ok) {
        $('#sharhBosh')?.remove();
        const s = res.sharh;
        const div = document.createElement('div');
        div.className = 'sharh';
        div.innerHTML = `<div class="sharh-bosh"><b></b><span class="baho">${'★'.repeat(s.baho)}${'☆'.repeat(5 - s.baho)}</span><time></time></div><p></p>`;
        $('b', div).textContent = s.ism;
        $('time', div).textContent = s.yaratilgan;
        $('p', div).textContent = s.matn;
        $('#sharhlarRoyxati').prepend(div);
        const son = $('#sharhSoni');
        if (son) son.textContent = Number(son.textContent) + 1;
        $('#sharhMatn').value = '';
        $('#sharhMatn').dispatchEvent(new Event('input'));
        toast(res.xabar, 'ok');
      } else {
        toast(res.xabar || 'Xatolik', 'xato');
      }
    });
  }

  /* ===================== AJAX #4: YANGILIKLARGA OBUNA BO'LISH ===================== */
  const obunaForma = $('#obunaForma');
  if (obunaForma) {
    obunaForma.addEventListener('submit', async (e) => {
      e.preventDefault();
      const email = $('#obunaEmail').value.trim();
      const natija = $('#obunaNatija');
      const res = await api('api/obuna.php', 'POST', { email });
      natija.textContent = res.xabar || '';
      natija.style.color = res.ok ? '#86efac' : '#fca5a5';
      if (res.ok) {
        $('#obunaEmail').value = '';
        toast(res.xabar, 'ok');
      }
    });
  }

  /* ===================== AJAX #5: POCHTA BANDLIGINI TEKSHIRISH ===================== */
  const bandEmail = $('input[data-band-tekshir]');
  const emailHolat = $('#emailHolat');
  if (bandEmail && emailHolat) {
    let t;
    const tekshir = async () => {
      const v = bandEmail.value.trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { emailHolat.textContent = ''; return; }
      const res = await api('api/email_tekshir.php?email=' + encodeURIComponent(v));
      emailHolat.textContent = res.xabar || '';
      emailHolat.className = 'email-holat ' + (res.band ? 'band' : 'bosh-ok');
    };
    bandEmail.addEventListener('input', () => { clearTimeout(t); t = setTimeout(tekshir, 350); });
    bandEmail.addEventListener('blur', tekshir);
  }

  /* ===================== AJAX #6: SAYOHAT NARXINI SERVERDA HISOBLASH ===================== */
  function narxBogla(joySel, odamInp, gidInp, chiqish) {
    if (!joySel || !odamInp || !chiqish) return;
    const hisobla = async () => {
      if (!joySel.value) { chiqish.innerHTML = 'Jami narx: <b>—</b>'; return; }
      const p = new URLSearchParams({ joy_id: joySel.value, odamlar: odamInp.value || 1, gid: gidInp?.checked ? 1 : 0 });
      try {
        const res = await api('api/narx.php?' + p.toString());
        if (res.ok) chiqish.innerHTML = `Jami narx: <b>${res.matn}</b> <small>(${res.tafsilot})</small>`;
      } catch {}
    };
    [joySel, odamInp, gidInp].filter(Boolean).forEach((el) => {
      el.addEventListener('change', hisobla);
      el.addEventListener('input', hisobla);
    });
    hisobla();
  }
  narxBogla($('#b-joy'), $('#b-odam'), $('#b-gid'), $('#rejaNarx'));
  narxBogla($('#joy'), $('#odamlar'), $('#gid'), $('#buyurtmaNarx'));

  /* ===================== AJAX #7: BUYURTMANI BEKOR QILISH (PROFIL) ===================== */
  $$('.bekor-tugma').forEach((btn) => {
    btn.addEventListener('click', async () => {
      if (!confirm('Buyurtmani bekor qilmoqchimisiz?')) return;
      const res = await api('api/buyurtma_bekor.php', 'POST', { id: btn.dataset.id });
      if (res.ok) {
        const tr = $('#b-' + btn.dataset.id);
        const h = $('.holat', tr);
        if (h) { h.textContent = res.holat; h.className = 'holat holat-bekor'; }
        $('.amallar', tr).textContent = '—';
        toast(res.xabar, 'ok');
      } else toast(res.xabar || 'Xatolik', 'xato');
    });
  });

  /* ===================== AJAX #8: ADMIN PANEL AMALLARI VA JONLI STATISTIKA ===================== */
  $$('.holat-tanlash').forEach((sel) => {
    sel.addEventListener('change', async () => {
      const res = await api('api/admin.php', 'POST', { amal: 'holat', id: sel.dataset.id, holat: sel.value });
      if (res.ok) {
        sel.className = 'holat-tanlash holat-' + sel.value;
        toast(res.xabar, 'ok');
      } else toast(res.xabar || 'Xatolik', 'xato');
    });
  });
  $$('.rol-tanlash').forEach((sel) => {
    sel.addEventListener('change', async () => {
      const res = await api('api/admin.php', 'POST', { amal: 'rol', id: sel.dataset.id, rol: sel.value });
      toast(res.xabar || 'Yangilandi', res.ok ? 'ok' : 'xato');
    });
  });
  $$('.ochir-tugma').forEach((btn) => {
    btn.addEventListener('click', async () => {
      if (!confirm(`"${btn.dataset.nomi}" ni o'chirmoqchimisiz?`)) return;
      const res = await api('api/admin.php', 'POST', { amal: btn.dataset.amal, id: btn.dataset.id });
      if (res.ok) {
        btn.closest('tr')?.remove();
        toast(res.xabar, 'ok');
      } else toast(res.xabar || 'Xatolik', 'xato');
    });
  });

  // Admin dashboard: har 15 soniyada statistikani AJAX bilan yangilash
  const statKartalar = $('#statKartalar');
  if (statKartalar) {
    setInterval(async () => {
      try {
        const res = await api('api/admin.php?amal=statistika');
        if (!res.ok) return;
        Object.entries(res.stat).forEach(([k, v]) => {
          const el = $(`[data-stat="${k}"]`, statKartalar);
          if (el) el.textContent = k === 'daromad' ? som(v) : v;
        });
        const vEl = $('#statVaqt');
        if (vEl) vEl.textContent = `● yangilandi: ${res.vaqt}`;
      } catch {}
    }, 15000);
  }
})();
