<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200leading-tight">
            {{__('Data ruangan')}}
        </h2>
        <x-slot>
            <div class="py-12">
                <div class="max-w-7x1 max-auto sm:px-6 lg:px-8">
                    {{--form tambahn ruangan --}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm:rounded-lg mb-6">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="font-semibold text-lg mb-4">Tambah ruangan</h3>
                             <form action="{{route('ruangan.store')}}" method="post" class="space-y-4">
                                @csrf
                                <input type="text" name="NamaRuangan" id="" placeholder="NamaRuangan"
                                class="border-gray-300 rounded-md w-full"
                                ><br>
                                <input type="text" name="kapasitas" id="" placeholder="kapasitas"
                                 class="border-gray-300 rounded-md w-full"
                                ><br>
                                <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                                >simpan</button>
                            </form>
                        </div>
                    </div>
                    {{-- list ruangan--}}
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                             <h3 class="font-semibold text-lg mb-4">List ruangan</h3>
                             <table class="table-auto w-full border">
                                <thead class="bg-gray-200 text-gray-700">
                                    <tr>
                                        <th class="px-4 py-2 border">NamaRuangan ruangan </th>
                                        <th class="px-4 py-2 border">kapasitas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data as $rgn)
                                    <tr>
                                        <td class="px-4 py-2 border">{{$rgn->NamaRuangan}}</td>
                                        <td class="px-4 py-2 border">{{$rgn->kapasitas}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                             </table>
                    </div>
                </div>
            </div>
</x-app-layout>