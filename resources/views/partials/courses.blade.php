<div id="course-list">
    @if (isset($course_list) && $course_list->count() > 0)
        @foreach ($course_list as $course)
            <div class="result-card mb-3">
                <div class="row g-0">
                    <div class="col-md-5">
                        <div class="p-4 d-flex flex-column justify-content-center h-100">
                            <div class="d-flex gap-3 align-items-center mb-3">
                                <div class="uni-logo">
                                    <img src="{{ $course->university->logo ?? asset('img/default2.jpg') }}"
                                        alt="University Logo" class="img-fluid">
                                </div>
                            </div>
                            <div class="university-info text-center">
                                <p class="university-name">{{ $course->university->name }}</p>
                                <p class="country-name">{{ $course->university->country->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="d-flex flex-column h-100">
                            <div class="row g-0">
                                <div class="col-8">
                                    <div class="degree-level-header">{{ $course->degree ?? 'Postgraduate' }}</div>
                                </div>
                                <div class="col-4">
                                    <div class="intake-header">{{ implode(',', json_decode($course->intake)) }}</div>
                                </div>
                            </div>

                            <div class="course-title-section p-3">
                                <h4 class="course-title-main">{{ $course->title }}</h4>
                            </div>

                            <div class="requirements-table flex-grow-1">
                                <div class="row g-0">
                                    <div class="col-4 table-header">Requirements</div>
                                    <div class="col-4 table-header">Tuition Fee Min</div>
                                    <div class="col-4 table-header">Tuition Fee Max</div>
                                </div>
                                <div class="row g-0">
                                    <div class="col-4 table-cell">{{ $course->gpa ?? 'GPA 2.6' }}</div>
                                    <div class="col-4 table-cell">{{ $course->tuition_fee_min ?? '-' }}</div>
                                    <div class="col-4 table-cell">{{ $course->tuition_fee_max ?? '-' }}</div>
                                </div>
                            </div>
                            <form action="{{ route('apply.count') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="course_count" value="{{ $course->apply_count }}" />
                                <input type="hidden" name="course_id" value="{{ $course->id }}" />
                                <input type="hidden" name="uni_id" value="{{ $course->university->id }}" />
                                <input type="hidden" name="uni_count"
                                    value="{{ $course->university->apply_count }}" />

                                <button type="submit" class="btn apply-btn">Apply</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
    {{-- {{ $course->links('pagination::bootstrap-5') }} --}}
</div>

<div class="pagination-wrapper">
    {!! $course_list->links('pagination::bootstrap-5') !!}
</div>
<div>
    {{-- {!! $course->links() !!} --}}
</div>
