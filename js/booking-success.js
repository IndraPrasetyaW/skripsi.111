document.addEventListener('DOMContentLoaded', function () {
    const header = document.getElementById('header');
    const main = document.querySelector('main');

    if (header && main) {
        const headerHeight = header.offsetHeight;

        // set tinggi main = layar - header
        main.style.height = (window.innerHeight - headerHeight) + 'px';
        main.style.minHeight = 'auto'; // reset min-height

        // padding top = headerHeight supaya card turun
        main.style.paddingTop = headerHeight + 'px';
    }
});
