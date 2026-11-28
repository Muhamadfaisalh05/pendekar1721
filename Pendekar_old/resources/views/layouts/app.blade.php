@extends('layouts.base')

@section('body')
    <div class="bg-[#083668]">
        <div class="container mx-auto">
            <div class="px-6">
                <div class="flex flex-wrap justify-between items-center gap-y-5 py-4">
                    <div class="flex-none">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('images/dinsos-logo-01.png') }}" class="h-[78px]" />
                        </a>
                    </div>
                    <div class="flex-none w-64">
                        <a href="{{ route('filament.client.auth.login') }}" class="bg-sky-500 p-2 px-4"><span class="text-xs">Masuk Klien</span></a>
                        <a href="{{ route('filament.admin.auth.login') }}" class="bg-sky-300 p-2 px-4"><span class="text-xs">Masuk Admin</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-[#002449]">
        <div class="container mx-auto">
            <div class="px-6">
                <div class="flex">
                    <a href="{{ route('home') }}" class="flex-none bg-[#093667] py-3 px-4">
                        <span class="text-white text-sm">Halaman Depan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="container mx-auto">
            <div class="px-6 py-6">
                <div class="flex items-center">
                    <div class="mr-6">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('images/logo.jpeg') }}" class="lg:h-[140px]" />
                        </a>
                    </div>
                    <div>
                        <h1 class="text-2xl">PENDEKAR1721</h1>
                        <h2>UPTD Pusat Pelayanan Sosial Griya Bina Remaja</h2>
                        <h2>Dinas Sosial Pemerintah Provinsi Jawa Barat</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="container mx-auto">
            <div class="px-6">
                @yield('content')
            </div>
        </div>
    </div>
    <div class="border-t">
        <div class="container mx-auto">
            <div class="px-6 py-6">
{{--                <div class="flex flex-wrap">--}}
{{--                    <div class="flex-auto w-full lg:w-2/3">--}}
{{--                        <div class="mb-2">--}}
{{--                            Tips &amp; Artikel Terkini--}}
{{--                        </div>--}}
{{--                        <div class="mb-2">--}}
{{--                            <p class="text-sm font-bold">5 Tips Mencari dan Memilih Baby Sitter yang Baik</p>--}}
{{--                            <p class="text-xs">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>--}}
{{--                        </div>--}}
{{--                        <div class="mb-2">--}}
{{--                            <p class="text-sm font-bold">5 Tips Mencari dan Memilih Baby Sitter yang Baik</p>--}}
{{--                            <p class="text-xs">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>--}}
{{--                        </div>--}}
{{--                        <div class="mb-2">--}}
{{--                            <p class="text-sm font-bold">5 Tips Mencari dan Memilih Baby Sitter yang Baik</p>--}}
{{--                            <p class="text-xs">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="flex-auto w-full lg:w-1/3">--}}
{{--                        Tautan Cepat--}}
{{--                    </div>--}}
{{--                </div>--}}
            </div>
        </div>
    </div>
@endsection
