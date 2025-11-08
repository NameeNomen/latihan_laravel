<x-app-layout>
    <div class="max-w-2x1 mx-auto bg-white p-6 rounded-lg shadow mt-8 text-center">
        <h2 class="text-xl font-extrabold mb-4 text-green-300"> ekyc selesai</h2>

        @if (session('succes'))
        <div class="bg-green-100 text-green-300 p-3 mb-4 rounded">
            {{session('succes')}}

        </div>
        @endif
        @if(session('error'))
        <div class="bg-red-300 text-red-500 p-3 mb-4 roundedd">
            {{session('error')}}
        </div>
        @endif

        <div class="flex flex-col items-center justify-center py-6">
            <svg width="64px" height="64px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="#ff0000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M12 14C8.13401 14 5 17.134 5 21H19C19 17.134 15.866 14 12 14Z" stroke="#00ff11ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
            <p class="text-gray-100 mb-3">
                terimakasih telah menyelesaikan proses registrasi<strong>EKYC</strong>
            </p>
            <p class="text-gray-100 mb-3">
                data anda telah kami simpan dan akan diproses , sabar yah, dah tunggu
            </p>
            <a href="{{route('ekyc.step1')}}" class="bg-blue-500 text-black px-6 py-2 rounded-md hover:bg-blue-500 transition">
                🦝cek lagi</a>
        </div>
    </div>
</x-app-layout>