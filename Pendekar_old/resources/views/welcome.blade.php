@extends('layouts.app')

@section('content')
<div>
    <!-- Stats Section -->
    <div class="w-full mb-6">
        <div class="bg-white">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="bg-blue-100 p-4 rounded-lg">
                        <div class="text-2xl font-bold text-blue-600">{{ number_format($totalClients) }}</div>
                        <div class="text-sm text-gray-600 mt-1">Total Klien</div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-green-100 p-4 rounded-lg">
                        <div class="text-2xl font-bold text-green-600">{{ number_format($totalClientsWorking) }}</div>
                        <div class="text-sm text-gray-600 mt-1">Total Klien Sedang Bekerja</div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-yellow-100 p-4 rounded-lg">
                        <div class="text-2xl font-bold text-yellow-600">{{ number_format($totalTrainings) }}</div>
                        <div class="text-sm text-gray-600 mt-1">Total Pelatihan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="w-full">
        <div class="bg-blue-100 p-6">
            <div class="flex flex-col lg:flex-row">
                <div class="flex-none w-[120px]">
                    <div>
                        <span class="text-sm font-bold">Pencarian</span>
                    </div>
                </div>
                <div class="flex-auto">
                    <div class="flex flex-col">
                        <form method="GET">
                        <div>
                            <div class="grid gap-4 lg:grid-cols-3">
                                <div>
                                    <div class="flex-col">
                                        <div class="mb-2">
                                            <div>
                                                <span class="text-sm font-bold">Status Pekerjaan</span>
                                            </div>
                                        </div>
                                        <div class="flex-auto">
                                            <select name="has_current_job" class="w-full text-sm border border-gray-300 rounded px-3 py-2">
                                                <option value="">Semua</option>
                                                <option value="1" @selected(request('has_current_job') == '1')>Sedang Bekerja</option>
                                                <option value="0" @selected(request('has_current_job') == '0')>Belum Bekerja</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex-col">
                                        <div class="mb-2">
                                            <div>
                                                <span class="text-sm font-bold">Jenis Kelamin</span>
                                            </div>
                                        </div>
                                        <div class="flex-auto">
                                            <select name="gender" class="w-full text-sm border border-gray-300 rounded px-3 py-2">
                                                <option value="">Semua</option>
                                                <option value="L" @selected(request('gender') == 'L')>Laki-Laki</option>
                                                <option value="P" @selected(request('gender') == 'P')>Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex-col">
                                        <div class="mb-2">
                                            <div>
                                                <span class="text-sm font-bold">Penempatan Wilayah Kerja</span>
                                            </div>
                                        </div>
                                        <div class="flex-auto">
                                            <select name="city_id" class="w-full text-sm border border-gray-300 rounded px-3 py-2">
                                                <option value="">Semua</option>
                                                @foreach ($cities as $city)
                                                <option value="{{ $city->id }}" @selected(request('city_id') == $city->id)>{{ $city->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="grid gap-4 lg:grid-cols-2 mt-4">
                                <div>
                                    <div class="flex-col">
                                        <div class="mb-2">
                                            <div>
                                                <span class="text-sm font-bold">Jenjang Pendidikan</span>
                                            </div>
                                        </div>
                                        <div class="flex-auto">
                                            <select name="education_degree_id" class="w-full text-sm border border-gray-300 rounded px-3 py-2">
                                                <option value="">Semua</option>
                                                @foreach ($educationDegrees as $degree)
                                                <option value="{{ $degree->id }}" @selected(request('education_degree_id') == $degree->id)>{{ $degree->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex-col">
                                        <div class="mb-2">
                                            <div>
                                                <span class="text-sm font-bold">Keterampilan</span>
                                            </div>
                                        </div>
                                        <div class="flex-auto">
                                            <select name="training_id" class="w-full text-sm border border-gray-300 rounded px-3 py-2">
                                                <option value="">Semua</option>
                                                @foreach ($trainings as $training)
                                                <option value="{{ $training->id }}" @selected(request('training_id') == $training->id)>{{ $training->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 py-2 px-8 text-sm text-white rounded">Cari</button>
                            <a href="{{ route('home') }}" class="bg-gray-500 hover:bg-gray-600 py-2 px-8 text-sm text-white rounded ml-2">Reset</a>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="my-4"></div>

    <div class="w-full">
        <div>
            <div class="flex flex-col lg:flex-row">
                <div class="flex-none py-3 px-8 bg-[#002449]">
                    <span class="text-sm text-yellow-400">Jurusan Pelatihan Keterampilan</span>
                </div>
                <div class="flex-auto bg-[#083668]">
                    <div class="flex flex-wrap">
                        <a href="{{ route('home') }}" @class(['flex-none py-3 px-8 hover:bg-blue-900', 'bg-blue-800' => request('training_id') == ''])>
                            <span class="text-white text-sm">Semua</span>
                        </a>
                        @foreach ($trainings as $training)
                        <a href="{{ route('home', ['training_id' => $training->id]) }}" @class(['flex-none py-3 px-8 hover:bg-blue-900', 'bg-blue-800' => request('training_id') == $training->id])>
                            <span class="text-white text-sm">{{ $training->title }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="my-4"></div>

    <div class="w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-6">
            @forelse ($users as $user)
            <div class="w-full">
                <div class="border p-4">
                    <div class="mb-4">
                        <div class="flex flex-col">
                            <div>
                                @if($user->userProfile->hire_status == 1)
                                <a href="{{ route('front.user.detail', ['slug' => sprintf('%s-%s', \Illuminate\Support\Str::slug($user->name), $user->id)]) }}"><span class="text-blue-800 font-bold">{{ $user->name }}</span></a>
                                @else
                                <span class="text-blue-800 font-bold">{{ $user->name }} </span>
                                @endif
                            </div>

                            <div>
                                <x-current-job-badge :show="$user->has_current_job" />
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-x-4">
                        <div class="text-center">
                            <div class="inline-block bg-gray-100">
{{--                                @if (\Illuminate\Support\Facades\Storage::exists($user->userProfile->profile_picture_path))--}}
                                <img class="object-cover w-[120px] h-[180px]" src="{{ \Illuminate\Support\Facades\Storage::url($user->userProfile->profile_picture_path) }}" />
{{--                                @else--}}
{{--                                <div class="bg-gray-100 w-[120px] h-[180px]"></div>--}}
{{--                                @endif--}}
                            </div>
                        </div>
                        <div class="grid grid-cols-1 content-between">
                            <div>
                                <p class="text-xs">{{ \Illuminate\Support\Str::limit($user->userProfile->description, 160) }}</p>
                            </div>
                            <div>
                                @if($user->userProfile->hire_status == 1)
                                <a href="{{ route('front.user.detail', ['slug' => sprintf('%s-%s', \Illuminate\Support\Str::slug($user->name), $user->id)]) }}" class="bg-blue-200 hover:bg-blue-400 p-1 block text-center"><span class="font-bold text-xs">Selengkapnya</span></a>
                                @else
                                <div class="bg-red-200 hover:bg-red-400 p-1 block text-center">
                                    <span class="font-bold text-xs">Tidak Tersedia</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="w-full">Tidak ada data.</div>
            @endforelse
        </div>

        <div class="w-full">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
