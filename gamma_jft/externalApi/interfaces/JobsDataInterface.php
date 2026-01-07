<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi\interfaces;

use gamma_jft\externalApi\collections\CategoryCollection;
use gamma_jft\externalApi\collections\JobCollection;
use gamma_jft\externalApi\collections\LocationCollection;
use JsonSerializable;

interface JobsDataInterface extends JsonSerializable
{

    public function getJobs(): JobCollection;

    public function getJobCategories(): CategoryCollection;

    public function getJobLocations(): LocationCollection;

    public function jsonSerialize();
}
