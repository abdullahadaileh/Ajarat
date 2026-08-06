<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="/" class="text-2xl font-bold text-blue-600">منصة أجارات</a>
            </div>
            
            <div class="flex items-center space-x-6 space-x-reverse">
                <a href="/" class="text-gray-700 hover:text-blue-600 font-semibold">الرئيسية</a>
                <a href="#" class="text-gray-700 hover:text-blue-600 font-semibold">تصفح القاعات</a>
                <a href="#" class="text-gray-700 hover:text-blue-600 font-semibold">من نحن</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition">لوحة التحكم</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-semibold">تسجيل الدخول</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition shadow">حساب جديد</a>
                @endauth
            </div>
        </div>
    </div>
</nav>