<section class="university_search">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-sm-3">
                <form action="{{ route('form.search') }}" method="GET">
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
                            <select class="form-select" name="university" id="university">
                                <option value="">Select University</option>
                                {{-- @foreach ($universities as $university)
                                        <option value="{{ $university->id }}"
                                            {{ request('university') == $university->id ? 'selected' : '' }}>
                                            {{ $university->name }}</option>
                                    @endforeach --}}

                            </select>

                        </div>
                        <div class="mb-3">
                            <select class="form-select" name="degree" id="degree">
                                <option value="">Select Degree</option>
                                {{-- <option value="Undergraduate"
                                        {{ request('degree') == 'Undergraduate' ? 'selected' : '' }}>Undergraduate</option> --}}
                            </select>
                        </div>
                        <div class="mb-3">
                            <select class="form-select" name="course" id="course">
                                <option value="">Select Courses</option>
                                {{-- @foreach ($courses as $course)
                                        <option value="{{ $course->id }}"
                                            {{ request('course') == $course->id ? 'selected' : '' }}>{{ $course->title }}
                                        </option>
                                    @endforeach --}}

                            </select>

                        </div>
                        <div class="mb-3">
                            <select class="form-select" name="intake" id="intake">
                                <option value="">Select Intake</option>
                                {{-- <option value="Jan" {{ request('intake') == 'Jan' ? 'selected' : '' }}>Jan
                                    </option>
                                    <option value="Dec" {{ request('intake') == 'Dec' ? 'selected' : '' }}>Dec</option> --}}
                            </select>
                        </div>





                    </div>
                    <div class="d-flex mb-1">
                        <button type="submit" class="btn btn-primary btn-clear-filter">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="pl-2">Submit</span>
                            </div>
                        </button>
                    </div>
                    <div class="d-flex mb-3">
                        <button type="button" class="btn btn-button btn-primary btn-clear-filter"
                            onclick="clearFields()">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="pl-2">Clear filters</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>









        </div>

    </div>
</section>
