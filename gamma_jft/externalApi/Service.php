<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi;

use gamma_jft\externalApi\interfaces\JobsDataInterface;
use gamma_jft\externalApi\interfaces\JobSearchAdapterInterface;
use gamma_jft\externalApi\models\Job;
use Exception;
use gamma_jft\helpers\Logger;

class Service implements JobSearchAdapterInterface
{
    private JobSearchAdapterInterface $adapter;


    public function __construct(JobSearchAdapterInterface $adapter)
    {
        $this->adapter = $adapter;
    }

    public function setAdapter(JobSearchAdapterInterface $adapter): void
    {
        $this->adapter = $adapter;
    }

    /**
     * @param array $args
     * @return JobsDataInterface
     * @throws Exception
     */
    public function getJobsData(array $args = []): JobsDataInterface
    {
        try {
            return $this->adapter->getJobsData($args);
        } catch (Exception $e) {
            Logger::write($e->getMessage());

            throw $e;
        }
    }

    /**
     * @param int $id
     * @return Job|null
     * @throws Exception
     */
    public function getJob(int $id): ?Job
    {
        try {
            return $this->adapter->getJob($id);
        } catch (Exception $e) {
            Logger::write($e->getMessage());

            throw $e;
        }

    }
}
