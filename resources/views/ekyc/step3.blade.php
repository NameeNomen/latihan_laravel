<style>
    #we{
        padding:20px;
        margin:20px;
        font-size:30px;
        font-family: "Comic Sans MS", "Comic Sans";
        font-weight: bold;
        background-image:linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)),url(../gambar/5.jpg);
         background-size: contain; 
         background-position:center;
         background-repeat:no-repeat;
        
    }
    #we input,
    #we textarea,
    #we button{
        background-color:transparent;
        border: dashed 2px black;
        font-size:20px;
        font-weight:normal;
        color:black;
    }
</style>
<x-app-layout class="flex items-center justify-center min-h-screen">
    <div class="w-full mx-auto bg-white p-8 rounded-lg shadow mt-8" id="we">
        <h2 class="text-xl font-semibold mb-4 text-center">E-KYC Langkah 1: Data Pribadi</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                <ul class="list-disc ml-4 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ekyc.storeStep1') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Asal Sd</label>
                <input type="text" name="asal_sd" value="{{ old('asal_sd', $ekyc->asal_sd ?? '') }}" class="w-full border-gray-300 rounded-md p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">asal_smp</label>
                <input type="text" name="asal_smp" value="{{ old('asal_smp', $ekyc->asal_smp ?? '') }}" class="w-full border-gray-300 rounded-md p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">asal sma</label>
                <input type="text" name="asal_sma" value="{{ old('asal_sma', $ekyc->asal_sma ?? '') }}" class="w-full border-gray-300 rounded-md p-2" required>
            </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Upload Kartu Keluarga (KK)</label>
            <input type="file" name="file_kk" class="mt-1 block w-full border-gray-300 rounded-md">

            @if ($data && $data->file_kk)
                <p class="text-sm text-gray-600 mt-1">File saat ini:</p>
                <a href="{{ asset('storage/' . $data->file_kk) }}" target="_blank"
                class="text-blue-600 underline">Lihat KK</a>
            @endif
        </div>
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700">Upload Ijazah</label>
    <input type="file" name="file_ijazah" class="mt-1 block w-full border-gray-300 rounded-md">

    @if ($data && $data->file_ijazah)
        <p class="text-sm text-gray-600 mt-1">File saat ini:</p>
        <a href="{{ asset('storage/' . $data->file_ijazah) }}" target="_blank"
           class="text-blue-600 underline">Lihat KK</a>
    @endif
</div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan dan Lnajut
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageList = [
            '{{ asset('gambar/1.jpg') }}',
            '{{ asset('gambar/2.jpg') }}',
            '{{ asset('gambar/3.jpg') }}',
            '{{ asset('gambar/4.jpg') }}',
            '{{ asset('gambar/5.jpg') }}',
            '{{ asset('gambar/6.jpg') }}',
            '{{ asset('gambar/7.jpg') }}',
            '{{ asset('gambar/8.jpg') }}',
            '{{ asset('gambar/9.jpg') }}',
            '{{ asset('gambar/10.jpg') }}',
            '{{ asset('gambar/11jpg') }}',
            '{{ asset('gambar/12jpg') }}',
            '{{ asset('gambar/13jpg') }}'
        ];

        const overlayColor = 'rgba(255, 255, 255, 0.5)';
        const element = document.getElementById('we');
        let currentIndex = 0;

        function changeBackground() {
            currentIndex = (currentIndex + 1) % imageList.length;
            const newImageUrl = imageList[currentIndex];
            
            const newBackground = `linear-gradient(${overlayColor}, ${overlayColor}), url('${newImageUrl}')`;
            element.style.backgroundImage = newBackground;
        }
        setInterval(changeBackground, 10000); 
    });
</script>
