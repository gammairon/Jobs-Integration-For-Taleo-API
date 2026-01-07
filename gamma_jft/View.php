<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 30.08.2025
 */

namespace gamma_jft;

class View
{

    protected static string $viewPath = GAMMA_JFT_VIEW_PATH;


    public static function render($template, $data = []): void
    {

        global $posts, $post, $wp_did_header, $wp_query, $wp_rewrite, $wpdb, $wp_version, $wp, $id, $comment, $user_ID;

        if(is_array($data))
            extract($data, EXTR_SKIP);

        if ( is_array( $wp_query->query_vars ) )
            extract( $wp_query->query_vars, EXTR_SKIP );

        if ( isset( $s ) )
            $s = esc_attr( $s );




        include self::$viewPath.$template.'.php';
    }


    public static function getRender($template, $data = []): string|bool
    {
        ob_start();
        self::render($template, $data);
        return (ob_get_clean());
    }

}
