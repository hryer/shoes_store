<div class="page-head">
  <p class="eyebrow">Contact</p>
  <h1>Get in touch</h1>
  <p>Questions about sizes, stock or an order? Send us a message or call one of our offices.</p>
</div>
<div class="two-col">
  <section class="card" aria-labelledby="contact_title">
    <h2 class="card__title" id="contact_title">Send a message</h2>
    <form id="contact_form" class="form-grid" method="post" action="#" novalidate>
      <div class="field">
        <label for="author">Name <span class="req" aria-hidden="true">*</span></label>
        <input class="input" type="text" id="author" name="author" autocomplete="name" required>
      </div>
      <div class="field">
        <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
        <input class="input" type="email" id="email" name="email" autocomplete="email" required>
      </div>
      <div class="field span-2">
        <label for="phone">Phone <span class="muted">(optional)</span></label>
        <input class="input" type="tel" id="phone" name="phone" autocomplete="tel">
      </div>
      <div class="field span-2">
        <label for="text">Message <span class="req" aria-hidden="true">*</span></label>
        <textarea class="textarea" id="text" name="text" rows="5" required></textarea>
      </div>
      <div class="span-2">
        <p class="alert alert--info" id="contact_notice" role="status" hidden><?php echo icon('check'); ?> <span>Thanks! This is a demo store, so messages are not actually sent. For real questions call or email the office below.</span></p>
        <button type="submit" class="btn btn--primary" id="submit">Send message</button>
      </div>
    </form>
  </section>
  <aside class="stack">
    <div class="card office">
      <h3><?php echo icon('map'); ?> Primary office</h3>
      <address>660-110 Quisque diam at ligula<br>Etiam dictum lectus quis, 11220<br>Jakarta</address>
      <p style="margin:var(--space-2) 0 0"><?php echo icon('phone'); ?> 010-010-6600<br><?php echo icon('mail'); ?> <a href="mailto:info@yourcompany.com">info@yourcompany.com</a></p>
    </div>
    <div class="card office">
      <h3><?php echo icon('map'); ?> Secondary office</h3>
      <address>120-360 Cras ac nunc laoreet<br>Nulla vitae leo ac dui, 10680<br>Jakarta</address>
      <p style="margin:var(--space-2) 0 0"><?php echo icon('phone'); ?> 030-030-0220<br><?php echo icon('mail'); ?> <a href="mailto:contact@yourcompany.com">contact@yourcompany.com</a></p>
    </div>
    <a class="btn btn--block" href="https://www.google.com/maps/search/?api=1&amp;query=Central+Park+Jakarta" rel="noopener" target="_blank"><?php echo icon('map'); ?> Open in Google Maps</a>
  </aside>
</div>
