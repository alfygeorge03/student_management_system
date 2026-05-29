<div class="w-64 min-h-screen bg-blue-900 text-white fixed">

    <div class="p-6 text-2xl font-bold border-b border-blue-700">
        School Management System
    </div>

    <ul class="mt-6 space-y-2">

        <li>
            <a href="{{ route('dashboard') }}"
               class="block px-6 py-3 hover:bg-blue-700 rounded-lg">
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('students.index') }}"
            class="block px-6 py-3 hover:bg-blue-700 rounded-lg">

                <i class="fa fa-user-graduate mr-2"></i>

                Students

            </a>
        </li>

        <li>
            <a href="{{ route('attendance') }}"
               class="block px-6 py-3 hover:bg-blue-700 rounded-lg">
                Attendance
            </a>
        </li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="w-full text-left px-6 py-3 hover:bg-red-600">

                    <i class="fa fa-sign-out-alt mr-2"></i>

                    Logout

                </button>
            </form>
        </li>

    </ul>

</div>