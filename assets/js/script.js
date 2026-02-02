// assets/js/script.js

$(document).ready(function() {
    
    function setupAutocomplete(inputId, listId, hiddenId) {
        $(inputId).on('input', function() {
            let term = $(this).val();
            if (term.length < 1) {
                $(listId).empty();
                return;
            }

            $.ajax({
                url: 'ajax_search_airports.php',
                method: 'GET',
                data: { term: term },
                dataType: 'json',
                success: function(data) {
                    let list = $(listId);
                    list.empty();
                    
                    if (data.length > 0) {
                        data.forEach(function(item) {
                            let displayText = `${item.name} (${item.city})`;
                            let div = $('<div>').text(displayText);
                            div.on('click', function() {
                                $(inputId).val(displayText);
                                $(hiddenId).val(item.id);
                                list.empty();
                            });
                            list.append(div);
                        });
                    }
                }
            });
        });

        // Close list when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.form-group').length) {
                $(listId).empty();
            }
        });
    }

    setupAutocomplete('#source_input', '#source_list', '#source_id');
    setupAutocomplete('#dest_input', '#dest_list', '#dest_id');

});
