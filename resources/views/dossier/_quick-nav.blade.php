{{-- Barre de navigation rapide 1-8 (cercles) --}}
<div class="dm-step-nav">
    <div class="dm-step-nav-inner">
        @php
        $quickNav = [
            ['id' => 'infos-urgence',          'num' => 1],
            ['id' => 'antecedents',             'num' => 2],
            ['id' => 'examen-clinique',         'num' => 3],
            ['id' => 'examens-complementaires', 'num' => 4],
            ['id' => 'traitements',             'num' => 5],
            ['id' => 'diagnostic',              'num' => 6],
            ['id' => 'evolution-suivi',         'num' => 7],
            ['id' => 'correspondances',         'num' => 8],
        ];
        $titles = ['Infos urgence','Antécédents','Examen clinique','Examens complémentaires','Traitements','Diagnostic','Évolution & Suivi','Correspondances'];
        @endphp
        @foreach($quickNav as $index => $nav)
        <button @click="activeTab = '{{ $nav['id'] }}'"
                :class="{
                    'active': activeTab === '{{ $nav['id'] }}',
                    'filled': filledTabs['{{ $tabsList[$index]['field'] }}'],
                }"
                class="dm-step-nav-btn"
                title="{{ $titles[$index] }}">
            <span class="nav-label">{{ $nav['num'] }}</span>
        </button>
        @endforeach
    </div>
</div>