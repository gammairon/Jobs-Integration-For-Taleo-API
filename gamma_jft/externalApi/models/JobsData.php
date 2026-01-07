<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi\models;

use gamma_jft\externalApi\collections\CategoryCollection;
use gamma_jft\externalApi\collections\JobCollection;
use gamma_jft\externalApi\collections\LocationCollection;
use gamma_jft\externalApi\interfaces\JobsDataInterface;

class JobsData implements JobsDataInterface
{
    private JobCollection $jobs;

    private CategoryCollection $jobCategories;

    private LocationCollection $jobLocations;

    public function setJobs(array $jobs): void
    {
        $this->jobs = new JobCollection($jobs);
    }

    public function setJobCategories(array $jobCategories): void
    {
        $this->jobCategories = new CategoryCollection($jobCategories);
    }

    public function setJobLocations(array $jobLocations): void
    {
        $this->jobLocations = new LocationCollection($jobLocations);
    }

    public function getJobs(): JobCollection
    {
        return $this->jobs;
    }

    public function getJobCategories(): CategoryCollection
    {
        return $this->jobCategories;
    }

    public function getJobLocations(): LocationCollection
    {
        return $this->jobLocations;
    }

    public function jsonSerialize(): array
    {
        return [
            'jobs' => $this->getJobs()->all(),
            'jobCategories' => $this->getJobCategories()->all(),
            'jobLocations' => $this->getJobLocations()->all(),
        ];
    }
}
