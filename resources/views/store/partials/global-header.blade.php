    <header class="site-header">
        <a class="brand" href="{{ str_starts_with($data['setting_1'] ?? '', '/') ? url($data['setting_1'] ?? '') : ($data['setting_1'] ?? '') }}" aria-label="{{ $data['setting_14'] ?? '' }}">
            <img class="brand-logo" src="{{ $data['setting_2'] ?? '' }}" width="711" height="246" alt="{{ $data['setting_15'] ?? '' }}">
        </a>
        <nav class="desktop-nav" aria-label="{{ $data['setting_16'] ?? '' }}">
            <a href="{{ str_starts_with($data['setting_3'] ?? '', '/') ? url($data['setting_3'] ?? '') : ($data['setting_3'] ?? '') }}" @class(['is-active' => $activePage === 'home'])>{{ $data['setting_20'] ?? '' }}</a>
            <a href="{{ str_starts_with($data['setting_4'] ?? '', '/') ? url($data['setting_4'] ?? '') : ($data['setting_4'] ?? '') }}" @class(['is-active' => $activePage === 'rent'])>{{ $data['setting_21'] ?? '' }}</a>
            <a href="{{ str_starts_with($data['setting_5'] ?? '', '/') ? url($data['setting_5'] ?? '') : ($data['setting_5'] ?? '') }}" @class(['is-active' => $activePage === 'landlords'])>{{ $data['setting_22'] ?? '' }}</a>
            <a href="{{ str_starts_with($data['setting_6'] ?? '', '/') ? url($data['setting_6'] ?? '') : ($data['setting_6'] ?? '') }}" @class(['is-active' => $activePage === 'about'])>{{ $data['setting_23'] ?? '' }}</a>
            <a href="{{ str_starts_with($data['setting_7'] ?? '', '/') ? url($data['setting_7'] ?? '') : ($data['setting_7'] ?? '') }}" @class(['is-active' => $activePage === 'contact'])>{{ $data['setting_24'] ?? '' }}</a>
            
        </nav>
        <div class="header-actions">
            <a href="{{ str_starts_with($data['setting_17'] ?? '', '/') ? url($data['setting_17'] ?? '') : ($data['setting_17'] ?? '') }}"><svg class="icon"><use href="#icon-phone"/></svg>{{ $data['setting_25'] ?? '' }}</a>
            <a class="button button-small" href="{{ str_starts_with($data['setting_8'] ?? '', '/') ? url($data['setting_8'] ?? '') : ($data['setting_8'] ?? '') }}">{{ $data['setting_26'] ?? '' }}</a>
        </div>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-navigation" aria-label="{{ $data['setting_18'] ?? '' }}">{{ $data['setting_27'] ?? '' }}</button>
        <nav class="mobile-nav" id="mobile-navigation" aria-label="{{ $data['setting_19'] ?? '' }}">
            <a href="{{ str_starts_with($data['setting_9'] ?? '', '/') ? url($data['setting_9'] ?? '') : ($data['setting_9'] ?? '') }}" @class(['is-active' => $activePage === 'home'])>{{ $data['setting_28'] ?? '' }}</a>
            <a href="{{ str_starts_with($data['setting_10'] ?? '', '/') ? url($data['setting_10'] ?? '') : ($data['setting_10'] ?? '') }}" @class(['is-active' => $activePage === 'rent'])>{{ $data['setting_29'] ?? '' }}</a>
            <a href="{{ str_starts_with($data['setting_11'] ?? '', '/') ? url($data['setting_11'] ?? '') : ($data['setting_11'] ?? '') }}" @class(['is-active' => $activePage === 'landlords'])>{{ $data['setting_30'] ?? '' }}</a>
            <a href="{{ str_starts_with($data['setting_12'] ?? '', '/') ? url($data['setting_12'] ?? '') : ($data['setting_12'] ?? '') }}" @class(['is-active' => $activePage === 'about'])>{{ $data['setting_31'] ?? '' }}</a>
            <a href="{{ str_starts_with($data['setting_13'] ?? '', '/') ? url($data['setting_13'] ?? '') : ($data['setting_13'] ?? '') }}" @class(['is-active' => $activePage === 'contact'])>{{ $data['setting_32'] ?? '' }}</a>
            
        </nav>
    </header>
