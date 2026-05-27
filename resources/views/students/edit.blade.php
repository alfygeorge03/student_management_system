<x-app-layout>

    <x-slot name="header">

        <h2 class="font-bold text-2xl text-gray-800">

            Edit Student

        </h2>

    </x-slot>

    <div class="py-10">

        <div class="max-w-4xl mx-auto">

            <div class="bg-white shadow-2xl rounded-2xl p-8">

                <form method="POST"
                      action="{{ route('students.update', $student->id) }}">

                    @csrf

                    @method('PUT')

                    <div class="grid grid-cols-2 gap-6">

                        <div>

                            <label>Name</label>

                            <input type="text"
                                   name="name"
                                   value="{{ $student->user->name }}"
                                   class="w-full border rounded-lg p-3">

                        </div>

                        <div>

                            <label>Email</label>

                            <input type="email"
                                   name="email"
                                   value="{{ $student->user->email }}"
                                   class="w-full border rounded-lg p-3">

                        </div>

                        <div>

                            <label>Class</label>

                            <input type="text"
                                   name="class"
                                   value="{{ $student->class }}"
                                   class="w-full border rounded-lg p-3">

                        </div>

                        <div>

                            <label>Roll No</label>

                            <input type="text"
                                   name="roll_no"
                                   value="{{ $student->roll_no }}"
                                   class="w-full border rounded-lg p-3">

                        </div>

                        <div>

                            <label>Phone</label>

                            <input type="text"
                                   name="phone"
                                   value="{{ $student->phone }}"
                                   class="w-full border rounded-lg p-3">

                        </div>

                    </div>

                    {{-- <div class="mt-6">

                        <label>Address</label>

                        <textarea name="address"
                                  class="w-full border rounded-lg p-3">{{ $student->address }}</textarea>

                    </div> --}}

                    <button type="submit"
                            class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                        Update Student

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>