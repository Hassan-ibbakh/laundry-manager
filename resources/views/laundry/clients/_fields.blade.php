@php($inputClass = 'w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none')
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">الاسم</label>
    <input type="text" name="name" value="{{ old('name', $client?->name) }}" maxlength="255" class="{{ $inputClass }}">
</div>
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">الهاتف</label>
    <input type="tel" name="phone" value="{{ old('phone', $client?->phone) }}" maxlength="20" dir="ltr" class="{{ $inputClass }} text-right">
</div>
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني <span class="text-gray-400 text-xs">(اختياري)</span></label>
    <input type="email" name="email" value="{{ old('email', $client?->email) }}" maxlength="255" dir="ltr" class="{{ $inputClass }} text-right">
</div>
<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-1">العنوان <span class="text-gray-400 text-xs">(اختياري)</span></label>
    <input type="text" name="address" value="{{ old('address', $client?->address) }}" maxlength="255" class="{{ $inputClass }}">
</div>
