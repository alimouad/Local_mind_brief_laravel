@extends('layouts.adminLayout')

@section('title', 'System Overview')

@section('content')
<div class="space-y-8">
    {{-- 1. Performance Metric Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="group bg-white p-8 rounded-[2rem] border border-slate-200 shadow-xl shadow-slate-200/40 hover:-translate-y-1 transition-all duration-300">
            <div class="flex justify-between items-start mb-6">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-500">
                    <span class="material-symbols-outlined text-3xl">quiz</span>
                </div>
                <div class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded-lg uppercase tracking-widest">Live</div>
            </div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Total Questions</p>
            <h3 class="text-4xl font-black text-slate-900 mt-2">{{ number_format($totalQuestions) }}</h3>
        </div>

        <div class="group bg-white p-8 rounded-[2rem] border border-slate-200 shadow-xl shadow-slate-200/40 hover:-translate-y-1 transition-all duration-300">
            <div class="flex justify-between items-start mb-6">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-blue-500 group-hover:text-white transition-all duration-500">
                    <span class="material-symbols-outlined text-3xl">forum</span>
                </div>
                <div class="px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-black rounded-lg uppercase tracking-widest">Active</div>
            </div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Total Answers</p>
            <h3 class="text-4xl font-black text-slate-900 mt-2">{{ number_format($totalAnswers) }}</h3>
        </div>

        <div class="group bg-white p-8 rounded-[2rem] border border-slate-200 shadow-xl shadow-slate-200/40 hover:-translate-y-1 transition-all duration-300">
            <div class="flex justify-between items-start mb-6">
                <div class="w-14 h-14 bg-pink-50 rounded-2xl flex items-center justify-center text-pink-600 group-hover:bg-pink-500 group-hover:text-white transition-all duration-500">
                    <span class="material-symbols-outlined text-3xl">person_add</span>
                </div>
                <div class="px-3 py-1 bg-pink-100 text-pink-700 text-[10px] font-black rounded-lg uppercase tracking-widest">+7 Days</div>
            </div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">New Students</p>
            <h3 class="text-4xl font-black text-slate-900 mt-2">{{ $newUsers }}</h3>
        </div>
    </div>

    {{-- 2. Recent Activity & Management --}}
    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/30 overflow-hidden">
        <div class="px-10 py-8 border-b border-slate-100 flex items-center justify-between bg-slate-50/30">
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Recent Activity</h3>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Questions from the last 24 hours</p>
            </div>
            <a href="{{ route('admin.users') }}" class="px-6 py-3 bg-white border border-slate-200 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-slate-50 transition-all">Manage All</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Author</th>
                        <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Title</th>
                        <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Post Time</th>
                        <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentQuestions as $question)
                    <tr class="group hover:bg-emerald-50/20 transition-all duration-200">
                        <td class="px-10 py-5">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($question->user->name) }}&background=f1f5f9&color=64748b" class="w-9 h-9 rounded-xl border border-slate-100">
                                <span class="text-sm font-bold text-slate-700">{{ $question->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-10 py-5">
                            <span class="text-sm font-bold text-slate-900 line-clamp-1 group-hover:text-primary transition-colors">
                                {{ $question->title }}
                            </span>
                        </td>
                        <td class="px-10 py-5">
                            <span class="text-xs font-bold text-slate-400 uppercase">{{ $question->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="px-10 py-5 text-right">
                            <a href="{{ route('question.view', $question->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest hover:bg-primary hover:text-white transition-all">
                                View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-10 py-20 text-center">
                            <p class="text-slate-400 font-medium italic">No new activity in the last 24 hours.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection