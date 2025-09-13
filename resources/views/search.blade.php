@extends('layout.web')

@section('content')
    <section class="university_search">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-sm-3">
                    <div class="card p-3 box-shadow rounded mb-2">
                        <h4 class="text-dark">Essentials</h4>
                        <div class="mb-3">
                            <select class="form-select" name="country" id="country">
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}"
                                        {{ request('country') == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <select class="form-select" name="university" id="university" disabled>
                                <option value="" disabled selected>Select University</option>


                            </select>

                        </div>
                        <div class="mb-3">
                            <select class="form-select" name="degree" id="degree" disabled>
                                <option value="" disabled selected>Select Degree</option>

                            </select>
                        </div>
                        <div class="mb-3">
                            <select class="form-select" name="intake" id="intake" disabled>
                                <option value="" disabled selected>Select Intake</option>

                            </select>
                        </div>
                        <div class="mb-3">
                            <select class="form-select" name="course" id="course" disabled>
                                <option value="" disabled selected>Select Courses</option>


                            </select>

                        </div>

                        <div class="mb-3">
                            <select class="form-select" name="tuition_fee" id="tuition_fee" disabled>
                                <option value="" disabled selected>Select Tuition Fee Range</option>
                                {{-- <option value="0-5000">
                                    Below $5000
                                </option>
                                <option value="5000-10000">
                                    $5000 - $10000
                                </option>
                                <option value="10000-20000">
                                    $10000 - $20000
                                </option>
                                <option value="20000+">
                                    Above $20000
                                </option> --}}
                            </select>
                        </div>

                      






                    </div>

                    <div class="d-flex mb-3">
                        <button type="button" class="btn btn-button btn-primary btn-clear-filter" onclick="clearFields()">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="pl-2">Clear filters</span>
                            </div>
                        </button>
                    </div>
                </div>





                <div class="col-sm-9">
                    {{-- component of sort --}}
                    <x-sort />

                    {{-- sort code  --}}
                    {{-- <select name="sort" id="sort">
                        <option value="">Sort</option>
                    </select> --}}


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
