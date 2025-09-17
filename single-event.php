<?php get_header(); ?>

<?php
// Ambil data Pods untuk event ini
$pod = pods('event', get_the_ID());
$event_datetime = $pod->field('event_datetime');
$event_location = $pod->field('event_location');
$event_price    = $pod->field('event_price');
$event_content  = get_the_content();
$banner         = $pod->field('event_banner');
?>

<div class="event-detail-container">
  <div class="event-detail-card">

   
    <h1 class="event-title"><?php the_title(); ?></h1>

    <?php
    if ( $banner ) {
        $banner_id = is_array($banner) && isset($banner['ID']) ? $banner['ID'] : $banner;
        if ( $banner_id ) {
            echo wp_get_attachment_image(
                $banner_id,
                'small', 
                false,
                array(
                    'class' => 'event-banner-detail',
                    'alt'   => get_the_title(),
                )
            );
        }
    }
    ?>

    <!-- Meta Event -->
    <div class="event-meta">
      <?php if ( $event_datetime ): ?>
        <p><strong>📅 Tanggal & Waktu:</strong> <?php echo date('d M Y H:i', strtotime($event_datetime)); ?></p>
      <?php endif; ?>
      <?php if ( $event_location ): ?>
        <p><strong>📍 Lokasi:</strong> <?php echo esc_html($event_location); ?></p>
      <?php endif; ?>
      <?php if ( $event_price ): ?>
        <p><strong>💰 Harga:</strong> Rp<?php echo esc_html($event_price); ?></p>
      <?php endif; ?>
    </div>

    <!-- Konten Deskripsi -->
    <div class="event-description">
      <?php echo apply_filters('the_content', $event_content); ?>
    </div>

    <!-- Countdown -->
    <?php if ( $event_datetime ): ?>
      <h3 class="countdown-title">Hitung Mundur Event</h3>
      <div id="countdown" class="countdown"></div>
    <?php endif; ?>

  </div>
</div>

<?php if ( $event_datetime ): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
  var eventDate = new Date("<?php echo esc_js($event_datetime); ?>").getTime();
  var countdown = document.getElementById("countdown");

  var x = setInterval(function() {
    var now = new Date().getTime();
    var distance = eventDate - now;

    if (distance < 0) {
      clearInterval(x);
      countdown.innerHTML = "<p class='expired'>🎉 Event sudah dimulai / selesai!</p>";
      return;
    }

    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    countdown.innerHTML = `
      <div class="time-box"><span>${days}</span><small>Hari</small></div>
      <div class="time-box"><span>${hours}</span><small>Jam</small></div>
      <div class="time-box"><span>${minutes}</span><small>Menit</small></div>
      <div class="time-box"><span>${seconds}</span><small>Detik</small></div>
    `;
  }, 1000);
});
</script>
<?php endif; ?>

<?php get_footer(); ?>
