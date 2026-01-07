<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi\interfaces;

use gamma_jft\externalApi\models\Job;

interface JobSearchAdapterInterface
{
    public function getJobsData(array $args = []): JobsDataInterface;
    public function getJob(int $id): ?Job;
}
