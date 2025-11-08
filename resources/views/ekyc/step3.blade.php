<style>
    /* 🎨 Perbaikan CSS: Menghilangkan properti yang tidak berfungsi tanpa gambar */
    #we {
        padding: 20px;
        margin: 20px;
        font-size: 30px;
        font-family: "Comic Sans MS", "Comic Sans";
        font-weight: bold;
        /* Menjaga linear-gradient sebagai background */
        background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5));
    }
    #we input,
    #we textarea,
    #we button,
    #we select { /* Tambahkan select untuk konsistensi */
        background-color: transparent;
        border: dashed 2px black;
        font-size: 20px;
        font-weight: normal;
        color: black;
    }
    /* Menambahkan gaya untuk file input agar tetap konsisten */
    #we input[type="file"] {
        border: dashed 2px black;
    }
</style>

<x-app-layout class="flex items-center justify-center min-h-screen">
    {{-- Mengubah w-full menjadi max-w-2xl agar tetap di tengah seperti step 4 --}}
    <div class="max-w-2xl w-full mx-auto bg-white p-8 rounded-lg shadow mt-8" id="we">
        <h2 class="text-xl font-semibold mb-4 text-center">E-KYC Langkah 3</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 mb-4 rounded text-lg font-normal">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                <ul class="list-disc ml-4 text-lg font-normal">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ekyc.step3.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 font-normal">
            @csrf
            
            {{-- 🚨 PENTING: Controller harus mengirim data pendaftaran sebagai $data atau $ekyc. 
                 Di bawah ini diasumsikan menggunakan $data untuk konsistensi. --}}

            <div class="mb-4">
                <label for="asal_sd" class="block text-sm font-medium mb-1">Asal SD</label>
                {{-- KOREKSI: Mengganti $ekyc menjadi $data --}}
                <input type="text" name="asal_sd" id="asal_sd" value="{{ old('asal_sd', $data->asal_sd ?? '') }}" class="w-full border-gray-300 rounded-md p-2" required>
                @error('asal_sd') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="asal_smp" class="block text-sm font-medium mb-1">Asal SMP</label>
                {{-- KOREKSI: Mengganti $ekyc menjadi $data --}}
                <input type="text" name="asal_smp" id="asal_smp" value="{{ old('asal_smp', $data->asal_smp ?? '') }}" class="w-full border-gray-300 rounded-md p-2" required>
                @error('asal_smp') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="asal_sma" class="block text-sm font-medium mb-1">Asal SMA</label>
                {{-- KOREKSI: Mengganti $ekyc menjadi $data --}}
                <input type="text" name="asal_sma" id="asal_sma" value="{{ old('asal_sma', $data->asal_sma ?? '') }}" class="w-full border-gray-300 rounded-md p-2" required>
                @error('asal_sma') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="file_kk" class="block text-sm font-medium text-gray-700">Upload Kartu Keluarga (KK)</label>
                <input type="file" name="file_kk" id="file_kk" class="mt-1 block w-full border-gray-300 rounded-md">
                @error('file_kk') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror

                @if ($data && $data->file_kk)
                    <p class="text-sm text-gray-600 mt-1">File saat ini:</p>
                    <a href="{{ asset('storage/' . $data->file_kk) }}" target="_blank"
                    class="text-blue-600 underline">Lihat KK</a>
                @endif
            </div>

            <div class="mb-4">
                <label for="file_ijazah" class="block text-sm font-medium text-gray-700">Upload Ijazah</label>
                <input type="file" name="file_ijazah" id="file_ijazah" class="mt-1 block w-full border-gray-300 rounded-md">
                @error('file_ijazah') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror

                @if ($data && $data->file_ijazah)
                    <p class="text-sm text-gray-600 mt-1">File saat ini:</p>
                    <a href="{{ asset('storage/' . $data->file_ijazah) }}" target="_blank"
                       class="text-blue-600 underline">Lihat Ijazah</a> {{-- 🐞 BUG FIX: Mengubah 'Lihat KK' menjadi 'Lihat Ijazah' --}}
                @endif
            </div>
            
            <div class="flex justify-start items-center mt-[120px]">
    <a href="{{ route('ekyc.step2') }}" class="text-sm text-gray-500 hover:text-gray-700">
        <button type="button" class=" btn p-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            &laquo; Kembali ke Step 2
        </button>
    </a>
    </a>
</div>
            @if ($data && $data->status === 'submitted')
            <div class="flex justify-end items-center mt-8">
                <a href="{{ route('ekyc.step4') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Lanjut ke Step 3
                </a>
            </div>
            @else
            <div class="flex justify-end items-center mt-8">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan & Lanjut Step 3
                </button>
            </div>
            @endif
        
        </form>
    </div>
</x-app-layout>