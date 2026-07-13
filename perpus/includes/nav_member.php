<?php $current = basename($_SERVER['PHP_SELF']); ?>
<div class="bottomnav">
  <a href="<?= BASE_URL ?>beranda.php" class="<?= $current==='beranda.php'?'active':'' ?>">
    <div class="ico">🏠</div>Beranda
  </a>
  <a href="<?= BASE_URL ?>katalog.php" class="<?= $current==='katalog.php'?'active':'' ?>">
    <div class="ico">📚</div>Katalog
  </a>
  <a href="<?= BASE_URL ?>riwayat.php" class="<?= $current==='riwayat.php'?'active':'' ?>">
    <div class="ico">🕑</div>Riwayat
  </a>
  <a href="<?= BASE_URL ?>profil.php" class="<?= $current==='profil.php'?'active':'' ?>">
    <div class="ico">👤</div>Profil
  </a>
</div>
