<div class="space-y-5">

    <div>

        <label class="block mb-2">
            Nama Pengunjung
        </label>

        <input type="text"
               name="name"
               value="{{ old('name', $guest->name ?? '') }}"
               class="w-full p-4 rounded-xl text-black">

        @error('name')
            <small class="text-red-400">
                {{ $message }}
            </small>
        @enderror

    </div>

    <div>

        <label class="block mb-2">
            Instansi Asal
        </label>

        <input type="text"
               name="institution"
               value="{{ old('institution', $guest->institution ?? '') }}"
               class="w-full p-4 rounded-xl text-black">

        @error('institution')
            <small class="text-red-400">
                {{ $message }}
            </small>
        @enderror

    </div>

    <div>

        <label class="block mb-2">
            Tanggal Kunjungan
        </label>

        <input type="date"
               name="visit_date"
               value="{{ old('visit_date', $guest->visit_date ?? '') }}"
               class="w-full p-4 rounded-xl text-black">

        @error('visit_date')
            <small class="text-red-400">
                {{ $message }}
            </small>
        @enderror

    </div>

    <div>

        <label class="block mb-2">
            Keperluan
        </label>

        <textarea name="purpose"
                  rows="4"
                  class="w-full p-4 rounded-xl text-black">{{ old('purpose', $guest->purpose ?? '') }}</textarea>

        @error('purpose')
            <small class="text-red-400">
                {{ $message }}
            </small>
        @enderror

    </div>

    <div>

        <label class="block mb-2">
            Nomor Kontak
        </label>

        <input type="text"
               name="phone"
               value="{{ old('phone', $guest->phone ?? '') }}"
               class="w-full p-4 rounded-xl text-black">

        @error('phone')
            <small class="text-red-400">
                {{ $message }}
            </small>
        @enderror

    </div>

</div>