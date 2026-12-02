@extends('layouts.app')

@section('title', 'Salahstreak')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Salahstreak</h1>
        <p>Salahstreak marks the five prayers of one day and whether each was prayed on time or made up later.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Streak</a></div>
        <ul><li><strong>Day</strong> — recorded on each streak row.</li><li><strong>Date</strong> — recorded on each streak row.</li><li><strong>Fajr</strong> — recorded on each streak row.</li><li><strong>Dhuhr</strong> — recorded on each streak row.</li><li><strong>Asr</strong> — recorded on each streak row.</li><li><strong>Maghrib</strong> — recorded on each streak row.</li><li><strong>Isha</strong> — recorded on each streak row.</li><li><strong>On time</strong> — recorded on each streak row.</li><li><strong>Note</strong> — recorded on each streak row.</li></ul>
    </div>
</section>
@endsection
