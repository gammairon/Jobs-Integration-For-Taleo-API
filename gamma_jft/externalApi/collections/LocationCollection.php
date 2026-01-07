<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 18.09.2025
 */

namespace gamma_jft\externalApi\collections;

use gamma_jft\externalApi\models\Location;

class LocationCollection extends BaseCollection
{
    protected function getClassType(): string
    {
        return Location::class;
    }
}
