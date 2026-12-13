<?php
/**
 * Buyurtma formasi (qo'shish va tahrirlash uchun umumiy).
 * Kerakli o'zgaruvchilar: $f (qiymatlar), $xatolar, $tugmaMatni, $joylar
 */
$f = $f ?? [];
$xatolar = $xatolar ?? [];
$qiymat = fn($k, $d = '') => e($f[$k] ?? $d);
?>
<form method="post" class="buyurtma-forma" id="buyurtmaForma" novalidate>
  <?= csrf_input() ?>
  <div class="ikki-ustun">
    <div>
      <label for="ism">Ismingiz *</label>
      <input type="text" id="ism" name="ism" value="<?= $qiymat('ism') ?>" maxlength="60" required data-qoida="ism" />
      <?= xato($xatolar, 'ism') ?>
    </div>
    <div>
      <label for="email">Elektron pochta *</label>
      <input type="email" id="email" name="email" value="<?= $qiymat('email') ?>" maxlength="120" required data-qoida="email" />
      <?= xato($xatolar, 'email') ?>
    </div>
    <div>
      <label for="telefon">Telefon *</label>
      <input type="text" id="telefon" name="telefon" value="<?= $qiymat('telefon') ?>" placeholder="+998 90 123 45 67" required data-qoida="telefon" />
      <?= xato($xatolar, 'telefon') ?>
    </div>
    <div>
      <label for="joy">Qaysi joyga bormoqchisiz? *</label>
      <select id="joy" name="joy_id" required data-qoida="majburiy">
        <option value="">— tanlang —</option>
        <?php foreach ($joylar as $j): ?>
          <option value="<?= (int)$j['id'] ?>" data-narx="<?= (int)$j['narx'] ?>"<?= (string)($f['joy_id'] ?? '') === (string)$j['id'] ? ' selected' : '' ?>><?= e($j['nomi']) ?></option>
        <?php endforeach; ?>
      </select>
      <?= xato($xatolar, 'joy_id') ?>
    </div>
    <div>
      <label for="sana">Sana *</label>
      <input type="date" id="sana" name="sana" value="<?= $qiymat('sana') ?>" min="<?= date('Y-m-d') ?>" required data-qoida="sana" />
      <?= xato($xatolar, 'sana') ?>
    </div>
    <div>
      <label for="odamlar">Odamlar soni *</label>
      <input type="number" id="odamlar" name="odamlar" value="<?= $qiymat('odamlar', '1') ?>" min="1" max="50" required data-qoida="odam" />
      <?= xato($xatolar, 'odamlar') ?>
    </div>
  </div>
  <label>Qatnashchilar turi</label>
  <label class="radio-label"><input type="radio" name="tur" value="yakka"<?= ($f['tur'] ?? 'yakka') === 'yakka' ? ' checked' : '' ?> /> Yakka</label>
  <label class="radio-label"><input type="radio" name="tur" value="guruh"<?= ($f['tur'] ?? '') === 'guruh' ? ' checked' : '' ?> /> Guruh</label>
  <?= xato($xatolar, 'tur') ?>
  <label class="checkbox-label"><input type="checkbox" id="gid" name="gid" value="1"<?= !empty($f['gid']) ? ' checked' : '' ?> /> Gid xizmati kerak (+<?= som(GID_NARXI) ?>)</label>
  <label for="xabar">Xabar</label>
  <textarea id="xabar" name="xabar" rows="4" maxlength="500" data-hisoblagich="xabarHisob"><?= $qiymat('xabar') ?></textarea>
  <small class="hisoblagich" id="xabarHisob">0 / 500</small>
  <?= xato($xatolar, 'xabar') ?>
  <div class="narx-oyna" id="buyurtmaNarx">Jami narx: <b>—</b> <small>(6+ kishiga <?= GURUH_CHEGIRMA ?>% chegirma)</small></div>
  <button type="submit"><?= e($tugmaMatni ?? 'Yuborish') ?></button>
</form>
