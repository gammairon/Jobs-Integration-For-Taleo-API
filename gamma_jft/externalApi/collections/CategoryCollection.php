<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 18.09.2025
 */

namespace gamma_jft\externalApi\collections;

use gamma_jft\externalApi\models\Category;

class CategoryCollection extends BaseCollection
{

    protected function getClassType(): string
    {
        return Category::class;
    }
}
