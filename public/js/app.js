// The page calls only OUR endpoint; the endpoint calls the public API.
$(function () {
    function showError(message) {
        $('#result, #next').addClass('d-none');
        $('#error').text(message).removeClass('d-none');
    }

    function show(data) {
        $('#error').addClass('d-none');
        $('#title').text(data.country + ' ' + data.year + ' (' + data.count + ' holidays)');

        // .text() instead of .html(), so text from the API can never run as HTML
        $('#rows').empty().append(data.holidays.map(function (h) {
            return $('<tr>').append(
                $('<td class="text-nowrap">').text(h.date).append($('<div class="small text-secondary">').text(h.day)),
                $('<td>').text(h.localName).append($('<div class="small text-secondary">').text(h.name)),
                $('<td>').text(h.nationwide ? 'Whole country' : 'Some regions')
            );
        }));
        $('#result').removeClass('d-none');

        $('#next').toggleClass('d-none', !data.next);
        if (data.next) {
            $('#next').text('Next holiday: ' + data.next.localName + ', ' + data.next.day + ' ' + data.next.date);
        }
    }

    function load() {
        $('#search button').prop('disabled', true);
        $.ajax({
            url: 'api/holidays.php',
            data: { country: $('#country').val(), year: $('#year').val() },
            dataType: 'json'
        })
            .done(show)
            .fail(function (xhr) {
                showError((xhr.responseJSON && xhr.responseJSON.error) || 'Something went wrong. Please try again.');
            })
            .always(function () {
                $('#search button').prop('disabled', false);
            });
    }

    $('#year').val(new Date().getFullYear());
    $('#search').on('submit', function (event) {
        event.preventDefault();
        load();
    });
    load();
});
