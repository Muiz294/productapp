<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
     
</head>
<body>

<div class="product-container">
    @foreach ($product as $prd)
        <div class="product-card">
            <div class="product-image">
                <img src="{{ asset('uploads/'.$prd->image) }}" alt="{{ $prd->name }}">
            </div>

            <div class="product-details">
                <h3 class="product-title">{{ $prd->name }}</h3>

                <p class="product-price">PRICE: ${{ number_format($prd->price) }}</p>

                <p class="product-rating">RATING:
                    ⭐ {{ $prd->rating ?? '4.5' }}
                </p>

                <p class="product-description">DESCRIPTION:
                    {{ Str::limit($prd->description, 60) }}
                </p>
               <p class="product-color">COLOR: {{ $prd->color }} </p> 
               <p class="product-model">MODEL: {{ $prd->model }}</p>  <br>
                

                <button class="add-to-cart">Add to Cart</button>
                <p class="advertisement">
                    Free shipping on orders over $50! bring home your favorites today.
            
                </p>
            </div>
        </div>
    
        @endforeach
        <div class="dis">
            <p class="discount">
            Black friday Sale! Get 20% off on all electronics. Use code: BLACKFRIDAY20 at checkout.
        </p>
    </div>

        
</body>

</html>