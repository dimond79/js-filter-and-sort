// Track selected sort (default = name_asc or whatever you want)
let selectedSort = $('#sort_by .dropdown-item.active').data('sort') || 'asc';

$('#country').on('change', function () {
    var country_id = $(this).val();
    // console.log("Selected country:", country_id);
    if (country_id) {
        $('#university').prop('disabled', false).empty().append('<option value="">Select University</option>');
        $('#degree, #intake, #course, #tuition_fee').prop('disabled', true).val('');

        $.get('/get-universities/' + country_id, function (data) {
            $.each(data, function (_, value) {
                $('#university').append('<option value="' + value.id + '">' + value.name + '</option>');
            });
        });
    } else {
        $('#university, #degree, #intake, #course, #tuition_fee').prop('disabled', true).val('');
    }
    // $.get('/get-universities/' + country_id, function (data) {
    //     $('#university').empty().append('<option value="">Select University</option>');
    //     $.each(data, function (key, value) {
    //         $('#university').append('<option value="' + value.id + '">' + value.name + '</option>');
    //     });
    // });
});

$('#university').on('change', function () {
    var university_id = $(this).val();
    if (university_id) {
        $('#degree').prop('disabled', false).empty().append('<option value="">Select Degree</option>');
        $('#intake, #course').prop('disabled', true).val('');

        $.get('/get-degree/' + university_id, function (data) {
            $.each(data, function (_, value) {
                $('#degree').append('<option value="' + value.degree + '">' + value.degree + '</option>');
            });
        });
    } else {
        $('#degree, #intake, #course, #tuition_fee').prop('disabled', true).val('');
    }
    // $.get('/get-degree/' + university_id, function (data) {
    //     $('#degree').empty().append('<option value="">Select Degree</option>');
    //     $.each(data, function (key, value) {
    //         $('#degree').append('<option value="' + value.degree + '">' + value.degree + '</option>');
    //         // console.log(value.degree);

    //     });
    // });
    // }
});

$('#degree').on('change', function () {
    var university_id = $('#university').val();
    var degree = $(this).val();
    // console.log(degree);

    if (degree) {

        $('#intake').prop('disabled', false).empty().append('<option value="">Select Intake</option>');
        $('#course').prop('disabled', true).val('');

        $.get('/get-intakes', { university_id: university_id, degree: degree }, function (data) {
            $.each(data, function (_, value) {
                $('#intake').append('<option value="' + value + '">' + value + '</option>');
            });
        });
    } else {
        $('#intake, #course').prop('disabled', true).val('');
    }
    //     $.get('/get-intakes', { university_id: university_id, degree: degree }, function (data) {
    //         $('#intake').empty().append('<option value="">Select intake</option>');
    //         $.each(data, function (key, value) {
    //             $('#intake').append('<option value="' + value + '">' + value + '</option>');
    //         });
    //     });
    // }
});

$('#intake').on('change', function () {
    var university_id = $('#university').val();
    var degree = $('#degree').val();
    var intake = $(this).val();
    console.log(intake);

    if (degree) {

        $('#course').prop('disabled', false).empty().append('<option value="">Select Courses</option>');

        $.get('/get-courses', { university_id: university_id, degree: degree, intake: intake }, function (data) {
            $.each(data, function (_, value) {
                $('#course').append('<option value="' + value.id + '">' + value.title + '</option>');
            });
        });
    } else {
        $('#course').prop('disabled', true).val('');
    }
    //     $.get('/get-courses', { university_id: university_id, degree: degree, intake: intake }, function (data) {
    //         $('#course').empty().append('<option value="">Select Courses</option>');
    //         $.each(data, function (key, value) {
    //             $('#course').append('<option value="' + value.id + '">' + value.title + '</option>');
    //         });
    //     });
    // }
});

$('#university').on('change', function () {
    var university_id = $(this).val();
    if (university_id) {
        // Enable tuition fee dropdown
        $('#tuition_fee').prop('disabled', false).empty().append('<option value="">Select Tuition Fee Range</option>');

        // Append all options safely
        const tuitionOptions = [
            { value: '0-5000', text: 'Below $5000' },
            { value: '5000-10000', text: '$5000 - $10000' },
            { value: '10000-20000', text: '$10000 - $20000' },
            { value: '20000+', text: 'Above $20000' }
        ];

        tuitionOptions.forEach(function (opt) {
            $('#tuition_fee').append('<option value="' + opt.value + '">' + opt.text + '</option>');
        });
    } else {
        // If no university selected, disable tuition fee
        $('#tuition_fee').prop('disabled', true).empty().append('<option value="">Select Tuition Fee Range</option>');
    }
});


$('#tuition_fee').on('change', function () {
    fetchResults(1); // just refetch with new tuition fee
});

$('#country, #university, #course, #degree, #intake').on('change', function () {
    fetchResults(1);
});


// Handle dropdown click
$(document).on('click', '#sort_by .dropdown-item', function (e) {
    e.preventDefault();

    // Remove active from all and add to clicked
    $('#sort_by .dropdown-item').removeClass('active');
    $(this).addClass('active');

    // Update button text
    // Update button text safely
    const sortText = $(this).text();
    const button = $('#sortDropdown');

    if (button.length) {
        button.html('<i class="bi bi-filter"></i> Sort by: ' + sortText);
    }


    // Save selected sort value
    selectedSort = $(this).data('sort');
    // console.log("Selected sort:", selectedSort);

    // Refetch results with sorting
    fetchResults(1);
});

$(document).on('click', '.pagination a', function (e) {
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchResults(page);
});

//to show the result of search


function fetchResults(page = 1) {
    let data = {
        country: $('#country').val(),
        university: $('#university').val(),
        course: $('#course').val(),
        degree: $('#degree').val(),
        intake: $('#intake').val(),
        sort: selectedSort,
        page: page // 🔑 add page param
    };

    // Handle tuition fee only if selected
    let selected = $('#tuition_fee').val();
    if (selected) {
        let min_fee = 0, max_fee = null;

        if (selected.includes("-")) {
            let parts = selected.split("-");
            min_fee = parseInt(parts[0]);
            max_fee = parseInt(parts[1]);
        } else if (selected.includes("+")) {
            min_fee = parseInt(selected);
            max_fee = null;
        }

        data.min_fee = min_fee;
        data.max_fee = max_fee;
    }
    // console.log("Sending data:", data);
    console.log("Sending data:", JSON.stringify(data));


    $.get('/filter', data, function (html) {
        $('#results').html(html);
    });


}









// function fetchResults() {
//     let data = {
//         country: $('#country').val(),
//         university: $('#university').val(),
//         course: $('#course').val(),
//         degree: $('#degree').val(),
//         intake: $('#intake').val(),
//         sort: selectedSort
//     };

//     // Handle tuition fee only if selected
//     let selected = $('#tuition_fee').val();
//     if (selected) {
//         let min_fee = 0, max_fee = null;

//         if (selected.includes("-")) {
//             let parts = selected.split("-");
//             min_fee = parseInt(parts[0]);
//             max_fee = parseInt(parts[1]);
//         } else if (selected.includes("+")) {
//             min_fee = parseInt(selected); // e.g., "20000+"
//             max_fee = null; // no upper limit
//         }

//         data.min_fee = min_fee;
//         data.max_fee = max_fee;
//     }

//     $.get('/filter', data, function (data) {
//         $('#results').html(data); // replace right side dynamically
//     });
// }


// function fetchResults() {
//     $.get('/filter', {
//         country: $('#country').val(),
//         university: $('#university').val(),
//         course: $('#course').val(),
//         degree: $('#degree').val(),
//         intake: $('#intake').val(),
//         sort: selectedSort
//     }, function (data) {
//         $('#results').html(data); // replace right side dynamically

//     });
// }


// // Handle pagination link clicks
// $(document).on('click', '.pagination a', function (e) {
//     e.preventDefault();
//     let page = $(this).attr('href').split('page=')[1];
//     fetchResults(page);
// });

// Handle click on pagination links for courses
// $(document).on('click', '#course-list .pagination a', function (e) {
//     e.preventDefault();
//     var url = $(this).attr('href');

//     // Get current filter values
//     var data = {
//         country: $('#country').val(),
//         university: $('#university').val(),
//         course: $('#course').val(),
//         degree: $('#degree').val(),
//         intake: $('#intake').val()
//     };

//     $.get(url, data, function (res) {
//         $('#results').html(res); // replace results dynamically
//     });
// });




//to clear input fields
function clearFields() {
    let selects = document.querySelectorAll('select');

    selects.forEach(select => {
        select.selectedIndex = 0; // Reset to first option
    });
}

