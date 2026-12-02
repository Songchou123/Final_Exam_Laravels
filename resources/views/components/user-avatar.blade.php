@props(['user'])

@if($user->image)
    <img class="w-20 h-20 rounded-full object-cover" src="{{ $user->imageUrl() }}" alt="{{ $user->name }}">
@else
    <img class="border rounded-full w-20 h-20 object-cover" src="https://imgs.search.brave.com/vx939RhIIAs-JfaBGjZ8TNXpcV9rKfxDFCZxIyU_IKA/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9zdGF0/aWMudmVjdGVlenku/Y29tL3N5c3RlbS9y/ZXNvdXJjZXMvdGh1/bWJuYWlscy8wNjAv/NjA1LzQxOC9zbWFs/bC9kZWZhdWx0LWF2/YXRhci1wcm9maWxl/LWljb24tc29jaWFs/LW1lZGlhLXVzZXIt/ZnJlZS12ZWN0b3Iu/anBn"
        alt="avatar">
@endif