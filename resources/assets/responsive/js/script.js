document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.dl-menuwrapper').forEach(function (menu) {
        if (!menu.dlmenu) {
            new DLMenu(menu);
        }
    });
});
