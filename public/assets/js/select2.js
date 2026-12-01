(function () {
    "use strict"

    /* templating */
    function formatState(state) {
        if (!state.id) {
            return state.text;
        }
        var baseUrl = "../assets/images/faces/select2";
        var $state = $(
            '<span><img src="' + baseUrl + '/' + state.element.value.toLowerCase() + '.jpg" class="img-flag" /> ' + state.text + '</span>'
        );
        return $state;
    };

    /* with images */
    function selectClient(client) {
        if (!client.id) { return client.text; }
        var $client = $(
            '<span><img src="../assets/images/faces/select2/' + client.element.value.toLowerCase() + '.jpg" /> '
            + client.text + '</span>'
        );
        return $client;
    };

    /*  for rtl */
    document.querySelector("#switcher-rtl").addEventListener("click",()=>{
        $('.js-example-basic-single').select2();
        $(".js-example-placeholder-single").select2({
            placeholder: "Select a state",
            allowClear: true,
            dir: "rtl"
        });

        /* templating */
        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            var baseUrl = "../assets/images/faces/select2";
            var $state = $(
                '<span><img src="' + baseUrl + '/' + state.element.value.toLowerCase() + '.jpg" class="img-flag" /> ' + state.text + '</span>'
            );
            return $state;
        };


        /* with images */
        function selectClient(client) {
            if (!client.id) { return client.text; }
            var $client = $(
                '<span><img src="../assets/images/faces/select2/' + client.element.value.toLowerCase() + '.jpg" /> '
                + client.text + '</span>'
            );
            return $client;
        };

        
    })

})();