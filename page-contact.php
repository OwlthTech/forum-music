<?php

get_header();

/**
 * Contact Data Handler Class - No Defaults
 */
class ContactDataHandler
{
    private $page_id;

    public function __construct($page_id)
    {
        $this->page_id = $page_id;
    }

    /**
     * Get section data - only return what's actually saved
     */
    public function get_section_data($section_name)
    {
        $meta_key = '_contact_' . $section_name;
        $saved_data = get_post_meta($this->page_id, $meta_key, true);

        if (!is_array($saved_data) || empty($saved_data)) {
            return array();
        }

        return $this->process_section_data($saved_data);
    }

    /**
     * Process section data without defaults
     */
    private function process_section_data($saved_data)
    {
        $processed_data = array();

        foreach ($saved_data as $key => $value) {
            if (empty($value) && $value !== '0') continue;

            switch ($key) {
                case 'background_image':
                    $processed_data[$key] = $this->process_image($value);
                    break;

                case 'form_action':
                case 'map_embed_url':
                    if (filter_var($value, FILTER_VALIDATE_URL)) {
                        $processed_data[$key] = esc_url($value);
                    }
                    break;

                case 'contact_items':
                    if (is_array($value)) {
                        $processed_data[$key] = $this->process_contact_items($value);
                    }
                    break;

                case 'map_height':
                    $processed_data[$key] = intval($value);
                    break;

                default:
                    $processed_data[$key] = is_string($value) ? esc_html($value) : $value;
                    break;
            }
        }

        return $processed_data;
    }

    /**
     * Process image fields
     */
    private function process_image($image_data)
    {
        if (empty($image_data)) return '';

        if (is_numeric($image_data)) {
            $image_url = wp_get_attachment_image_url($image_data, 'full');
            if ($image_url) return esc_url($image_url);
        }

        if (is_string($image_data) && filter_var($image_data, FILTER_VALIDATE_URL)) {
            return esc_url($image_data);
        }

        return '';
    }

    /**
     * Process contact items repeater data
     */
    private function process_contact_items($contact_items)
    {
        $processed_items = array();

        foreach ($contact_items as $item) {
            if (!empty($item['title']) && !empty($item['content'])) {
                $processed_item = array();
                if (!empty($item['icon'])) $processed_item['icon'] = esc_attr($item['icon']);
                $processed_item['title'] = esc_html($item['title']);
                $processed_item['content'] = wp_kses_post($item['content']);
                $processed_items[] = $processed_item;
            }
        }

        return $processed_items;
    }
}

// Initialize the data handler
$data_handler = new ContactDataHandler(get_the_ID());

// Extract section data (only if exists) - CORRECT META KEYS
$breadcrumb_data = $data_handler->get_section_data('breadcrumb_section');
$hero_data = $data_handler->get_section_data('contact_hero_section');
$contact_info_data = $data_handler->get_section_data('contact_info_section');
$form_data = $data_handler->get_section_data('contact_form_section');
$map_data = $data_handler->get_section_data('map_section');

?>

<!-- BREADCRUMB SECTION -->
<?php if (!empty($breadcrumb_data)): ?>
    <section class="breadcrumb-main" <?php if (!empty($breadcrumb_data['background_image'])): ?>style="background-image:url(<?php echo $breadcrumb_data['background_image']; ?>);" <?php endif; ?>>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center pt-14 pb-2">
                    <?php if (!empty($breadcrumb_data['page_title'])): ?>
                        <h1 class="mb-0 white"><?php echo $breadcrumb_data['page_title']; ?></h1>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="bread-overlay"></div>
    </section>
<?php endif; ?>

<!-- CONTACT MAIN SECTION -->
<?php if (!empty($hero_data) || !empty($contact_info_data) || !empty($form_data) || !empty($map_data)): ?>
    <section class="contact-main pb-8" <?php if (!empty($hero_data['background_image'])): ?>style="background-image: url(<?php echo $hero_data['background_image']; ?>);" <?php endif; ?>>
        <div class="container">
            <div class="contact-info-main mt-0">

                <!-- Hero Section Title -->
                <?php if (!empty($hero_data)): ?>
                    <div class="section-title mb-5 w-75 mx-auto text-center">
                        <?php if (!empty($hero_data['main_title'])): ?>
                            <h3 class="h-title"><?php echo $hero_data['main_title']; ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($hero_data['sub_title'])): ?>
                            <h4 class="theme"><?php echo $hero_data['sub_title']; ?></h4>
                        <?php endif; ?>
                        <?php if (!empty($hero_data['animated_text_prefix']) || !empty($hero_data['animated_text'])): ?>
                            <div class="selector4" style="display: flex; justify-content: center;">
                                <h2 class="ah-headline mb-0">
                                    <?php if (!empty($hero_data['animated_text_prefix'])): ?>
                                        <span><?php echo $hero_data['animated_text_prefix']; ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($hero_data['animated_text'])): ?>
                                        <span class="ah-words-wrapper white theme">
                                            <b class="is-visible textcap"><?php echo $hero_data['animated_text']; ?></b>
                                            <b><?php echo $hero_data['animated_text']; ?></b>
                                        </span>
                                    <?php endif; ?>
                                </h2>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="contact-info">
                    <!-- Contact Info Items -->
                    <?php if (!empty($contact_info_data['contact_items'])): ?>
                        <div class="contact-info-content row mb-1">
                            <?php foreach ($contact_info_data['contact_items'] as $item): ?>
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="info-item bg-grey px-4 py-5 border-all text-center h-100">
                                        <?php if (!empty($item['icon'])): ?>
                                            <div class="info-icon mb-2 bg-theme rounded-circle mx-auto">
                                                <i class="<?php echo $item['icon']; ?> white"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="info-content">
                                            <h5><?php echo $item['title']; ?></h5>
                                            <div class="content-text"><?php echo $item['content']; ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Contact Form and Map -->
                    <?php if (!empty($form_data) || !empty($map_data)): ?>
                        <div id="contact-form1" class="contact-form">
                            <div class="row">
                                <!-- Contact Form -->
                                <?php if (!empty($form_data)): ?>
                                    <?php
                                    $form_col_class = !empty($map_data['map_embed_url']) ? 'col-lg-8 pe-lg-4' : 'col-12';
                                    ?>
                                    <div class="<?php echo $form_col_class; ?> mb-4">
                                        <?php if (!empty($form_data['form_title'])): ?>
                                            <h3 class="form-title text-center mb-4"><?php echo $form_data['form_title']; ?></h3>
                                        <?php endif; ?>

                                        <div id="contactform-error-msg"></div>
                                        <form method="post" action="<?php echo !empty($form_data['form_action']) ? $form_data['form_action'] : '#'; ?>" name="contactform2" id="contactform2">

                                            <?php if (!empty($form_data['first_name_placeholder'])): ?>
                                                <div class="form-group mb-2">
                                                    <input type="text" name="first_name" class="form-control" id="fullname" placeholder="<?php echo esc_attr($form_data['first_name_placeholder']); ?>" required>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($form_data['email_placeholder'])): ?>
                                                <div class="form-group mb-2">
                                                    <input type="email" name="email" class="form-control" id="email" placeholder="<?php echo esc_attr($form_data['email_placeholder']); ?>" required>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($form_data['phone_placeholder'])): ?>
                                                <div class="form-group mb-2">
                                                    <input type="tel" name="phone" class="form-control" id="phnumber" placeholder="<?php echo esc_attr($form_data['phone_placeholder']); ?>">
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($form_data['subject_placeholder'])): ?>
                                                <div class="form-group mb-2">
                                                    <input type="text" name="subject" class="form-control" id="llastname" placeholder="<?php echo esc_attr($form_data['subject_placeholder']); ?>">
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($form_data['message_placeholder'])): ?>
                                                <div class="textarea mb-2">
                                                    <textarea name="comments" placeholder="<?php echo esc_attr($form_data['message_placeholder']); ?>" required></textarea>
                                                </div>
                                            <?php endif; ?>

                                            <div class="comment-btn text-center text-lg-start">
                                                <input type="submit" class="nir-btn" id="submit2" value="<?php echo !empty($form_data['submit_text']) ? esc_attr($form_data['submit_text']) : 'Send Message'; ?>">
                                            </div>
                                        </form>
                                    </div>
                                <?php endif; ?>

                                <!-- Map -->
                                <?php if (!empty($map_data['map_embed_url'])): ?>
                                    <?php
                                    $map_col_class = !empty($form_data) ? 'col-lg-4 ps-lg-4' : 'col-12';
                                    $map_height = !empty($map_data['map_height']) ? $map_data['map_height'] : 500;
                                    ?>
                                    <div class="<?php echo $map_col_class; ?> mb-4">
                                        <div class="map">
                                            <div style="width: 100%">
                                                <iframe
                                                    height="<?php echo esc_attr($map_height); ?>"
                                                    width="100%"
                                                    style="filter: grayscale(1); border: 0;"
                                                    src="<?php echo esc_url($map_data['map_embed_url']); ?>"
                                                    allowfullscreen=""
                                                    loading="lazy"
                                                    referrerpolicy="no-referrer-when-downgrade">
                                                </iframe>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>


<?php get_footer(); ?>