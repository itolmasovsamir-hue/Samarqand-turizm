<?php $root = $root ?? ''; ?>
    <section class="obuna">
      <h2>Yangiliklarga obuna bo&#39;ling</h2>
      <!-- AJAX: sahifa qayta yuklanmasdan obuna bo'lish (api/obuna.php) -->
      <form id="obunaForma" action="<?= $root ?>api/obuna.php" method="post" novalidate>
        <input type="email" name="email" id="obunaEmail" placeholder="Elektron pochta" required />
        <button type="submit">Obuna bo&#39;lish</button>
      </form>
      <p class="obuna-natija" id="obunaNatija"></p>
    </section>
    <footer>
      <div class="fqismlar">
        <div>
          <h3>Samarqand</h3>
          <p>
            Sharqning qadimiy gavhari.<br />Talaba loyihasi: Itolmasov Samir,<br />ATT
            304-guruh, SamDU.
          </p>
        </div>
        <div>
          <h3>Sahifalar</h3>
          <ul>
            <li><a href="<?= $root ?>joylar.php">Joylar</a></li>
            <li><a href="<?= $root ?>taomlar.php">Taomlar</a></li>
            <li><a href="<?= $root ?>galereya.php">Galereya</a></li>
            <li><a href="<?= $root ?>aloqa.php">Aloqa</a></li>
          </ul>
        </div>
        <div>
          <h3>Manbalar</h3>
          <ul>
            <li><a href="https://uz.wikipedia.org/wiki/Samarqand" target="_blank" rel="noopener">Vikipediya</a></li>
            <li><a href="https://commons.wikimedia.org" target="_blank" rel="noopener">Wikimedia Commons</a></li>
          </ul>
        </div>
        <div>
          <h3>Aloqa</h3>
          <p>
            Samarqand shahri, O&#39;zbekiston<br />info@samarqand-turizm.example
          </p>
        </div>
      </div>
      <p class="huquq">Samarqand turizm sayti &copy; 2026</p>
    </footer>
    <button type="button" id="tepagaTugma" class="tepaga" aria-label="Tepaga qaytish" title="Tepaga">↑</button>
    <script src="<?= $root ?>js/main.js"></script>
  </body>
</html>
