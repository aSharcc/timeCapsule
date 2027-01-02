<p>You've been invited to the timeCapsule "{{ $capsule->title}}" by {{ $capsule->owner->name }}</p>
<p>This capsule will be unlocked on {{ $capsule->open_date->format("d/m/Y") }}</p>
<a href="{{route('capsules.index')}}">View the invite</a>