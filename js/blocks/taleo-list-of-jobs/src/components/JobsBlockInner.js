import { useState, useMemo, useEffect } from '@wordpress/element';
import {
    useApi
} from "@gamma/wpApi/ApiProvider";
import { FilterService, defaultFilters } from "../utils/FilterService";
import { SortService } from "../utils/SortService"

import { Skeleton } from "./Skeleton";
import { Filter } from "./Filter";
import { TableHead } from "./TableHead";
import { TableRow } from "./TableRow";
import { LoadMoreButton } from "./LoadMoreButton";

export function JobsBlockInner() {


    const [jobsData, setJobsData] = useState({
        jobs: [],
        jobCategories: [],
        jobLocations: []
    });

    const [loaded, setLoaded] = useState(true);

    // PerPage Items
    const PAGE_SIZE = 10;
    const [visibleCount, setVisibleCount] = useState(PAGE_SIZE);

    // Filter, Sort, API
    const [filters, setFilters] = useState( defaultFilters );

    const [sort, setSort] = useState({ field: null, direction: "asc" });

    const api = useApi();

    //Fetch jobs
    useEffect(() => {

        const fetchJobsData = async () => {
            try {
                const response = await api.get('/get-jobs-data');

                setJobsData(response.jobsData);

                //For test
                /*setJobsData({
                    jobs: [
                        { id: 1, title: "Frontend Dev1", link: '/link', locations: [{ id: 100, title: "Remote" }], categories: [{ id: 10, title: "IT" }] },
                        { id: 2, title: "Frontend Dev2", link: '/link', locations: [{ id: 100, title: "Remote" }], categories: [{ id: 10, title: "IT" }] },
                        { id: 3, title: "Frontend Dev3", link: '/link', locations: [{ id: 100, title: "Remote" }], categories: [{ id: 10, title: "IT" }] },
                        { id: 4, title: "Frontend Dev4", link: '/link', locations: [{ id: 100, title: "Remote" }], categories: [{ id: 10, title: "IT" }] },
                        { id: 5, title: "Frontend Dev5", link: '/link', locations: [{ id: 100, title: "Remote" }], categories: [{ id: 10, title: "IT" }] },
                        { id: 6, title: "Frontend Dev6", link: '/link', locations: [{ id: 100, title: "Remote" }], categories: [{ id: 10, title: "IT" }] },
                        { id: 7, title: "Frontend Dev7", link: '/link', locations: [{ id: 100, title: "Remote" }], categories: [{ id: 10, title: "IT" }] },
                        { id: 8, title: "Frontend Dev8", link: '/link', locations: [{ id: 100, title: "Remote" }], categories: [{ id: 10, title: "IT" }] },
                    ],
                    jobCategories: [{ id: 10, title: "IT" }],
                    jobLocations: [{ id: 100, title: "Remote" }]
                });*/

            } catch (e) {
                //console.error(e)
            }finally {
                setLoaded(false);
            }
        }

        fetchJobsData();

    }, [api]);


    //Filter and Sort Jobs
    const filteredJobs = useMemo(() => {

        return FilterService.applyFilters(jobsData.jobs, filters);

    }, [filters, jobsData.jobs]);


    //Slice
    const isDefaultFilters = useMemo(
        () => FilterService.isDefaultFilters(filters),
        [filters]
    );

    const resultJobs = isDefaultFilters ? filteredJobs.slice(0, visibleCount) : filteredJobs;

    const visibleJobs = SortService.applySort(resultJobs, sort);

    //Load More Button
    const isVisibleButton = isDefaultFilters && visibleCount < filteredJobs.length;
    const loadMore = () => {
        setSort({ field: null, direction: "asc" })
        setVisibleCount((prev) => prev + PAGE_SIZE)
    }
    //=======

    if (loaded) {
        return <Skeleton />
    }

    return (
        <>
            <Filter locations={jobsData.jobLocations} categories={jobsData.jobCategories} filters={filters} setFilters={setFilters} />
            <div className="wgt-job-cards">
                <TableHead sort={sort} setSort={setSort} />
                {visibleJobs.map((job) => (
                    <TableRow job={job} key={job.id} />
                ))}

                <LoadMoreButton visible={isVisibleButton} onClick={loadMore}  />

                {visibleJobs.length === 0 && <p>No jobs found.</p>}
            </div>
        </>
    );
}
