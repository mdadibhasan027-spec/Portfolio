</main>
<footer class="site-footer">
  <div class="wrap">
    <p class="logo">Grozex</p>
    <p>IT services, SaaS products and APIs from Dhaka, Bangladesh.<br><a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a><br><?= e(ADDRESS) ?></p>
    <nav aria-label="Footer">
      <a href="/services/">Services</a>
      <a href="/work/">Products</a>
      <a href="/about/">About</a>
      <a href="/contact/">Contact</a>
      <a href="/privacy/">Privacy policy</a>
    </nav>
    <p class="legal">© <?= date('Y') ?> Grozex</p>
  </div>
</footer>
<script src="/assets/site.js?v=<?= filemtime(__DIR__ . '/../assets/site.js') ?>" defer></script>
</body>
</html>
