<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sistem Perpustakaan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        {{-- CARD LOGIN --}}
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">

            {{-- HEADER --}}
            <div class="bg-slate-900 px-8 py-8 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-indigo-600
                            flex items-center justify-center
                            text-white text-2xl font-bold shadow-lg">
                    P
                </div>

                <h1 class="text-xl font-bold text-white mt-4">
                    Sistem Perpustakaan RFID
                </h1>

                <p class="text-sm text-slate-400 mt-1">
                    Politeknik Negeri Semarang
                </p>

            </div>


            {{-- FORM LOGIN --}}
            <div class="p-8">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-slate-800">
                        Login Admin
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Silakan masuk untuk mengelola sistem perpustakaan.
                    </p>
                </div>


                {{-- PESAN BERHASIL --}}
                @if(session('success'))

                    <div class="mb-5 rounded-xl
                                bg-emerald-50
                                border border-emerald-200
                                px-4 py-3
                                text-sm text-emerald-700">

                        {{ session('success') }}

                    </div>

                @endif


                {{-- PESAN ERROR --}}
                @if(session('error'))

                    <div class="mb-5 rounded-xl
                                bg-red-50
                                border border-red-200
                                px-4 py-3
                                text-sm text-red-700">

                        {{ session('error') }}

                    </div>

                @endif


                {{-- VALIDATION ERROR --}}
                @if($errors->any())

                    <div class="mb-5 rounded-xl
                                bg-red-50
                                border border-red-200
                                px-4 py-3
                                text-sm text-red-700">

                        @foreach($errors->all() as $error)

                            <p>{{ $error }}</p>

                        @endforeach

                    </div>

                @endif


                {{-- FORM --}}
                <form
                    action="{{ route('login.process') }}"
                    method="POST"
                >

                    @csrf


                    {{-- USERNAME --}}
                    <div class="mb-5">

                        <label
                            for="username"
                            class="block text-sm font-semibold
                                   text-slate-700 mb-2"
                        >
                            Username
                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            autofocus
                            class="w-full px-4 py-3 rounded-xl
                                   border border-slate-300
                                   focus:outline-none
                                   focus:ring-2
                                   focus:ring-indigo-500
                                   focus:border-indigo-500
                                   text-sm"
                        >

                    </div>


                    {{-- PASSWORD --}}
                    <div class="mb-6">

                        <label
                            for="password"
                            class="block text-sm font-semibold
                                   text-slate-700 mb-2"
                        >
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            class="w-full px-4 py-3 rounded-xl
                                   border border-slate-300
                                   focus:outline-none
                                   focus:ring-2
                                   focus:ring-indigo-500
                                   focus:border-indigo-500
                                   text-sm"
                        >

                    </div>


                    {{-- LOGIN BUTTON --}}
                    <button
                        type="submit"
                        class="w-full py-3 rounded-xl
                               bg-indigo-600
                               hover:bg-indigo-700
                               text-white
                               text-sm font-semibold
                               transition
                               shadow-sm"
                    >
                        Login
                    </button>

                </form>

            </div>

        </div>


        {{-- FOOTER --}}
        <p class="text-center text-xs text-slate-400 mt-5">
            Sistem Perpustakaan RFID · Politeknik Negeri Semarang
        </p>

    </div>

</body>

</html>