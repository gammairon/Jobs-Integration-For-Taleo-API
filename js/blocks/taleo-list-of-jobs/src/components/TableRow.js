
export function TableRow({ job }){
    return (
        <div className="wgt-job-card wgt-job-table">
            <div className="wgt-job-title">
                <h5>
                    <a href={job.link} target="_blank">{job.title}</a>
                </h5>
            </div>
            <div className="wgt-job-location">
                <p>{job.locations.map((c) => c.title).join(", ")}</p>
            </div>
            <div className="wgt-job-category">
                <p>{job.categories.map((c) => c.title).join(", ")}</p>
            </div>
        </div>
    );
}
