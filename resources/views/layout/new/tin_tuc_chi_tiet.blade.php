@extends('lay_out')
@section('content')
<section class="section-breakcrumb routing page-padding">
  <div class="global-breadcrumb container wrap">
    <ol itemscope="" itemtype="http://schema.org/BreadcrumbList" class="list d-flex">
      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
        <a href="" itemprop="item" class="nopad-l">
          <span itemprop="name">Trang chủ</span>
        </a>
        <meta itemprop="position" content="1">
      </li>

      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
        <a href="tin-tuc.html" itemprop="item" class="nopad-l">
          <span itemprop="name"> Tin tức </span>
        </a>
        <meta itemprop="position" content="2">
      </li>
    </ol>

  </div>
</section>
<div class="container wrap">
  <!-- Sidebar -->
  <div class="article_left">
    <ul>
      <li>
        <a class="title" href="{{ route('tin-tuc') }}">Tin tức</a>
        <ul>
          @foreach ($loaitinTuc as $val)
          <li><a href="{{ route('tin-tuc-danh_muc_tin_tuc_id', ['danh_muc_tin_tuc_id' => $val->id]) }}">{{ $val->name
              }}</a></li>
          @endforeach
        </ul>
      </li>
    </ul>
    <div class="clear"></div>
  </div>

  <!-- Article Details -->
  <div class="article_list">
    <h1 class="article_cat">{{ $tinTucChiTiet->name }}</h1>
    <div class="item">
      <img class="img" src="{{ asset('public/'. $tinTucChiTiet->image) }}" alt="{{ $tinTucChiTiet->name }}">
      <div class="sum">
        <div class="time"><b>Cập nhật :</b>
          {{ \Carbon\Carbon::parse($tinTucChiTiet->created_at)->locale('vi')->isoFormat('dddd, D MMMM YYYY, H:mm:ss') }}
        </div>
        <p style="margin: 0;">{{ $tinTucChiTiet->description }}</p>
        <div class="content">
          {!! $tinTucChiTiet->detail_descriptions !!}
        </div>
      </div>
      <div class="clear"></div>
    </div>
  </div>

  <!-- Related Articles -->
  <div class="article_right">
    <div class="title">Đọc Nhiều</div>
    <div class="list">
      @foreach ($relatedArticles as $article)
      <div class="related-item">
        <a href="{{ route('chi-tiet-tin-tuc', ['id' => $article->id]) }}">
          <h3>{{ $article->name }}</h3>
        </a>
      </div>
      @endforeach
    </div>
    <div class="clear"></div>
  </div>

  <div class="clear"></div>
</div>
@endsection