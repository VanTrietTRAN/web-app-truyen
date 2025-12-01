@extends('layout.front_page.master')
@section('main')
@php
    $settings = $settings ?? [
        'background_color' => '#ffffff',
        'text_color' => '#000000',
        'font_family' => 'Arial',
        'font_size' => 16,
        'line_height' => 150,
    ];
@endphp

    @push('css')
        <style>
              main {
        background: {{ $settings['background_color'] }};
        color: {{ $settings['text_color'] }};
        font-family: {{ $settings['font_family'] }};
        font-size: {{ $settings['font_size'] }}px;
        line-height: {{ $settings['line_height'] }}%;
    }

            body.dark main {
                background: var(--body-dark);
            }

            .story_name h2 {
                font-size: 1.5rem;
                margin: 24px 0 5px;
                line-height: 35px;
                text-transform: uppercase;
                text-align: center;
            }

            .chapter_name {
                font-size: 1rem;
                margin: 0 0 5px;
                line-height: 35px;
                text-align: center;
            }

            .button_box {
                margin: 24px auto;
                display: flex;
                align-items: center;
                justify-content: center; /* Căn giữa theo chiều ngang */
                gap: 10px; /* Khoảng cách giữa các nút */
            }

            .lentop {
                display: none;
                bottom: 10%;
                right: 10px;
                cursor: pointer;
                position: fixed;
                z-index: 1000;
            }

            #settings-panel {
    position: fixed;
    bottom: 70px;
    right: 20px;
    background-color: #f5f5f5;
    border: 1px solid #ccc;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    z-index: 1000;
    width: 300px !important;
    height: 500px !important;
    overflow-y: auto !important; /* Cuộn dọc nếu nội dung vượt quá */
    display: none;
}

#settings-panel input,
#settings-panel select,
#settings-panel button {
    margin: 10px 0;
    width: 100%; /* Cố định chiều rộng cho các phần tử bên trong */
}

#settings-button button {
    background-color: #007bff;
    border: 2px solid #007bff;
    color: #ffffff;
    font-size: 16px;
    padding: 6px 10px;
    border-radius: 5px;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    height: 32px;
    width: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

#settings-button button:hover {
    background-color: #0056b3;
    color: #ffffff;
}


        </style>
    @endpush

    {{-- Nội dung chương --}}
    <div class="row">
        <div class="col-md-12">
            <div class="story_name">
                <h2>{{ $story->name }}</h2>
            </div>
            <div class="chapter_name">
                <span>Chương </span> {{ $chapter->number }}: {{ $chapter->name }}
            </div>
        </div>
    </div>

    {{-- Điều hướng --}}
    <div class="row">
        <div class="col-md-12">
            <div class="button_box">
                <div id="settings-button">
                    <button onclick="toggleSettings()" title="Cài đặt giao diện">
                        <i class="fa fa-cog"></i>
                    </button>
                </div>
                <a href="{{ route('show_chapter', [$story->slug, $pre]) }}"
                   class="btn btn-primary btn-sm @if ($chapter->number === $first) disabled @endif">
                    Chương trước
                </a>
                <div class="dropdown">
                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                        Chọn chương <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        @foreach ($chapterList as $chapterItem)
                            <a class="dropdown-item @if ($chapterItem === $chapter->number) active @endif"
                               href="{{ route('show_chapter', [$story->slug, $chapterItem]) }}">
                                Chương {{ $chapterItem }}
                            </a>
                        @endforeach
                    </ul>
                </div>
                <a href="{{ route('show_chapter', [$story->slug, $next]) }}"
                   class="btn btn-primary btn-sm @if ($chapter->number === $last) disabled @endif">
                    Chương sau
                </a>
            </div>
        </div>
    </div>

    {{-- Nội dung --}}
    <div class="row">
        <div class="col-md-12">
            <div class="content">
                {!! $chapter->content !!}
            </div>
        </div>
    </div>

    {{-- Panel cài đặt --}}
    <div id="settings-panel">
        <h4>Cài đặt giao diện</h4>
        <form id="settings-form">
            <label for="background_color">Màu nền</label>
            <input type="color" id="background_color" value="{{ $settings['background_color'] }}">
    
            <label for="text_color">Màu chữ</label>
            <input type="color" id="text_color" value="{{ $settings['text_color'] }}">
    
            <label for="font_family">Font chữ</label>
            <select id="font_family">
                <option @if($settings['font_family'] === 'Arial') selected @endif>Arial</option>
                <option @if($settings['font_family'] === 'Times New Roman') selected @endif>Times New Roman</option>
                <option @if($settings['font_family'] === 'Tahoma') selected @endif>Tahoma</option>
                <option @if($settings['font_family'] === 'Verdana') selected @endif>Verdana</option>
            </select>
    
            <label for="font_size">Cỡ chữ</label>
            <input type="number" id="font_size" value="{{ $settings['font_size'] }}" min="12" max="32">
    
            <label for="line_height">Chiều cao dòng</label>
            <input type="number" id="line_height" value="{{ $settings['line_height'] }}" min="100" max="200">
    
            <button type="button" onclick="saveSettings()">Lưu</button>
        </form>
    </div>
    

    @push('js')
        <script>
 function toggleSettings() {
    const panel = document.getElementById('settings-panel');
    panel.style.display = (panel.style.display === 'none' || panel.style.display === '') ? 'block' : 'none';
}


async function saveSettings() {
    const data = {
        background_color: document.getElementById('background_color').value,
        text_color: document.getElementById('text_color').value,
        font_family: document.getElementById('font_family').value,
        font_size: document.getElementById('font_size').value,
        line_height: document.getElementById('line_height').value,
        _token: "{{ csrf_token() }}",
    };

    const response = await fetch("{{ route('user.settings.update') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify(data),
    });

    if (response.ok) {
        const result = await response.json();
        if (result.success) {
            applySettings(result.settings);
        }
    } else {
        alert('Có lỗi xảy ra!');
    }
}

// Hàm áp dụng cài đặt vào giao diện
function applySettings(settings) {
    const mainElement = document.querySelector('main');
    mainElement.style.background = settings.background_color;
    mainElement.style.color = settings.text_color;
    mainElement.style.fontFamily = settings.font_family;
    mainElement.style.fontSize = `${settings.font_size}px`;
    mainElement.style.lineHeight = `${settings.line_height}%`;
}

        </script>
    @endpush

@endsection
