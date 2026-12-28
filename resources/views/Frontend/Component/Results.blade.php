<!-- Results Section -->
<section id="results" class="py-5">
    <div class="container position-relative">
        <div class="row justify-content-between align-items-center g-4 mb-4">
            <div class="col-lg-6 order-2 order-lg-1 intro-copy">
                <h2 class="section-title display-6 mb-2">অনলাইন রেজাল্ট</h2>
                <p class="section-sub">রোল / স্টুডেন্ট আইডি দিয়ে রেজাল্ট দেখুন</p>
            </div>
        </div>


        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <form class="card feature-card p-4 needs-validation" novalidate id="resultForm">
                    <div class="mb-3">
                        <label class="form-label" for="exam">পরীক্ষা</label>
                       <select class="form-select select2" name="exam_id" id="exam_id">
                            <option value="">Exam name</option>
                            @php
                                $exams = \App\Models\Student_exam::where('year', date('Y'))->get();
                            @endphp
                            @foreach($exams as $exam)
                                <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">অনুগ্রহ করে পরীক্ষা নির্বাচন করুন।</div>
                    </div>


                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="roll">ক্লাস</label>
                            <select class="form-select" name="class_id" id="class_id">
                                <option >--Class---</option>
                                @php
                                    $classes = \App\Models\Student_class::latest()->get();
                                @endphp
                                @foreach($classes as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="roll">সেকশন</label>
                            <select class="form-control select2" name="section_id" id="section_id">
                                <option value="">---Section---</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="roll">রোল / আইডি</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
                                <input name="roll_number" type="text" inputmode="numeric" pattern="[0-9]{4,}"
                                    class="form-control" placeholder="2025001" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="year">সেশন</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
                                <input id="year" type="number" class="form-control" value="{{ date('Y') }}"
                                   required />

                            </div>
                        </div>
                    </div>


                    <div class="mt-4 d-grid">
                        <button class="btn btn-primary btn-cta" type="submit" id="submitBtn" name="submit_btn">
                            <span class="btn-text"><i class="fa-solid fa-magnifying-glass me-2"></i> রেজাল্ট
                                দেখুন</span>

                        </button>
                    </div>
                    <small class="helper mt-3">সাবমিট করলে আপনি অনলাইন রেজাল্ট দেখতে পারবেন।</small>
                </form>
            </div>


            <div class="col-lg-7 d-flex">
                <img src="https://cdn.bdnews24.com/bdnews24/media/bangla/imgAll/2025July/ssc-result-vnc-100725-042-1752149095.jpg"
                    class="img-fluid rounded-4 shadow-sm mx-auto" alt="Results Image"
                    style="max-height: 350px; object-fit: cover;" />
            </div>
        </div>
    </div>
</section>
 @php
    $sections = \App\Models\Section::latest()->get();
@endphp
@section('scripts')
    <script type="text/javascript">
    // $(document).ready(function(){
    //     alert('okkk');
    // });
/*********************** Student Filter and Condition*******************************/
    $(document).on('change', 'select[name="class_id"]', function() {

        var sections = @json($sections);
        /*Get Class ID*/
        var selectedClassId = $(this).val();

        var filteredSections = sections.filter(function(section) {
            /*Filter sections by class_id*/
            return section.class_id == selectedClassId;
        });


        /* Update Section dropdown*/
        var sectionOptions = '<option value="">--Select--</option>';
        filteredSections.forEach(function(section) {
            sectionOptions += '<option value="' + section.id + '">' + section.name + '</option>';
        });


        $('select[name="section_id"]').html(sectionOptions);
    });
    $("button[name='submit_btn']").on('click', function(e) {
        e.preventDefault();

        var exam_id = $("select[name='exam_id']").val();
        var class_id = $("select[name='class_id']").val();
        var section_id = $("select[name='section_id']").val();
        var roll_number = $("input[name='roll_number']").val();

        if (!exam_id) {
            alert("Exam Name is require!!");
            return;
        }
        if (!class_id) {
            alert("Student Class Name is require!!");
            return;
        }
        if (!section_id) {
            alert("Student Class Name is require!!");
            return;
        }
        if (!roll_number) {
            alert("Roll Number is require!!");
            return;
        }
        $.ajax({
            type: 'POST',
            url: "{{ route('student.exam.result.get_result') }}",
            cache: true,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                exam_id:exam_id,
                class_id: class_id,
                section_id: section_id,
                roll_no:roll_number
            },
            success: function(response) {
                if (response.success) {
                    var student_id = response.data[0].student_id;
                    var exam_id = response.data[0].exam_id;
                    var url = "{{ route('student.result.print', ['exam_id' => ':exam_id', 'student_id' => ':student_id']) }}";

                    url = url.replace(':exam_id', exam_id)
                            .replace(':student_id', student_id);

                    window.open(url, '_blank');
                }
                if (response.success == false) {
                    alert(response.message);
                }
            },
            error: function() {
                console.log('An error occurred. Please try again.');
            },
        });
    });
    </script>
@endsection
