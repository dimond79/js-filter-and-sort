// ----------------------------
// 1️⃣ Fetch Universities by Country
// ----------------------------
// When user selects/deselects country checkboxes
// Delegate checkbox change to fetch results

let selectedSort = $('#sort_by .dropdown-item.active').data('sort') || 'asc';
$(document).on('change', '.country-checkbox, .university-checkbox, .degree-checkbox, .intake-checkbox, .course-checkbox, .tuition-checkbox ', function () {
    fetchResults(1);
});

// Country → University
$(document).on('change', '.country-checkbox', function () {
    let selectedCountries = $('.country-checkbox:checked').map(function () { return $(this).val(); }).get();

    $('#university-container, #degree-container, #intake-container, #course-container, #tuition-fee-container').empty().prop('disabled', selectedCountries.length === 0);

    if (selectedCountries.length > 0) {
        $.get('/get-universities', { countries: selectedCountries }, function (data) {
            $('#university-container').empty();
            $.each(data, function (_, uni) {
                $('#university-container').append(`
                    <div class="form-check">
                        <input class="form-check-input university-checkbox" type="checkbox" name="university[]" value="${uni.id}" id="university${uni.id}">
                        <label class="form-check-label" for="university${uni.id}">${uni.name}</label>
                    </div>
                `);
            });
        });
    }
});

// University → Degree
$(document).on('change', '.university-checkbox', function () {
    let selectedUniversities = $('.university-checkbox:checked').map(function () { return $(this).val(); }).get();
    $('#degree-container, #intake-container, #course-container').empty().prop('disabled', selectedUniversities.length === 0);

    if (selectedUniversities.length > 0) {
        $.get('/get-degrees', { universities: selectedUniversities }, function (data) {
            $('#degree-container').empty();
            $.each(data, function (_, degree) {
                $('#degree-container').append(`
                    <div class="form-check">
                        <input class="form-check-input degree-checkbox" type="checkbox" name="degree[]" value="${degree}" id="degree${degree}">
                        <label class="form-check-label" for="degree${degree}">${degree}</label>
                    </div>
                `);
            });
        });
    }
});

// Degree → Intake
$(document).on('change', '.degree-checkbox', function () {
    let selectedUniversities = $('.university-checkbox:checked').map(function () { return $(this).val(); }).get();
    let selectedDegrees = $('.degree-checkbox:checked').map(function () { return $(this).val(); }).get();
    $('#intake-container, #course-container').empty().prop('disabled', selectedDegrees.length === 0);

    if (selectedDegrees.length > 0) {
        $.get('/get-intakes', { universities: selectedUniversities, degrees: selectedDegrees }, function (data) {
            $('#intake-container').empty();
            $.each(data, function (_, intake) {
                $('#intake-container').append(`
                    <div class="form-check">
                        <input class="form-check-input intake-checkbox" type="checkbox" name="intake[]" value="${intake}" id="intake${intake}">
                        <label class="form-check-label" for="intake${intake}">${intake}</label>
                    </div>
                `);
            });
        });
    }
});

$(document).on('change', '.intake-checkbox', function () {
    let selectedUniversities = $('.university-checkbox:checked').map(function () { return $(this).val(); }).get();
    let selectedDegrees = $('.degree-checkbox:checked').map(function () { return $(this).val(); }).get();
    let selectedIntakes = $('.intake-checkbox:checked').map(function () { return $(this).val(); }).get();

    $('#course-container').empty().prop('disabled', selectedIntakes.length === 0);

    if (selectedIntakes.length > 0) {
        $.get('/get-courses', {
            universities: selectedUniversities,
            degrees: selectedDegrees,
            intakes: selectedIntakes
        }, function (data) {
            $('#course-container').empty();
            $.each(data, function (_, course) {
                $('#course-container').append(`
                    <div class="form-check">
                        <input class="form-check-input course-checkbox" type="checkbox" name="course[]" value="${course.id}" id="course${course.id}">
                        <label class="form-check-label" for="course${course.id}">${course.title}</label>
                    </div>
                `);
            });
        });
    }
});


$(document).on('change', '.university-checkbox', function () {
    let selectedUniversities = $('.university-checkbox:checked').map(function () { return $(this).val(); }).get();

    $('#tuition-fee-container').empty().prop('disabled', selectedUniversities.length === 0);

    if (selectedUniversities.length > 0) {
        const tuitionOptions = [
            { value: '0-5000', text: 'Below $5000' },
            { value: '5000-10000', text: '$5000 - $10000' },
            { value: '10000-20000', text: '$10000 - $20000' },
            { value: '20000+', text: 'Above $20000' }
        ];

        tuitionOptions.forEach(function (opt, index) {
            $('#tuition-fee-container').append(`
                <div class="form-check">
                    <input class="form-check-input tuition-checkbox" type="checkbox" name="tuition_fee[]" value="${opt.value}" id="tuition${index}">
                    <label class="form-check-label" for="tuition${index}">${opt.text}</label>
                </div>
            `);
        });
    }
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
// $('#tuition-fee-container').on('change', function () {
//     fetchResults(1); // just refetch with new tuition fee
// });

$(document).on('click', '.pagination a', function (e) {
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchResults(page);
});

function fetchResults(page = 1) {
    // Collect selected countries, universities, degrees, intakes, courses
    let data = {
        country: $('.country-checkbox:checked').map(function () { return $(this).val(); }).get(),
        university: $('.university-checkbox:checked').map(function () { return $(this).val(); }).get(),
        degree: $('.degree-checkbox:checked').map(function () { return $(this).val(); }).get(),
        intake: $('.intake-checkbox:checked').map(function () { return $(this).val(); }).get(),
        course: $('.course-checkbox:checked').map(function () { return $(this).val(); }).get(),
        sort: selectedSort,
        page: page
    };

    // Tuition fee handling (same as before)
    let selectedFees = $('.tuition-checkbox:checked').map(function () {
        return $(this).val();
    }).get();

    if (selectedFees.length > 0) {
        let min_fee = 0, max_fee = null;

        // Example: if multiple ranges are selected, you may want to take min of all mins and max of all maxes
        let mins = [];
        let maxs = [];

        selectedFees.forEach(function (fee) {
            if (fee.includes('-')) {
                let parts = fee.split('-');
                mins.push(parseInt(parts[0]));
                maxs.push(parseInt(parts[1]));
            } else if (fee.includes('+')) {
                mins.push(parseInt(fee));
                maxs.push(null);
            }
        });

        min_fee = Math.min(...mins);
        max_fee = Math.max(...maxs.filter(v => v !== null));

        data.min_fee = min_fee;
        data.max_fee = max_fee;
    }


    // console.log("Sending data:", JSON.stringify(data));

    $.get('/filter', data, function (html) {
        $('#results').html(html);
    });
}

//to clear input fields
function clearFields() {
    let selects = document.querySelectorAll('select');

    selects.forEach(select => {
        select.selectedIndex = 0; // Reset to first option
    });
}

