<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\DormGroup;
use App\Models\MeetingSatSunday;
use App\Models\Student;
use Illuminate\Http\Request;

class MeetingSatSundayController extends Controller
{
    public function index(Request $request)
    {
        $meetings = MeetingSatSunday::all();
        $groups = DormGroup::all();

        $studentQuery = Student::with('dormGroup')->latest();

        if ($search = $request->input('search')) {
            $studentQuery->where(function ($q) use ($search) {
                $q->where('student_ID', 'like', "%{$search}%")
                    ->orWhere('name_khmer', 'like', "%{$search}%")
                    ->orWhere('name_english', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        if ($groupId = $request->input('dorm_group_id')) {
            $studentQuery->where('dorm_group_id', $groupId);
        }

        $students = $studentQuery->get();

        return view('meeting_sat_sunday.index', compact('meetings', 'students', 'groups'));
    }

    public function updateStudentAttendance(Request $request, Student $student)
    {
        $validated = $request->validate([
            'sat_sun_full_time'  => 'required|integer|min:0',
            'sat_sun_absent'     => 'required|integer|min:0',
            'sat_sun_permission' => 'required|integer|min:0',
        ]);

        $student->update($validated);

        if ($student->sat_sun_absent >= 2 || $student->sat_sun_permission >= 4) {
            AdminNotification::create([
                'title'   => 'ការព្រមានអវត្តមានសិស្ស (Sat-Sun Meeting)',
                'message' => "សិស្សឈ្មោះ {$student->name_khmer} (ID: {$student->student_ID}) មាន Absent: {$student->sat_sun_absent} ដង ឬ Permission: {$student->sat_sun_permission} ដង",
                'type'    => 'updated',
                'is_read' => false,
            ]);
        }

        // កែសម្រួលត្រង់នេះ៖ ប្រើ meeting-sat-sunday.index
        return redirect()->route('meeting-sat-sunday.index')
            ->with('success', "បានកត់ត្រាវត្តមានសម្រាប់សិស្ស {$student->name_khmer} ដោយជោគជ័យ។");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'meetting_name' => 'required|string|max:255',
            'start'         => 'required|date',
            'stop'          => 'required|date|after:start',
        ]);

        MeetingSatSunday::create($validated);

        // កែសម្រួលត្រង់នេះ៖ ប្រើ meeting-sat-sunday.index
        return redirect()->route('meeting-sat-sunday.index')
            ->with('success', 'Meeting created successfully.');
    }

    public function update(Request $request, $id)
    {
        $meeting = MeetingSatSunday::findOrFail($id);

        $validated = $request->validate([
            'meetting_name' => 'required|string|max:255',
            'start'         => 'required|date',
            'stop'          => 'required|date|after:start',
        ]);

        $meeting->update($validated);

        // កែសម្រួលត្រង់នេះ៖ ប្រើ meeting-sat-sunday.index
        return redirect()->route('meeting-sat-sunday.index')
            ->with('success', 'Meeting updated successfully.');
    }

    public function destroy($id)
    {
        $meeting = MeetingSatSunday::findOrFail($id);
        $meeting->delete();

        // កែសម្រួលត្រង់នេះ៖ ប្រើ meeting-sat-sunday.index
        return redirect()->route('meeting-sat-sunday.index')
            ->with('success', 'Meeting deleted successfully.');
    }
}