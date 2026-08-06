@extends('landingpage.layouts.master')

@section('content')
    
    
    <div class="text-center py-20 bg-blue-50">
        <h1 class="text-5xl font-bold text-gray-900 mb-4">اكتشف واحجز أفضل القاعات بسهولة</h1>
        <p class="text-xl text-gray-600 mb-8">منصتك الأولى لإدارة وحجز قاعات الأفراح، الاجتماعات، ومساحات العمل</p>
        <a href="#" class="bg-blue-600 text-white px-8 py-3 rounded-lg text-lg font-bold hover:bg-blue-700">تصفح القاعات الآن</a>
    </div>

    {{-- @include('landingpage.sections.hero') --}}
    {{-- @include('landingpage.sections.how-it-works') --}}
    @include('landingpage.sections.featured-halls')

@endsection