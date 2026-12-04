@extends("layout.master")
<?php
use App\Models\Brand;
?>
@section('content')
    <link rel="stylesheet" href="{{ asset('css/cart-quantity.css') }}?v=2">
    @php
        $availableStock = $product[0]->availability === 'instock' ? max(0, stock($product[0]->id)) : 0;
        $quantityInCart = max(0, (int) session('products.'.$product[0]->id, 0));
        $maxAddQuantity = max(0, $availableStock - $quantityInCart);
        $selectedQuantity = $maxAddQuantity > 0 ? min($maxAddQuantity, max(1, (int) old('count', 1))) : 1;
    @endphp

    <!--meta tags for use in TOROB-->
    <meta name="product_name" content="{{$product[0]->name}}">
    <meta name="product_price" content="{{$product[0]->price}}">
    <meta name="product_old_price" content="{{$product[0]->old_price}}">
    <meta name="availability" content="{{$product[0]->availability}}">
    <meta property="og:image" content="{{$product[0]->imageName}}">
    <!--***********-->
    @if(Auth::check() && Auth::user()->hasRole('admin'))
        <form id="delete-product-form" method="post" action="{{ route('admin.products.destroy', ['id' => $product[0]->id]) }}"
              data-product-delete data-product-name="{{ $product[0]->name }}" data-product-id="{{ $product[0]->id }}"
              data-product-image="{{ asset('products/'.$product[0]->id.'/'.$product[0]->imageName) }}">
            @csrf
            @method('DELETE')
        </form>
    @endif
    <form method="post" name="enter" action="/cart/addToCart">
        @csrf
        <div class="col-12" style="padding: 10px 0px 10px 0px">
            <div style="text-align: right;direction: rtl">
                @if (\Session::has('msg'))
                    <div class="notification notificationSuccess">
                        <p>{!! \Session::get('msg') !!}</p>
                        <span class="notification_progress"></span>
                    </div>
                @endif
                @if ($errors->any())
                    @foreach($errors->all() as $error)
                        <div class="notification notificationError">
                            <p>{{$error}}</p>
                            <span class="notification_progress"></span>
                        </div>
                    @endforeach
                @endif
            </div>
            <div class="col-7">
                @if (File::exists('products/'.$product[0]->id.'/'.$product[0]->imageName))
                    <div class="col-12 center">
                        <img class="imageProduct" src="/products/{{$product[0]->id}}/{{$product[0]->imageName}}" alt="{{$product[0]->name}}">
                    </div>
                @else
                    <div class="col-12 center">
                        <img class="imageProduct" style="width: 70%;height: 70%" src="/logo/notFound.png" alt="{{$product[0]->name}}">
                    </div>
                @endif
            </div>
            <div class="col-5">
                <div class="col-12" style="font-size: 30px">
                    <p style="text-align: right;font-weight: bolder">{{$product[0]->name}}</p>
                </div>
                <div class="col-12 productsDetailsText">
                    <p style="text-align: right"><b>برند:</b> {{$product[0]->brandName}}</p>
                    <p style="text-align: right"><b>قیمت تکی:</b> <b class="showPriceFont showPriceInBlock">{{number_format($product[0]->price)}}</b> تومان</p>
                    <p style="text-align: right;direction: rtl">برای اطلاع از قیمت عمده این محصول تماس حاصل نمایید.</p>
                    <p style="text-align: right;direction: rtl;word-wrap: break-word">{{$product[0]->description}}</p>
                    <input type="text" name="id" value="{{$product[0]->id}}" hidden>
                </div>
                <div class="col-12 product-purchase-row">
                    <div class="product-purchase-selector" data-product-quantity data-max-quantity="{{ $maxAddQuantity }}">
                        <div class="cart-quantity" role="group" aria-label="تعداد برای افزودن به سبد خرید">
                            <button type="button" class="cart-quantity__button" data-product-step="-1" aria-label="کاهش تعداد"
                                    @disabled($maxAddQuantity < 1 || $selectedQuantity <= 1)>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <path d="M5 12h14"/>
                                </svg>
                            </button>
                            <input type="number" name="count" class="cart-quantity__value cart-quantity__input" data-product-count
                                   value="{{ $selectedQuantity }}" min="1" max="{{ max(1, $maxAddQuantity) }}" step="1"
                                   inputmode="numeric" aria-label="تعداد برای خرید" required @disabled($maxAddQuantity < 1)>
                            <button type="button" class="cart-quantity__button cart-quantity__button--increase" data-product-step="1" aria-label="افزایش تعداد"
                                    @disabled($maxAddQuantity < 1 || $selectedQuantity >= $maxAddQuantity)>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <path d="M5 12h14M12 5v14"/>
                                </svg>
                            </button>
                        </div>
                        @if($availableStock > 0 && $maxAddQuantity === 0)
                            <p class="cart-quantity-feedback">تمام موجودی این محصول در سبد شماست.</p>
                        @elseif($quantityInCart > 0)
                            <p class="cart-quantity-feedback">{{ $quantityInCart }} عدد در سبد خرید شماست.</p>
                        @endif
                    </div>
                    <div class="product-purchase-buttons">
                        @if($maxAddQuantity > 0)
                            <input class="inputSubmit" type="submit" value="خرید">
                        @elseif($availableStock > 0)
                            <input disabled class="inputSubmit" type="submit" value="موجودی در سبد خرید">
                        @else
                            <input disabled class="inputAlert" type="submit" value="ناموجود">
                        @endif
                        @if(!empty(Auth::user()->userType)&&Auth::user()->hasRole(['admin', 'designer']))
                            <a class="inputSubmit" href="/admin/editProduct/{{$product[0]->id}}" style="box-shadow: 0px 0px 14px -7px #39b200;
                            background-image: linear-gradient(45deg, #187900 0%, #39b200 51%, #187900 100%);text-decoration: none">ویرایش</a>
                        @endif
                    </div>
                </div>
                @if(Auth::check() && Auth::user()->hasRole('admin'))
                    <div class="col-12" style="float: right; display: flex; justify-content: center; padding-top: 10px;">
                        <button type="button" form="delete-product-form" data-product-delete-trigger class="inputSubmit"
                                style="width: 90%; background-image: linear-gradient(45deg, #b91c1c 0%, #ef4444 51%, #b91c1c 100%); box-shadow: 0px 0px 14px -7px #b91c1c;">
                            حذف محصول
                        </button>
                    </div>
                @endif

            </div>
        </div>
        @include('relatedProducts')
    </form>
    @if(Auth::check() && Auth::user()->hasRole('admin'))
        @include('components.product-delete-dialog')
    @endif
    <script src="{{ asset('js/product-quantity.js') }}?v=1" defer></script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "Product",
      "name": "{{$product[0]->name}}",
      "image": "https://yadakasli.ir/products/{{$product[0]->id}}/{{$product[0]->imageName}}",
      "description": "{{$product[0]->description}}",
      "brand": {
        "@type": "Brand",
        "name": "{{$product[0]->brandName}}"
      },
      "offers": {
        "@type": "Offer",
        "url": "https://yadakasli.ir/productDetails/{{$product[0]->id}}",
        "priceCurrency": "IRR",
        "price": "{{$product[0]->price}}",
        "itemCondition": "https://schema.org/NewCondition",
        "availability": "https://schema.org/{{$product[0]->availability}}"
      }
    }
</script>

@endsection
