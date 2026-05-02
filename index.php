<?php get_header(); ?>
<section class="hero">
  <div class="container">
    <h1>The Yenopoya World</h1>
    <p>A supportive and stimulating environment that fosters academic excellence, character development, and a love for learning.</p>
  </div>
</section>

<main class="container" role="main">
  <section class="stats" aria-label="At a glance">
    <div class="stat">
      <h2>1,954</h2>
      <p>Year Founded</p>
    </div>
    <div class="stat">
      <h2>934</h2>
      <p>Certified teachers</p>
    </div>
    <div class="stat">
      <h2>65,409</h2>
      <p>Graduated Students</p>
    </div>
    <div class="stat">
      <h2>289</h2>
      <p>Awards winner</p>
    </div>
  </section>

  <section class="cta-strip">
    <h3>Our Education like no other</h3>
    <p><a href="#" style="background:#fff;padding:8px 12px;border-radius:3px;text-decoration:none;">ENROLL</a></p>
  </section>

  <section>
    <h2 style="text-align:center;">Discover Further</h2>
    <p style="text-align:center;color:#777;">Explore More of The Yenopoya School Offerings</p>

    <div class="card-row" role="list">
      <article class="card" role="listitem">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/IMG-20251025-WA0030.jpg" alt="gallery" style="width:100%;height:180px;object-fit:cover;">
        <h3>Gallery</h3>
        <p>A Glimpse into TYW</p>
      </article>
      <article class="card" role="listitem">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/IMG-20251025-WA0031.jpg" alt="news" style="width:100%;height:180px;object-fit:cover;">
        <h3>News</h3>
        <p>Latest News and Updates</p>
      </article>
      <article class="card" role="listitem">
        <div style="width:100%;height:180px;background:#f2f7f9;display:flex;align-items:center;justify-content:center;">Icon</div>
        <h3>Blogs</h3>
        <p>Latest News and Updates</p>
      </article>
    </div>
  </section>

  <section style="margin-top:40px;">
    <h2>Testimonials</h2>
    <div class="testimonial">
      <div style="flex:0 0 120px;">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/IMG-20251025-WA0030.jpg" alt="child" style="width:120px;height:80px;object-fit:cover;">
      </div>
      <div>
        <p><em>“My child's physical and mental fitness has improved in the last few years. His grades have improved and his concentration power has increased.”</em></p>
        <p style="font-size:14px;color:#666;">- Anonymous</p>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
