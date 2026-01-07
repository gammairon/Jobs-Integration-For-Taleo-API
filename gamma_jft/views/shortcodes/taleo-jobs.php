<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 30.09.2025
 */
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * @var string $title
 * @var string $description
 */

?>
<section class="wp-block-jobs-integration-for-taleo-api-taleo-list-of-jobs alignfull">
    <div class="wgt-top wgt-top-center sc-taleo-jobs">
        <?php if (!empty($title)): ?>
            <h3 class="wgt-title"><?php echo esc_html($title) ?></h3>
        <?php endif; ?>

        <?php if (!empty($description)): ?>
            <div class="wgt-description"><?php echo wp_kses_post($description) ?></div>
        <?php endif; ?>
    </div>

    <div class="gamma-taleo-jobs-block">

    </div>

</section>
