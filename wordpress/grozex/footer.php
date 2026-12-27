</main>
<footer class="gx-footer"><div class="gx-wrap">
  <div class="cols">
    <div><p><span class="gx-logo">Grozex</span></p><p>IT services and digital marketing for businesses in Bangladesh and abroad.</p></div>
    <div><h3>Services</h3><ul><li>Web design and development</li><li>Software and app development</li><li>SEO and digital marketing</li><li>Branding and design</li></ul></div>
    <div><h3>Company</h3><ul>
      <?php foreach (['about' => 'About us', 'services' => 'Services', 'portfolio' => 'Portfolio', 'contact' => 'Contact', 'privacy-policy' => 'Privacy policy'] as $slug => $label) echo '<li><a href="' . esc_url(home_url("/$slug/")) . '">' . esc_html($label) . '</a></li>'; ?>
    </ul></div>
    <div><h3>Office</h3><p><?php echo esc_html(GX_ADDRESS); ?><br><a href="mailto:<?php echo esc_attr(GX_EMAIL); ?>"><?php echo esc_html(GX_EMAIL); ?></a></p></div>
  </div>
  <p class="legal">© <?php echo esc_html(date('Y')); ?> Grozex. All rights reserved.</p>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
