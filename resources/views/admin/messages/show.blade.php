<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('تفاصيل الرسالة والرد') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <a href="{{ route('admin.messages.index') }}" class="text-teal-600 font-bold hover:text-teal-800 transition inline-flex items-center gap-1 mb-2">
                &rarr; العودة للقائمة
            </a>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-4 rounded-xl font-bold flex items-center gap-2">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- تفاصيل الرسالة -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="bg-gray-50 px-6 py-4 border-b flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-black text-gray-900">{{ $message->subject }}</h3>
                        <p class="text-sm text-gray-500 mt-1">بواسطة: <span class="font-bold">{{ $message->name }}</span> ({{ $message->email }})</p>
                    </div>
                    <div class="text-left text-sm font-semibold text-gray-500">
                        {{ $message->created_at->format('Y-m-d A h:i') }}
                    </div>
                </div>
                <div class="p-6 text-gray-700 leading-relaxed text-lg whitespace-pre-line">
                    {{ $message->message }}
                </div>
            </div>

            <!-- قسم الرد -->
            @if($message->status === 'replied')
                <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-2xl border border-green-100 mt-6">
                    <div class="px-6 py-4 border-b border-green-200 flex justify-between items-center">
                        <h3 class="text-lg font-black text-green-900">الرد المرسل للعميل</h3>
                        <span class="text-sm font-bold text-green-700">{{ \Carbon\Carbon::parse($message->replied_at)->format('Y-m-d A h:i') }}</span>
                    </div>
                    <div class="p-6 text-green-800 leading-relaxed whitespace-pre-line font-medium">
                        {{ $message->reply_message }}
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-teal-100 mt-6">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">إرسال رد بالبريد الإلكتروني</h3>
                        <form action="{{ route('admin.messages.reply', $message->id) }}" method="POST">
                            @csrf
                            <textarea name="reply_message" rows="6" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition mb-4" placeholder="اكتب ردك هنا... سيتم إرساله مباشرة إلى بريد العميل."></textarea>
                            <x-input-error :messages="$errors->get('reply_message')" class="mb-4" />
                            
                            <button type="submit" class="bg-teal-600 text-white font-bold py-3 px-8 rounded-xl hover:bg-teal-700 transition shadow-md w-full sm:w-auto flex items-center justify-center gap-2">
                                إرسال الرد
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>