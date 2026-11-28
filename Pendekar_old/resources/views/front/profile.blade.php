@extends('layouts.app')

@section('content')
<div>
    <div class="flex flex-col lg:flex-row">
{{--        <div class="w-full lg:w-2/5 mr-6 bg-gray-50 p-6">--}}
{{--            <div class="w-full h-full">--}}
{{--                <span class="text-xs">Pencarian</span>--}}
{{--            </div>--}}
{{--        </div>--}}

        <div class="w-full pb-10">
{{--            <div class="mb-4">--}}
{{--                <a href="{{ route('front.user.detail', ['slug' => sprintf('%s-%s', \Illuminate\Support\Str::slug($user->name), $user->id)]) }}"><span class="text-blue-800 font-bold">{{ $user->name }}</span></a>--}}
{{--            </div>--}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-4 content-start">
                <div class="border p-6">
                    <div class="text-center">
                        <div class="inline-block bg-gray-100">
{{--                            @if (\Illuminate\Support\Facades\Storage::exists($user->userProfile->profile_picture_path))--}}
                            <img class="object-cover w-[260px] h-[340px]" src="{{ \Illuminate\Support\Facades\Storage::url($user->userProfile->profile_picture_path) }}" />
{{--                            @else--}}
{{--                            <div class="inline-block bg-gray-100 w-[260px] h-[340px]"></div>--}}
{{--                            @endif--}}
                        </div>
                    </div>
                </div>
                <div>
                    <div x-data="{ tab: 'description' }" x-init="tab = window.location.hash?.replace('#', '') || 'description'">
                        <div class="mb-4">
                            <a href="{{ route('front.user.detail', ['slug' => sprintf('%s-%s', \Illuminate\Support\Str::slug($user->name), $user->id)]) }}"><span class="text-blue-800 text-xl font-bold">{{ $user->name }}</span></a>
                            <x-current-job-badge :show="$user->has_current_job" />
                        </div>
                        <div class="bg-sky-200">
                            <a href="#description" x-on:click="tab='description'" class="inline-block p-2 px-4 hover:bg-sky-300" :class="tab === 'description' ? 'bg-sky-400' : ''"><span class="text-sm font-bold">Tentang</span></a>
{{--                            <a href="#skills" x-on:click="tab='skills'" class="inline-block p-2 px-4 hover:bg-sky-300" :class="tab === 'skills' ? 'bg-sky-400' : ''"><span class="text-sm font-bold">Keterampilan</span></a>--}}
                            <a href="#trainings" x-on:click="tab='trainings'" class="inline-block p-2 px-4 hover:bg-sky-300" :class="tab === 'trainings' ? 'bg-sky-400' : ''"><span class="text-sm font-bold">Pelatihan Keterampilan</span></a>
                            <a href="#experiences" x-on:click="tab='experiences'" class="inline-block p-2 px-4 hover:bg-sky-300" :class="tab === 'experiences' ? 'bg-sky-400' : ''"><span class="text-sm font-bold">Pengalaman Bekerja</span></a>
                        </div>
                        <div class="my-4"></div>
                        <div>
                            <div x-cloak x-show="tab === 'description'">
                                <div>
                                    <p class="text-xs">{{ $user->userProfile->description }}</p>
                                </div>
                                <div class="mt-4">
                                    <div class="border divide-y divide-gray-300">
                                        @isset($user->userProfile->age)
                                        <div class="px-3 py-1"><span class="text-xs">Umur {{ $user->userProfile->age }} Tahun</span></div>
                                        @endisset

                                        @isset($user->userProfile->body_height)
                                        <div class="px-3 py-1"><span class="text-xs">Tinggi Badan {{ $user->userProfile->body_height }} cm</span></div>
                                        @endisset

                                        @isset($user->userProfile->body_weight)
                                        <div class="px-3 py-1"><span class="text-xs">Berat Badan {{ $user->userProfile->body_weight }} kg</span></div>
                                        @endisset

                                        @isset($user->userProfile->religion)
                                        <div class="px-3 py-1"><span class="text-xs">Agama {{ $user->userProfile->religion->title }}</span></div>
                                        @endisset

                                        @isset($user->userProfile->ethnicGroup)
                                        <div class="px-3 py-1"><span class="text-xs">Suku {{ $user->userProfile->ethnicGroup->title }}</span></div>
                                        @endisset

                                        @isset($user->userProfile->skck_status)
                                        @if($user->userProfile->skck_status === true)
                                        <div class="px-3 py-1"><span class="text-xs">Memiliki Surat Keterangan Catatan Kepolisian (SKCK)</span></div>
                                        @endif
                                        @endisset

                                        @isset($user->userProfile->surat_kesehatan_status)
                                        @if($user->userProfile->surat_kesehatan_status === true)
                                        <div class="px-3 py-1"><span class="text-xs">Memiliki Surat Keterangan Sehat dari Instansi Kesehatan</span></div>
                                        @endif
                                        @endisset
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <p class="text-sm font-bold">Penempatan Wilayah Kerja</p>
                                </div>

                                <div class="mt-4">
                                    <div class="border divide-y divide-gray-300">
                                        @forelse($user->userWorkLocations as $userWorkLocation)
                                            <div class="px-3 py-1"><span class="text-xs">{{ $userWorkLocation->title }}</span></div>
                                        @empty
                                            <div class="px-3 py-1"><span class="text-xs">Tidak ada data.</span></div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
{{--                            <div x-cloak x-show="tab === 'skills'">--}}
{{--                                <div>--}}
{{--                                    <div class="border divide-y divide-gray-300">--}}
{{--                                        @forelse($user->userSkills as $userSkill)--}}
{{--                                        <div class="px-3 py-1"><span class="text-xs">{{ $userSkill->title }}</span></div>--}}
{{--                                        @empty--}}
{{--                                        <div class="px-3 py-1"><span class="text-xs">Tidak ada data.</span></div>--}}
{{--                                        @endforelse--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div x-cloak x-show="tab === 'trainings'">
                                <div>
                                    <div class="border divide-y divide-gray-300">
                                        @forelse($user->userTrainings as $userTraining)
                                            <div class="px-3 py-1"><span class="text-xs">{{ $userTraining->title }}</span></div>
                                        @empty
                                            <div class="px-3 py-1"><span class="text-xs">Tidak ada data.</span></div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            <div x-cloak x-show="tab === 'experiences'">
                                <div>
                                    <div class="border divide-y divide-gray-300">
                                        @forelse($user->userExperiences->sortBy('sort_order') as $userExperience)
                                            <div class="px-3 py-1"><span class="text-xs">{{ $userExperience->experience_year }} - {{ $userExperience->experience_description }} ({{ $userExperience->experience_job_name }})</span> <x-current-job-badge :show="$userExperience->is_current_job == 1" /></div>
                                        @empty
                                            <div class="px-3 py-1"><span class="text-xs">Tidak ada data.</span></div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
