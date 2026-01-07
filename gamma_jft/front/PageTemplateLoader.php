<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 22.09.2025
 */

namespace gamma_jft\front;

use gamma_jft\externalApi\ServiceFactory;
use gamma_jft\View;
use Throwable;

class PageTemplateLoader
{

    /**
     * Loads a job posting page by ID.
     *
     * @param mixed $jobId
     * @return void
     */
    public static function loadJobPage(mixed $jobId): void
    {

        $jobId = (int) esc_attr($jobId);

        try {
            $job = ServiceFactory::createTaleoService()->getJob($jobId);

            if ($job === null) {
                self::redirect404();
                return;
            }

        } catch (Throwable $e) {
            self::redirect404();
            return;
        }

        //Looking for a template in the theme
        $themeTemplate = locate_template([
            'gtaleo-job-template.php',
            'page-templates/gtaleo-job-template.php'
        ]);

        //Load theme template
        if ('' !== $themeTemplate) {
            load_template($themeTemplate, true, ['job' => $job]);
            exit;
        }

        // Fallback to internal render
        View::render('job-page-template', ['job' => $job]);
        exit;

    }

    /**
     * @return void
     */
    public static function redirect404(): void
    {
        global $wp_query;

        if (isset($wp_query)) {
            $wp_query->set_404();
        }

        status_header(404);
        nocache_headers();
        get_template_part('404');
        exit;
    }
}
