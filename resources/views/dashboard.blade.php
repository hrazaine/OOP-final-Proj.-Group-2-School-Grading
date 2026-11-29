@extends('layouts.master')

@section('Title', ucfirst($user->role).' Dashboard')

@section('contents')
<div class="md:flex block items-center justify-between mb-8 mt-[2rem] page-header-breadcrumb">
  <div><h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">{{ ucfirst($user->role) }}</h5><p class="text-sm text-textmuted">Welcome, {{ $user->name }}!</p></div>
</div>

<div class="grid grid-cols-12 gap-x-6">
  @foreach ($stats as $stat)
    <div class="xxl:col-span-3 md:col-span-4 col-span-12"><div class="box"><div class="box-body"><p class="font-medium mb-1 text-textmuted">{{ $stat['label'] }}</p><h4 class="mb-0 font-medium">{{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}</h4></div></div></div>
  @endforeach
</div>

<div class="box mt-6"><div class="box-header"><h2 class="box-title">{{ ucfirst($user->role) }} tools</h2></div><div class="box-body flex flex-wrap gap-3">
  @if ($user->isAdmin())
    <a class="ti-btn ti-btn-primary" href="{{ route('users.index') }}">Manage users</a>
    <a class="ti-btn ti-btn-primary" href="{{ route('assessments.index', ['type' => 'quiz']) }}">Manage assessments</a>
    <a class="ti-btn ti-btn-primary" href="{{ route('grades.index') }}">Manage grades</a>
    <a class="ti-btn ti-btn-primary" href="{{ route('grades.reports') }}">Grade summaries</a>
  @elseif ($user->isTeacher())
    <a class="ti-btn ti-btn-primary" href="{{ route('assessments.index', ['type' => 'quiz']) }}">Manage assessments</a>
    <a class="ti-btn ti-btn-primary" href="{{ route('grades.index') }}">Enter and edit scores</a>
    <a class="ti-btn ti-btn-primary" href="{{ route('grades.reports') }}">Student performance</a>
  @else
    <a class="ti-btn ti-btn-primary" href="{{ route('student.assessments') }}">Assessments</a>
    <a class="ti-btn ti-btn-primary" href="{{ route('student.grades') }}">Grades</a>
  @endif
</div></div>
@endsection
