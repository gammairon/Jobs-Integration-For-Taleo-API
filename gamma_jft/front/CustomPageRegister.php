<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 22.09.2025
 */

namespace gamma_jft\front;

class CustomPageRegister
{
    public function __construct() {

        add_action('init', [__CLASS__, 'doRewrite']);
        add_action('template_redirect', [$this, 'renderJobPage']);

        add_filter('query_vars', [$this, 'addQueryVars']);

    }


    public static function doRewrite(): void
    {

        // /gt-jobs/{jobId}
        add_rewrite_rule(
            '^gt-jobs/([^/]*)/?$',
            'index.php?gtJobId=$matches[1]',
            'top'
        );
    }

    public function addQueryVars(array $vars): array
    {
        $vars[] = 'gtJobId';

        return $vars;
    }


    public function renderJobPage(): void
    {
        $gtJobId = get_query_var('gtJobId');

        if (empty($gtJobId))
            return;

        PageTemplateLoader::loadJobPage($gtJobId);
    }


}
