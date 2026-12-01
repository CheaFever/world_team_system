<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Registration - World Team Dom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- បន្ថែម Font ខ្មែរ (Kantumruy Pro) -->
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            /* ផ្ទៃខាងក្រោយពណ៌ខៀវក្រម៉ៅបែប Modern Mesh Gradient & Glow */
            background-color: #061b3a;
            background-image: 
                radial-gradient(circle at 15% 15%, rgba(28, 96, 196, 0.45) 0%, transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(14, 165, 233, 0.25) 0%, transparent 50%),
                linear-gradient(180deg, #0d3b7d 0%, #082856 55%, #04152e 100%);
            min-height: 100vh;
            background-attachment: fixed;
        }
        .brand-logo {
            width: 95px;
            height: 95px;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.3);
            transition: transform 0.3s ease;
        }
        .brand-logo:hover {
            transform: scale(1.05);
        }
        .card-header-edit {
            background: linear-gradient(90deg, #d97706 0%, #f59e0b 100%);
            color: #ffffff;
        }
        .text-navy {
            color: #0d3b7d;
        }
        .form-label {
            font-weight: 500;
            color: #1e293b;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0d3b7d;
            box-shadow: 0 0 0 0.2rem rgba(13, 59, 125, 0.2);
        }
        .current-avatar {
            width: 85px;
            height: 85px;
            object-fit: cover;
            border: 3px solid #e2e8f0;
        }
        .btn-update-custom {
            background: linear-gradient(90deg, #059669 0%, #10b981 100%);
            border: none;
            color: #ffffff;
            transition: all 0.3s ease;
        }
        .btn-update-custom:hover {
            background: linear-gradient(90deg, #047857 0%, #059669 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(16, 185, 129, 0.35);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">

            <!-- ផ្នែក Logo និងឈ្មោះ World Team Dom ខាងលើ -->
            <div class="text-center text-white mb-4">
                <img src="{{ asset('images/Logo WT.png') }}" 
                     onerror="this.src='https://via.placeholder.com/100/ffffff/0d3b7d?text=LOGO'" 
                     alt="World Team Dom Logo" 
                     class="brand-logo rounded-circle shadow-lg mb-2 bg-white">
                <h3 class="fw-bold mb-0">World Team Dom</h3>
            </div>

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header card-header-edit py-3 text-center">
                    <h4 class="mb-0 fw-bold">✏️ កែប្រែព័ត៌មានចុះឈ្មោះ (Edit Registration)</h4>
                </div>
                <div class="card-body p-4 p-md-5 bg-white">

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('student.public.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- ផ្នែកទី ១៖ ព័ត៌មានផ្ទាល់ខ្លួន --}}
                        <h5 class="text-navy fw-bold border-bottom pb-2 mb-3">ព័ត៌មានផ្ទាល់ខ្លួន (Personal Information)</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">អត្តលេខ (Student ID) *</label>
                                <input type="text" name="student_ID" class="form-control" value="{{ old('student_ID', $student->student_ID) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ភេទ (Gender) *</label>
                                <select name="gender" class="form-select" required>
                                    <option value="male" {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>ប្រុស (Male)</option>
                                    <option value="female" {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>ស្រី (Female)</option>
                                    <option value="other" {{ old('gender', $student->gender) == 'other' ? 'selected' : '' }}>ផ្សេងៗ (Other)</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ឈ្មោះភាសាខ្មែរ *</label>
                                <input type="text" name="name_khmer" class="form-control" value="{{ old('name_khmer', $student->name_khmer) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ឈ្មោះភាសាអង់គ្លេស *</label>
                                <input type="text" name="name_english" class="form-control" value="{{ old('name_english', $student->name_english) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ថ្ងៃខែឆ្នាំកំណើត (DOB) *</label>
                                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d')) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ទីកន្លែងកំណើត (Place of Birth)</label>
                                <input type="text" name="place_of_birth" class="form-control" value="{{ old('place_of_birth', $student->place_of_birth) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">លេខទូរស័ព្ទ *</label>
                                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $student->phone_number) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">អ៊ីមែល (Email) *</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ស្ថានភាពគ្រួសារ (Family)</label>
                                <input type="text" name="family" class="form-control" value="{{ old('family', $student->family) }}">
                            </div>

                            <div class="col-md-6 mb-3 d-flex align-items-center pt-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="have_sibling" value="1" id="have_sibling" {{ old('have_sibling', $student->have_sibling) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="have_sibling">
                                        មានបងប្អូនបង្កើត (Has Sibling)
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label">ប្តូររូបថត (Profile Image)</label>
                                <input type="file" name="profile_image" class="form-control" accept="image/*">
                                @if ($student->profile_image)
                                    <div class="mt-3 d-flex align-items-center gap-3">
                                        <img src="{{ asset('storage/' . $student->profile_image) }}" alt="Current Profile" class="rounded-circle shadow-sm current-avatar">
                                        <span class="text-muted small">រូបថតបច្ចុប្បន្ន</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- ផ្នែកទី ២៖ ព័ត៌មានឪពុកម្តាយ --}}
                        <h5 class="text-navy fw-bold border-bottom pb-2 mb-3">ព័ត៌មានឪពុកម្តាយ (Parent Information)</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">ឈ្មោះម្តាយ (Mother Name)</label>
                                <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name', $student->mother_name) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">លេខទូរស័ព្ទម្តាយ (Mother Phone)</label>
                                <input type="text" name="mother_phone" class="form-control" value="{{ old('mother_phone', $student->mother_phone) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">មុខរបរម្តាយ (Mother Job)</label>
                                <input type="text" name="mother_job" class="form-control" value="{{ old('mother_job', $student->mother_job) }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">ឈ្មោះឪពុក (Father Name)</label>
                                <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $student->father_name) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">លេខទូរស័ព្ទឪពុក (Father Phone)</label>
                                <input type="text" name="father_phone" class="form-control" value="{{ old('father_phone', $student->father_phone) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">មុខរបរឪពុក (Father Job)</label>
                                <input type="text" name="father_job" class="form-control" value="{{ old('father_job', $student->father_job) }}">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="{{ route('student.public.success', $student->id) }}" class="btn btn-outline-secondary btn-lg px-4 rounded-pill">
                                បោះបង់ (Cancel)
                            </a>
                            <button type="submit" class="btn btn-update-custom btn-lg px-5 rounded-pill fw-bold shadow-sm">
                                💾 រក្សាទុកការកែប្រែ (Update)
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>