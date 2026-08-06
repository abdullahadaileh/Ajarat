@extends('landingpage.layouts.master')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        

        <a href="/" class="text-blue-600 hover:text-blue-800 font-semibold mb-6 inline-block">&rarr; العودة للرئيسية</a>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
                

                <div class="p-8 md:p-12">
                    <div class="uppercase tracking-wide text-sm text-blue-600 font-bold mb-1">تفاصيل القاعة</div>
                    <h1 class="text-3xl font-extrabold text-gray-900 mb-4">{{ $hall->name }}</h1>
                    
                    <div class="flex items-center text-gray-600 mb-6 gap-4">
                        <span class="flex items-center font-bold text-gray-900 text-xl">
                            {{ $hall->price }} دينار <span class="text-sm font-normal text-gray-500 mr-1">/ للحجز</span>
                        </span>
                        <span class="flex items-center bg-gray-100 px-3 py-1 rounded-full text-sm">
                            <svg class="w-4 h-4 ml-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            تتسع لـ {{ $hall->capacity }} شخص
                        </span>
                    </div>

                    <div class="prose text-gray-600 mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">الوصف:</h3>
                        <p>{{ $hall->description ?? 'لا يوجد وصف متاح.' }}</p>
                    </div>
                </div>


                <div class="bg-gray-50 p-8 md:p-12 border-r border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">احجز هذه القاعة</h3>
                    
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @auth

                    <form action="{{ route('bookings.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="hall_id" value="{{ $hall->id }}">
                            <input type="hidden" name="total_price" value="{{ $hall->price }}">

                            <div class="mb-4">
                                <label for="booking_date" class="block text-sm font-medium text-gray-700 mb-1">تاريخ الحجز</label>
                                <input type="date" name="booking_date" id="booking_date" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div>
                                    <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1">وقت البداية</label>
                                    <input type="time" name="start_time" id="start_time" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="end_time" class="block text-sm font-medium text-gray-700 mb-1">وقت النهاية</label>
                                    <input type="time" name="end_time" id="end_time" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition">
                                تأكيد الحجز
                            </button>
                        </form>
                    @else
                        <div class="text-center py-10 bg-white rounded-lg border border-gray-200">
                            <p class="text-gray-600 mb-4">يجب عليك تسجيل الدخول لتتمكن من الحجز.</p>
                            <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 inline-block">تسجيل الدخول</a>
                        </div>
                    @endauth
                </div>

            </div>
        </div>
    </div>
</div>
@endsection