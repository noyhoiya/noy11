<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ເຂົ້າສູ່ລະບົບ - ສູນການເງິນ</title>
    <link href="https://cdn.tailwindcss.com/3.3.2/tailwind.min.css" rel="stylesheet">
    <link href="https://resource.trickle.so/vendor_lib/unpkg/lucide-static@0.516.0/font/lucide.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <div class="mx-auto w-16 h-16 rounded-lg bg-green-600 flex items-center justify-center">
                    <div class="icon-dollar-sign text-2xl text-white"></div>
                </div>
                <h2 class="mt-6 text-3xl font-bold text-gray-900">ສູນການເງິນ</h2>
                <p class="mt-2 text-sm text-gray-600">ເຂົ້າສູ່ບັນຊີຂອງທ່ານ</p>
            </div>
            
            <form class="mt-8 space-y-6" method="POST" action="/login">
                @csrf
                
                @if($errors->any())
                    <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        @foreach($errors->all() as $error)
                            <p class="text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="space-y-4">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">ຊື່ຜູ້ໃຊ້</label>
                        <input id="username" name="username" type="text" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"
                               value="{{ old('username') }}">
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">ລະຫັດຜ່ານ</label>
                        <input id="password" name="password" type="password" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    ເຂົ້າສູ່ລະບົບ
                </button>
            </form>
            
            <div class="text-center">
                <p class="text-xs text-gray-500">
                    ການເຂົ້າສູ່ລະບົບເລີ່ມຕົ້ນ: admin / password
                </p>
            </div>
        </div>
    </div>
</body>
</html>
