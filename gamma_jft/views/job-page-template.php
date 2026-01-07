<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** @var \gamma_jft\externalApi\models\Job $job */

//CSS For Page
add_action('wp_enqueue_scripts', function (){
    wp_enqueue_style(
        GAMMA_JFT_PLUGIN_NAME . '-job-page-style',
        GAMMA_JFT_URL.'assets/css/job-page.css',
        [],
        GAMMA_JFT_VERSION
    );
});

get_header();

?>

    <div class="gt-job-tpl common">
        <section class="gt-hero-block">
            <div class="gt-container">
                <div class="gt-inner">
                    <?php if ($job->title): ?>
                        <h1>
                            <?php echo esc_html($job->title) ?>
                        </h1>
                    <?php endif; ?>

                    <?php if ($job->categories): ?>
                        <h2><?php echo esc_html(implode(', ',\gamma_jft\helpers\ArrayHelper::getColumn($job->categories, 'title'))); ?></h2>
                    <?php endif; ?>

                    <?php if ($job->locations): ?>
                        <h2><?php echo esc_html(implode(', ',\gamma_jft\helpers\ArrayHelper::getColumn($job->locations, 'title'))); ?></h2>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <section class="gt-job">
            <div class="gt-container">
                <div class="gt-inner">
                    <div class="gt-left-column">
                        <?php if ($job->applyLink): ?>
                            <a href="<?php echo esc_url($job->applyLink); ?>" target="_blank" class="gt-button"><?php esc_attr_e('Apply Now', 'gammairon-jobs-for-taleo'); ?></a>
                        <?php endif; ?>

                    </div>
                    <div class="gt-right-column">
                        <?php if ($job->description): ?>
                            <?php echo wp_kses_post($job->description) ?>
                        <?php endif; ?>

                        <?php if ($job->applyLink): ?>
                            <a href="<?php echo esc_url($job->applyLink); ?>" target="_blank" class="gt-button"><?php esc_attr_e('Apply Now', 'gammairon-jobs-for-taleo'); ?></a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </section>

    </div>

<?php
get_footer();
