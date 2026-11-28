<?php

namespace App\Dtos;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductDto
{
   public Product $product;
   public array $specs;
   public LengthAwarePaginator $biddings;
   public LengthAwarePaginator $reviews;

}
