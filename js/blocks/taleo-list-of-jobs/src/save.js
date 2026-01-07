import {
    RichText,
    useBlockProps
} from '@wordpress/block-editor';
import { clsx } from "clsx";

export const save = ({ attributes }) => {
    const { title, description, alignment } = attributes;

    const blockProps = useBlockProps.save({
        className: 'alignfull',
    });

    return (
        <section {...blockProps}>
            <div className={clsx('wgt-top', 'wgt-top-'+alignment)}>
                {title && <RichText.Content
                    tagName="h3"
                    className="wgt-title"
                    value={ title }
                    style={{ textAlign: alignment }}
                />}

                {description && <RichText.Content
                    tagName="div"
                    className="wgt-description"
                    value={ description }
                    style={{ textAlign: alignment }}
                />}

            </div>

            <div className="gamma-taleo-jobs-block">

            </div>

        </section>
    );
};
