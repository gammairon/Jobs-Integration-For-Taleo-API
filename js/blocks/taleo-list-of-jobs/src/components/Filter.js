import { defaultFilters } from "../utils/FilterService";

export function Filter({ locations, categories, filters, setFilters }){

    const handleFilterChange = (e) => {
        const { name, value } = e.target;
        setFilters((prev) => ({ ...prev, [name]: value }));
    };

    return (
        <div className="wgt-filter-job">
            <h4>Filter by:</h4>
            <form id="wgt-filter_job" onSubmit={(e) => e.preventDefault()}>
                <div className="wgt-filters">
                    <div className="wgt-select-block">
                        <div className="wgt-select">
                            <label htmlFor="wgt-job-cat">Job Categories </label>
                            <select
                                name="job_cat"
                                id="wgt-job-cat"
                                className="wgt-select-job"
                                value={filters.job_cat}
                                onChange={handleFilterChange}
                            >
                                <option value="all">All</option>
                                {categories.map((cat) => (
                                    <option key={cat.id} value={cat.id}>
                                        {cat.title}
                                    </option>
                                ))}
                            </select>
                        </div>

                        <div className="wgt-select">
                            <label htmlFor="wgt-location-job">Location </label>
                            <select
                                name="location_job"
                                id="wgt-location-job"
                                className="wgt-select-job"
                                value={filters.location_job}
                                onChange={handleFilterChange}
                            >
                                <option value="all">All</option>
                                {locations.map((loc) => (
                                    <option key={loc.id} value={loc.id}>
                                        {loc.title}
                                    </option>
                                ))}
                            </select>
                        </div>
                    </div>

                    <div className="wgt-input">
                        <label htmlFor="wgt-keywords">Description Keywords </label>
                        <input
                            name="keywords"
                            id="wgt-keywords"
                            className="wgt-input"
                            placeholder="Search  by Keyword"
                            value={filters.keywords}
                            onChange={handleFilterChange}
                        />
                    </div>
                </div>
                <div className="wgt-filter-buttons">
                    <button
                        type="reset"
                        className="wgt-button-job wgt-reset"
                        onClick={() => setFilters(defaultFilters)}
                    >
                        Reset Filters
                    </button>
                </div>
            </form>
        </div>
    );
}
