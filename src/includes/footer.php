<?php if (!empty($_SESSION['user']) && empty($guest)): ?>
  <footer class="foot">© <?= date('Y') ?> Website Perpustakaan · Denda Rp1.000/hari</footer>
  </main></div>
<?php else: ?>
</main>
<?php endif; ?>
</body></html>
