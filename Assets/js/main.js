(function () {
    "use strict";

    var treeviewMenu = $('.app-menu');

    // Toggle Sidebar
    $('[data-toggle="sidebar"]').click(function(event) {
        event.preventDefault();
        $('.app').toggleClass('sidenav-toggled');
    });

    // Activate sidebar treeview toggle
    $("[data-toggle='treeview']").click(function(event) {
        event.preventDefault();
        event.stopPropagation();

        // Obtener el elemento padre directo
        var parent = $(this).parent();

        // Alternar únicamente el nivel seleccionado
        parent.toggleClass('is-expanded');
    });

    // Set initial active toggle
    $("[data-toggle='treeview.'].is-expanded").parent().toggleClass('is-expanded');

    // Activate bootstrap tooltips
    $("[data-toggle='tooltip']").tooltip();

})();
