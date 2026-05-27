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

    <table id="studentsTable"
           class="display w-full">

        <thead class="bg-blue-600 text-white">

            <tr>

                <th>Name</th>
                <th>Email</th>
                <th>Class</th>
                <th>Roll No</th>
                <th>Phone</th>
                <th>Action</th>

            </tr>

        </thead>

        <tbody>

            @foreach($students as $student)

            <tr class="hover:bg-gray-100 transition">

                <td>{{ $student->user->name }}</td>

                <td>{{ $student->user->email }}</td>

                <td>{{ $student->class }}</td>

                <td>{{ $student->roll_no }}</td>

                <td>{{ $student->phone }}</td>

                <td class="flex gap-2">

                    <a href="{{ route('students.edit',$student->id) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">

                        Edit

                    </a>

                    <form method="POST"
                          action="{{ route('students.destroy',$student->id) }}">

                        @csrf

                        @method('DELETE')

                        <button type="submit" onclick="return confirm('Are you sure to delete?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">

                            Delete

                        </button>

                    </form>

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
</x-app-layout>
