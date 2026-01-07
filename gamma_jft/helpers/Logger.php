<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 29.08.2025
 */


namespace gamma_jft\helpers;

class Logger
{
    /**
     *
     * @param string $message
     */
    public static function write(string $message): void
    {

        if (!GAMMA_JFT_ENABLE_LOG)
            return;

        $logFile = rtrim(GAMMA_JFT_PATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'log.txt';
        $time = current_time('m/d/Y H:i:s');
        $line = "$time: $message" . PHP_EOL;

        file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    }

}
