require(['jquery'], function ($) {
    $.getJSON('/rest/V1/directory/countries', function (data) {
        $.each(data, function (i, country) {
            $('#country').append(
                $('<option>', {
                    value: country.full_name_locale,
                    text: country.full_name_locale
                })
            );
        });
    });

    $('#country').on('change', function () {
        let country = $(this).val();
        $('#city').html('<option>Loading...</option>');

        $.ajax({
            url: 'https://countriesnow.space/api/v0.1/countries/cities',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ country: country }),
            success: function (res) {
                $('#city').empty().append('<option>Select City</option>');
                res.data.forEach(function (city) {
                    $('#city').append('<option>' + city + '</option>');
                });
            }
        });
    });
});
