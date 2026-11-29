@extends('layouts.master')

@section('Title', ucfirst($user->role).' Dashboard')

@section('contents')
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');
  .dashboard-theme{--school-green:#123d2b;--school-gold:#b28a32;--school-cream:#f7f6f0;position:relative;isolation:isolate;min-height:calc(100vh - 120px);padding:34px clamp(18px,4vw,52px) 56px;background:var(--school-cream);overflow:hidden;color:#1b2921}
  .dashboard-theme:before{content:"";position:absolute;z-index:-1;left:-330px;bottom:-480px;width:700px;height:700px;border:1px solid #dce2d8;border-radius:50%;box-shadow:0 0 0 42px var(--school-cream),0 0 0 43px #e8ebe3,0 0 0 86px var(--school-cream),0 0 0 87px #e8ebe3;pointer-events:none}
  .dashboard-inner{width:min(1160px,100%);margin:0 auto}.dashboard-heading{padding:16px 0 25px;border-bottom:1px solid #e2e5dc;margin-bottom:26px}.dashboard-eyebrow{margin:0 0 8px;color:var(--school-gold);font-size:11px;font-weight:700;letter-spacing:.18em;text-transform:uppercase}.dashboard-heading h1{margin:0;color:var(--school-green);font-family:'Playfair Display',Georgia,serif;font-size:clamp(34px,5vw,54px);font-weight:600;line-height:1.1}.dashboard-heading p{margin:9px 0 0;color:#65736a;font-size:14px}
  .dashboard-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,210px),1fr));gap:16px}.dashboard-stat,.dashboard-tools{background:rgba(255,255,255,.82);border:1px solid #e2e5dc;border-radius:7px;box-shadow:0 10px 28px rgba(18,61,43,.045)}.dashboard-stat{min-height:112px;padding:22px 24px;border-top:3px solid var(--school-gold)}.dashboard-stat-label{margin:0 0 13px;color:#68766d;font-size:13px;font-weight:600}.dashboard-stat-value{margin:0;color:var(--school-green);font-family:'Playfair Display',Georgia,serif;font-size:32px;line-height:1.1;font-weight:600;overflow-wrap:anywhere}
  .dashboard-tools{margin-top:24px;padding:24px}.dashboard-tools-header{margin:0 0 18px;color:var(--school-green);font-family:'Playfair Display',Georgia,serif;font-size:25px;font-weight:600}.dashboard-tool-links{display:flex;flex-wrap:wrap;gap:11px}.dashboard-tool-link{display:inline-flex;align-items:center;justify-content:center;min-height:43px;padding:11px 18px;border:1px solid var(--school-green);border-radius:4px;background:var(--school-green);color:#fff;font-size:13px;font-weight:600;text-decoration:none;transition:background .18s,border-color .18s,transform .18s}.dashboard-tool-link:hover{background:#20573d;border-color:#20573d;color:#fff;transform:translateY(-1px)}
  html.dark .dashboard-theme{--school-green:#deebe3;--school-gold:#dfbd60;--school-cream:#101827;background:var(--school-cream);color:#dce4ef}
  html.dark .dashboard-theme:before{border-color:#2c3a4d;box-shadow:0 0 0 42px var(--school-cream),0 0 0 43px #1d2939,0 0 0 86px var(--school-cream),0 0 0 87px #1d2939}
  html.dark .dashboard-heading{border-bottom-color:#2c3a4d}
  html.dark .dashboard-heading p:not(.dashboard-eyebrow),html.dark .dashboard-stat-label{color:#a9b6c7}
  html.dark .dashboard-stat,html.dark .dashboard-tools{background:#172233;border-color:#2c3a4d;box-shadow:0 10px 28px rgba(0,0,0,.18)}
  html.dark .dashboard-tool-link{background:#176a49;border-color:#176a49;color:#fff}
  html.dark .dashboard-tool-link:hover{background:#20845b;border-color:#20845b}
  @media(max-width:600px){.dashboard-theme{padding:24px 16px 40px}.dashboard-heading{padding-top:8px}.dashboard-stat{padding:18px 20px}.dashboard-tools{padding:20px}.dashboard-tool-link{flex:1 1 100%}}
</style>

<main class="dashboard-theme">
  <div class="dashboard-inner">
    <header class="dashboard-heading">
      <p class="dashboard-eyebrow">School Grading System · Student Portal</p>
      <h1>{{ ucfirst($user->role) }} Dashboard</h1>
      <p>Welcome, {{ $user->name }}!</p>
    </header>

    <section class="dashboard-stats" aria-label="{{ ucfirst($user->role) }} overview">
      @foreach ($stats as $stat)
        <article class="dashboard-stat">
          <p class="dashboard-stat-label">{{ $stat['label'] }}</p>
          <p class="dashboard-stat-value">{{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}</p>
        </article>
      @endforeach
    </section>

    <section class="dashboard-tools" aria-labelledby="dashboard-tools-heading">
      <h2 class="dashboard-tools-header" id="dashboard-tools-heading">{{ ucfirst($user->role) }} tools</h2>
      <nav class="dashboard-tool-links" aria-label="Dashboard tools">
        @if ($user->isAdmin())
          <a class="dashboard-tool-link" href="{{ route('users.index') }}">Manage users</a>
          <a class="dashboard-tool-link" href="{{ route('assessments.index', ['type' => 'quiz']) }}">Manage assessments</a>
          <a class="dashboard-tool-link" href="{{ route('grades.index') }}">Manage grades</a>
          <a class="dashboard-tool-link" href="{{ route('grades.reports') }}">Grade summaries</a>
        @elseif ($user->isTeacher())
          <a class="dashboard-tool-link" href="{{ route('assessments.index', ['type' => 'quiz']) }}">Manage assessments</a>
          <a class="dashboard-tool-link" href="{{ route('grades.index') }}">Enter and edit scores</a>
          <a class="dashboard-tool-link" href="{{ route('grades.reports') }}">Student performance</a>
        @else
          <a class="dashboard-tool-link" href="{{ route('student.assessments') }}">Assessments</a>
          <a class="dashboard-tool-link" href="{{ route('student.grades') }}">Grades</a>
        @endif
      </nav>
    </section>
  </div>
</main>
@endsection
