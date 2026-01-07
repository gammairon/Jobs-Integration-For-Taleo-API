<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi\converters;

use gamma_jft\externalApi\models\Category;
use gamma_jft\externalApi\models\Job;
use gamma_jft\externalApi\models\Location;
use gamma_jft\helpers\ArrayHelper;
use gamma_jft\helpers\StringHelper;
use Exception;

class TaleoJobConverter
{

    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * @param array $data
     * @return Job
     */
    public function convertJob(array $data): Job
    {
        return new Job([
            'id' => $data['reqId'],
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'applyLink' => $this->buildJobApplyLink($data['reqId']),
            'locations' => $this->mapLocations( [ $data['location'] ] ),
            'categories' => $this->mapCategories( $data['ServiceOffering'] )
        ]);
    }

    /**
     * @param array $jobSearchResults
     * @param array $locationsSearchResults
     * @return array
     * @throws Exception
     */
    public function convertJobs(array $jobSearchResults, array $locationsSearchResults): array
    {
        $filteredJobs = array_filter($jobSearchResults, fn($res) => !$res['requisition']['InternalJobOnly']);
        $locationIndex = ArrayHelper::index($locationsSearchResults, 'id');


        return array_map(function ($result) use ($locationIndex) {
            $requisition = $result['requisition'];

            $requisition['location'] = $locationIndex[$requisition['location']] ?? [];

            return $this->convertJob($requisition);

        }, $filteredJobs);
    }

    public function convertCategories(array $categoriesSearchResults): array
    {
        return $this->mapCategories($categoriesSearchResults);
    }

    public function convertLocations(array $locationsSearchResults): array
    {
        return $this->mapLocations($locationsSearchResults);
    }

    /**
     * @param array $items
     * @return Location[]
     */
    private function mapLocations(array $items): array
    {
        return array_map(function ($location) {
            return new Location([
                'id'    => $location['id'],
                'title' => $location['locationName'],
            ]);
        }, $items);
    }

    /**
     * @param array $items
     * @return Category[]
     */
    private function mapCategories(array $items): array
    {
        return array_map(function ($category) {
            return new Category([
                'id'    => StringHelper::getIdByName($category),
                'title' => $category,
            ]);
        }, $items);
    }

    private function buildJobApplyLink($jobId): string
    {
        $url = $this->config['hostUrl'] ?? '';
        $path = wp_parse_url($url, PHP_URL_PATH) ?: ''; // "/phg02/ats/api/v1"


        $parts = array_values(array_filter(explode('/', trim($path, '/'))));
        // ["phg02", "ats", "api", "v1"]

        $partPath = implode('/', array_slice($parts, 0, 2)); // "phg02/ats"

        return sprintf(
            'https://phg.tbe.taleo.net/%s/careers/v2/applyRequisition?org=%s&cws=%s&rid=%s',
            $partPath,
            urlencode($this->config['orgCode'] ?? ''),
            urlencode($this->config['cws'] ?? ''),
            urlencode((string)$jobId)
        );
    }
}
