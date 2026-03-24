@extends('lay_out')
@section('content')
<section class="section-breakcrumb routing page-padding">
  <div class="global-breadcrumb container wrap">
    <ol itemscope="" itemtype="http://schema.org/BreadcrumbList" class="list d-flex">
      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
        <a href="/" itemprop="item" class="nopad-l">
          <span itemprop="name">Trang chủ</span>
        </a>
        <meta itemprop="position" content="1">
      </li>

      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
        <a href="/tin-tuc" itemprop="item" class="nopad-l">
          <span itemprop="name"> Tin tức </span>
        </a>
        <meta itemprop="position" content="2">
      </li>
    </ol>

  </div>
</section>
<div class="container wrap">
  <!--DEFAULT-->
  <div class="article_left">
    <ul>
      <li>
        <a class="title" href="{{ route('tin-tuc') }}">Tin tức</a>
        <ul>
          @foreach ($loaitinTuc as $val)
          <!-- Create link to load articles by category -->
          <li><a href="{{ route('tin-tuc-danh_muc_tin_tuc_id', ['danh_muc_tin_tuc_id' => $val->id]) }}">
              {{ $val->name }}</a></li>
          @endforeach
        </ul>
      </li>
    </ul>
    <div class="clear"></div>
  </div>

  <div class="article_list">
    <h1 class="article_cat">Tin tức</h1>
    @foreach ($tinTuc as $val)
    <div class="item">
      <a href="">
        <img class="img" src="{{asset('public/'. $val->image)}}" alt="{{$val->image}}">
      </a>
      <div class="sum">
        <a href="{{ route('chi-tiet-tin-tuc', ['id' => $val->id]) }}" class="txt_b">
          <h3>{{ $val->name }}</h3>
        </a>
        {{-- <a href="" class="txt_b">
          <h3>{{$val->name}}</h3>
        </a> --}}
        <div class="time"><b>Cập nhật :</b> {{ \Carbon\Carbon::parse($val->created_at)->locale('vi')->isoFormat('dddd, D
          MMMM YYYY, H:mm:ss') }}</div>
        <p style="margin: 0;">{{ $val->description }}</p>
        <div class="more">
          <a href="{{ route('chi-tiet-tin-tuc', ['id' => $val->id]) }}">
            Xem chi tiết </a>
          {{-- <a href="">Xem chi tiết &gt;</a> --}}
        </div>
      </div>
      <div class="clear"></div>
    </div>
    @endforeach
    <div class="clear"></div>
    <!-- Pagination links -->
    <div class="pagination">
      {{ $tinTuc->appends(['danh_muc_tin_tuc_id' => request('danh_muc_tin_tuc_id')])->links() }}
    </div>
  </div>


  <div class="article_right">
    <div class="title">Đọc Nhiều</div>

    <div class="list" id="js-article-most-view-list">
      <!--Ajax holder-->
    </div>
    <div class="clear"></div>
  </div>

  <div class="clear"></div>
</div>
@endsection