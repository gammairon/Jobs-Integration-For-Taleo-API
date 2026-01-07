import {
    chevronDown,
    Icon
} from "@wordpress/icons";

export function Skeleton({rows = 5}) {
    return(
        <>
            <div className="wgt-filter-job">
                <h4>Filter by:</h4>
                <form id="wgt-filter_job" onSubmit={(e) => e.preventDefault()}>
                    <div className="wgt-filters">
                        <div className="wgt-select-block">
                            <div className="wgt-select">
                                <label htmlFor="wgt-job-cat">Job Categories </label>
                                <div className="wgt-skeleton-box" style={{ margin: 0 }}></div>
                            </div>

                            <div className="wgt-select">
                                <label htmlFor="wgt-location-job">Location </label>
                                <div className="wgt-skeleton-box" style={{ margin: 0 }}></div>
                            </div>
                        </div>

                        <div className="wgt-input">
                            <label htmlFor="wgt-keywords">Description Keywords </label>
                            <div className="wgt-skeleton-box" style={{ margin: 0 }}></div>
                        </div>
                    </div>
                </form>
            </div>
            <div className="wgt-job-cards">
                <div className="wgt-job-sorting wgt-job-table">
                    <div className="wgt-job-title wgt-sort-item">
                    <span>
                        <span>Title</span>
                        <Icon icon={chevronDown} size={30} />
                    </span>
                    </div>
                    <div className="wgt-job-location wgt-sort-item">
                    <span>
                        <span>Location</span>
                        <Icon icon={chevronDown} size={30} />
                    </span>
                    </div>
                    <div className="wgt-job-category wgt-sort-item">
                    <span>
                        <span>Job Categories</span>
                        <Icon icon={chevronDown} size={30} />
                    </span>
                    </div>
                </div>

                {Array.from({ length: rows }).map((_, i) => (
                    <div key={i} className="wgt-job-card wgt-job-table skeleton-row">
                        <div className="wgt-job-title">
                            <div className="wgt-skeleton-box"></div>
                        </div>
                        <div className="wgt-job-location">
                            <div className="wgt-skeleton-box"></div>
                        </div>
                        <div className="wgt-job-category">
                            <div className="wgt-skeleton-box"></div>
                        </div>
                    </div>
                ))}
            </div>
        </>

    );
}
