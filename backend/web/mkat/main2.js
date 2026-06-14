document.slideout = new Slideout({
    'panel': document.getElementById('panel'),
    'menu': document.getElementById('menu'),
    'padding': 300,
    'tolerance': 70,
    'touch': false,
    'side': 'left'
});

document.menuOpeners = document.getElementsByClassName('filters-open');

for (var i = 0; i < document.menuOpeners.length; i++) {
    document.menuOpeners[i].addEventListener('click', function (event) {
        document.slideout.toggle();
    });
}

const mobileScreen = window.matchMedia("(max-width: 990px )");
$(document).ready(function () {

    $('#menu').show();

    $(".dashboard-nav-dropdown-toggle").click(function () {
        $(this).closest(".dashboard-nav-dropdown")
            .toggleClass("show")
            .find(".dashboard-nav-dropdown")
            .removeClass("show");
        $(this).parent()
            .siblings()
            .removeClass("show");
    });
    $(".menu-toggle").click(function () {
        if (mobileScreen.matches) {
            $(".dashboard-nav").toggleClass("mobile-show");
        } else {
            $(".dashboard").toggleClass("dashboard-compact");
        }
    });

});


console.log($( ".filepond" ));


if ( $( ".filepond" ).length ) {


    FilePond.registerPlugin(FilePondPluginImagePreview);
    FilePond.registerPlugin(FilePondPluginFileValidateType);
    FilePond.registerPlugin(FilePondPluginFileValidateSize);

    alert(1224);

}
