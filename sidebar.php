<aside id="contact" class="shell contact" aria-label="Contact and support">
  <div>
    <h2>Contact Steve</h2>
    <a href="tel:8122012286">812-201-2286</a><br>
    <a href="mailto:broshart@gmail.com">broshart@gmail.com</a>
  </div>
  <div>
    <h2>Support the Ministry</h2>
    <form action="https://www.paypal.com/cgi-bin/webscr" method="post">
      <input type="hidden" name="business" value="broshart@gmail.com">
      <input type="hidden" name="cmd" value="_donations">
      <input type="hidden" name="item_name" value="Evangelist Steve Hart">
      <input type="hidden" name="item_number" value="Individual Support">
      <input type="hidden" name="currency_code" value="USD">
      <button class="button">Donate via PayPal</button>
    </form>
  </div>
  <?php if ( is_active_sidebar( 'right-sidebar' ) ) : ?>
    <div><?php dynamic_sidebar( 'right-sidebar' ); ?></div>
  <?php endif; ?>
</aside>
