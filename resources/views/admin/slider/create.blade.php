@extends('layouts.admin')

@section('title', 'Tambah Video/Gambar Background')

@section('content')
    <div class="space-y-6">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white font-display">Tambah Background Beranda</h1>
                <p class="text-white/40 text-sm mt-1">Upload video atau gambar untuk ditampilkan di latar belakang beranda
                </p>
            </div>
            <a href="{{ route('admin.slider.index') }}"
                class="px-4 py-2 bg-white/5 border border-white/10 text-white rounded-xl hover:bg-white/10 transition-all text-sm flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <!-- Form -->
        <div class="admin-card p-6 md:p-8">
            <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Title & Description -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gold mb-2 uppercase tracking-wide">Judul</label>
                        <input type="text" name="title"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/20 focus:outline-none focus:border-gold/50 transition"
                            placeholder="Contoh: Video Background Utama" required value="{{ old('title') }}">
                        @error('title') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gold mb-2 uppercase tracking-wide">Urutan</label>
                        <input type="number" name="order" value="{{ old('order', 1) }}"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/20 focus:outline-none focus:border-gold/50 transition">
                        <p class="text-white/30 text-xs mt-1">Angka terkecil = tampil pertama di beranda</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gold mb-2 uppercase tracking-wide">Deskripsi
                            (Opsional)</label>
                        <textarea name="description" rows="2"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/20 focus:outline-none focus:border-gold/50 transition"
                            placeholder="Keterangan singkat...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Tipe Media -->
                <div class="border-t border-white/10 pt-6" x-data="{ mediaType: 'video' }">
                    <label class="block text-sm font-medium text-gold mb-4 uppercase tracking-wide">Tipe Media</label>

                    <!-- Toggle Tipe -->
                    <div class="flex space-x-3 mb-6">
                        <button type="button" @click="mediaType = 'video'"
                            :class="mediaType === 'video' ? 'bg-gold text-forest border-gold' : 'bg-white/5 text-white/60 border-white/10'"
                            class="flex-1 py-3 rounded-xl border font-bold text-sm transition-all flex items-center justify-center">
                            <i class="fas fa-film mr-2"></i> Video (.mp4)
                        </button>
                        <button type="button" @click="mediaType = 'image'"
                            :class="mediaType === 'image' ? 'bg-gold text-forest border-gold' : 'bg-white/5 text-white/60 border-white/10'"
                            class="flex-1 py-3 rounded-xl border font-bold text-sm transition-all flex items-center justify-center">
                            <i class="fas fa-image mr-2"></i> Gambar (JPG/PNG)
                        </button>
                    </div>

                    <!-- Hidden type input -->
                    <input type="hidden" name="type" :value="mediaType">

                    <!-- Upload Video -->
                    <div x-show="mediaType === 'video'" x-transition>
                        <label class="block text-sm text-white/60 mb-2">File Video <span class="text-gold">*</span></label>
                        <label
                            class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-white/20 hover:border-gold rounded-xl bg-white/5 hover:bg-white/10 transition-all cursor-pointer group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6" id="video-label">
                                <i
                                    class="fas fa-video text-3xl text-white/40 group-hover:text-gold transition-colors mb-3"></i>
                                <p class="mb-2 text-sm text-white/70 font-semibold">Klik untuk upload video</p>
                                <p class="text-xs text-white/40">MP4, WebM (maks. 100MB)</p>
                            </div>
                            <input type="file" name="video" class="hidden" accept="video/mp4,video/webm" id="video-upload"
                                onchange="previewVideo(this)">
                        </label>
                        <!-- Video Preview -->
                        <div id="video-preview-container"
                            class="mt-4 hidden rounded-xl overflow-hidden border border-white/10 bg-black aspect-video">
                            <video id="video-preview" class="w-full h-full object-cover" controls muted loop></video>
                        </div>
                        @error('video') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Upload Image -->
                    <div x-show="mediaType === 'image'" x-transition style="display:none">
                        <label class="block text-sm text-white/60 mb-2">File Gambar <span class="text-gold">*</span></label>
                        <label
                            class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-white/20 hover:border-gold rounded-xl bg-white/5 hover:bg-white/10 transition-all cursor-pointer group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6" id="image-label">
                                <i
                                    class="fas fa-image text-3xl text-white/40 group-hover:text-gold transition-colors mb-3"></i>
                                <p class="mb-2 text-sm text-white/70 font-semibold">Klik untuk upload gambar</p>
                                <p class="text-xs text-white/40">JPG, PNG (maks. 10MB, disarankan 1920×1080)</p>
                            </div>
                            <input type="file" name="image" class="hidden" accept="image/jpeg,image/png,image/jpg"
                                id="image-upload" onchange="previewImage(this)">
                        </label>
                        <!-- Image Preview -->
                        <div id="image-preview-container"
                            class="mt-4 hidden rounded-xl overflow-hidden border border-white/10 aspect-video">
                            <img id="image-preview" class="w-full h-full object-cover" src="" alt="Preview">
                        </div>
                        @error('image') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="border-t border-white/10 pt-6">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" checked>
                        <div
                            class="w-11 h-6 bg-white/10 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gold">
                        </div>
                        <span class="ml-3 text-sm font-medium text-white/80">Aktifkan sebagai background beranda</span>
                    </label>
                    <p class="text-white/30 text-xs mt-2 ml-14">Jika aktif dan urutannya paling kecil, akan tampil di
                        halaman utama</p>
                </div>

                <!-- Action Buttons -->
                <div class="border-t border-white/10 pt-6 flex items-center justify-end space-x-4">
                    <a href="{{ route('admin.slider.index') }}"
                        class="px-6 py-3 border border-white/10 text-white/60 rounded-xl hover:bg-white/5 hover:text-white transition-colors font-medium">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-gold to-gold-dark text-forest font-bold rounded-xl hover:shadow-lg hover:shadow-gold/20 hover:-translate-y-1 transition-all duration-300">
                        <i class="fas fa-save mr-2"></i> Simpan Background
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script>
        function previewVideo(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                document.getElementById('video-label').innerHTML = `
                        <i class="fas fa-check-circle text-3xl text-green-400 mb-3"></i>
                        <p class="mb-2 text-sm text-green-400 font-semibold">${file.name}</p>
                        <p class="text-xs text-white/40">${(file.size / 1024 / 1024).toFixed(2)} MB</p>`;
                const url = URL.createObjectURL(file);
                document.getElementById('video-preview').src = url;
                document.getElementById('video-preview-container').classList.remove('hidden');
            }
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                document.getElementById('image-label').innerHTML = `
                        <i class="fas fa-check-circle text-3xl text-green-400 mb-3"></i>
                        <p class="mb-2 text-sm text-green-400 font-semibold">${file.name}</p>
                        <p class="text-xs text-white/40">${(file.size / 1024 / 1024).toFixed(2)} MB</p>`;
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('image-preview').src = e.target.result;
                    document.getElementById('image-preview-container').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection