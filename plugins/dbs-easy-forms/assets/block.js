/* Block "DBS Easy Form": pick a form; the editor shows it as it will look. */
(function (wp) {
  if (!wp || !wp.blocks) return;
  var el = wp.element.createElement, data = window.DBSEF_BLOCK || { forms: [] };
  var SSR = wp.serverSideRender, BE = wp.blockEditor, C = wp.components;
  wp.blocks.registerBlockType("dbs-easy-forms/form", {
    apiVersion: 2,
    title: "DBS Easy Form",
    description: "A lead form that sends entries to your CRM.",
    icon: "feedback",
    category: "widgets",
    keywords: ["form", "lead", "contact", "crm"],
    attributes: { formId: { type: "number", default: 0 } },
    edit: function (props) {
      var blockProps = BE.useBlockProps();
      var options = [{ value: 0, label: "— Choose a form —" }].concat(data.forms);
      var picker = el(C.SelectControl, { label: "Form", value: props.attributes.formId, options: options, onChange: function (v) { props.setAttributes({ formId: parseInt(v, 10) || 0 }); } });
      return el("div", blockProps,
        el(BE.InspectorControls, {}, el(C.PanelBody, { title: "Form" }, picker, el("p", {}, el("a", { href: data.new, target: "_blank" }, "Manage forms")))),
        props.attributes.formId
          ? el(SSR, { block: "dbs-easy-forms/form", attributes: props.attributes })
          : el(C.Placeholder, { icon: "feedback", label: "DBS Easy Form", instructions: data.forms.length ? "Choose the form to show." : "No forms yet. Make one in Forms → All forms." }, data.forms.length ? picker : null)
      );
    },
    save: function () { return null; },
  });
})(window.wp);
