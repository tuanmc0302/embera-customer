<div class="grid gap-5 md:grid-cols-2">
    <x-backend.form.input id="shop_id" name="shop_id" label="Mã điểm" :value="old('shop_id', $shop->shop_id ?? '')" required />
    <x-backend.form.input id="shop_name" name="shop_name" label="Tên điểm đặt máy" :value="old('shop_name', $shop->shop_name ?? '')" required />
</div>

<div class="grid gap-5 md:grid-cols-3">
    <x-backend.form.input id="province" name="province" label="Tỉnh / thành" :value="old('province', $shop->province ?? '')" />
    <x-backend.form.input id="district" name="district" label="Quận / huyện" :value="old('district', $shop->district ?? '')" />
    <x-backend.form.input id="city" name="city" label="Thành phố / khu vực" :value="old('city', $shop->city ?? '')" />
</div>

<div class="space-y-2">
    <label for="address" class="block text-sm font-medium text-slate-700">Địa chỉ</label>
    <textarea id="address" name="address" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">{{ old('address', $shop->address ?? '') }}</textarea>
</div>

<div class="grid gap-5 md:grid-cols-2">
    <x-backend.form.input id="lat" name="lat" label="Vĩ độ (lat)" :value="old('lat', $shop->lat ?? '')" />
    <x-backend.form.input id="lng" name="lng" label="Kinh độ (lng)" :value="old('lng', $shop->lng ?? '')" />
</div>

<div class="grid gap-5 md:grid-cols-2">
    <x-backend.form.input id="shop_tel" name="shop_tel" label="Số điện thoại" :value="old('shop_tel', $shop->shop_tel ?? '')" />
    <x-backend.form.input id="business_hours" name="business_hours" label="Giờ hoạt động" :value="old('business_hours', $shop->business_hours ?? '')" />
</div>

<div class="grid gap-5 md:grid-cols-3">
    <x-backend.form.input id="currency" name="currency" label="Tiền tệ" :value="old('currency', $shop->currency ?? '')" />
    <x-backend.form.input id="deposit" name="deposit" label="Tiền cọc" :value="old('deposit', $shop->deposit ?? '')" />
    <x-backend.form.input id="country_code" name="country_code" label="Mã quốc gia" :value="old('country_code', $shop->country_code ?? '84')" />
</div>

<div class="grid gap-5 md:grid-cols-2">
    <x-backend.form.input id="slots_on" name="slots_on" label="Số ngăn đang hoạt động" :value="old('slots_on', $shop->slots_on ?? 0)" />
    <x-backend.form.input id="slots_off" name="slots_off" label="Số ngăn đang tắt" :value="old('slots_off', $shop->slots_off ?? 0)" />
</div>

<div class="grid gap-5 md:grid-cols-3">
    <label class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3">
        <input type="checkbox" name="available" value="1" @checked(old('available', $shop->available ?? true))>
        <span class="text-sm font-medium text-slate-700">Đang hoạt động</span>
    </label>
    <label class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3">
        <input type="checkbox" name="open_all_day" value="1" @checked(old('open_all_day', $shop->open_all_day ?? false))>
        <span class="text-sm font-medium text-slate-700">Mở cả ngày</span>
    </label>
    <label class="flex items-center gap-3 rounded-xl border border-slate-200 px-4 py-3">
        <input type="checkbox" name="close_all_day" value="1" @checked(old('close_all_day', $shop->close_all_day ?? false))>
        <span class="text-sm font-medium text-slate-700">Đóng cả ngày</span>
    </label>
</div>
