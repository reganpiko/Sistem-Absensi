<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Absensi RSI Madiun</title>
    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome (CDN) untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-50 flex items-center justify-center min-h-screen relative overflow-hidden">
    
    <!-- Dekorasi Latar Belakang -->
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-brand-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-green-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl z-10 overflow-hidden">
        <!-- Header Card -->
        <div class="bg-brand-600 p-6 text-center">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-md">   
                <img src="{{ asset('/logo-rsi.jpeg') }}" />
            </div>
            <h1 class="text-2xl font-bold text-white">RSI Madiun</h1>
            <p class="text-brand-100 text-sm mt-1">Sistem Informasi Absensi Karyawan</p>
        </div>

        <!-- Form Section -->
        <div class="p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">Silakan Login</h2>

            <!-- Menampilkan pesan error jika login gagal -->
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-md">
                    <div class="flex items-center">
                        <i class="fa-solid fa-circle-exclamation text-red-500 mr-3"></i>
                        <p class="text-sm text-red-700 font-medium">{{ $errors->first() }}</p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                
                <!-- Input NIK -->
                <div>
                    <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">Nomor Induk Karyawan (NIK)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-id-badge text-gray-400"></i>
                        </div>
                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required autofocus
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-brand-500 focus:border-brand-500 sm:text-sm transition duration-150 ease-in-out placeholder-gray-400" 
                            placeholder="Masukkan NIK Anda">
                    </div>
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-brand-500 focus:border-brand-500 sm:text-sm transition duration-150 ease-in-out placeholder-gray-400" 
                            placeholder="Masukkan Password">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                    class="w-full mt-4 flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition duration-150 ease-in-out">
                    <i class="fa-solid fa-right-to-bracket mr-2 mt-0.5"></i> Masuk Sekarang
                </button>
            </form>
        </div>

        <!-- Footer Card -->
        <div class="bg-gray-50 p-4 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-500">&copy; {{ date('Y') }} IT RSI Madiun. All rights reserved.</p>
        </div>
    </div>

</body>
</html>