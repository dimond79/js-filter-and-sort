<div id="university-list">


    @foreach ($universities as $university)
        <div class="card result-card mb-3 border">
            <div class="row g-0">
                <div class="col-6">
                    <div class="row g-0 h-100">
                        <div class="col-12 uni-details">
                            <div class="p-3 d-flex flex-column align-items-center justify-content-center h-100">
                                <div class="uni-logo text-center mb-2">
                                    <img src="{{ $university->logo ?? asset('img/default2.jpg') }}" alt="University Logo"
                                        class="img-fluid" style="max-height: 80px;">
                                </div>
                                <div class="university-info text-center">
                                    <h5 class="university-name fw-bold mb-0">{{ $university->name }}</h5>
                                    <p class="country-name mb-0">{{ $university->country->name }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="h-100 d-flex flex-column">
                        <div class="intake-header bg-danger text-white text-center p-2 fw-bold">
                            Available Intake
                        </div>
                        <div
                            class="intake-body bg-light text-center flex-grow-1 d-flex flex-column justify-content-center p-2">
                            <p class="intake-months fs-5 fw-bold mb-0">
                                @php
                                    $intakes = [];
                                    foreach ($university->course as $course) {
                                        if ($course->intake) {
                                            $intakes = array_merge($intakes, json_decode($course->intake));
                                        }
                                    }
                                    $uniqueIntakes = array_unique($intakes);
                                @endphp
                                {{ implode(', ', $uniqueIntakes) }}
                            </p>
                        </div>
                        <form action="{{ route('apply.count') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="uni_id" value="{{ $university->id }}" />
                            <input type="hidden" name="uni_count" value="{{ $university->apply_count }}" />

                            <button type="submit" class="btn apply-btn">Apply</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    {{-- {{ $universities->links('pagination::bootstrap-5') }} --}}

</div>
<div class="pagination-wrapper">
    {!! $universities->links('pagination::bootstrap-5') !!}
</div>
<div>
    {{-- {!! $universities->links('pagination::bootstrap-5') !!} --}}
</div>
