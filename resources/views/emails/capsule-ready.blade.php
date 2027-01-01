<p>Your Capsule "{{ $capsule->title }}" is ready to unlock on timeCapsule !!</p>
<p>The wait is over !! This capsule was created on {{ $capsule->created_at->format("d/m/Y") }}. Ready to see what you wrote to yourself?</p>
<a href="{{ route("capsules.index") }}">View Your Capsules</a>