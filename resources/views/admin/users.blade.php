{{-- المستخدمون (المشرف) --}}
@extends('layouts.admin')

@section('title', 'المستخدمون')

@section('content')
  <div class="page-head">
    <div>
      <h1>المستخدمون</h1>
      <p>إدارة حسابات المستخدمين ومتابعة تقييماتهم</p>
    </div>
  </div>

  <form class="panel filters-bar" method="GET" action="{{ route('admin.users.index') }}">
    <label class="sr-only" for="user-search">بحث</label>
    <div class="input-wrap">
      <x-icon name="search" />
      <input type="search" id="user-search" name="q" value="{{ request('q') }}" placeholder="ابحث بالاسم، البريد الإلكتروني، أو المنطقة...">
    </div>
    <button type="submit" class="btn btn--primary btn--sm"><x-icon name="search" />بحث</button>
  </form>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>المستخدم</th><th>البريد الإلكتروني</th><th>المنطقة</th><th>التقييم</th><th>الإعلانات</th><th>إجراء</th></tr>
      </thead>
      <tbody>
        @foreach ($users as $user)
          <tr>
            <td>
              <div class="user-cell">
                <span class="avatar">{{ $user->initial() }}</span>
                <div>
                  <strong>{{ $user->full_name }}</strong>
                  @if ($user->is_admin)<span class="admin-badge">مشرف</span>@endif
                </div>
              </div>
            </td>
            <td class="muted">{{ $user->email }}</td>
            <td>{{ $user->address ?: '—' }}</td>
            <td><span class="rating-cell"><x-icon name="star" />{{ number_format($user->rate, 1) }}</span></td>
            <td>{{ $user->active_items_count }} إعلان</td>
            <td><a href="{{ request()->fullUrlWithQuery(['user' => $user->id]) }}" class="btn btn--light btn--xs"><x-icon name="eye" />عرض</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @include('partials.pagination', ['paginator' => $users, 'label' => 'مستخدم'])
@endsection

@push('modals')
  @if ($selected)
    <a href="{{ request()->fullUrlWithoutQuery(['user']) }}" class="drawer-backdrop" aria-label="إغلاق"></a>
    <aside class="drawer" role="dialog" aria-modal="true" aria-labelledby="drawer-title">
      <div class="drawer__head">
        <h2 id="drawer-title">
          ملف المستخدم
        </h2>
        <a href="{{ request()->fullUrlWithoutQuery(['user']) }}" class="icon-btn" aria-label="إغلاق"><x-icon name="x" /></a>
      </div>

      <div class="drawer__body">
        <section class="drawer-profile">
          <span class="avatar">{{ $selected->initial() }}</span>
          <h3>{{ $selected->full_name }}</h3>
          <p>{{ $selected->email }}</p>
          <p><x-icon name="map-pin" /> المنطقة: {{ $selected->areaLabel() ?: '—' }}</p>

          <div class="drawer-stats">
            <div><span>التقييم العام</span><strong>{{ number_format($selected->rate, 1) }} ★</strong></div>
            <div><span>العمليات المكتملة</span><strong>{{ $completedDeals }} عملية ناجحة</strong></div>
            <div><span>عضو منذ</span><strong>{{ \App\Support\Dates::monthYear($selected->created_at) }}</strong></div>
            <div><span>الإعلانات النشطة</span><strong>{{ $selected->active_items_count }} إعلانات</strong></div>
          </div>
        </section>

      </div>
    </aside>
  @endif
@endpush
