<?php /** Joy qo'shish / tahrirlash formasi. $f, $xatolar kerak */ ?>
<form method="post" class="joy-forma" novalidate>
  <?= csrf_input() ?>
  <div class="ikki-ustun">
    <div>
      <label for="nomi">Nomi *</label>
      <input type="text" id="nomi" name="nomi" value="<?= e($f['nomi']) ?>" maxlength="100" required data-qoida="majburiy" />
      <?= isset($xatolar['nomi']) ? '<small class="xato-matn">' . e($xatolar['nomi']) . '</small>' : '' ?>
    </div>
    <div>
      <label for="kategoriya">Kategoriya *</label>
      <select id="kategoriya" name="kategoriya">
        <?php foreach (KATEGORIYALAR as $k => $n): ?><option value="<?= e($k) ?>"<?= $f['kategoriya'] === $k ? ' selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?>
      </select>
      <?= isset($xatolar['kategoriya']) ? '<small class="xato-matn">' . e($xatolar['kategoriya']) . '</small>' : '' ?>
    </div>
    <div>
      <label for="ish_vaqti">Ish vaqti *</label>
      <input type="text" id="ish_vaqti" name="ish_vaqti" value="<?= e($f['ish_vaqti']) ?>" placeholder="08:00 - 19:00" required />
      <?= isset($xatolar['ish_vaqti']) ? '<small class="xato-matn">' . e($xatolar['ish_vaqti']) . '</small>' : '' ?>
    </div>
    <div>
      <label for="narx">Kirish narxi (so'm) *</label>
      <input type="number" id="narx" name="narx" value="<?= e($f['narx']) ?>" min="0" step="1000" required />
      <?= isset($xatolar['narx']) ? '<small class="xato-matn">' . e($xatolar['narx']) . '</small>' : '' ?>
    </div>
  </div>
  <label for="rasm">Rasm *</label>
  <select id="rasm" name="rasm" data-korinish="rasmKorinish">
    <option value="">— tanlang —</option>
    <?php foreach (rasmlar_royxati() as $r): ?><option value="<?= e($r) ?>"<?= $f['rasm'] === $r ? ' selected' : '' ?>><?= e($r) ?></option><?php endforeach; ?>
  </select>
  <img id="rasmKorinish" class="rasm-korinish" src="<?= $f['rasm'] ? '../images/' . e($f['rasm']) : '' ?>" alt="" <?= $f['rasm'] ? '' : 'hidden' ?> />
  <?= isset($xatolar['rasm']) ? '<small class="xato-matn">' . e($xatolar['rasm']) . '</small>' : '' ?>
  <label for="tavsif">Tavsif *</label>
  <textarea id="tavsif" name="tavsif" rows="3" maxlength="1000" data-hisoblagich="tavsifHisob"><?= e($f['tavsif']) ?></textarea>
  <small class="hisoblagich" id="tavsifHisob">0 / 1000</small>
  <?= isset($xatolar['tavsif']) ? '<small class="xato-matn">' . e($xatolar['tavsif']) . '</small>' : '' ?>
  <button type="submit"><?= isset($f['id']) ? "O'zgarishlarni saqlash" : "Joyni qo'shish" ?></button>
</form>
