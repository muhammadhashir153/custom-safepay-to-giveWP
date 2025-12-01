(() => {
  let settings = {};

  function OffsiteExampleGatewayFields() {
    return window.wp.element.createElement(
      "div",
      {
        className: 'example-offsite-help-text'
      },
      window.wp.element.createElement(
        "p",
        {
          style: {marginBottom: 0}
        },
        settings.message,
      )
    );
  }

  /**
   * front-end gateway object.
   */
  const OffsiteExampleGateway = {
    id: "wp_cs_sp_gwp_safepay",
    initialize() {
      settings = this.settings
    },
    Fields() {
      return window.wp.element.createElement(OffsiteExampleGatewayFields);
    },
  };

  /**
   * The final step is to register the front-end gateway with GiveWP.
   */
  window.givewp.gateways.register(OffsiteExampleGateway);
})();