// this js has feature of dynamic sort added in ajax 1 of checkbox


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



// ----------------------------
// 0️⃣ Selected Sort
// ----------------------------
let selectedSort = $('#sort_by .dropdown-item.active').data('sort') || 'asc';


// ----------------------------
// 1️⃣ Sort Options
// ----------------------------
const sortOptions = {
    default: [
        { value: 'asc', text: 'University name (A-Z)' },
        { value: 'desc', text: 'University name (Z-A)' },
        { value: 'popularity', text: 'Popularity' }
    ],
    country: [
        { value: 'ranking', text: 'Country Ranking' }
    ],
    university: [
        { value: 'popularity', text: 'Popularity' }
    ],
    degree: [
        { value: 'duration', text: 'Program Duration' },
        { value: 'fees', text: 'Tuition Fee (low to high)' },
        { value: 'fees_desc', text: 'Tuition Fee (high to low )' }
    ],
    intake: [
        { value: 'soonest', text: 'Earliest Intake' },
        { value: 'latest', text: 'Latest Intake' }
    ]
};

// ----------------------------
// 2️⃣ Update Sort Dropdown (Merged + Preserve Selected)
// ----------------------------
function updateSortOptions(activeFilters = []) {
    let merged = [...sortOptions.default];

    activeFilters.forEach(filter => {
        if (sortOptions[filter]) {
            sortOptions[filter].forEach(opt => {
                if (!merged.some(o => o.value === opt.value)) {
                    merged.push(opt);
                }
            });
        }
    });

    const sortMenu = $('#sort_by');
    sortMenu.empty();

    let foundSelected = false;

    merged.forEach((opt, index) => {
        const isActive = (opt.value === selectedSort);
        if (isActive) foundSelected = true;

        sortMenu.append(`
            <li>
                <button class="dropdown-item ${isActive ? 'active' : (index === 0 && !foundSelected ? 'active' : '')}"
                        type="button" data-sort="${opt.value}">
                    ${opt.text}
                </button>
            </li>
        `);
    });

    if (!foundSelected) {
        selectedSort = merged[0].value;
        $('#sortDropdown').html('<i class="bi bi-filter"></i> Sort by: ' + merged[0].text);
    } else {
        $('#sortDropdown').html('<i class="bi bi-filter"></i> Sort by: ' +
            merged.find(o => o.value === selectedSort).text);
    }
}

// ----------------------------
// 3️⃣ Get Active Filters
// ----------------------------
function getActiveFilters() {
    let filters = [];
    if ($('.country-checkbox:checked').length > 0) filters.push('country');
    if ($('.university-checkbox:checked').length > 0) filters.push('university');
    if ($('.degree-checkbox:checked').length > 0) filters.push('degree');
    if ($('.intake-checkbox:checked').length > 0) filters.push('intake');
    return filters;
}

// ----------------------------
// 4️⃣ Handle Filter Changes
// ----------------------------
$(document).on('change', '.country-checkbox, .university-checkbox, .degree-checkbox, .intake-checkbox', function () {
    updateSortOptions(getActiveFilters());
    fetchResults(1);
});

// ----------------------------
// 5️⃣ Handle Sort Dropdown Click
// ----------------------------
$(document).on('click', '#sort_by .dropdown-item', function (e) {
    e.preventDefault();

    // Remove active from all and add to clicked
    $('#sort_by .dropdown-item').removeClass('active');
    $(this).addClass('active');

    // Update button text
    const sortText = $(this).text();
    $('#sortDropdown').html('<i class="bi bi-filter"></i> Sort by: ' + sortText);

    // Save selected sort
    selectedSort = $(this).data('sort');

    // Refetch results
    fetchResults(1);
});

// ----------------------------
// 6️⃣ Handle Pagination
// ----------------------------
$(document).on('click', '.pagination a', function (e) {
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1];
    fetchResults(page);
});

// ----------------------------
// 7️⃣ Fetch Results Function
// ----------------------------
function fetchResults(page = 1) {
    let data = {
        country: $('.country-checkbox:checked').map(function () { return $(this).val(); }).get(),
        university: $('.university-checkbox:checked').map(function () { return $(this).val(); }).get(),
        degree: $('.degree-checkbox:checked').map(function () { return $(this).val(); }).get(),
        intake: $('.intake-checkbox:checked').map(function () { return $(this).val(); }).get(),
        course: $('.course-checkbox:checked').map(function () { return $(this).val(); }).get(),
        sort: selectedSort,
        page: page
    };

    // Tuition fee handling
    let selectedFees = $('.tuition-checkbox:checked').map(function () {
        return $(this).val();
    }).get();

    if (selectedFees.length > 0) {
        let mins = [], maxs = [];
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

        data.min_fee = Math.min(...mins);
        data.max_fee = Math.max(...maxs.filter(v => v !== null));
    }

    $.get('/filter', data, function (html) {
        $('#results').html(html);
    });
}

// ----------------------------
// 8️⃣ Clear Fields (optional)
// ----------------------------
function clearFields() {
    $('select').each(function () {
        this.selectedIndex = 0;
    });
}
