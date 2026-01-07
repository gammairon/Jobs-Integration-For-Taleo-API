<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 31.08.2025
 */

namespace gamma_jft\gutenberg;

use DirectoryIterator;
use gamma_jft\gutenberg\factory\BlockTemplateFactory;
use RuntimeException;

class BlockRegister
{
    public function __construct()
    {
        add_action('init', [$this, 'registerBlocks'] );

    }


    public function registerBlocks(): void
    {

        foreach (new DirectoryIterator(GAMMA_JFT_BLOCKS_PATH) as $fileInfo) {

            if ($fileInfo->isDot() || !$fileInfo->isDir()) {
                continue;
            }

            $block_json = $fileInfo->getPathname() . '/block.json';

            if (file_exists($block_json)) {
                register_block_type($fileInfo->getPathname());
            }
        }

    }

}
