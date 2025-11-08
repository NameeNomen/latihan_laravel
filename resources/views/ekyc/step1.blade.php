<style>
    /* #we{
        padding:20px;
        margin:20px;
        font-size:30px;
        font-family: "Comic Sans MS", "Comic Sans";
        font-weight: bold;
        background-image:linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)),url(../gambar/5.jpg);
         background-size: contain; 
         background-position:center;
         background-repeat:no-repeat; */
        
    /* }
    #we input,
    #we textarea,
    #we button{
        background-color:transparent;
        border: dashed 2px black;
        font-size:20px;
        font-weight:normal;
        color:black;
    } */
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

        <form action="{{ route('ekyc.storeStep1') }}" method="POST" enctype="multipart/form-data" >
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $ekyc->nama ?? '') }}" class="w-full border-gray-300 rounded-md p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">NIK</label>
                <input type="text" name="nik" value="{{ old('nik', $ekyc->nik ?? '') }}" class="w-full border-gray-300 rounded-md p-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $ekyc->tanggal_lahir ?? '') }}" class="w-full border-gray-300 rounded-md p-2" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full border-gray-300 rounded-md p-2" required>{{ old('alamat', $ekyc->alamat ?? '') }}</textarea>
            </div>

           <div class="flex justify-end">
            @if ($ekyc && $ekyc->status === 'submitted')
                <a href="{{ route('ekyc.step2') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Lanjut ke Step 2
                </a>
            @else
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan & Lanjut Step 2
                </button>
            @endif
        </div>

        </form>
    </div>
</x-app-layout>
<!-- <script>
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
</script> -->
