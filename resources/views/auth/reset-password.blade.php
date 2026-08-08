<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إعادة تعيين كلمة المرور - أجارات</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-white overflow-hidden">
    <div class="flex min-h-screen">
        
        <!-- القسم الأيمن: النموذج -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 sm:px-16 md:px-24 xl:px-32 relative z-10 bg-white">
            
            <div class="mb-6">
                <a href="/" class="text-2xl font-black text-blue-600 mb-6 inline-block">أجارات</a>
                <h2 class="text-3xl font-extrabold text-gray-900 mb-2">كلمة مرور جديدة 🔒</h2>
                <p class="text-gray-500 text-sm font-medium">أدخل بياناتك وكلمة المرور الجديدة لتحديث حسابك.</p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1">البريد الإلكتروني</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-1">كلمة المرور الجديدة</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm">
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-1">تأكيد كلمة المرور</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs" />
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition shadow-md text-base mt-2">
                    تحديث كلمة المرور
                </button>
            </form>
        </div>

        <!-- القسم الأيسر: الصورة الجمالية -->
        <div class="hidden lg:block lg:w-1/2 relative bg-gray-900 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?q=80&w=2071&auto=format&fit=crop" alt="أمان الحساب" class="absolute inset-0 w-full h-full object-cover opacity-50 mix-blend-overlay">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
            
            <div class="absolute bottom-16 right-16 left-16 text-white text-right">
                <h3 class="text-4xl font-black mb-4 leading-tight">حماية عالية وأمان تام</h3>
                <p class="text-xl text-gray-300 font-medium max-w-lg">اختر كلمة مرور قوية لحماية حسابك وحجوزاتك بكل ثقة.</p>
            </div>
        </div>

    </div>
</body>
</html>