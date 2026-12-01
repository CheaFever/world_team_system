<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Success - World Team Dom</title>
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
        /* បន្ទះស្វាគមន៍បែប Glassmorphism */
        .welcome-banner {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }
        .card-header-navy {
            background: linear-gradient(90deg, #0d3b7d 0%, #1552a8 100%);
        }
        .text-navy {
            color: #0d3b7d;
        }
        .profile-avatar {
            width: 125px;
            height: 125px;
            object-fit: cover;
            border: 4px solid #e9f0fa;
        }
        .table th {
            background-color: #f8faff;
            color: #0d3b7d;
            font-weight: 600;
        }
        .btn-edit-custom {
            background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%);
            border: none;
            color: #ffffff;
            transition: all 0.3s ease;
        }
        .btn-edit-custom:hover {
            background: linear-gradient(90deg, #d97706 0%, #b45309 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(245, 158, 11, 0.35);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- ផ្នែក Logo និងឈ្មោះ World Team Dom ខាងលើ -->
            <div class="text-center text-white mb-4">
                <img src="{{ asset('images/Logo WT.png') }}" 
                     onerror="this.src='https://via.placeholder.com/100/ffffff/0d3b7d?text=LOGO'" 
                     alt="World Team Dom Logo" 
                     class="brand-logo rounded-circle shadow-lg mb-2 bg-white">
                <h3 class="fw-bold mb-0">World Team Dom</h3>
            </div>
            
            {{-- សារស្វាគមន៍បែប Glassmorphism ថ្លាភ្លឺស្អាត --}}
            <div class="welcome-banner text-center shadow-lg p-4 mb-4 rounded-4">
                <h2 class="fw-bold text-warning mb-2">
                    🎉 {{ session('welcome_message', 'Welcome to our World Team Dom') }} 🎉
                </h2>
                <p class="mb-0 fs-5 text-light">ព័ត៌មានរបស់អ្នកត្រូវបានរក្សាទុកក្នុងប្រព័ន្ធដោយជោគជ័យ!</p>
            </div>

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header card-header-navy text-white py-3 text-center">
                    <h5 class="mb-0 fw-semibold">ព័ត៌មានចុះឈ្មោះរបស់អ្នក (Registration Details)</h5>
                </div>
                <div class="card-body p-4 p-md-5 bg-white">
                    <div class="text-center mb-4">
                        @if ($student->profile_image)
                            <img src="{{ asset('storage/' . $student->profile_image) }}" alt="Profile" class="rounded-circle shadow profile-avatar">
                        @else
                            <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center shadow profile-avatar" style="font-size: 2rem;">
                                N/A
                            </div>
                        @endif
                    </div>

                    <h6 class="text-navy fw-bold border-bottom pb-2 mb-3">PERSONAL INFORMATION</h6>
                    <table class="table table-bordered align-middle mb-4">
                        <tr>
                            <th width="35%">Student ID</th>
                            <td class="fw-bold text-dark">{{ $student->student_ID }}</td>
                        </tr>
                        <tr>
                            <th>Dorm Group</th>
                            <td>
                                @if ($student->dormGroup)
                                    <span class="badge bg-success fs-6 px-3 py-2">{{ $student->dormGroup->name }}</span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2">រង់ចាំ Admin ដាក់ក្រុម (Pending)</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Khmer Name</th>
                            <td>{{ $student->name_khmer }}</td>
                        </tr>
                        <tr>
                            <th>English Name</th>
                            <td>{{ $student->name_english }}</td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td>{{ ucfirst($student->gender) }}</td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td>{{ \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') }}</td>
                        </tr>
                        <tr>
                            <th>Place of Birth</th>
                            <td>{{ $student->place_of_birth ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $student->phone_number }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $student->email }}</td>
                        </tr>
                        <tr>
                            <th>Family</th>
                            <td>{{ $student->family ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Has Sibling</th>
                            <td>{{ $student->have_sibling ? 'Yes' : 'No' }}</td>
                        </tr>
                    </table>

                    <h6 class="text-navy fw-bold border-bottom pb-2 mb-3">PARENT INFORMATION</h6>
                    <table class="table table-bordered align-middle">
                        <tr>
                            <th width="35%">Mother Name</th>
                            <td>{{ $student->mother_name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Mother Phone</th>
                            <td>{{ $student->mother_phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Mother Job</th>
                            <td>{{ $student->mother_job ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Father Name</th>
                            <td>{{ $student->father_name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Father Phone</th>
                            <td>{{ $student->father_phone ?? '—' }}</td>
                        </tr>
                        <tr>
                            <th>Father Job</th>
                            <td>{{ $student->father_job ?? '—' }}</td>
                        </tr>
                    </table>

                    <div class="text-center mt-4 pt-2">
                        <a href="{{ route('student.public.edit', $student->id) }}" class="btn btn-edit-custom btn-lg px-5 rounded-pill fw-bold shadow-sm">
                            ✏️ កែប្រែព័ត៌មានចុះឈ្មោះ
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>