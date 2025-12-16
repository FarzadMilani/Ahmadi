(function(api) {

    api.sectionConstructor['radiant-adventure-tour-upsell'] = api.Section.extend({
        attachEvents: function() {},
        isContextuallyActive: function() {
            return true;
        }
    });

})(wp.customize);