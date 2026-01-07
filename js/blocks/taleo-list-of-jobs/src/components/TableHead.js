import {
    chevronDown,
    chevronUp,
    Icon
} from "@wordpress/icons";
export function TableHead({sort, setSort}){

    const toggleSort = (field) => {
        setSort((prev) => ({
            field,
            direction: prev.field === field && prev.direction === "asc" ? "desc" : "asc",
        }));
    };

    return (
        <div className="wgt-job-sorting wgt-job-table">
            <div className="wgt-job-title wgt-sort-item" onClick={() => toggleSort("title")}>
                        <span>
                            <span>Title</span>
                            <Icon icon={sort.field === "title" && sort.direction === "desc" ? chevronUp : chevronDown} size={30} />
                        </span>
            </div>
            <div className="wgt-job-location wgt-sort-item" onClick={() => toggleSort("locations")}>
                        <span>
                            <span>Location</span>
                            <Icon icon={sort.field === "locations" && sort.direction === "desc" ? chevronUp : chevronDown} size={30} />
                        </span>
            </div>
            <div className="wgt-job-category wgt-sort-item" onClick={() => toggleSort("categories")}>
                        <span>
                            <span>Categories</span>
                            <Icon icon={sort.field === "categories" && sort.direction === "desc" ? chevronUp : chevronDown} size={30} />
                        </span>
            </div>
        </div>
    );
}
