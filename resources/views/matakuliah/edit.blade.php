<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Mata kuliah
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <form action="{{ route('mahasiswa.update', $matkul->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700">MataKuliah</label>
                        <input type="text" name="MataKuliah" value=" {{ old('MataKuliah',$matkul->MataKuliah) }}"
                            class="border rounded w-full px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">semester</label>
                        <input type="text" name="semester" value="{{ old('semester', $matkul->semester) }}"
                            class="border rounded w-full px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">NamaDosen</label>
                        <input type="text" name="NamaDosen" value="{{ old('NamaDosen', $matkul->NamaDosen) }}"
                            class="border rounded w-full px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">sks</label>
                        <input type="text" name="sks" value="{{ old('sks', $matkul->sks) }}"
                            class="border rounded w-full px-3 py-2">
                    </div>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>