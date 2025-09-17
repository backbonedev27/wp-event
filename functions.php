<?php
/**
 * Custom Post Type: Event
 */

// Daftarkan CPT Event
function register_cpt_event() {
    $labels = array(
        'name'               => __( 'Events', 'textdomain' ), // tetap jamak biar jelas di admin
        'singular_name'      => __( 'Event', 'textdomain' ),
        'menu_name'          => __( 'Events', 'textdomain' ),
        'name_admin_bar'     => __( 'Event', 'textdomain' ),
        'add_new'            => __( 'Add New', 'textdomain' ),
        'add_new_item'       => __( 'Add New Event', 'textdomain' ),
        'new_item'           => __( 'New Event', 'textdomain' ),
        'edit_item'          => __( 'Edit Event', 'textdomain' ),
        'view_item'          => __( 'View Event', 'textdomain' ),
        'all_items'          => __( 'All Events', 'textdomain' ),
        'search_items'       => __( 'Search Events', 'textdomain' ),
        'parent_item_colon'  => __( 'Parent Events:', 'textdomain' ),
        'not_found'          => __( 'No events found.', 'textdomain' ),
        'not_found_in_trash' => __( 'No events found in Trash.', 'textdomain' )
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'event' ), // 🔥 URL pakai /event/ (tanpa s)
        'capability_type'    => 'post',
        'has_archive'        => true, // 🔥 Archive aktif → /event/
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-calendar',
        'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail' )
    );

    register_post_type( 'event', $args );
}
add_action( 'init', 'register_cpt_event' );

// 🔥 Matikan block template bawaan untuk CPT Event
add_filter( 'should_load_block_template', function( $load, $type, $templates ) {
    if ( is_post_type_archive( 'event' ) || is_singular( 'event' ) ) {
        return false; // pakai archive-event.php & single-event.php
    }
    return $load;
}, 10, 3 );



// Shortcode untuk Upcoming Events (Pods)
function upcoming_events_shortcode() {
    $today = date('Y-m-d H:i:s'); // tanggal sekarang

    $args = array(
        'post_type'      => 'event',
        'posts_per_page' => 3,
        'meta_key'       => 'event_datetime',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => array(
            array(
                'key'     => 'event_datetime',
                'value'   => $today,
                'compare' => '>=',
                'type'    => 'DATETIME',
            ),
        ),
    );

    $events = new WP_Query($args);
    $output = '<div class="upcoming-events">';

    if ( $events->have_posts() ) {
        while ( $events->have_posts() ) : $events->the_post();
            $pod = pods( 'event', get_the_ID() );

            $output .= '<div class="event-card">';

            // Banner (Pods bisa kembalikan array atau string)
            $banner = $pod->field('event_banner'); 
            $banner_url = '';
            if ( $banner ) {
                if ( is_array($banner) && isset($banner['guid']) ) {
                    $banner_url = $banner['guid'];
                } elseif ( is_string($banner) ) {
                    $banner_url = $banner;
                }
            }
            if ( $banner_url ) {
                $output .= '<img src="' . esc_url( $banner_url ) . '" alt="' . esc_attr( get_the_title() ) . '" />';
            }

            // Judul & link
            $output .= '<h3><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';

            // Tanggal
            $event_datetime = $pod->field('event_datetime');
            if ( $event_datetime ) {
                $output .= '<p><strong>Tanggal:</strong> ' . esc_html( date('d M Y H:i', strtotime($event_datetime)) ) . '</p>';
            }

            // Lokasi
            $event_location = $pod->field('event_location');
            if ( $event_location ) {
                $output .= '<p><strong>Lokasi:</strong> ' . esc_html( $event_location ) . '</p>';
            }

            // Harga
            $event_price = $pod->field('event_price');
            if ( $event_price ) {
                $output .= '<p><strong>Harga:</strong> Rp' . esc_html( $event_price ) . '</p>';
            }

            $output .= '</div>'; 

        endwhile;
        wp_reset_postdata();
    } else {
        $output .= '<p>Tidak ada upcoming event.</p>';
    }

    $output .= '</div>'; 
    return $output;
}
add_shortcode('upcoming_events', 'upcoming_events_shortcode');

