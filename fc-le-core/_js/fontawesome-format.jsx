console.log('FontAwesome format script loaded');
const { registerFormatType, applyFormat, insert } = wp.richText;
const { RichTextToolbarButton } = wp.blockEditor;
const { Fragment } = wp.element;

registerFormatType('fc-block/fontawesome', {
    title: 'Font Awesome Icon',
    tagName: 'i',
    className: null,
    edit({ isActive, value, onChange }) {
        const onClick = () => {
            const iconClass = prompt('Enter Font Awesome class (e.g. fa-solid fa-heart):', 'fa-solid fa-star');
            if (iconClass) {
                let newValue = value;
                // Remove selected text if any
                if (value.start !== value.end) {
                    newValue = wp.richText.remove(newValue, value.start, value.end);
                }
                // Insert a zero-width space at the cursor
                newValue = insert(newValue, '\u200B', newValue.start);
                // Apply the icon format to the zero-width space
                newValue = applyFormat(
                    newValue,
                    {
                        type: 'fc-block/fontawesome',
                        attributes: { class: iconClass }
                    },
                    newValue.start,
                    newValue.start + 1
                );
                onChange(newValue);
            }
        };

        return (
            <Fragment>
                <RichTextToolbarButton
                    icon="star-filled"
                    title="Insert Font Awesome Icon"
                    onClick={onClick}
                    isActive={isActive}
                />
            </Fragment>
        );
    },
});