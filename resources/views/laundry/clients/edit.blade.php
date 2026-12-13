@extends('layouts.laundry')
@section('title', 'تعديل العميل')
@section('content')

<div class="max-w-lg mx-auto bg-white rounded-xl shadow p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-2">تعديل العميل</h2>
    <p class="text-xs text-gray-500 mb-6">يكفي إدخال الاسم أو رقم الهاتف.</p>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 rounded px-4 py-3 mb-4 text-sm">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('laundry.clients.update', $client->id) }}">
        @csrf
        @method('PUT')
        @include('laundry.clients._fields', ['client' => $client])
        <div class="flex gap-3">
            <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                حفظ التعديلات
            </button>
            <a href="{{ route('laundry.clients.index') }}"
               class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200">
                إلغاء
            </a>
        </div>
    </form>
</div>

@endsection
