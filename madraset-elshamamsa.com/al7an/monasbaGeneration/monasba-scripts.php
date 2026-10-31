<?php require $_SERVER['DOCUMENT_ROOT'] . "/common/script-includes.php"; ?>
<script src="https://madraset-elshamamsa.com/js/validate-forms.js"></script>

<script src="/js/search-engine.js?v=2"></script>

<!-- MDBootstrap Datatables  -->
<script src="http://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>

<script>
    var table;

    $(document).ready(function () {
        table = $('#articleTable').DataTable({
            "language": {
                "info": "إظهار _START_ إلى _END_ من _TOTAL_ لحن",
                "infoEmpty": "",
                "infoFiltered": "(متفلترين من _MAX_ لحن)",
                "lengthMenu": " _MENU_ لحن",
                "zeroRecords": "مافيش لحن باللي انت بتدوّر عليه",
                "search": "_INPUT_",
                "searchPlaceholder": "بتدوّر على إيه؟",
                "paginate": {
                    "previous": "السابق",
                    "next": "التالي"
                }
            },
            "ordering": false,
            autoFill: true,
            "lengthChange": false
        });

        $('#articleTable_wrapper .dataTables_filter').find('input').each(function () {
            $('input[type="search"]').on('input', scrollToDiv);
        });

        $('.dataTables_filter input').off().on('input.localSearch search.localSearch', function () {
            var e;
            scrollToDiv(e);
            var value = prepareSearchString($(this).val());
            LocalSearch.searchTable(table, value);
        });

        // Searchbox in navbar: user inputs something
        $('#search-box').on('input', copySearchString);
        // Searchbox of datatable: Keyup
        $('.dataTables_filter input').off().on('input.localSearch search.localSearch', function () {
            triggerSearch();
        });
        // Searchbox of datatable: x

    });

    function copySearchString() {
        $('.dataTables_filter').find('input').each(function () {
            $('input[type="search"]').val($('#search-box').val());
            $('input[type="search"]').focus();
            $('#search-box').val("")
        });
        triggerSearch();
    }

    function searchXClicked(e) {
        triggerSearch();
    }

    function triggerSearch() {
        var e;
        var value;

        $('.dataTables_filter input').each(function () {
            value = $(this).val();
        });

        value = prepareSearchString(value);
        LocalSearch.searchTable(table, value);
        scrollToDiv(e);
    }

    function scrollToDiv(e) {
        $('html, body').animate({
            scrollTop: $(".dataTables_wrapper").offset().top - 100
        }, 'fast');
    }

    $('#articleTable').on('page.dt', function () {
        $('html, body').animate({
            scrollTop: $(".dataTables_wrapper").offset().top
        }, 'fast');
    });

    function searchTable(searchStr) {
        LocalSearch.searchTable(table, searchStr);
        var e;
        scrollToDiv(e);
    }
    // Reload images async
    function ReLoadImages() {
        $('img[data-lazysrc]').each(function () {
            //* set the img src from data-src
            $(this).attr('src', $(this).attr('data-lazysrc'));
        });

        // Reset newBadge visibility to be seen on mobile
        var x = document.getElementById("newBadge");
        if (x != null) {
            x.style.display = "none";
            x.style.display = "inline";
        }
    }

    document.addEventListener('readystatechange', event => {
        if (event.target.readyState === "interactive") { //or at "complete" if you want it to execute in the most last state of window.
            ReLoadImages();
        }
    });

    window.addEventListener('load', (event) => {
        if (<?php echo "'" . $queryParameter . "'"; ?> != "") {
            window.setTimeout(() => {
                searchTable(<?php echo "'" . $queryParameter . "'"; ?>);
            }, 500);
        }
    });
</script>