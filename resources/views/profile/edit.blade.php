@if(Auth::user()->isOwner() || Auth::user()->isSuperAdmin())
    {{-- إذا كان مالك أو مدير، اعرض بروفايل الداشبورد --}}
    @include('profile.dashboard-profile')
@else
    {{-- إذا كان زبون عادي، اعرض البروفايل الملموم --}}
    @include('profile.customer-profile')
@endif