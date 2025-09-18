<?php get_header(); ?>

<div class="event-list">
  <h1>Daftar Event</h1>
  
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <div class="event-card">
      <?php if ( get_field('event_banner') ): ?>
        <img src="<?php the_field('event_banner'); ?>" alt="<?php the_title(); ?>" class="event-banner"/>
      <?php endif; ?>
      
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <p><strong>Tanggal:</strong> <?php the_field('event_datetime'); ?></p>
      <p><strong>Lokasi:</strong> <?php the_field('event_location'); ?></p>
      <p><strong>Harga:</strong> Rp<?php the_field('event_price'); ?></p>
    </div>
  <?php endwhile; else: ?>
    <p>Tidak ada event.</p>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
