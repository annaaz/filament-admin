@php
    $imagePath = $getState()['imagePath'] ?? null;
    $alt = $getState()['alt'] ?? 'Image';
    $size = $getState()['size'] ?? '40px';
@endphp

@if($imagePath && file_exists(public_path($imagePath)))
    <div class="flex items-center">
        <a href="{{ asset($imagePath) }}" target="_blank" class="block">
            <img 
                src="{{ asset($imagePath) }}" 
                alt="{{ $alt }}" 
                class="rounded-full object-cover" 
                style="width: {{ $size }}; height: {{ $size }};"
                onerror="this.onerror=null; this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22100%22%20height%3D%22100%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Crect%20width%3D%22100%22%20height%3D%22100%22%20fill%3D%22%23e5e7eb%22%2F%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20font-family%3D%22sans-serif%22%20font-size%3D%2212%22%20text-anchor%3D%22middle%22%20dominant-baseline%3D%22middle%22%20fill%3D%22%236b7280%22%3ENo%20Image%3C%2Ftext%3E%3C%2Fsvg%3E';"
            >
        </a>
    </div>
@else
    <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-200 text-gray-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
    </div>
@endif
