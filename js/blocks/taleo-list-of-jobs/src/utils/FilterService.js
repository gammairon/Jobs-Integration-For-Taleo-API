
export class FilterService {

    static defaultFilters = {
        job_cat: "all",
        location_job: "all",
        keywords: "",
    }
    /**
     * @param {Array} jobs - list jobs
     * @param {Object} filters - filters { job_cat, location_job, keywords }
     * @returns {Array}
     */
    static applyFilters(jobs, filters) {

        let result = [...jobs];

        // Filter by category
        result = this.#filterByCategory(result, filters.job_cat)

        // Filter by location
        result = this.#filterByLocation(result, filters.location_job)

        // Filter by keywords
        result = this.#filterByKeywords(result, filters.keywords);

        return result;
    }

    static isDefaultFilters(filters){
        return (
            filters.job_cat === this.defaultFilters.job_cat &&
            filters.location_job === defaultFilters.location_job &&
            filters.keywords.trim() === defaultFilters.keywords
        );
    }

    // === Privat methods ===
    static #filterByCategory(jobs, jobCat) {

        if (jobCat && jobCat !== "all") {
            return jobs.filter((job) =>
                job.categories?.some((cat) =>
                    cat.id.toString() === jobCat.toString()
                )
            );
        }

        return jobs;
    }

    static #filterByLocation(jobs, locationId) {
        if (locationId && locationId !== "all") {
            return jobs.filter((job) =>
                job.locations?.some((loc) =>
                    loc.id.toString() === locationId.toString()
                )
            );
        }

        return jobs;
    }

    static #filterByKeywords(jobs, keywords) {
        if (keywords && keywords.trim() !== "") {
            const kw = keywords.toLowerCase();
            return jobs.filter((job) =>
                job.title.toLowerCase().includes(kw)
            );
        }
        return jobs;
    }
}

export const defaultFilters = FilterService.defaultFilters;
