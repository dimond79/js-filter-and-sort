@extends('layout.web')

@section('content')
    <section class="university_search">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-sm-3">
                    <div class="card p-3 box-shadow rounded mb-2">
                        <h4 class="text-dark">Essentials</h4>

                        {{-- Country Checkboxes --}}
                        <div class="mb-3">
                            <label class="form-label">Select Country</label>
                            <div id="country-container">
                                @foreach ($countries as $country)
                                    <div class="form-check">
                                        <input class="form-check-input country-checkbox" type="checkbox" name="country[]"
                                            value="{{ $country->id }}" id="country{{ $country->id }}">
                                        <label class="form-check-label" for="country{{ $country->id }}">
                                            {{ $country->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- University Checkboxes (loaded via AJAX) --}}
                        <div class="mb-3">
                            <label class="form-label">Select University</label>
                            <div id="university-container" class="disabled-box"
                                style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 5px;">
                                <small class="text-muted">Select a country first</small>
                            </div>
                        </div>

                        {{-- Degree Checkboxes (loaded via AJAX) --}}
                        <div class="mb-3">
                            <label class="form-label">Select Degree</label>
                            <div id="degree-container" class="disabled-box">
                                <small class="text-muted">Select a university first</small>
                            </div>
                        </div>

                        {{-- Intake Checkboxes (loaded via AJAX) --}}
                        <div class="mb-3">
                            <label class="form-label">Select Intake</label>
                            <div id="intake-container" class="disabled-box">
                                <small class="text-muted">Select a degree first</small>
                            </div>
                        </div>

                        {{-- Course Checkboxes (loaded via AJAX) --}}
                        <div class="mb-3">
                            <label class="form-label">Select Courses</label>
                            <div id="course-container" class="disabled-box">
                                <small class="text-muted">Select an intake first</small>
                            </div>
                        </div>

                        {{-- Tuition Fee Checkboxes (loaded via AJAX or predefined) --}}
                        <div class="mb-3">
                            <label class="form-label">Select Tuition Fee Range</label>
                            <div id="tuition-fee-container" class="disabled-box">
                                <small class="text-muted">Select a course first</small>
                            </div>
                        </div>


                    </div>
                    {{-- <div class="d-flex mb-3">
                        <button type="button" class="btn btn-button btn-primary btn-clear-filter" onclick="clearFields()">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="pl-2">Clear filters</span>
                            </div>
                        </button>
                    </div> --}}
                </div>
                <div class="col-sm-9">
                    <x-sort />
                    <div class="search_result intake" id="results">
                        <div class="row" id="other_search_row">
                            {{-- On page load --}}
                            @include('partials.universities', ['universities' => $universities])




                            {{-- @if (request()->has('university') && request('university') != '') --}}
                            {{-- University selected → show courses --}}
                            {{-- @include('partials.courses', ['course_list' => $course_list]) --}}
                            {{-- @else --}}
                            {{-- Default / country selected only → show universities --}}
                            {{-- @endif --}}




                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
