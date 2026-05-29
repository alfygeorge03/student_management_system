<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
   public function index()
    {
        $students = Student::all();

        return view('attendance.index', compact('students'));
    }

   public function toggle(Request $request)
    {
    $attendance = Attendance::where('student_id', $request->student_id)

        ->where('date', $request->attendance_date)

        ->first();

    if ($attendance)
    {
        if($attendance->status == 'Present')
        {
            $attendance->update([
                'status' => 'Absent'
            ]);

            return response()->json([
                'status' => 'Absent'
            ]);
        }
        else
        {
            $attendance->update([
                'status' => 'Present'
            ]);

            return response()->json([
                'status' => 'Present'
            ]);
        }
    }
    else
    {
        Attendance::create([

            'student_id' => $request->student_id,

            'date' => $request->attendance_date,

            'status' => 'Present'

        ]);

        return response()->json([
            'status' => 'Present'
        ]);
    }
}
}
