  <div class="col-sm-9">
      <div class="search_result intake" id="results">
          <div class="row" id="other_search_row">

              @if (Request::is('/'))
                  @foreach ($universities as $university)
                      <div class="card result-card mb-3 border">
                          <div class="row g-0">
                              <div class="col-6">
                                  <div class="row g-0 h-100">
                                      <div class="col-12 uni-details">
                                          <div
                                              class="p-3 d-flex flex-column align-items-center justify-content-center h-100">
                                              <div class="uni-logo text-center mb-2">
                                                  <img src="{{ $course->university->logo ?? asset('img/default2.jpg') }}"
                                                      alt="University Logo" class="img-fluid" style="max-height: 80px;">
                                              </div>
                                              <div class="university-info text-center">
                                                  <h5 class="university-name fw-bold mb-0">
                                                      {{ $university->name }}</h5>
                                                  <p class="country-name mb-0">
                                                      {{ $university->country->name }}</p>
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
                                                          $intakes = array_merge(
                                                              $intakes,
                                                              json_decode($course->intake),
                                                          );
                                                      }
                                                  }
                                                  $uniqueIntakes = array_unique($intakes);
                                              @endphp
                                              {{-- @foreach ($university->course as $course)
                                                                {{ implode(', ', json_decode($course->intake)) }}
                                                            @endforeach --}}
                                              {{-- {{ implode(', ', json_decode($university->course->intake)) }} --}}
                                              {{ implode(', ', $uniqueIntakes) }}
                                          </p>
                                      </div>
                                      <a href="#"
                                          class="apply-btn btn btn-primary w-100 py-3 rounded-0 fw-bold">Apply</a>
                                  </div>
                              </div>
                          </div>
                      </div>
                  @endforeach
              @else
                  {{-- @if (Request::is('form/*')) --}}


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
                                              <p class="university-name">{{ $course->university->name }}
                                              </p>
                                              <p class="country-name">
                                                  {{ $course->university->country->name }}
                                              </p>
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
                                                  <div class="col-4 table-cell">
                                                      {{ $course->gpa ?? 'GPA 2.6' }}
                                                  </div>
                                                  <div class="col-4 table-cell">
                                                      {{ $course->ielts ?? '6' }}
                                                  </div>
                                                  <div class="col-4 table-cell">
                                                      {{ $course->pte ?? '59' }}
                                                  </div>
                                              </div>
                                          </div>

                                          <!-- Apply Button -->
                                          <button class="btn apply-btn">Apply</button>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      @endforeach
                      {{ $course_list->links('pagination::bootstrap-5') }}
                  @endif
              @endif



          </div>
      </div>
  </div>
