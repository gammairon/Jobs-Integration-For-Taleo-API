import { RichText, useBlockProps, BlockControls, AlignmentToolbar } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import './editor.scss';
import { clsx } from "clsx";
import {
    chevronDown,
    Icon
} from "@wordpress/icons";

export const edit = ({ attributes, setAttributes }) => {
    const { title, description, alignment, items } = attributes;
    const blockProps = useBlockProps({
        className: 'alignfull',
    });

    return (
        <section {...blockProps}>
            <BlockControls>
                <AlignmentToolbar
                    value={alignment}
                    onChange={(newAlign) => setAttributes({ alignment: newAlign })}
                />
            </BlockControls>
            <div className={clsx('wgt-top', 'wgt-top-'+alignment)}>
                <RichText
                    value={title}
                    onChange={(newContent) => setAttributes({ title: newContent })}
                    placeholder={__('Title', 'gammairon-jobs-for-taleo')}
                    allowedFormats={['core/bold', 'core/italic']}
                    style={{ textAlign: alignment }}
                />
                <RichText
                    value={description}
                    onChange={(newContent) => setAttributes({ description: newContent })}
                    placeholder={__('Description', 'gammairon-jobs-for-taleo')}
                    allowedFormats={['core/bold', 'core/italic']}
                    style={{ textAlign: alignment }}
                />
            </div>
            <div className="gamma-taleo-jobs-block">
                <div className="wgt-filter-job">
                    <h4>Filter by:</h4>
                    <form id="wgt-filter_job">
                        <div className="wgt-filters">
                            <div className="wgt-select-block">
                                <div className="wgt-select">
                                    <label htmlFor="wgt-job-cat">Job Categories </label>
                                    <select
                                        name="job_cat"
                                        id="wgt-job-cat"
                                        className="wgt-select-job"
                                    >
                                        <option value="all">All</option>
                                        <option value="Chicago">Energy</option>
                                    </select>
                                </div>

                                <div className="wgt-select">
                                    <label htmlFor="wgt-location-job">Location </label>
                                    <select
                                        name="location_job"
                                        id="wgt-location-job"
                                        className="wgt-select-job"
                                    >
                                        <option value="all">All</option>
                                        <option value="Chicago">Chicago</option>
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
                                />
                            </div>
                        </div>
                        <div className="wgt-filter-buttons">
                            <button type="reset" className="wgt-button-job wgt-reset">Reset Filters</button>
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
                    <div className="wgt-job-card wgt-job-table">
                        <div className="wgt-job-title">
                            <h5>
                                <a href="#" target="_blank">Job Title</a>
                            </h5>
                        </div>
                        <div className="wgt-job-location">
                            <p>Location Title</p>
                        </div>
                        <div className="wgt-job-category">
                            <p>Category One</p>
                        </div>
                    </div>
                    <div className="wgt-job-card wgt-job-table">
                        <div className="wgt-job-title">
                            <h5>
                                <a href="#" target="_blank">Job Title</a>
                            </h5>
                        </div>
                        <div className="wgt-job-location">
                            <p>Location Title</p>
                        </div>
                        <div className="wgt-job-category">
                            <p>Category One, Category Two</p>
                        </div>
                    </div>
                    <div className="wgt-job-card wgt-job-table">
                        <div className="wgt-job-title">
                            <h5>
                                <a href="#" target="_blank">Job Title</a>
                            </h5>
                        </div>
                        <div className="wgt-job-location">
                            <p>Location Title</p>
                        </div>
                        <div className="wgt-job-category">
                            <p>Category Two</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    );
};
