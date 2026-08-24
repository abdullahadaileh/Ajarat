@extends('landingpage.layouts.master')

@section('content')
<div class="bg-gray-50 min-h-screen py-16" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-blue-600 font-bold tracking-wider mb-2 uppercase text-sm block">دعنا نتحدث</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">تواصل معنا</h1>
            <p class="text-gray-500 text-lg">نحن هنا لمساعدتك والإجابة على استفساراتك على مدار الساعة.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- معلومات التواصل -->
            <div class="bg-gray-900 text-white rounded-2xl p-8 shadow-xl flex flex-col justify-between">
                <div>
                    <h3 class="text-2xl font-bold mb-6">معلومات الاتصال</h3>
                    <p class="text-gray-400 mb-8 leading-relaxed">فريق الدعم الفني في منصة أجارات جاهز دائماً لتلبية احتياجاتك وحل أي مشكلة قد تواجهك.</p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="bg-blue-600/20 p-3 rounded-lg text-blue-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold mb-1">البريد الإلكتروني</h4>
                                <p class="text-gray-400 text-sm">e.ajarat.e@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- نموذج التواصل -->
            <div class="lg:col-span-2 bg-white rounded-2xl p-8 md:p-10 shadow-sm border border-gray-100">
                
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-4 rounded-xl mb-6 flex items-center gap-3">
                        <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- تعبئة تلقائية لبيانات المستخدم المسجل -->
                        <div>
                            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">الاسم الكامل</label>
                            <input type="text" name="name" id="name" value="{{ old('name', auth()->check() ? auth()->user()->name : '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 transition">
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">البريد الإلكتروني</label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 transition">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-bold text-gray-700 mb-2">الموضوع</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 transition">
                        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-bold text-gray-700 mb-2">الرسالة</label>
                        <textarea name="message" id="message" rows="5" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 transition">{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 transition shadow-lg flex items-center justify-center gap-2">
                        إرسال الرسالة
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection