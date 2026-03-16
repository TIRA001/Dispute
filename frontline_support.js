$(document).ready(function(){



    // =====================
    // 2. Search Input
    // =====================
    $("#search").on("keyup", function(){
        var value = $(this).val().toLowerCase();
        $("table tbody tr").filter(function(){
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // =====================
    // 3. Status Filter
    // =====================
    $("#statusFilter").on("change", function(){
        var selected = $(this).val();
        $("table tbody tr").filter(function(){
            if(selected === ""){
                $(this).show();
            } else {
                var statusText = $(this).find(".status-badge").text();
                $(this).toggle(statusText === selected);
            }
        });
    });

    // =====================
    // 4. Escalation Filter
    // =====================
    $("#escalationFilter").on("change", function(){
        var selected = $(this).val();
        $("table tbody tr").filter(function(){
            if(selected === ""){
                $(this).show();
            } else {
                var escalationText = $(this).find(".escalation-dropdown").val();
                $(this).toggle(escalationText === selected);
            }
        });
    });

    // =====================
    // 5. Instant Badge Color Update
    // =====================
    $(".status-dropdown").on("change", function(){
        var row = $(this).closest("tr");
        var badge = row.find(".status-badge");
        var status = $(this).val();
        badge.text(status);
        badge.attr("class", "status-badge status-"+status.replace(" ","\\ "));
    });

});