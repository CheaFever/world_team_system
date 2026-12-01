<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>World Team Dom - Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- បន្ថែម Font ខ្មែរ (Kantumruy Pro) ដើម្បីឱ្យអក្សរកាន់តែស្អាត -->
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            /* ពណ៌ Background ដូចរូបភាពខាងលើ (Deep Navy Blue Gradient) */
            background: linear-gradient(180deg, #0d3b7d 0%, #0a316b 55%, #06214a 100%);
            min-height: 100vh;
        }
        .brand-logo {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.25);
        }
        .card-header-custom {
            background-color: #0d3b7d;
        }
        .text-navy {
            color: #0d3b7d;
        }
        .btn-navy {
            background-color: #0d3b7d;
            border-color: #0d3b7d;
            color: #ffffff;
        }
        .btn-navy:hover {
            background-color: #082959;
            border-color: #082959;
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">

            <!-- ផ្នែកខាងលើ៖ Logo, World Team Dom និង Welcome -->
            <div class="text-center text-white mb-4">
                <!-- ប្តូរ path រូបភាព Logo របស់អ្នកនៅត្រង់ asset('images/logo.png') -->
                <img src="{{ asset('images/Logo WT.png') }}" 
                     onerror="this.src='https://via.placeholder.com/100/ffffff/0d3b7d?text=LOGO'" 
                     alt="World Team Dom Logo" 
                     class="brand-logo rounded-circle shadow mb-3 bg-white">
                
                <h2 class="fw-bold mb-1 tracking-wide">World Team Dom</h2>
                <p class="fs-5 text-white-50 mb-0">Welcome</p>
            </div>

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header card-header-custom text-white py-3 text-center">
                    <h4 class="mb-0 fw-semibold">ចុះឈ្មោះសិស្សថ្មី (Student Registration)</h4>
                </div>
                <div class="card-body p-4 p-md-5 bg-white">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('student.public.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- ផ្នែកទី ១៖ ព័ត៌មានផ្ទាល់ខ្លួន --}}
                        <h5 class="text-navy fw-bold border-bottom pb-2 mb-3">ព័ត៌មានផ្ទាល់ខ្លួន (Personal Information)</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">អត្តលេខ (Student ID) *</label>
                                <input type="text" name="student_ID" class="form-control" value="{{ old('student_ID') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ភេទ (Gender) *</label>
                                <select name="gender" class="form-select" required>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ប្រុស (Male)</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>ស្រី (Female)</option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>ផ្សេងៗ (Other)</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ឈ្មោះភាសាខ្មែរ *</label>
                                <input type="text" name="name_khmer" class="form-control" value="{{ old('name_khmer') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ឈ្មោះភាសាអង់គ្លេស *</label>
                                <input type="text" name="name_english" class="form-control" value="{{ old('name_english') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ថ្ងៃខែឆ្នាំកំណើត (DOB) *</label>
                                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ទីកន្លែងកំណើត (Place of Birth)</label>
                                <input type="text" name="place_of_birth" class="form-control" value="{{ old('place_of_birth') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">លេខទូរស័ព្ទ *</label>
                                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">អ៊ីមែល (Email) *</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ស្ថានភាពគ្រួសារ (Family)</label>
                                <input type="text" name="family" class="form-control" value="{{ old('family') }}" placeholder="ឧ. គ្រួសារធម្មតា...">
                            </div>

                            <div class="col-md-6 mb-3 d-flex align-items-center pt-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="have_sibling" value="1" id="have_sibling" {{ old('have_sibling') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="have_sibling">
                                        មានបងប្អូនបង្កើត (Has Sibling)
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label">រូបថត (Profile Image)</label>
                                <input type="file" name="profile_image" class="form-control" accept="image/*">
                            </div>
                        </div>

                        {{-- ផ្នែកទី ២៖ ព័ត៌មានឪពុកម្តាយ --}}
                        <h5 class="text-navy fw-bold border-bottom pb-2 mb-3">ព័ត៌មានឪពុកម្តាយ (Parent Information)</h5>
                        <div class="row">
                            {{-- ព័ត៌មានម្តាយ --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">ឈ្មោះម្តាយ (Mother Name)</label>
                                <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">លេខទូរស័ព្ទម្តាយ (Mother Phone)</label>
                                <input type="text" name="mother_phone" class="form-control" value="{{ old('mother_phone') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">មុខរបរម្តាយ (Mother Job)</label>
                                <input type="text" name="mother_job" class="form-control" value="{{ old('mother_job') }}">
                            </div>

                            {{-- ព័ត៌មានឪពុក --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">ឈ្មោះឪពុក (Father Name)</label>
                                <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">លេខទូរស័ព្ទឪពុក (Father Phone)</label>
                                <input type="text" name="father_phone" class="form-control" value="{{ old('father_phone') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">មុខរបរឪពុក (Father Job)</label>
                                <input type="text" name="father_job" class="form-control" value="{{ old('father_job') }}">
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-navy btn-lg px-5 shadow-sm">ចុះឈ្មោះ (Register)</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>