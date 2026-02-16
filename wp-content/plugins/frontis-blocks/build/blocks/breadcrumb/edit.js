import { __ } from "@wordpress/i18n";
import {
  useBlockProps,
  InspectorControls,
  BlockControls,
  AlignmentControl,
} from "@wordpress/block-editor";
import {
  PanelBody,
  TextControl,
  FontSizeControl,
  ColorPalette,
} from "@wordpress/components";

export default function Edit({ attributes, setAttributes }) {
  const { alignment, breadcrumbColor, fontSize, separatorText } = attributes;

  //block main container
  const blockProps = useBlockProps({
    style: {
      textAlign: alignment,
      color: breadcrumbColor,
      fontSize: fontSize,
    },
  });

  return (
    <>
      {/* ১. tool alignment */}
      <BlockControls>
        <AlignmentControl
          value={alignment}
          onChange={(nextAlign) => setAttributes({ alignment: nextAlign })}
        />
      </BlockControls>

      {/* sidebar area */}
      <InspectorControls>
        <PanelBody title={__("Appearance Settings", "frontis-blocks")}>
          {/* control the color */}
          <p>{__("Text Color", "frontis-blocks")}</p>
          <ColorPalette
            value={breadcrumbColor}
            onChange={(color) => setAttributes({ breadcrumbColor: color })}
          />

          {/*controll the font size */}
          <FontSizeControl
            value={fontSize}
            onChange={(size) => setAttributes({ fontSize: size })}
          />
        </PanelBody>

        <PanelBody
          title={__("Separator Settings", "frontis-blocks")}
          initialOpen={false}
        >
          {/* text symbol */}
          <TextControl
            label={__("Separator Symbol", "frontis-blocks")}
            value={separatorText}
            onChange={(val) => setAttributes({ separatorText: val })}
            help={__("Example: >, /, -, »", "frontis-blocks")}
          />
        </PanelBody>
      </InspectorControls>

      {/* preview edit */}
      <div {...blockProps}>
        <div className="fb-breadcrumb-preview">
          <span>{__("Home", "frontis-blocks")}</span>
          <span style={{ margin: "0 8px" }}>{separatorText}</span>
          <span>{__("Category", "frontis-blocks")}</span>
          <span style={{ margin: "0 8px" }}>{separatorText}</span>
          <span style={{ fontWeight: "bold" }}>
            {__("Current Post", "frontis-blocks")}
          </span>
        </div>
      </div>
    </>
  );
}
