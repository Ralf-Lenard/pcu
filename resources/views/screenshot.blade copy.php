<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0px; }
        .page { page-break-after: always; }

        .container {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 10px;
        }

        .box {
            border: 1px solid #000;
            height: 500px; /* Adjust if needed for legal size */
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }
    </style>
</head>
<body>

@php
    // Now chunk by 2 (only 2 images per page)
    $chunks = $screenshots->chunk(2);
@endphp

@foreach($chunks as $chunk)
    <div class="page">
        <div class="container">
            @foreach($chunk as $screenshot)
                <div class="box">
                    @if(isset($screenshot->base64_image))
                        <img src="{{ $screenshot->base64_image }}">
                    @else
                        <span style="color: #ccc;">Image Error</span>
                    @endif
                </div>
            @endforeach

            {{-- If only 1 image exists, fill second box --}}
            @if($chunk->count() < 2)
                <div class="box" style="border: 1px dashed #eee;"></div>
            @endif
        </div>
    </div>
@endforeach

</body>
</html>