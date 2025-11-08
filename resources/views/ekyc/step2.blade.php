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
    } */
</style>
<x-app-layout>
    <div class="w-full mx-auto bg-white p-8 rounded-lg shadow mt-8" id="we">
        <h2 class="text-xl font-semibold mb-4 text-center">E-KYC Langkah 2</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif
               <form action="{{ route('ekyc.step2.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="file" name="file_selfie" accept ="image/* " class="w-full border-gray-300 rounded-md p-2" >
            
        @if ($data && $data->file_ktp)
        <p class="text-sm mt-1 gray-500">Sudah upload: {{basename($data->file_ktp)}}</p>
         @endif
        @if ($data && $data->file_ktp)
            <img src="{{asset('storage/'.$data->file_ktp)}}" alt="" class="h-32 rounded mt-2 border">
        @endif

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="file" name="file_selfie" accept ="image/* " class="w-full border-gray-300 rounded-md p-2" >
            
        @if ($data && $data->file_selfie)
        <p class="text-sm mt-1 gray-500">Sudah upload: {{basename($data->file_selfie)}}</p>
         @endif
        @if ($data && $data->file_selfie)
            <img src="{{asset('storage/'.$data->file_selfie)}}" alt="" class="h-32 rounded mt-2 border">
        @endif
        
        <div class="flex justify-start items-center mt-8">
    <a href="{{ route('ekyc.step1') }}" class="text-sm text-gray-500 hover:text-gray-700">
        <button type="button" class=" btn p-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            &laquo; Kembali ke Step 1
        </button>
    </a>
</div>
            <div class="flex justify-end">
            @if ($data && $data->status === 'submitted')
                <a href="{{ route('ekyc.step3') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Lanjut ke Step 3
                </a>
            @else
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan & Lanjut Step 3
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
