<?php

/**
 * Template Name: Festival Dates and Pricing
 * Description: Displays all festival dates grouped by location with pricing tables
 */

get_header();

$current_year = date('Y');
?>

<style>
    .fdp-wrapper {
        max-width: 1400px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .fdp-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .fdp-header h1 {
        font-size: 2.8em;
        color: #2c3e50;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .year-badge {
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 30px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 1.1em;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    /* Package Overview Cards */
    .packages-overview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        margin-bottom: 60px;
    }

    .package-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s, box-shadow 0.3s;
        border-top: 4px solid #667eea;
    }

    .package-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .package-card h3 {
        font-size: 1.4em;
        color: #2c3e50;
        margin: 0 0 15px 0;
        font-weight: 600;
    }

    .package-meta {
        display: flex;
        flex-direction: column;
        gap: 10px;
        font-size: 0.95em;
    }

    .package-meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #555;
    }

    .package-meta-item strong {
        color: #2c3e50;
    }

    /* Dates Section */
    .dates-section {
        background: white;
        border-radius: 12px;
        padding: 40px;
        margin-bottom: 50px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .section-header {
        font-size: 2.2em;
        color: #2c3e50;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 3px solid #667eea;
        font-weight: 700;
    }

    .location-group {
        margin-bottom: 40px;
    }

    .location-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        font-size: 1.4em;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dates-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .date-card {
        background: #f8f9fa;
        padding: 15px 20px;
        border-left: 4px solid #667eea;
        border-radius: 6px;
        transition: all 0.3s;
    }

    .date-card:hover {
        background: #e3f2fd;
        border-left-color: #2196F3;
        transform: translateX(5px);
    }

    .date-card .date {
        font-weight: 600;
        color: #2c3e50;
        font-size: 1.05em;
        margin-bottom: 3px;
    }

    .date-card .day {
        color: #666;
        font-size: 0.9em;
    }

    .date-card .note {
        color: #667eea;
        font-size: 0.85em;
        font-style: italic;
        margin-top: 5px;
    }

    .date-card .packages-list {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #ddd;
    }

    .date-card .package-name {
        font-size: 0.85em;
        color: #555;
        margin-bottom: 3px;
    }

    /* Pricing Section */
    .pricing-section {
        background: white;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 50px;
    }

    .pricing-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 30px;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .pricing-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .pricing-table th {
        padding: 18px 20px;
        text-align: left;
        font-weight: 600;
        font-size: 1.05em;
    }

    .pricing-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .pricing-table tbody tr:hover {
        background: #f8f9fa;
    }

    .pricing-table .location-header-row {
        background: #f0f4ff;
        font-weight: 600;
        color: #2c3e50;
        border-top: 2px solid #667eea;
    }

    .pricing-table .location-header-row td {
        padding: 12px 20px;
        font-size: 1.1em;
    }

    .price-value {
        font-weight: 600;
        color: #27ae60;
        font-size: 1.1em;
    }

    .info-note {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 20px;
        border-radius: 6px;
        margin-top: 30px;
    }

    .info-note strong {
        color: #856404;
    }

    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .no-data i {
        font-size: 4em;
        margin-bottom: 20px;
        opacity: 0.3;
    }
</style>

<div class="fdp-wrapper">
    <!-- Header -->
    <div class="fdp-header">
        <h1>🎉 Festival Dates and Pricing</h1>
        <span class="year-badge">Festival Season <?php echo $current_year; ?></span>
    </div>

    <?php
    // Get all published packages
    $packages_query = new WP_Query(array(
        'post_type' => 'packages',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC'
    ));

    if ($packages_query->have_posts()):
    ?>

        <!-- PACKAGES OVERVIEW -->
        <div class="packages-overview">
            <?php while ($packages_query->have_posts()): $packages_query->the_post(); ?>
                <?php
                $package_id = get_the_ID();
                $config = get_post_meta($package_id, '_location_date_park_config', true);
                $total_dates = 0;
                $total_parks = 0;
                $locations_count = is_array($config) ? count($config) : 0;

                if (is_array($config)) {
                    foreach ($config as $loc_config) {
                        $total_dates += count($loc_config['dates'] ?? array());
                        $total_parks += count($loc_config['parks'] ?? array());
                    }
                }
                ?>

                <div class="package-card">
                    <h3><?php the_title(); ?></h3>
                    <div class="package-meta">
                        <div class="package-meta-item">
                            📍 <strong><?php echo $locations_count; ?></strong> Location<?php echo $locations_count != 1 ? 's' : ''; ?>
                        </div>
                        <div class="package-meta-item">
                            📅 <strong><?php echo $total_dates; ?></strong> Available Date<?php echo $total_dates != 1 ? 's' : ''; ?>
                        </div>
                        <div class="package-meta-item">
                            🎡 <strong><?php echo $total_parks; ?></strong> Park Option<?php echo $total_parks != 1 ? 's' : ''; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </div>

        <!-- DATES SECTION -->
        <div class="dates-section">
            <h2 class="section-header">📅 Festival Dates by Location</h2>

            <?php
            // Organize dates by location across all packages
            $dates_by_location = array();

            $packages_query->rewind_posts();
            while ($packages_query->have_posts()): $packages_query->the_post();
                $package_id = get_the_ID();
                $package_title = get_the_title();
                $config = get_post_meta($package_id, '_location_date_park_config', true);

                if (is_array($config)) {
                    foreach ($config as $loc_config) {
                        $location_id = $loc_config['location_id'];
                        $location = get_term($location_id, 'location');

                        if (!$location || is_wp_error($location)) continue;

                        $location_name = $location->name;

                        if (!isset($dates_by_location[$location_name])) {
                            $dates_by_location[$location_name] = array();
                        }

                        // Add dates with package info
                        foreach ($loc_config['dates'] ?? array() as $date) {
                            if (!isset($dates_by_location[$location_name][$date])) {
                                // Get note from _festival_dates if exists
                                $all_dates = get_post_meta($package_id, '_festival_dates', true);
                                $note = '';
                                if (is_array($all_dates)) {
                                    foreach ($all_dates as $date_info) {
                                        if (is_array($date_info) && $date_info['date'] == $date) {
                                            $note = $date_info['note'] ?? '';
                                            break;
                                        }
                                    }
                                }

                                $dates_by_location[$location_name][$date] = array(
                                    'date' => $date,
                                    'note' => $note,
                                    'packages' => array()
                                );
                            }

                            $dates_by_location[$location_name][$date]['packages'][] = $package_title;
                        }
                    }
                }
            endwhile;
            wp_reset_postdata();

            // Sort locations alphabetically
            ksort($dates_by_location);

            // Display dates by location
            if (!empty($dates_by_location)):
                foreach ($dates_by_location as $location_name => $dates):
                    // Sort dates chronologically
                    ksort($dates);
            ?>
                    <div class="location-group">
                        <div class="location-header">
                            📍 <?php echo esc_html($location_name); ?>
                        </div>

                        <div class="dates-grid">
                            <?php foreach ($dates as $date_info): ?>
                                <?php
                                $timestamp = strtotime($date_info['date']);
                                $formatted_date = date('F j, Y', $timestamp);
                                $day_name = date('l', $timestamp);
                                ?>

                                <div class="date-card">
                                    <div class="date"><?php echo esc_html($formatted_date); ?></div>
                                    <div class="day"><?php echo esc_html($day_name); ?></div>

                                    <?php if (!empty($date_info['note'])): ?>
                                        <div class="note">📌 <?php echo esc_html($date_info['note']); ?></div>
                                    <?php endif; ?>

                                    <?php if (!empty($date_info['packages'])): ?>
                                        <div class="packages-list">
                                            <?php foreach ($date_info['packages'] as $pkg_name): ?>
                                                <div class="package-name">✓ <?php echo esc_html($pkg_name); ?></div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php
                endforeach;
            else:
                ?>
                <div class="no-data">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Festival Dates Available</h3>
                    <p>Festival dates will be added soon. Please check back later.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- PRICING SECTION -->
        <div class="pricing-section">
            <h2 class="section-header">💰 Package Pricing by Location</h2>

            <?php
            // Organize packages by location for pricing
            $pricing_by_location = array();

            $packages_query->rewind_posts();
            while ($packages_query->have_posts()): $packages_query->the_post();
                $package_id = get_the_ID();
                $package_title = get_the_title();
                $config = get_post_meta($package_id, '_location_date_park_config', true);

                $student_price = get_post_meta($package_id, '_student_price', true);
                $chaperone_price = get_post_meta($package_id, '_chaperone_price', true);

                if (is_array($config)) {
                    foreach ($config as $loc_config) {
                        $location_id = $loc_config['location_id'];
                        $location = get_term($location_id, 'location');

                        if (!$location || is_wp_error($location)) continue;

                        $location_name = $location->name;

                        if (!isset($pricing_by_location[$location_name])) {
                            $pricing_by_location[$location_name] = array();
                        }

                        // Get parks for this location
                        $park_names = array();
                        foreach ($loc_config['parks'] ?? array() as $park_id) {
                            $park = get_term($park_id, 'parks');
                            if ($park && !is_wp_error($park)) {
                                $park_names[] = $park->name;
                            }
                        }

                        $pricing_by_location[$location_name][] = array(
                            'package' => $package_title,
                            'student_price' => $student_price ? '$' . $student_price : 'Contact for pricing',
                            'chaperone_price' => $chaperone_price ? '$' . $chaperone_price : 'Contact for pricing',
                            'parks_count' => count($park_names),
                            'parks' => implode(', ', array_slice($park_names, 0, 3)) . (count($park_names) > 3 ? '...' : '')
                        );
                    }
                }
            endwhile;
            wp_reset_postdata();

            // Sort locations
            ksort($pricing_by_location);

            // Display pricing table
            if (!empty($pricing_by_location)):
            ?>
                <table class="pricing-table">
                    <thead>
                        <tr>
                            <th style="width: 40%;">Package Name</th>
                            <th style="width: 20%; text-align: center;">Student</th>
                            <th style="width: 20%; text-align: center;">Chaperone</th>
                            <th style="width: 20%; text-align: center;">Parks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pricing_by_location as $location_name => $packages): ?>
                            <tr class="location-header-row">
                                <td colspan="4">
                                    <strong>📍 <?php echo esc_html(strtoupper($location_name)); ?></strong>
                                </td>
                            </tr>

                            <?php foreach ($packages as $pkg): ?>
                                <tr>
                                    <td><?php echo esc_html($pkg['package']); ?></td>
                                    <td style="text-align: center;">
                                        <span class="price-value"><?php echo esc_html($pkg['student_price']); ?></span>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="price-value"><?php echo esc_html($pkg['chaperone_price']); ?></span>
                                    </td>
                                    <td style="text-align: center;">
                                        <small><?php echo $pkg['parks_count']; ?> park<?php echo $pkg['parks_count'] != 1 ? 's' : ''; ?></small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="info-note">
                    <strong>ℹ️ Registration Information:</strong><br>
                    Registration is confirmed with payment of $120 registration fee for up to ten performing ensembles.
                    An additional $120 registration fee applies for every ensemble over the first ten.
                    Registration fees are non-refundable.
                </div>
            <?php
            else:
            ?>
                <div class="no-data">
                    <i class="fas fa-dollar-sign"></i>
                    <h3>No Pricing Information Available</h3>
                    <p>Pricing information will be added soon. Please contact us for custom quotes.</p>
                </div>
            <?php endif; ?>
        </div>

    <?php
    else:
    ?>
        <div class="no-data">
            <i class="fas fa-inbox"></i>
            <h3>No Packages Available</h3>
            <p>Festival packages will be added soon. Please check back later.</p>
        </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>