@extends('layout.web')

@section('content')
    <section class="search-section py-4">
        <div class="container-fluid">
            <div class="row">

                {{-- Search Results --}}
                <div class="col-lg-8">
                    <a href="{{ route('form.index') }}" class="btn btn-secondary mb-3">Back</a>
                    <div class="search-top">
                        <div class="count">
                            <span class="number" id="count_unversities">{{ $results->count() }}</span>
                            <span class="text"><span id="search_type">University</span> available</span>
                        </div>
                    </div>

                    <div class="bg-white rounded shadow-sm p-4">
                        <h3 class="h5 fw-semibold mb-3">Results</h3>
                        @if (isset($results) && $results->count() > 0)
                            @foreach ($results as $course)
                                <div class="result-card mb-3">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div class="p-4 d-flex flex-column justify-content-center h-100">
                                                <div class="d-flex gap-3 align-items-center mb-3">
                                                    <div class="uni-logo">
                                                        <img src="{{ $course->university->logo ?? 'https://via.placeholder.com/80' }}"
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
                                                <!-- Degree Level and Intake -->
                                                <div class="row g-0">
                                                    <div class="col-8">
                                                        <div class="degree-level-header">
                                                            {{ $course->degree ?? 'Postgraduate' }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="intake-header">
                                                            {{-- @foreach (json_decode($course->intake) as $intake)
                                                                {{ $intake }},
                                                            @endforeach --}}
                                                            {{ implode(',', json_decode($course->intake)) }}
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Course Title -->
                                                <div class="course-title-section p-3">
                                                    <h4 class="course-title-main">{{ $course->title }}</h4>
                                                </div>

                                                <!-- Requirements Table -->
                                                <div class="requirements-table flex-grow-1">
                                                    <div class="row g-0">
                                                        <div class="col-4 table-header">Requirements</div>
                                                        <div class="col-4 table-header">IELTS</div>
                                                        <div class="col-4 table-header">PTE</div>
                                                    </div>
                                                    <div class="row g-0">
                                                        <div class="col-4 table-cell">{{ $course->gpa ?? 'GPA 2.6' }}</div>
                                                        <div class="col-4 table-cell">{{ $course->ielts ?? '6' }}</div>
                                                        <div class="col-4 table-cell">{{ $course->pte ?? '59' }}</div>
                                                    </div>
                                                </div>

                                                <!-- Apply Button -->
                                                <button class="btn apply-btn">Apply</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center text-muted py-5">
                                <div class="no-results-container">
                                    <i class="fas fa-search mb-3" style="font-size: 48px; opacity: 0.3;"></i>
                                    <h4 class="mb-2">No Results Found</h4>
                                    <p class="mb-0">Try adjusting your search criteria or filters to find what you're
                                        looking for.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
