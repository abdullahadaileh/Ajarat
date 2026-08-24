<nav class="bg-white shadow-sm border-b border-gray-100 relative z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <!-- 1. الشعار (يمين) -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="bg-blue-600 text-white p-2 rounded-lg shadow-md group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <span class="text-2xl font-black tracking-tight text-gray-900">أجارات</span>
                </a>
            </div>

            <!-- 2. روابط التنقل (الوسط) -->
<!-- 2. روابط التنقل (الوسط) -->
            <div class="hidden md:flex items-center space-x-8 space-x-reverse">
                <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    الرئيسية
                </x-nav-link>
                
                <x-nav-link :href="route('explore.index')" :active="request()->routeIs('explore.*')">
                    تصفح القاعات
                </x-nav-link>

                <!-- تم ربط "كيف نعمل؟" بقسم حقيقي في الصفحة الرئيسية لتجنب الروابط الميتة -->
                <x-nav-link :href="url('/#how-it-works')">
                    كيف نعمل؟
                </x-nav-link>

                <!-- إضافة رابط من نحن -->
                <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                    من نحن
                </x-nav-link>

                <!-- ربط صفحة تواصل معنا بالراوت الجديد -->
                <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                    تواصل معنا
                </x-nav-link>
            </div>
            
            <!-- 3. منطقة المستخدم (يسار) -->
            <div class="flex items-center gap-4">
                @auth
                    <!-- إذا كان المستخدم مالك أو مدير تظهر لوحة التحكم -->
                    @if(Auth::user()->isOwner() || Auth::user()->isSuperAdmin())
                        <a href="{{ route('dashboard') }}" class="bg-gray-900 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-gray-800 transition shadow-md flex items-center gap-2">
                            لوحة التحكم
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                        </a>
                    @else
                        <!-- إذا كان مستخدم عادي (زبون) تظهر قائمة منسدلة -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center gap-2 text-sm font-bold text-gray-700 hover:text-blue-600 focus:outline-none transition">
                                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center font-black text-lg border border-blue-100">
                                        {{ mb_substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                    <span class="hidden sm:block">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')" class="font-bold flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    الملف الشخصي
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 hover:text-red-700 font-bold flex items-center gap-2 border-t border-gray-100 mt-1 pt-1">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        تسجيل الخروج
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    @endif
                @else
                    <!-- أزرار الزوار في حال لم يتم تسجيل الدخول -->
                    <a href="{{ route('login') }}" class="text-gray-700 font-bold hover:text-blue-600 transition px-3">تسجيل الدخول</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-md">حساب جديد</a>
                @endauth
            </div>

        </div>
    </div>
</nav>