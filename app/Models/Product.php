<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // 1. Tell Laravel exactly which table to look at
    protected $table = 'Product_Catalog';

    // 2. Tell Laravel that your ID isn't just "id", it's "Product_ID"
    protected $primaryKey = 'Product_ID';

    // 3. Since your table already has data, let's make sure Laravel can write to it
    protected $guarded = [];

    // Optional: If you see "created_at" column errors, and your table
    // doesn't use them, uncomment the line below:
    // public $timestamps = false;
}
