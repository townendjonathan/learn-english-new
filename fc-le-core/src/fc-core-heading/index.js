/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';
import { Fragment } from '@wordpress/element';

function addListBlockClassName(settings, name, parent) {
    //console.log(settings);
    
    if (name !== 'core/heading') {
        return settings;
    }

    return {
        ...settings,
        attributes: {
            ...settings.attributes,
            customPaddingBottom: {
                type: 'number',
                default: 0,
            },
            enableCustomPaddingBottom: {
                type: 'boolean',
                default: false,
            },
        },
    };
}

const withCustomPaddingBottomControl = createHigherOrderComponent((BlockEdit) => {
    return (props) => {
        if (props.name !== 'core/heading') {
            return <BlockEdit {...props} />;
        }

        const { attributes, setAttributes } = props;
        // Add inline style for padding bottom only if enabled
        const style = {
            ...(props.style || {}),
            paddingBottom: attributes.enableCustomPaddingBottom && attributes.customPaddingBottom ? attributes.customPaddingBottom + 'px' : undefined,
        };
        return (
            <Fragment>
                <BlockEdit {...props} style={style} />
                <InspectorControls group="styles">
                    <PanelBody title="Custom Padding Bottom">
                        <wp.components.ToggleControl
                            label="Enable Custom Padding Bottom"
                            checked={!!attributes.enableCustomPaddingBottom}
                            onChange={(val) => setAttributes({ enableCustomPaddingBottom: val })}
                        />
                        {attributes.enableCustomPaddingBottom && (
                            <RangeControl
                                label="Padding Bottom (px)"
                                value={attributes.customPaddingBottom}
                                onChange={(value) => setAttributes({ customPaddingBottom: value })}
                                min={0}
                                max={150}
                            />
                        )}
                    </PanelBody>
                </InspectorControls>
            </Fragment>
        );
    };
}, 'withCustomPaddingBottomControl');

wp.hooks.addFilter(
    'blocks.registerBlockType',
    'my-plugin/class-names/list-block',
    addListBlockClassName
);

wp.hooks.addFilter(
    'editor.BlockEdit',
    'my-plugin/custom-padding-bottom-control',
    withCustomPaddingBottomControl
);

wp.hooks.addFilter(
    'blocks.getSaveContent.extraProps',
    'my-plugin/custom-padding-bottom-save',
    (extraProps, blockType, attributes) => {
        if (blockType.name !== 'core/heading') {
            return extraProps;
        }
        if (attributes.enableCustomPaddingBottom && attributes.customPaddingBottom) {
            return {
                ...extraProps,
                style: {
                    ...(extraProps.style || {}),
                    paddingBottom: attributes.customPaddingBottom + 'px !important',
                },
            };
        }
        return extraProps;
    }
);