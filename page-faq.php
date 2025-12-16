<?php

/**
 * Template for rendering FAQ Page - PRESERVING BLANK LINES
 * Maintains exact line breaks and paragraph spacing as entered
 */

get_header();

// Get post ID
$target_page_id = get_the_ID();

/**
 * FAQ Data Handler Class - Line Break Preservation
 */
class FaqDataHandler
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
        $meta_key = '_faq_' . $section_name;
        $saved_data = get_post_meta($this->page_id, $meta_key, true);

        if (!is_array($saved_data) || empty($saved_data)) {
            return array();
        }

        return $this->process_section_data($saved_data, $section_name);
    }

    /**
     * Process section data without defaults
     */
    private function process_section_data($saved_data, $section_name)
    {
        $processed_data = array();

        foreach ($saved_data as $key => $value) {
            if (empty($value) && $value !== '0') continue;

            switch ($key) {
                case 'background_image':
                    $processed_data[$key] = $this->process_image($value);
                    break;

                case 'faq_items':
                    $processed_data[$key] = $this->process_faq_items_repeater($value);
                    break;

                default:
                    $processed_data[$key] = is_string($value) ? esc_html($value) : $value;
                    break;
            }
        }

        return $processed_data;
    }

    /**
     * Process image fields - only if they exist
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
     * Process TinyMCE content - Just use WordPress autop
     */
    private function preserve_line_breaks($text)
    {
        if (empty($text)) return '';

        // Use wpautop to convert line breaks to paragraphs properly
        $text = wpautop($text);

        // Allow safe HTML (links, bold, italic, lists)
        $text = wp_kses_post($text);

        return $text;
    }


    /**
     * Process FAQ Items repeater - Preserving line breaks
     */
    private function process_faq_items_repeater($faq_items_data)
    {
        if (empty($faq_items_data) || !is_array($faq_items_data)) {
            return array();
        }

        $processed_faqs = array();
        foreach ($faq_items_data as $index => $faq) {
            $processed_faq = array();

            if (!empty($faq['question']) && trim($faq['question']) !== '') {
                $processed_faq['question'] = esc_html($faq['question']);
            }

            if (!empty($faq['answer']) && trim($faq['answer']) !== '') {
                // Use line break preservation
                $processed_faq['answer'] = $this->preserve_line_breaks($faq['answer']);
            }

            // Set first FAQ as active by default, others as inactive
            $processed_faq['is_active'] = ($index === 0);

            // Only add FAQ if it has both question and answer
            if (!empty($processed_faq['question']) && !empty($processed_faq['answer'])) {
                $processed_faqs[] = $processed_faq;
            }
        }

        return $processed_faqs;
    }
}

// Initialize the data handler
$data_handler = new FaqDataHandler($target_page_id);

// Extract all section data based on actual schema
$breadcrumb_data = $data_handler->get_section_data('breadcrumb_section');
$general_faq_data = $data_handler->get_section_data('general_faq_section');

?>

<!-- BREADCRUMB SECTION -->
<?php if (!empty($breadcrumb_data)): ?>
    <section class="breadcrumb-main" <?php if (!empty($breadcrumb_data['background_image'])): ?>style="background-image:url(<?php echo esc_url($breadcrumb_data['background_image']); ?>);" <?php endif; ?>>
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

<!-- GENERAL FAQ SECTION -->
<?php if (!empty($general_faq_data)): ?>
    <section class="faq-main">
        <div class="container">
            <div class="faq-accordian">
                <div class="row align-items-center">
                    <div class="mb-4 pe-lg-4">
                        <!-- Section Title and Headers -->
                        <div class="section-title text-center text-lg-center mb-5">
                            <?php if (!empty($general_faq_data['section_title'])): ?>
                                <h3 class="h-title"><?php echo $general_faq_data['section_title']; ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($general_faq_data['section_subtitle'])): ?>
                                <h4 class="theme"><?php echo $general_faq_data['section_subtitle']; ?></h4>
                            <?php endif; ?>
                            <?php if (!empty($general_faq_data['animated_text_prefix']) || !empty($general_faq_data['animated_text'])): ?>
                                <div class="selector4 justify-content-center" style="display: flex;">
                                    <h2 class="ah-headline mb-0">
                                        <?php if (!empty($general_faq_data['animated_text_prefix'])): ?>
                                            <span><?php echo $general_faq_data['animated_text_prefix']; ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($general_faq_data['animated_text'])): ?>
                                            <span class="ah-words-wrapper white theme">
                                                <b class="is-visible textcap"><?php echo $general_faq_data['animated_text']; ?></b>
                                                <b><?php echo $general_faq_data['animated_text']; ?></b>
                                            </span>
                                        <?php endif; ?>
                                    </h2>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- FAQ Accordion - WITH BLANK LINE PRESERVATION -->
                        <?php if (!empty($general_faq_data['faq_items'])): ?>
                            <div class="accrodion-grp faq-accrodion" data-grp-name="faq-accrodion1">
                                <?php foreach ($general_faq_data['faq_items'] as $faq): ?>
                                    <div class="accrodion <?php echo $faq['is_active'] ? 'active' : ''; ?>">
                                        <div class="accrodion-title">
                                            <h6><?php echo $faq['question']; ?></h6>
                                        </div>
                                        <div class="accrodion-content" style="display: <?php echo $faq['is_active'] ? 'block' : 'none'; ?>;">
                                            <div class="inner">
                                                <!-- FIXED: Preserves blank lines with CSS white-space -->
                                                <div class="faq-answer">
                                                    <?php echo $faq['answer']; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<style>
    .faq-answer a {
        color: #0066cc;
        text-decoration: underline;
    }

    .faq-answer a:hover {
        color: #004499;
        text-decoration: underline;
    }
</style>
<?php get_footer(); ?>