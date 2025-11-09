public function run()
{
    \App\Models\Category::insert([
        ['name' => 'Data Science', 'slug' => 'data-science'],
        ['name' => 'Network Security', 'slug' => 'network-security'],
    ]);

    \App\Models\Writer::factory(3)->create();
    \App\Models\Article::factory(10)->create();
}
