<x-app-layout>

    <x-slot name="header">

        <h2 class="font-bold text-2xl text-gray-800 leading-tight">

            Add Student

        </h2>

    </x-slot>

    <div class="py-10">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-2xl rounded-2xl overflow-hidden">

                <!-- Top Header -->

                <div class="bg-blue-600 px-6 py-4 flex justify-between items-center">

                    <h2 class="text-white text-2xl font-bold">

                        Student Registration

                    </h2>

                    <a href="{{ route('students.index') }}"
                       class="bg-white text-blue-600 px-4 py-2 rounded-lg shadow hover:bg-gray-100">

                        ← Back

                    </a>

                </div>
                <div class="bg-white p-6 rounded-2xl shadow-lg">

                    @if(session('success'))

                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">

                            {{ session('success') }}

                        </div>

                    @endif

                <!-- Form -->

                <div class="p-8">

                    <form method="POST"
                          action="{{ route('students.store') }}">

                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Name -->

                            <div>

                                <label class="block mb-2 font-semibold text-gray-700">

                                    Student Name

                                </label>

                                <input type="text"
                                       name="name"
                                       placeholder="Enter Student Name"
                                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>

                            </div>
                            <!-- Password -->

                            <div>

                                <label class="block mb-2 font-semibold text-gray-700">

                                    Password

                                </label>

                                <input type="password"
                                       name="password"
                                       placeholder="Enter Password"
                                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>

                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />

                            </div>
                            <div>

                                <label class="block mb-2 font-semibold text-gray-700">

                                   Confirm Password

                                </label>

                                <input type="password"
                                       name="password_confirmation" value=""
                                       placeholder="Enter Confirm Password"
                                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none" required autocomplete="new-password" />
                                       

                            </div>

                            <!-- Email -->

                            <div>

                                <label class="block mb-2 font-semibold text-gray-700">

                                    Email Address

                                </label>

                                <input type="email"
                                       name="email"
                                       placeholder="Enter Email"
                                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>

                            </div>

                            <!-- Class -->

                            <div>

                                <label class="block mb-2 font-semibold text-gray-700">

                                    Class

                                </label>

                                <input type="text"
                                       name="class"
                                       placeholder="Enter Class"
                                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>

                            </div>

                            <!-- Roll Number -->

                            <div>

                                <label class="block mb-2 font-semibold text-gray-700">

                                    Roll Number

                                </label>

                                <input type="text"
                                       name="roll_no"
                                       placeholder="Enter Roll Number"
                                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>

                            </div>

                            <!-- Phone -->

                            <div>

                                <label class="block mb-2 font-semibold text-gray-700">

                                    Phone Number

                                </label>

                                <input type="text"
                                       name="phone"
                                       placeholder="Enter Phone Number"
                                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>

                            </div>

                        </div>

                        <!-- Address -->
{{-- 
                        <div class="mt-6">

                            <label class="block mb-2 font-semibold text-gray-700">

                                Address

                            </label>

                           <textarea name="address"
                                      rows="4"
                                      placeholder="Enter Address"
                                      class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
 
                        </div> --}}
 
                        <!-- Buttons -->

                        <div class="mt-8 flex gap-4">

                            <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300">

                                Save Student

                            </button>

                            <a href="{{ route('students.index') }}"
                               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-xl shadow">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>