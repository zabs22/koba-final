<x-site.layout page="home">
    @include('site.sections.hero')
    <div class="home-flow" data-home>
        {{-- @include('site.sections.intro') --}}
        {{-- Choose a location to see its menu (the QR menu's picker). --}}
        @include('site.sections.qr-places')
        {{-- A taste of KOBA (four signature cakes): swapped out for the location picker above. --}}
        {{-- @include('site.sections.menu-preview') --}}
        {{-- The second kitchen film (the first plays in the hero). --}}
        @include('site.sections.kitchen-film')
        {{-- @include('site.sections.creations') --}}
        {{-- @include('site.sections.craft') --}}
        {{-- Celebration cakes (heading + 3D cake ring): hidden for now. --}}
        {{-- @include('site.sections.cakes-feature') --}}
        {{-- The KOBA Experience ("More than just a bakery"): hidden for now. --}}
        {{-- @include('site.sections.experience') --}}
        @include('site.sections.locations')
        {{-- Guest reviews now sit on the Experience page, before its closing call to action. --}}

        {{-- Chapter guide: where you are in the story. Built from [data-chapter] by home.js. --}}
        <nav class="chapters" aria-label="{{ __('koba.chapters.label') }}" data-chapters hidden>
            <ol class="list-reset chapters__list" data-chapters-list></ol>
            <p class="chapters__now" aria-hidden="true"><span data-chapters-no>01</span><b data-chapters-name></b></p>
        </nav>
    </div>
    @include('site.sections.final-cta')
</x-site.layout>
