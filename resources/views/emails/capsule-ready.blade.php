<p>Your Capsule "{{ $capsule->title }}" is ready to unlock on timeCapsule !!</p>
<p>The wait is over !! You created this capsule on {{ $capsule->open_date }}. Ready to see what you wrote to yourself?</p>
<a href="{{ route("capsules.index") }}">View Your Capsules</a>