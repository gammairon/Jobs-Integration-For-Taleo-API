

export function LoadMoreButton({visible = true, onClick}){


    if (!visible)
        return null;

    return (
        <div className="wgt-load-more">
            <button
                onClick={onClick}
            >
                Load More
            </button>
        </div>
    );
}
