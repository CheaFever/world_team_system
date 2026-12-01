<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\DormGroup;
use App\Models\MeetingMondayWednesday;
use App\Models\Student;
use Illuminate\Http\Request;

class MeetingMondayWednesdayController extends Controller
{
    public function index(Request $request)
    {
        $meetings = MeetingMondayWednesday::all();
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

        return view('meeting_monday_wednesday.index', compact('meetings', 'students', 'groups'));
    }

    public function updateStudentAttendance(Request $request, Student $student)
    {
        $validated = $request->validate([
            'mw_full_time'  => 'required|integer|min:0',
            'mw_absent'     => 'required|integer|min:0',
            'mw_permission' => 'required|integer|min:0',
        ]);

        $student->update($validated);

        if ($student->mw_absent >= 2 || $student->mw_permission >= 4) {
            AdminNotification::create([
                'title'   => 'ការព្រមានអវត្តមានសិស្ស (Mon-Wed Meeting)',
                'message' => "សិស្សឈ្មោះ {$student->name_khmer} (ID: {$student->student_ID}) មាន Absent: {$student->mw_absent} ដង ឬ Permission: {$student->mw_permission} ដង",
                'type'    => 'updated',
                'is_read' => false,
            ]);
        }

        return redirect()->route('meeting-mw.index')
            ->with('success', "បានកត់ត្រាវត្តមានសម្រាប់សិស្ស {$student->name_khmer} ដោយជោគជ័យ។");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'meeting_name' => 'required|string|max:255',
            'start'        => 'required|date',
            'stop'         => 'required|date|after:start',
        ]);

        MeetingMondayWednesday::create($validated);

        return redirect()->route('meeting-mw.index')
            ->with('success', 'Meeting created successfully.');
    }

    public function update(Request $request, $id)
    {
        $meeting = MeetingMondayWednesday::findOrFail($id);

        $validated = $request->validate([
            'meeting_name' => 'required|string|max:255',
            'start'        => 'required|date',
            'stop'         => 'required|date|after:start',
        ]);

        $meeting->update($validated);

        return redirect()->route('meeting-mw.index')
            ->with('success', 'Meeting updated successfully.');
    }

    public function destroy($id)
    {
        $meeting = MeetingMondayWednesday::findOrFail($id);
        $meeting->delete();

        return redirect()->route('meeting-mw.index')
            ->with('success', 'Meeting deleted successfully.');
    }
}