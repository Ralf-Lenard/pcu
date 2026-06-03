<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 20px;
        }

        .page {
            page-break-after: always;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: 1fr 1fr;
            gap: 10px;
            margin-top: 10px;
        }

        .box {
            border: 1px solid #000;
            text-align: center;
            height: 580px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
    </style>
</head>

<body>

@php
    // Chunk screenshots into groups of 4 (2x2 grid per page)
    $chunks = $screenshots->chunk(4);
@endphp

@foreach($chunks as $chunk)
    <div class="page">
        <div class="grid">

            @foreach($chunk as $screenshot)
                <div class="box">
                    @if(isset($screenshot->base64_image))
                        <img src="{{ $screenshot->base64_image }}">
                    @else
                        <span style="color:#ccc;">Image Error</span>
                    @endif
                </div>
            @endforeach

            {{-- Fill empty boxes to maintain grid --}}
            @for($i = $chunk->count(); $i < 4; $i++)
                <div class="box" style="border:1px dashed #eee;"></div>
            @endfor

        </div>
    </div>
@endforeach

</body>
</html>