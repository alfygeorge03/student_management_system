<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

  <div class="bg-white p-6 rounded-2xl shadow-lg">

    <div class="flex justify-between items-center mb-5">

        <h2 class="text-2xl font-bold text-gray-700">

            Students List

        </h2>

        <a href="{{ route('students.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">

            + Add Student

        </a>

    </div>
    <div class="bg-white p-6 rounded-2xl shadow-lg">

    @if(session('success'))

        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">

            {{ session('success') }}

        </div>

    @endif

    <div class="mb-4">

    <label class="font-semibold">Select Attendance Date</label>

    <input type="date"
           id="attendance-date"
           value="{{ request('date', date('Y-m-d')) }}"
           class="border rounded-lg px-4 py-2">

    </div>

    <table id="studentsTable"
           class="display w-full">

        <thead class="bg-blue-600 text-white">

    <tr>

        <th>Name</th>
        <th>Email</th>
        <th>Class</th>
        <th>Roll No</th>
        <th>Phone</th>
        <th>Attendance</th>
        

    </tr>

</thead>

<tbody>

@foreach($students as $student)

@php

$attendance = \App\Models\Attendance::where('student_id', $student->id)
               ->where('date', request('date', date('Y-m-d')))
                ->first();

@endphp

<tr class="hover:bg-gray-100 transition">

    <td>{{ $student->user->name }}</td>

    <td>{{ $student->user->email }}</td>

    <td>{{ $student->class }}</td>

    <td>{{ $student->roll_no }}</td>

    <td>{{ $student->phone }}</td>

    <!-- Attendance Toggle -->
    <td>

        <button
            id="attendance-btn-{{ $student->id }}"

            onclick="toggleAttendance({{ $student->id }})"

            class="px-4 py-2 rounded-lg text-white font-semibold
            {{ $attendance && $attendance->status == 'Present'
                ? 'bg-green-600 hover:bg-green-700'
                : 'bg-gray-500 hover:bg-gray-600' }}">

            {{ $attendance && $attendance->status == 'Present'
                ? '✔ Present'
                : '✖ Absent' }}

        </button>

    </td>

   
  

</tr>

@endforeach

</tbody>

    </table>

</div>

<script>

document.addEventListener("DOMContentLoaded", function () {

    $('#studentsTable').DataTable({

        responsive: true,

        pageLength: 5,

        language: {

            search: "🔍 Search Students:",

            lengthMenu: "Show _MENU_ Students",

        }

    });

});

</script>
<script>

function toggleAttendance(studentId)
{
    fetch("{{ route('attendance.toggle') }}", {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'X-CSRF-TOKEN': '{{ csrf_token() }}'

        },

        body: JSON.stringify({

            student_id: studentId,
            attendance_date: document.getElementById('attendance-date').value

        })

    })

    .then(response => response.json())

    .then(data => {

        let btn = document.getElementById('attendance-btn-' + studentId);

        if(data.status == 'Present')
        {
            btn.innerHTML = '✔ Present';

            btn.classList.remove('bg-gray-500','hover:bg-gray-600');

            btn.classList.add('bg-green-600','hover:bg-green-700');
        }
        else
        {
            btn.innerHTML = '✖ Absent';

            btn.classList.remove('bg-green-600','hover:bg-green-700');

            btn.classList.add('bg-gray-500','hover:bg-gray-600');
        }

    });

}

</script>
<script>

document.getElementById('attendance-date')

.addEventListener('change', function () {

    let selectedDate = this.value;

    window.location.href = "?date=" + selectedDate;

});

</script>
</x-app-layout>
