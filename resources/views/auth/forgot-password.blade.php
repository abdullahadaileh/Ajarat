<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>استعادة كلمة المرور - أجارات</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-white overflow-hidden">
    <div class="flex min-h-screen">
        
        <!-- القسم الأيمن: النموذج -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 sm:px-16 md:px-24 xl:px-32 relative z-10 bg-white">
            
            <div class="mb-8">
                <a href="/" class="text-2xl font-black text-blue-600 mb-6 inline-block">أجارات</a>
                <h2 class="text-3xl font-extrabold text-gray-900 mb-2">نسيت كلمة المرور؟ 🔑</h2>
                <p class="text-gray-500 text-sm font-medium leading-relaxed">
                    لا تقلق! فقط أدخل بريدك الإلكتروني المسجل وسنرسل لك رابطاً لإعادة تعيين كلمة المرور بكل سهولة.
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1">البريد الإلكتروني</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition shadow-md text-lg">
                    إرسال رابط الاستعادة
                </button>
            </form>

            <p class="mt-8 text-center text-gray-600 font-medium">
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-bold underline transition">العودة لتسجيل الدخول</a>
            </p>
        </div>

        <!-- القسم الأيسر: الصورة الجمالية -->
        <div class="hidden lg:block lg:w-1/2 relative bg-gray-900 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2069&auto=format&fit=crop" alt="دعم فني" class="absolute inset-0 w-full h-full object-cover opacity-50 mix-blend-overlay">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
            
            <div class="absolute bottom-16 right-16 left-16 text-white text-right">
                <h3 class="text-4xl font-black mb-4 leading-tight">نحن هنا لمساعدتك دائماً</h3>
                <p class="text-xl text-gray-300 font-medium max-w-lg">استرجع حسابك في ثوانٍ قليلة وتابع إدارة قاعاتك وحجوزاتك بكل أمان.</p>
            </div>
        </div>

    </div>
</body>
</html>