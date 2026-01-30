@extends('layouts.admin')

@section('title', 'Settings')

@php
$breadcrumbs = ['Settings' => null];

// Load settings from file
$settingsPath = storage_path('app/settings.json');
$settings = file_exists($settingsPath) ? json_decode(file_get_contents($settingsPath), true) : [];
@endphp

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">Pengaturan</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">Konfigurasi aplikasi admin panel</p>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-4xl space-y-6">
    <!-- General Settings -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
            <i class="fas fa-sliders-h mr-3 text-primary-500"></i>
            Pengaturan Umum
        </h2>
        
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <!-- App Name -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Aplikasi</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Nama yang tampil di header</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="text" name="app_name" value="{{ $settings['app_name'] ?? 'Pariwisata Admin' }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>

                <!-- App Description -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Deskripsi singkat aplikasi</p>
                    </div>
                    <div class="md:col-span-2">
                        <textarea name="app_description" rows="3"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500">{{ $settings['app_description'] ?? '' }}</textarea>
                    </div>
                </div>

                <hr class="border-gray-200 dark:border-gray-700">

                <!-- Contact Email -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email Kontak</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Email publik untuk kontak</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                               placeholder="info@example.com">
                    </div>
                </div>

                <!-- Contact Phone -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Telepon Kontak</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Nomor telepon publik</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                               placeholder="+62 xxx xxxx xxxx">
                    </div>
                </div>

                <!-- Contact Address -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Alamat kantor/usaha</p>
                    </div>
                    <div class="md:col-span-2">
                        <textarea name="contact_address" rows="2"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                                  placeholder="Jl. Contoh No. 123, Kota, Provinsi">{{ $settings['contact_address'] ?? '' }}</textarea>
                    </div>
                </div>

                <hr class="border-gray-200 dark:border-gray-700">

                <!-- Social Media -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Facebook</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">URL halaman Facebook</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                               placeholder="https://facebook.com/...">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Instagram</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">URL profil Instagram</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                               placeholder="https://instagram.com/...">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Twitter/X</label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">URL profil Twitter</p>
                    </div>
                    <div class="md:col-span-2">
                        <input type="url" name="social_twitter" value="{{ $settings['social_twitter'] ?? '' }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                               placeholder="https://twitter.com/...">
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-8 pt-6 border-t border-gray-100 dark:border-gray-700">
                <button type="submit" class="px-6 py-3 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                    <i class="fas fa-save mr-2"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- System Maintenance -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
            <i class="fas fa-tools mr-3 text-yellow-500"></i>
            Maintenance
        </h2>

        <div class="space-y-4">
            <!-- Clear Cache -->
            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <div>
                    <h3 class="font-medium text-gray-900 dark:text-white">Bersihkan Cache</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Hapus cache aplikasi, view, dan route</p>
                </div>
                <form action="{{ route('settings.clear-cache') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl transition-colors">
                        <i class="fas fa-broom mr-2"></i> Clear Cache
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
            <i class="fas fa-info-circle mr-3 text-blue-500"></i>
            Informasi Sistem
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <p class="text-sm text-gray-500 dark:text-gray-400">Laravel Version</p>
                <p class="text-lg font-medium text-gray-900 dark:text-white">{{ app()->version() }}</p>
            </div>
            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <p class="text-sm text-gray-500 dark:text-gray-400">PHP Version</p>
                <p class="text-lg font-medium text-gray-900 dark:text-white">{{ phpversion() }}</p>
            </div>
            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <p class="text-sm text-gray-500 dark:text-gray-400">Environment</p>
                <p class="text-lg font-medium text-gray-900 dark:text-white">{{ app()->environment() }}</p>
            </div>
            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <p class="text-sm text-gray-500 dark:text-gray-400">Debug Mode</p>
                <p class="text-lg font-medium {{ config('app.debug') ? 'text-yellow-600' : 'text-green-600' }}">
                    {{ config('app.debug') ? 'Enabled' : 'Disabled' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
