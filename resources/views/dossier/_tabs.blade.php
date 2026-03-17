{{-- Barre d'onglets (avec icônes et status dots) --}}
<div class="dm-tabs-bar">
    <nav class="dm-tabs-nav">
        @foreach($tabsList as $tab)
        <button @click="activeTab = '{{ $tab['id'] }}'"
                :class="{
                    'active': activeTab === '{{ $tab['id'] }}',
                    'filled': filledTabs['{{ $tab['field'] }}'],
                }"
                class="dm-tab-btn">
            {{-- Halo actif --}}
            <span class="dm-tab-halo"></span>
            {{-- Icône colorée par onglet --}}
            <span class="dm-tab-icon {{ $tab['iconClass'] }}" :class="{ 'dm-bounce': activeTab === '{{ $tab['id'] }}' }">
                <i class="bi {{ $tab['icon'] }}"></i>
            </span>
            {{-- Label --}}
            <span>{{ $tab['label'] }}</span>
            {{-- Status dot --}}
            <span class="dm-tab-status"><span class="dm-status-dot"></span></span>
            {{-- Mini barre de complétion --}}
            <span class="dm-tab-completion">
                <span class="dm-tab-completion-fill"
                      :style="filledTabs['{{ $tab['field'] }}'] ? 'width:100%' : 'width:0%'"></span>
            </span>
        </button>
        @endforeach
    </nav>
</div>