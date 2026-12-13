@extends('layouts.laundry')
@section('title', 'العملاء')
@section('content')

<div class="flex flex-wrap gap-3 justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">العملاء</h2>
    <a href="{{ route('laundry.clients.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
        + عميل جديد
    </a>
</div>

@if($errors->has('client'))
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-700">
        {{ $errors->first('client') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full min-w-[36rem] text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-6 py-3 text-right">#</th>
                <th class="px-6 py-3 text-right">الاسم</th>
                <th class="px-6 py-3 text-right">الهاتف</th>
                <th class="px-6 py-3 text-right">تاريخ الإضافة</th>
                <th class="px-6 py-3 text-right">إجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($clients as $client)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-gray-400">{{ $clients->firstItem() + $loop->index }}</td>
                <td class="px-6 py-4 font-medium">{{ $client->name ?: '-' }}</td>
                <td class="px-6 py-4" dir="ltr">{{ $client->phone ?: '-' }}</td>
                <td class="px-6 py-4 text-gray-400 text-xs">{{ $client->created_at->format('Y/m/d') }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('laundry.clients.edit', $client->id) }}" class="text-blue-600 hover:underline text-xs font-bold">تعديل</a>
                        <form method="POST" action="{{ route('laundry.clients.destroy', $client->id) }}"
                              onsubmit="return confirm('هل تريد حذف هذا العميل؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-xs font-bold">حذف</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">لا يوجد عملاء بعد</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="px-6 py-3">{{ $clients->links() }}</div>
</div>

@endsection
