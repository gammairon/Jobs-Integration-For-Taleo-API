<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi\adapters;

use gamma_jft\externalApi\converters\TaleoJobConverter;
use gamma_jft\externalApi\httpClients\TaleoHttpClient;
use gamma_jft\externalApi\interfaces\JobsDataInterface;
use gamma_jft\externalApi\interfaces\JobSearchAdapterInterface;
use gamma_jft\externalApi\models\Job;
use gamma_jft\externalApi\models\JobsData;
use gamma_jft\helpers\ArrayHelper;
use Exception;


class TaleoAdapter implements JobSearchAdapterInterface
{

    private TaleoHttpClient $httpClient;

    private TaleoJobConverter $converter;

    public function __construct(TaleoHttpClient $httpClient, TaleoJobConverter $converter)
    {
        $this->httpClient = $httpClient;
        $this->converter = $converter;
    }

    /**
     * @param int $id
     * @return Job|null
     * @throws Exception
     */
    public function getJob(int $id): ?Job
    {
        $args = [
            'start' => 1,
            'limit' => 1,
            'status' => 'Open',
            'cws' => $this->httpClient->getConfigParam('cws'),
            'reqId_from' => $id,
            'reqId_to' => $id
        ];

        $response = $this->httpClient->makeRequest( 'GET', '/object/requisition/search', $args);

        $job = null;

        if (is_array($response['searchResults']) && count($response['searchResults']) === 1) {
            $requisition = $response['searchResults'][0]['requisition'];

            // Getting location details
            $locationResponse = $this->httpClient->makeRequest('GET', $requisition['relationshipUrls']['location']);

            $requisition['location'] = $locationResponse['location'];

            $job = $this->converter->convertJob($requisition);
        }

        return $job;
    }

    /**
     * @param array $args
     * @return JobsDataInterface
     * @throws Exception
     */
    public function getJobsData(array $args = []): JobsDataInterface
    {
        $defaultArgs = [
            'start'  => 1,
            'limit'  => 100,
            'status' => 'Open',
            'cws'    => $this->httpClient->getConfigParam('cws')
        ];

        $args = wp_parse_args($args, $defaultArgs);

        $response = $this->httpClient->makeRequest('GET', '/object/requisition/search', $args);

        $jobsData = new JobsData();

        $jobCategories = $this->getJobCategories($response['searchResults']);

        $jobLocations = $this->getJobLocations($response['searchResults']);

        $jobsData->setJobs($this->converter->convertJobs($response['searchResults'], $jobLocations));

        $jobsData->setJobLocations($this->converter->convertLocations($jobLocations));

        $jobsData->setJobCategories($this->converter->convertCategories($jobCategories));

        return $jobsData;
    }

    /**
     * @param $fieldName
     * @return array
     * @throws Exception
     */
    public function getFieldValues($fieldName): array
    {
        $values = [];

        $response = $this->httpClient->makeRequest('GET','/object/displayfield/REQU/' . $fieldName);

        foreach ($response['displayfield'][$fieldName]['lookupValues'] as $lookupValue) {
            $values[] = $lookupValue['displayName'];
        }

        return $values;
    }

    /**
     * @param $jobSearchResults
     * @return array
     * @throws Exception
     */
    public function getJobLocations($jobSearchResults): array
    {

        $response = $this->httpClient->makeRequest('GET','/object/location');

        $locations = $response ? $response['locations'] : [];

        $locationIds = array_unique(ArrayHelper::getColumn($jobSearchResults, 'requisition.location'), SORT_NUMERIC);

        $locations = array_filter($locations, function ($location) use ($locationIds) {
            return in_array($location['location']['id'], $locationIds);
        });

        return ArrayHelper::getColumn(array_values($locations), 'location');
    }

    /**
     * @param $jobSearchResults
     * @return array
     * @throws Exception
     */
    public function getJobCategories($jobSearchResults): array
    {
        //If we need all categories
        //$jobCategories = $this->getFieldValues('ServiceOffering');
        return ArrayHelper::flattenUniqueSort(ArrayHelper::getColumn($jobSearchResults, 'requisition.ServiceOffering'));
    }
}
