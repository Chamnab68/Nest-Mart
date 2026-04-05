<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::create(['name'=>'Admin','email'=>'admin@nestgrocery.com','password'=>Hash::make('password'),'is_admin'=>true]);
        User::create(['name'=>'Test User','email'=>'user@nestgrocery.com','password'=>Hash::make('password'),'is_admin'=>false]);
        $cats = [
            ['name'=>'Milks & Dairies','icon'=>'🥛','slug'=>'milks-dairies'],
            ['name'=>'Clothing','icon'=>'👕','slug'=>'clothing'],
            ['name'=>'Pet Foods','icon'=>'🐾','slug'=>'pet-foods'],
            ['name'=>'Baking Material','icon'=>'🧁','slug'=>'baking-material'],
            ['name'=>'Fresh Fruit','icon'=>'🍎','slug'=>'fresh-fruit'],
            ['name'=>'Vegetables','icon'=>'🥦','slug'=>'vegetables'],
            ['name'=>'Coffees & Teas','icon'=>'☕','slug'=>'coffees-teas'],
            ['name'=>'Meats','icon'=>'🥩','slug'=>'meats'],
            ['name'=>'Snacks','icon'=>'🍿','slug'=>'snacks'],
        ];
        foreach ($cats as $c) Category::create($c);
        $products = [
            ['name'=>'Seeds of Change Organic Quinoa','price'=>28.85,'old_price'=>32.8,'cat'=>'snacks','badge'=>'Hot','rating'=>4.0,'brand'=>'Seeds of Change'],
            ['name'=>'All Natural Italian-Style Chicken Meatballs','price'=>52.85,'old_price'=>55.8,'cat'=>'meats','badge'=>'Sale','rating'=>3.5,'brand'=>'Hodo Foods'],
            ['name'=>"Angie's Boomchickapop Sweet & Salty",'price'=>48.85,'old_price'=>52.8,'cat'=>'snacks','badge'=>'New','rating'=>4.0,'brand'=>'StarKist'],
            ['name'=>'Foster Farms Takeout Crispy Classic','price'=>17.85,'old_price'=>19.8,'cat'=>'meats','badge'=>null,'rating'=>4.0,'brand'=>'NestFood'],
            ['name'=>'Blue Diamond Almonds Lightly Salted','price'=>23.85,'old_price'=>25.8,'cat'=>'pet-foods','badge'=>'-20%','rating'=>4.0,'brand'=>'NestFood'],
            ['name'=>'Chobani Complete Vanilla Greek Yogurt','price'=>54.85,'old_price'=>55.8,'cat'=>'milks-dairies','badge'=>null,'rating'=>4.0,'brand'=>'NestFood'],
            ['name'=>'Canada Dry Ginger Ale 2L Bottle','price'=>32.85,'old_price'=>33.8,'cat'=>'coffees-teas','badge'=>null,'rating'=>4.0,'brand'=>'NestFood'],
            ['name'=>'Encore Seafoods Stuffed Alaskan Salmon','price'=>35.85,'old_price'=>37.8,'cat'=>'meats','badge'=>'Sale','rating'=>4.0,'brand'=>'NestFood'],
            ['name'=>'Organic Baby Spinach 500g','price'=>5.99,'old_price'=>7.50,'cat'=>'vegetables','badge'=>'New','rating'=>4.5,'brand'=>'FreshFarm'],
            ['name'=>'Fresh Red Apple Pack 1kg','price'=>12.50,'old_price'=>15.00,'cat'=>'fresh-fruit','badge'=>'Hot','rating'=>4.8,'brand'=>'OrchardFresh'],
            ['name'=>'Whole Milk 1 Gallon','price'=>6.99,'old_price'=>null,'cat'=>'milks-dairies','badge'=>null,'rating'=>4.3,'brand'=>'DairyFarm'],
            ['name'=>'Premium Green Tea 100 Bags','price'=>18.99,'old_price'=>22.00,'cat'=>'coffees-teas','badge'=>'Sale','rating'=>4.6,'brand'=>'TeaTime'],
        ];
        foreach ($products as $p) {
            $cat = Category::where('slug',$p['cat'])->first();
            Product::create([
                'name'=>$p['name'],
                'slug'=>Str::slug($p['name']),
                'price'=>$p['price'],
                'old_price'=>$p['old_price'],
                'category_id'=>$cat?->id,
                'badge'=>$p['badge'],
                'rating'=>$p['rating'],
                'brand'=>$p['brand'],
                'stock'=>rand(10,100),
                'is_active'=>true,
                'is_featured'=>rand(0,1),
                'views'=>rand(0,500),
                'description'=>'High-quality '.$p['name'].'. Fresh and natural.',
                'short_description'=>'Fresh product from '.$p['brand'].'.',
                'condition'=>'new',
                'reviews_count'=>rand(0,50),
            ]);
        }
    }
}
